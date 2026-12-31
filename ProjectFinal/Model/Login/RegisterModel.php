<?php
require_once __DIR__ . '/../../Database/Database.php';
class RegisterModel {
    private PDO $pdo;
    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }
    public function cleanInput(string $data): string {
        return stripslashes(trim($data));
    }
    public function registerUser(array $postData): array {
        $fullName = isset($postData['full_name']) ? $this->cleanInput((string)$postData['full_name']) : '';
        $userId = isset($postData['user_id']) ? $this->cleanInput((string)$postData['user_id']) : '';
        $email = isset($postData['email']) ? $this->cleanInput((string)$postData['email']) : '';
        $role = isset($postData['role']) ? strtolower($this->cleanInput((string)$postData['role'])) : '';
        $password = isset($postData['password']) ? (string)$postData['password'] : '';
        $confirmPassword = isset($postData['confirm_password']) ? (string)$postData['confirm_password'] : '';
        if ($fullName === '' || $userId === '' || $email === '' || $role === '' || $password === '' || $confirmPassword === '') {
            return ['status' => false, 'message' => 'Please fill in all required fields.'];
        }
        if (strlen($fullName) > 120 || strlen($userId) > 30) {
            return ['status' => false, 'message' => 'Please check the length of your name or ID.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            return ['status' => false, 'message' => 'Please enter a valid institutional email address.'];
        }
        if (!in_array($role, ['student', 'staff'], true)) {
            return ['status' => false, 'message' => 'Public registration is available for students and staff only. Security and administrator accounts must be created by Campus Administration.'];
        }
        if (strlen($password) < 6) {
            return ['status' => false, 'message' => 'Password must be at least 6 characters long.'];
        }
        if ($password !== $confirmPassword) {
            return ['status' => false, 'message' => 'Password and Confirm Password do not match.'];
        }
        $checkStmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM users
             WHERE campus_id = ? OR username = ? OR email = ?"
        );
        $checkStmt->execute([$userId, $userId, $email]);
        if ((int)$checkStmt->fetchColumn() > 0) {
            return ['status' => false, 'message' => 'This ID, username or email is already registered.'];
        }
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO users (campus_id, username, full_name, email, password_hash, role, status)
                 VALUES (?, ?, ?, ?, ?, ?, 'Active')"
            );
            $stmt->execute([$userId, $userId, $fullName, $email, $passwordHash, $role]);
            return ['status' => true, 'message' => 'Account created successfully. You can now log in.'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Could not create the account. Please check your information and try again.'];
        }
    }
}
?>
