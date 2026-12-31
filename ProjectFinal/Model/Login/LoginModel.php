<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class LoginModel {
    private PDO $pdo;

    private array $allowedRoles = ['student', 'staff', 'security', 'admin'];

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function cleanInput(string $data): string {
        return stripslashes(trim($data));
    }

    public function authenticate(string $rawLoginId, string $password, string $rawRole): array {
        $loginId = $this->cleanInput($rawLoginId);
        $role    = strtolower($this->cleanInput($rawRole));

        if ($loginId === '') {
            return [
                'status'  => false,
                'message' => 'Please enter your username, campus ID, or institutional email.'
            ];
        }

        if ($password === '') {
            return [
                'status'  => false,
                'message' => 'Please enter your password.'
            ];
        }

        if (!in_array($role, $this->allowedRoles, true)) {
            return [
                'status'  => false,
                'message' => 'Please select a valid user role.'
            ];
        }

        try {
            $stmt = $this->pdo->prepare(
                "SELECT id,
                        campus_id,
                        username,
                        full_name,
                        email,
                        password_hash,
                        role,
                        department,
                        phone,
                        status
                 FROM users
                 WHERE LOWER(username) = LOWER(:u_name)
                    OR LOWER(campus_id) = LOWER(:c_id)
                    OR LOWER(email) = LOWER(:u_email)
                 LIMIT 1"
            );

            $stmt->execute([
                ':u_name'  => $loginId,
                ':c_id'    => $loginId,
                ':u_email' => $loginId
            ]);

            $user = $stmt->fetch();

            if (!$user || !password_verify($password, (string)$user['password_hash'])) {
                return [
                    'status'  => false,
                    'message' => 'Wrong username/ID or password.'
                ];
            }

            if ($user['status'] !== 'Active') {
                return [
                    'status'  => false,
                    'message' => 'Your account is currently deactivated. Please contact Campus Administration.'
                ];
            }

            if (strtolower((string)$user['role']) !== $role) {
                return [
                    'status'  => false,
                    'message' => 'Selected role does not match this account.'
                ];
            }

            return [
                'status' => true,
                'user'   => $user
            ];
        } catch (PDOException $e) {
            return [
                'status'  => false,
                'message' => 'Database error during login: ' . $e->getMessage()
            ];
        }
    }
}

?>