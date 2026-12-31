<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class ClaimItemModel {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getClaimantInfo(?int $userId = null, ?string $email = null): array {
        $user = null;

        if ($userId !== null && $userId > 0) {
            $stmt = $this->pdo->prepare(
                "SELECT id, campus_id, full_name, email, role, phone
                 FROM users
                 WHERE id = :id
                 LIMIT 1"
            );
            $stmt->execute([':id' => $userId]);
            $user = $stmt->fetch();
        } elseif ($email !== null && $email !== '') {
            $stmt = $this->pdo->prepare(
                "SELECT id, campus_id, full_name, email, role, phone
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
        }

        if (!$user) {
            $stmt = $this->pdo->query(
                "SELECT id, campus_id, full_name, email, role, phone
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
                'fullName'          => 'Unknown User',
                'studentId'         => 'N/A',
                'phone'             => ''
            ];
        }

        $uid = (int)$user['id'];
        $notifStmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM notifications n
             LEFT JOIN notification_reads nr
                 ON n.notification_id = nr.notification_id AND nr.user_id = :read_uid
             WHERE (n.user_id = :target_uid OR n.user_id IS NULL)
               AND nr.notification_id IS NULL"
        );
        $notifStmt->execute([
            ':read_uid'   => $uid,
            ':target_uid' => $uid
        ]);
        $unreadCount = (int)$notifStmt->fetchColumn();

        $nameParts = explode(' ', trim((string)$user['full_name']));
        $firstName = $nameParts[0] !== '' ? $nameParts[0] : (string)$user['full_name'];

        return [
            'id'                => $uid,
            'headerName'        => $firstName,
            'headerRole'        => ucfirst((string)$user['role']),
            'notificationCount' => $unreadCount,
            'fullName'          => (string)$user['full_name'],
            'studentId'         => (string)($user['campus_id'] ?? 'N/A'),
            'phone'             => (string)($user['phone'] ?? '')
        ];
    }

    public function getItemById(int $itemId): ?array {
        if ($itemId <= 0) {
            return null;
        }

        $baseSelect = "SELECT i.item_id,
                              i.item_code,
                              i.reporter_id,
                              i.title,
                              i.initial_custody,
                              i.event_date,
                              i.created_at,
                              i.status,
                              i.photo_url,
                              c.category_name,
                              l.location_name,
                              cl.locker_id
                       FROM items i
                       LEFT JOIN categories c ON i.category_id = c.category_id
                       LEFT JOIN locations l ON i.location_id = l.location_id
                       LEFT JOIN custody_logs cl ON i.item_id = cl.item_id";

        $stmt = $this->pdo->prepare(
            $baseSelect . " WHERE i.item_id = :item_id
                              AND i.report_type = 'found'
                              AND i.visibility_status = 'Published'
                            LIMIT 1"
        );
        $stmt->execute([':item_id' => $itemId]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $rawDate = $row['event_date'] ?: $row['created_at'];
        $formattedDate = $rawDate ? date('d M Y', strtotime($rawDate)) : 'N/A';

        $custodyText = $row['initial_custody'] ?: 'Central Security Desk (Ground Floor)';
        if (!empty($row['locker_id'])) {
            $custodyText .= ' (Locker: ' . $row['locker_id'] . ')';
        }

        return [
            'id'         => (int)$row['item_id'],
            'code'       => (string)$row['item_code'],
            'reporterId' => isset($row['reporter_id']) ? (int)$row['reporter_id'] : 0,
            'title'      => (string)$row['title'],
            'category'   => (string)($row['category_name'] ?? 'Uncategorized'),
            'location'   => (string)($row['location_name'] ?? 'Campus'),
            'date'       => $formattedDate,
            'custody'    => $custodyText,
            'status'     => (string)$row['status'],
            'photo_url'  => (string)($row['photo_url'] ?? '')
        ];
    }

    public function cleanInput(string $data): string {
        return stripslashes(trim($data));
    }

    private function generateClaimCode(): string {
        $stmt = $this->pdo->query("SELECT COALESCE(MAX(claim_id), 0) FROM claims");
        $nextNumber = 1001 + (int)$stmt->fetchColumn();
        $code = 'CLM-' . $nextNumber;

        $check = $this->pdo->prepare("SELECT COUNT(*) FROM claims WHERE claim_code = :code");
        while (true) {
            $check->execute([':code' => $code]);
            if ((int)$check->fetchColumn() === 0) {
                break;
            }
            $nextNumber++;
            $code = 'CLM-' . $nextNumber;
        }

        return $code;
    }

    public function submitClaim(int $itemId, int $claimantId, string $itemTitle, array $postData, array $fileData): array {
        $phone  = isset($postData['contact_phone']) ? $this->cleanInput((string)$postData['contact_phone']) : '';
        $desc   = isset($postData['ownership_proof_desc']) ? $this->cleanInput((string)$postData['ownership_proof_desc']) : '';
        $slot   = isset($postData['collection_time']) ? $this->cleanInput((string)$postData['collection_time']) : '';
        $agreed = isset($postData['verify_declaration']);

        $cleanPhone = str_replace([' ', '-'], '', $phone);

        if ($itemId <= 0 || $claimantId <= 0) {
            return ['status' => false, 'message' => 'Invalid item or claimant account. Please reload the page and try again.'];
        }

        // Prevent claiming an item that this user reported as found
        $ownerStmt = $this->pdo->prepare(
            "SELECT reporter_id
             FROM items
             WHERE item_id = :item_id
             LIMIT 1"
        );
        $ownerStmt->execute([':item_id' => $itemId]);
        $reporterId = (int)$ownerStmt->fetchColumn();

        if ($reporterId > 0 && $reporterId === $claimantId) {
            return [
                'status'  => false,
                'message' => 'You cannot submit an ownership claim for an item that you reported as found.'
            ];
        }

        if ($cleanPhone === '' || !preg_match('/^(?:\+8801|01)[3-9]\d{8}$/', $cleanPhone)) {
            return ['status' => false, 'message' => 'Enter a valid Bangladesh phone number (e.g., +880 17XXXXXXXX or 017XXXXXXXX).'];
        }

        if (strlen($desc) < 10) {
            return ['status' => false, 'message' => 'Please provide at least 10 characters of specific identifying details.'];
        }

        $allowedSlots = ['morning', 'afternoon', 'evening'];
        if (!in_array($slot, $allowedSlots, true)) {
            return ['status' => false, 'message' => 'Please select a preferred verification visit time slot.'];
        }

        if (!$agreed) {
            return ['status' => false, 'message' => 'You must tick the ownership declaration checkbox before submitting.'];
        }

        $dupStmt = $this->pdo->prepare(
            "SELECT claim_code
             FROM claims
             WHERE item_id = :item_id
               AND claimant_id = :claimant_id
               AND claim_status IN ('Pending', 'Need Proof')
             LIMIT 1"
        );
        $dupStmt->execute([
            ':item_id'     => $itemId,
            ':claimant_id' => $claimantId
        ]);
        $existingClaim = $dupStmt->fetch();
        if ($existingClaim) {
            return [
                'status'  => false,
                'message' => 'You already have an active claim (' . $existingClaim['claim_code'] . ') pending for this item.'
            ];
        }

        if (!isset($fileData['proof_file']) || $fileData['proof_file']['error'] === UPLOAD_ERR_NO_FILE) {
            return ['status' => false, 'message' => 'Please upload a proof document or reference photo (JPG, PNG, or PDF).'];
        }

        $file = $fileData['proof_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['status' => false, 'message' => 'File upload failed. Please try selecting your proof file again.'];
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return ['status' => false, 'message' => 'Invalid file format. Only JPG, PNG, and PDF files are accepted.'];
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            return ['status' => false, 'message' => 'Proof file size must not exceed 5 MB.'];
        }

        $uploadDir = __DIR__ . '/../../uploads/claims/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
            return ['status' => false, 'message' => 'Server error: could not create uploads/claims directory.'];
        }

        $newFileName  = 'claim_' . $itemId . '_' . $claimantId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $fullSavePath = $uploadDir . $newFileName;
        $dbFilePath   = 'uploads/claims/' . $newFileName;

        if (!move_uploaded_file($file['tmp_name'], $fullSavePath)) {
            return ['status' => false, 'message' => 'Failed to save uploaded proof file on the server.'];
        }

        $claimCode = $this->generateClaimCode();

        try {
            $this->pdo->beginTransaction();

            $insertStmt = $this->pdo->prepare(
                "INSERT INTO claims (
                    claim_code,
                    item_id,
                    claimant_id,
                    claim_type,
                    claimed_asset_label,
                    contact_phone,
                    ownership_proof_desc,
                    proof_file_url,
                    collection_time,
                    declaration_agreed,
                    claim_status
                ) VALUES (
                    :claim_code,
                    :item_id,
                    :claimant_id,
                    'standard',
                    :claimed_asset_label,
                    :contact_phone,
                    :ownership_proof_desc,
                    :proof_file_url,
                    :collection_time,
                    1,
                    'Pending'
                )"
            );

            $insertStmt->execute([
                ':claim_code'           => $claimCode,
                ':item_id'              => $itemId,
                ':claimant_id'          => $claimantId,
                ':claimed_asset_label'  => $itemTitle,
                ':contact_phone'        => $phone,
                ':ownership_proof_desc' => $desc,
                ':proof_file_url'       => $dbFilePath,
                ':collection_time'      => $slot
            ]);

            $updateItemStmt = $this->pdo->prepare(
                "UPDATE items
                 SET status = 'Pending Verification'
                 WHERE item_id = :item_id
                   AND status IN ('Active', 'In Custody')"
            );
            $updateItemStmt->execute([':item_id' => $itemId]);

            $this->pdo->commit();

            return [
                'status'    => true,
                'claimCode' => $claimCode,
                'message'   => "Claim submitted successfully! Reference ID: {$claimCode}. Bring your AIUB ID card during your selected slot."
            ];
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if (file_exists($fullSavePath)) {
                @unlink($fullSavePath);
            }
            return [
                'status'  => false,
                'message' => 'Database error while saving your claim: ' . $e->getMessage()
            ];
        }
    }
}

?>