<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class ProfileModel {
    private PDO $pdo;

    private array $departmentMap = [
        'CSE' => 'Computer Science & Engineering (CSE)',
        'CS'  => 'Computer Science & Engineering (CSE)',
        'EEE' => 'Electrical & Electronic Engineering (EEE)',
        'BBA' => 'Business Administration (BBA)'
    ];

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getProfileData(?int $userId = null, ?string $email = null): array {
        $user = false;

        if ($userId !== null && $userId > 0) {
            $stmt = $this->pdo->prepare(
                "SELECT id, campus_id, full_name, email, role, department, phone, notify_reports, status
                 FROM users
                 WHERE id = :id
                 LIMIT 1"
            );
            $stmt->execute([':id' => $userId]);
            $user = $stmt->fetch();
        } elseif ($email !== null && $email !== '') {
            $stmt = $this->pdo->prepare(
                "SELECT id, campus_id, full_name, email, role, department, phone, notify_reports, status
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
        }

        if (!$user) {
            $stmt = $this->pdo->query(
                "SELECT id, campus_id, full_name, email, role, department, phone, notify_reports, status
                 FROM users
                 WHERE role = 'student'
                 ORDER BY id ASC
                 LIMIT 1"
            );
            $user = $stmt->fetch();
        }

        if (!$user) {
            return [
                'id'                => 0,
                'headerName'        => 'Student',
                'headerRole'        => 'Student',
                'notificationCount' => 0,
                'initials'          => 'ST',
                'fullName'          => 'Unknown User',
                'studentId'         => 'N/A',
                'department'        => 'Computer Science & Engineering (CSE)',
                'email'             => 'N/A',
                'phone'             => '',
                'status'            => 'Active (Good Standing)',
                'emailAlerts'       => true
            ];
        }

        $uid = (int)$user['id'];
        $unreadCount = $this->getUnreadNotificationCount($uid);

        $fullName  = trim((string)$user['full_name']);
        $nameParts = preg_split('/\s+/', $fullName);
        $firstName = !empty($nameParts[0]) ? $nameParts[0] : $fullName;

        $initials = strtoupper(substr($nameParts[0] ?? 'S', 0, 1));
        if (isset($nameParts[1]) && $nameParts[1] !== '') {
            $initials .= strtoupper(substr($nameParts[1], 0, 1));
        }

        $rawDept = trim((string)($user['department'] ?? ''));
        $department = $this->departmentMap[strtoupper($rawDept)] ?? ($rawDept !== '' ? $rawDept : 'Computer Science & Engineering (CSE)');

        $statusLabel = ($user['status'] === 'Active') ? 'Active (Good Standing)' : 'Deactivated';

        return [
            'id'                => $uid,
            'headerName'        => $firstName,
            'headerRole'        => ucfirst((string)$user['role']),
            'notificationCount' => $unreadCount,
            'initials'          => $initials,
            'fullName'          => $fullName,
            'studentId'         => (string)($user['campus_id'] ?? 'N/A'),
            'department'        => $department,
            'email'             => (string)$user['email'],
            'phone'             => (string)($user['phone'] ?? ''),
            'status'            => $statusLabel,
            'emailAlerts'       => ((int)$user['notify_reports'] === 1)
        ];
    }

    private function getUnreadNotificationCount(int $uid): int {
        if ($uid <= 0) {
            return 0;
        }

        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM notifications n
             LEFT JOIN notification_reads nr
                 ON n.notification_id = nr.notification_id AND nr.user_id = :read_uid
             WHERE (n.user_id = :target_uid OR n.user_id IS NULL)
               AND nr.notification_id IS NULL"
        );
        $stmt->execute([
            ':read_uid'   => $uid,
            ':target_uid' => $uid
        ]);

        return (int)$stmt->fetchColumn();
    }

    public function cleanInput(string $data): string {
        return stripslashes(trim($data));
    }

    public function updateProfile(int $userId, array $postData): array {
        if ($userId <= 0) {
            return ['status' => false, 'message' => 'Invalid user account. Please log in again.'];
        }

        $fullName    = isset($postData['full_name']) ? $this->cleanInput((string)$postData['full_name']) : '';
        $dept        = isset($postData['department']) ? $this->cleanInput((string)$postData['department']) : '';
        $phone       = isset($postData['phone_number']) ? $this->cleanInput((string)$postData['phone_number']) : '';
        $emailAlerts = isset($postData['email_alerts']) ? 1 : 0;

        $cleanPhone = str_replace([' ', '-'], '', $phone);

        if (strlen($fullName) < 3) {
            return ['status' => false, 'message' => 'Full name must be at least 3 characters long.'];
        }

        if ($dept === '') {
            return ['status' => false, 'message' => 'Please select a department.'];
        }

        if (!preg_match('/^(?:\+8801|01)[3-9]\d{8}$/', $cleanPhone)) {
            return ['status' => false, 'message' => 'Enter a valid Bangladesh phone number (e.g., +880 17XXXXXXXX or 017XXXXXXXX).'];
        }

        try {
            $stmt = $this->pdo->prepare(
                "UPDATE users
                 SET full_name = :full_name,
                     department = :department,
                     phone = :phone,
                     notify_reports = :notify_reports
                 WHERE id = :id"
            );
            $stmt->execute([
                ':full_name'      => $fullName,
                ':department'     => $dept,
                ':phone'          => $phone,
                ':notify_reports' => $emailAlerts,
                ':id'             => $userId
            ]);

            return ['status' => true, 'message' => 'Profile details updated successfully!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Database error while updating profile: ' . $e->getMessage()];
        }
    }

    public function updatePassword(int $userId, array $postData): array {
        if ($userId <= 0) {
            return ['status' => false, 'message' => 'Invalid user account. Please log in again.'];
        }

        $current = isset($postData['current_password']) ? (string)$postData['current_password'] : '';
        $newPass = isset($postData['new_password']) ? (string)$postData['new_password'] : '';
        $confirm = isset($postData['confirm_password']) ? (string)$postData['confirm_password'] : '';

        if ($current === '') {
            return ['status' => false, 'message' => 'Please enter your current password.'];
        }

        if (strlen($newPass) < 6) {
            return ['status' => false, 'message' => 'New password must be at least 6 characters long.'];
        }

        if ($newPass === $current) {
            return ['status' => false, 'message' => 'New password must be different from your current password.'];
        }

        if ($newPass !== $confirm) {
            return ['status' => false, 'message' => 'New password and confirmation password do not match.'];
        }

        try {
            $stmt = $this->pdo->prepare("SELECT password_hash FROM users WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $userId]);
            $row = $stmt->fetch();

            if (!$row) {
                return ['status' => false, 'message' => 'User account not found.'];
            }

            if (!password_verify($current, (string)$row['password_hash'])) {
                return ['status' => false, 'message' => 'Current password is incorrect.'];
            }

            $newHash = password_hash($newPass, PASSWORD_DEFAULT);

            $updateStmt = $this->pdo->prepare(
                "UPDATE users
                 SET password_hash = :password_hash
                 WHERE id = :id"
            );
            $updateStmt->execute([
                ':password_hash' => $newHash,
                ':id'            => $userId
            ]);

            return ['status' => true, 'message' => 'Portal password updated successfully!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Database error while updating password: ' . $e->getMessage()];
        }
    }
}

?>