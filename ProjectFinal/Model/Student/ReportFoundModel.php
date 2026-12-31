<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class ReportFoundModel {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getUserInfo(?int $userId = null, ?string $email = null): array {
        $user = false;

        if ($userId !== null && $userId > 0) {
            $stmt = $this->pdo->prepare(
                "SELECT id, full_name, email, role
                 FROM users
                 WHERE id = :id
                 LIMIT 1"
            );
            $stmt->execute([':id' => $userId]);
            $user = $stmt->fetch();
        } elseif ($email !== null && $email !== '') {
            $stmt = $this->pdo->prepare(
                "SELECT id, full_name, email, role
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
        }

        if (!$user) {
            $stmt = $this->pdo->query(
                "SELECT id, full_name, email, role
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
                'userName'          => 'Student',
                'userRole'          => 'Student',
                'notificationCount' => 0
            ];
        }

        $uid = (int)$user['id'];
        $unreadCount = $this->getUnreadNotificationCount($uid);

        $nameParts = preg_split('/\s+/', trim((string)$user['full_name']));
        $firstName = !empty($nameParts[0]) ? $nameParts[0] : (string)$user['full_name'];

        return [
            'id'                => $uid,
            'userName'          => $firstName,
            'userRole'          => ucfirst((string)$user['role']),
            'notificationCount' => $unreadCount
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

    public function getActiveCategories(): array {
        $stmt = $this->pdo->query(
            "SELECT category_id, category_name
             FROM categories
             WHERE status = 'Active'
             ORDER BY category_name ASC"
        );
        return $stmt->fetchAll();
    }

    public function getActiveLocations(): array {
        $stmt = $this->pdo->query(
            "SELECT location_id, location_name
             FROM locations
             WHERE status = 'Active'
             ORDER BY location_name ASC"
        );
        return $stmt->fetchAll();
    }

    public function cleanInput(string $data): string {
        return stripslashes(trim($data));
    }

    private function generateItemCode(): string {
        $year = date('Y');
        $stmt = $this->pdo->query("SELECT COALESCE(MAX(item_id), 0) FROM items");
        $nextNumber = 101 + (int)$stmt->fetchColumn();
        $code = '#ITM-' . $year . '-' . $nextNumber;

        $check = $this->pdo->prepare("SELECT COUNT(*) FROM items WHERE item_code = :code");
        while (true) {
            $check->execute([':code' => $code]);
            if ((int)$check->fetchColumn() === 0) {
                break;
            }
            $nextNumber++;
            $code = '#ITM-' . $year . '-' . $nextNumber;
        }

        return $code;
    }

    public function submitFoundReport(int $reporterId, array $postData, array $fileData): array {
        $itemName   = isset($postData['item_name']) ? $this->cleanInput((string)$postData['item_name']) : '';
        $categoryId = isset($postData['catagory']) ? $this->cleanInput((string)$postData['catagory']) : '';
        $desc       = isset($postData['description']) ? $this->cleanInput((string)$postData['description']) : '';
        $locationId = isset($postData['found_location']) ? $this->cleanInput((string)$postData['found_location']) : '';
        $custody    = isset($postData['custody_status']) ? $this->cleanInput((string)$postData['custody_status']) : '';
        $date       = isset($postData['date']) ? $this->cleanInput((string)$postData['date']) : '';
        $time       = isset($postData['Time']) ? $this->cleanInput((string)$postData['Time']) : '';

        if ($reporterId <= 0) {
            return ['status' => false, 'message' => 'Invalid user account. Please log in again.'];
        }

        if (strlen($itemName) < 3 || strlen($itemName) > 150) {
            return ['status' => false, 'message' => 'Item name must be between 3 and 150 characters long.'];
        }

        if ($categoryId === '' || !ctype_digit($categoryId)) {
            return ['status' => false, 'message' => 'Please select a valid item category.'];
        }

        $catCheck = $this->pdo->prepare(
            "SELECT COUNT(*) FROM categories WHERE category_id = :id AND status = 'Active'"
        );
        $catCheck->execute([':id' => (int)$categoryId]);
        if ((int)$catCheck->fetchColumn() === 0) {
            return ['status' => false, 'message' => 'Selected category is invalid or disabled.'];
        }

        if (strlen($desc) < 3 || strlen($desc) > 200) {
            return ['status' => false, 'message' => 'Description must be between 3 and 200 characters.'];
        }

        if ($locationId === '' || !ctype_digit($locationId)) {
            return ['status' => false, 'message' => 'Please select where you found the item.'];
        }

        $locCheck = $this->pdo->prepare(
            "SELECT COUNT(*) FROM locations WHERE location_id = :id AND status = 'Active'"
        );
        $locCheck->execute([':id' => (int)$locationId]);
        if ((int)$locCheck->fetchColumn() === 0) {
            return ['status' => false, 'message' => 'Selected campus location is invalid or decommissioned.'];
        }

        $allowedCustody = ['Security Desk', 'Department Office', 'With Finder'];
        if (!in_array($custody, $allowedCustody, true)) {
            return ['status' => false, 'message' => 'Please select a valid current custody location.'];
        }

        if ($date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return ['status' => false, 'message' => 'Please enter a valid found date.'];
        }

        if ($date > date('Y-m-d')) {
            return ['status' => false, 'message' => 'Found date cannot be in the future.'];
        }

        if ($time === '' || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time)) {
            return ['status' => false, 'message' => 'Please enter a valid approximate found time.'];
        }

        $dbPhotoPath  = null;
        $fullSavePath = null;

        if (isset($fileData['item_image']) && $fileData['item_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $fileData['item_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                return ['status' => false, 'message' => 'Image upload failed. Please try selecting the file again.'];
            }

            $allowedExt = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) {
                return ['status' => false, 'message' => 'Only JPG or PNG image formats are supported.'];
            }

            if ($file['size'] > 5 * 1024 * 1024) {
                return ['status' => false, 'message' => 'Image file size must not exceed 5 MB.'];
            }

            $uploadDir = __DIR__ . '/../../uploads/items/';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
                return ['status' => false, 'message' => 'Server error: could not create uploads/items directory.'];
            }

            $newFileName  = 'found_' . $reporterId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $fullSavePath = $uploadDir . $newFileName;
            $dbPhotoPath  = 'uploads/items/' . $newFileName;

            if (!move_uploaded_file($file['tmp_name'], $fullSavePath)) {
                return ['status' => false, 'message' => 'Failed to save uploaded item image on the server.'];
            }
        }

        $itemCode   = $this->generateItemCode();
        $itemStatus = ($custody === 'Security Desk') ? 'In Custody' : 'Active';

        try {
            $insertStmt = $this->pdo->prepare(
                "INSERT INTO items (
                    item_code,
                    reporter_id,
                    category_id,
                    location_id,
                    report_type,
                    title,
                    description,
                    photo_url,
                    initial_custody,
                    event_date,
                    event_time,
                    status,
                    visibility_status
                ) VALUES (
                    :item_code,
                    :reporter_id,
                    :category_id,
                    :location_id,
                    'found',
                    :title,
                    :description,
                    :photo_url,
                    :initial_custody,
                    :event_date,
                    :event_time,
                    :status,
                    'Published'
                )"
            );

            $insertStmt->execute([
                ':item_code'       => $itemCode,
                ':reporter_id'     => $reporterId,
                ':category_id'     => (int)$categoryId,
                ':location_id'     => (int)$locationId,
                ':title'           => $itemName,
                ':description'     => $desc,
                ':photo_url'       => $dbPhotoPath,
                ':initial_custody' => $custody,
                ':event_date'      => $date,
                ':event_time'      => $time,
                ':status'          => $itemStatus
            ]);

            return [
                'status'   => true,
                'itemCode' => $itemCode,
                'message'  => "Found property report logged successfully! Reference ID: {$itemCode}."
            ];
        } catch (PDOException $e) {
            if ($fullSavePath !== null && file_exists($fullSavePath)) {
                unlink($fullSavePath);
            }
            return [
                'status'  => false,
                'message' => 'Database error while saving found report: ' . $e->getMessage()
            ];
        }
    }

    public function getFoundReportById(int $itemId, int $reporterId): ?array {
        if ($itemId <= 0 || $reporterId <= 0) {
            return null;
        }

        $stmt = $this->pdo->prepare(
            "SELECT item_id,
                    item_code,
                    category_id,
                    location_id,
                    title,
                    description,
                    photo_url,
                    initial_custody,
                    event_date,
                    event_time,
                    status
             FROM items
             WHERE item_id = :item_id
               AND reporter_id = :reporter_id
               AND report_type = 'found'
             LIMIT 1"
        );
        $stmt->execute([
            ':item_id'     => $itemId,
            ':reporter_id' => $reporterId
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateFoundReport(int $itemId, int $reporterId, array $postData, array $fileData): array {
        $existing = $this->getFoundReportById($itemId, $reporterId);
        if (!$existing) {
            return ['status' => false, 'message' => 'Found report not found or you do not have permission to edit it.'];
        }

        if (in_array($existing['status'], ['Resolved', 'Disposed', 'Approved'], true)) {
            return ['status' => false, 'message' => 'This report is already finalized and can no longer be edited.'];
        }

        $itemName   = isset($postData['item_name']) ? $this->cleanInput((string)$postData['item_name']) : '';
        $categoryId = isset($postData['catagory']) ? $this->cleanInput((string)$postData['catagory']) : '';
        $desc       = isset($postData['description']) ? $this->cleanInput((string)$postData['description']) : '';
        $locationId = isset($postData['found_location']) ? $this->cleanInput((string)$postData['found_location']) : '';
        $custody    = isset($postData['custody_status']) ? $this->cleanInput((string)$postData['custody_status']) : '';
        $date       = isset($postData['date']) ? $this->cleanInput((string)$postData['date']) : '';
        $time       = isset($postData['Time']) ? $this->cleanInput((string)$postData['Time']) : '';

        if (strlen($itemName) < 3 || strlen($itemName) > 150) {
            return ['status' => false, 'message' => 'Item name must be between 3 and 150 characters long.'];
        }

        if ($categoryId === '' || !ctype_digit($categoryId)) {
            return ['status' => false, 'message' => 'Please select a valid item category.'];
        }

        $catCheck = $this->pdo->prepare("SELECT COUNT(*) FROM categories WHERE category_id = :id AND status = 'Active'");
        $catCheck->execute([':id' => (int)$categoryId]);
        if ((int)$catCheck->fetchColumn() === 0) {
            return ['status' => false, 'message' => 'Selected category is invalid or disabled.'];
        }

        if (strlen($desc) < 3 || strlen($desc) > 200) {
            return ['status' => false, 'message' => 'Description must be between 3 and 200 characters.'];
        }

        if ($locationId === '' || !ctype_digit($locationId)) {
            return ['status' => false, 'message' => 'Please select where you found the item.'];
        }

        $locCheck = $this->pdo->prepare("SELECT COUNT(*) FROM locations WHERE location_id = :id AND status = 'Active'");
        $locCheck->execute([':id' => (int)$locationId]);
        if ((int)$locCheck->fetchColumn() === 0) {
            return ['status' => false, 'message' => 'Selected campus location is invalid or decommissioned.'];
        }

        $allowedCustody = ['Security Desk', 'Department Office', 'With Finder'];
        if (!in_array($custody, $allowedCustody, true)) {
            return ['status' => false, 'message' => 'Please select a valid current custody location.'];
        }

        if ($date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return ['status' => false, 'message' => 'Please enter a valid found date.'];
        }

        if ($date > date('Y-m-d')) {
            return ['status' => false, 'message' => 'Found date cannot be in the future.'];
        }

        if ($time === '' || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time)) {
            return ['status' => false, 'message' => 'Please enter a valid approximate found time.'];
        }

        $dbPhotoPath  = $existing['photo_url'];
        $newSavePath  = null;
        $oldPhotoPath = $existing['photo_url'];

        if (isset($fileData['item_image']) && $fileData['item_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $fileData['item_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                return ['status' => false, 'message' => 'Image upload failed. Please try selecting the file again.'];
            }

            $allowedExt = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) {
                return ['status' => false, 'message' => 'Only JPG or PNG image formats are supported.'];
            }

            if ($file['size'] > 5 * 1024 * 1024) {
                return ['status' => false, 'message' => 'Image file size must not exceed 5 MB.'];
            }

            $uploadDir = __DIR__ . '/../../uploads/items/';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
                return ['status' => false, 'message' => 'Server error: could not create uploads/items directory.'];
            }

            $newFileName = 'found_' . $reporterId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $newSavePath = $uploadDir . $newFileName;
            $dbPhotoPath = 'uploads/items/' . $newFileName;

            if (!move_uploaded_file($file['tmp_name'], $newSavePath)) {
                return ['status' => false, 'message' => 'Failed to save replacement image on the server.'];
            }
        }

        $updatedStatus = $existing['status'];
        if ($existing['status'] === 'Active' && $custody === 'Security Desk') {
            $updatedStatus = 'In Custody';
        }

        try {
            $stmt = $this->pdo->prepare(
                "UPDATE items
                 SET title = :title,
                     category_id = :category_id,
                     description = :description,
                     location_id = :location_id,
                     initial_custody = :initial_custody,
                     event_date = :event_date,
                     event_time = :event_time,
                     photo_url = :photo_url,
                     status = :status
                 WHERE item_id = :item_id
                   AND reporter_id = :reporter_id
                   AND report_type = 'found'"
            );

            $stmt->execute([
                ':title'           => $itemName,
                ':category_id'     => (int)$categoryId,
                ':description'     => $desc,
                ':location_id'     => (int)$locationId,
                ':initial_custody' => $custody,
                ':event_date'      => $date,
                ':event_time'      => $time,
                ':photo_url'       => $dbPhotoPath,
                ':status'          => $updatedStatus,
                ':item_id'         => $itemId,
                ':reporter_id'     => $reporterId
            ]);

            if ($newSavePath !== null && !empty($oldPhotoPath)) {
                $oldFullPath = __DIR__ . '/../../' . ltrim((string)$oldPhotoPath, '/');
                if (file_exists($oldFullPath) && is_file($oldFullPath)) {
                    @unlink($oldFullPath);
                }
            }

            return [
                'status'  => true,
                'message' => "Found report {$existing['item_code']} updated successfully!"
            ];
        } catch (PDOException $e) {
            if ($newSavePath !== null && file_exists($newSavePath)) {
                @unlink($newSavePath);
            }
            return [
                'status'  => false,
                'message' => 'Database error while updating found report: ' . $e->getMessage()
            ];
        }
    }
}

?>