<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class PasswordResetModel {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function cleanInput(string $data): string {
        return stripslashes(trim($data));
    }

    private function findUserByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare(
            "SELECT id, full_name, email, role, status
             FROM users
             WHERE LOWER(email) = LOWER(:email)
             LIMIT 1"
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function validateTokenRequest(array $postData): array {
        $email = isset($postData['email']) ? $this->cleanInput((string)$postData['email']) : '';

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'status'  => false,
                'message' => 'Please enter a valid institutional email address.'
            ];
        }

        $user = $this->findUserByEmail($email);

        if (!$user) {
            return [
                'status'  => false,
                'message' => 'No account found with that institutional email address.'
            ];
        }

        if ($user['status'] !== 'Active') {
            return [
                'status'  => false,
                'message' => 'This account is currently deactivated. Please contact Campus Administration.'
            ];
        }

        try {
            $rawToken  = (string)random_int(100000, 999999);
            $tokenHash = password_hash($rawToken, PASSWORD_DEFAULT);
            $userId    = (int)$user['id'];

            $this->pdo->beginTransaction();

            // Invalidate any previously issued unused tokens for this user
            $invalidateStmt = $this->pdo->prepare(
                "UPDATE password_resets
                 SET is_used = 1
                 WHERE user_id = :user_id AND is_used = 0"
            );
            $invalidateStmt->execute([':user_id' => $userId]);

            // Insert new hashed reset token valid for 15 minutes (uses MySQL NOW() to avoid timezone mismatch)
            $insertStmt = $this->pdo->prepare(
                "INSERT INTO password_resets (user_id, security_token_hash, expires_at, is_used)
                 VALUES (:user_id, :token_hash, DATE_ADD(NOW(), INTERVAL 15 MINUTE), 0)"
            );
            $insertStmt->execute([
                ':user_id'    => $userId,
                ':token_hash' => $tokenHash
            ]);

            $this->pdo->commit();

            // Local XAMPP mail simulator: write token to a server-side log instead of printing it on the page
            $logLine = sprintf(
                "[%s] To: %s | Security Token: %s (Expires in 15 mins)\n",
                date('Y-m-d H:i:s'),
                $user['email'],
                $rawToken
            );
            @file_put_contents(__DIR__ . '/../../email_outbox.log', $logLine, FILE_APPEND | LOCK_EX);

            return [
                'status'  => true,
                'message' => 'A 6-digit security reset token has been sent to ' . $user['email'] . '. It is valid for 15 minutes.'
            ];
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return [
                'status'  => false,
                'message' => 'Database error while generating reset token: ' . $e->getMessage()
            ];
        }
    }

    public function validatePasswordReset(array $postData): array {
        $email       = isset($postData['email']) ? $this->cleanInput((string)$postData['email']) : '';
        $token       = isset($postData['security_token']) ? $this->cleanInput((string)$postData['security_token']) : '';
        $newPass     = isset($postData['new_password']) ? (string)$postData['new_password'] : '';
        $confirmPass = isset($postData['confirm_new_password']) ? (string)$postData['confirm_new_password'] : '';

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'status'  => false,
                'message' => 'Please enter a valid institutional email address.'
            ];
        }

        if ($token === '') {
            return [
                'status'  => false,
                'message' => 'Security token is required.'
            ];
        }

        if (strlen($newPass) < 6) {
            return [
                'status'  => false,
                'message' => 'New password must be at least 6 characters long.'
            ];
        }

        if ($newPass !== $confirmPass) {
            return [
                'status'  => false,
                'message' => 'New password and confirm password do not match.'
            ];
        }

        $user = $this->findUserByEmail($email);

        if (!$user) {
            return [
                'status'  => false,
                'message' => 'Institutional email is not registered in the system.'
            ];
        }

        if ($user['status'] !== 'Active') {
            return [
                'status'  => false,
                'message' => 'This account is currently deactivated and cannot reset its password.'
            ];
        }

        $userId = (int)$user['id'];

        try {
            // Fetch the latest unused, non-expired reset token for this user
            $tokenStmt = $this->pdo->prepare(
                "SELECT reset_id, security_token_hash
                 FROM password_resets
                 WHERE user_id = :user_id
                   AND is_used = 0
                   AND expires_at > NOW()
                 ORDER BY reset_id DESC
                 LIMIT 1"
            );
            $tokenStmt->execute([':user_id' => $userId]);
            $resetRecord = $tokenStmt->fetch();

            if (!$resetRecord || !password_verify($token, (string)$resetRecord['security_token_hash'])) {
                return [
                    'status'  => false,
                    'message' => 'Invalid or expired security token. Please request a new reset token.'
                ];
            }

            $newPasswordHash = password_hash($newPass, PASSWORD_DEFAULT);

            $this->pdo->beginTransaction();

            // Update user's password hash
            $updatePassStmt = $this->pdo->prepare(
                "UPDATE users
                 SET password_hash = :password_hash
                 WHERE id = :user_id"
            );
            $updatePassStmt->execute([
                ':password_hash' => $newPasswordHash,
                ':user_id'       => $userId
            ]);

            // Mark all active tokens for this user as used
            $markUsedStmt = $this->pdo->prepare(
                "UPDATE password_resets
                 SET is_used = 1
                 WHERE user_id = :user_id AND is_used = 0"
            );
            $markUsedStmt->execute([':user_id' => $userId]);

            $this->pdo->commit();

            return [
                'status'  => true,
                'message' => 'Password reset successfully! You can now log in with your new password.'
            ];
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return [
                'status'  => false,
                'message' => 'Database error while resetting password: ' . $e->getMessage()
            ];
        }
    }
}

?>