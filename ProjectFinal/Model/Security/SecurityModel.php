<?php
require_once __DIR__ . '/../../Database/Database.php';

class SecurityModel {
    private PDO $pdo;
    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }
    public function getReports(): array {
        $stmt = $this->pdo->query(
            "SELECT i.item_id,
                    i.item_code AS report_id,
                    i.title AS item_name,
                    i.report_type,
                    u.full_name AS submitted_by,
                    l.location_name AS location,
                    i.event_date AS report_date,
                    i.created_at,
                    i.status,
                    i.description,
                    i.photo_url,
                    i.security_review_note AS review_note
             FROM items i
             LEFT JOIN users u ON i.reporter_id = u.id
             LEFT JOIN locations l ON i.location_id = l.location_id
             WHERE i.visibility_status = 'Published'
               AND i.status IN ('Active', 'Pending Verification')
             ORDER BY i.created_at DESC"
        );
        $reports = $stmt->fetchAll();

        for ($i = 0; $i < count($reports); $i++) {
            if (empty($reports[$i]['report_date'])) {
                $reports[$i]['report_date'] = $reports[$i]['created_at'];
            }
        }
        return $reports;
    }
    public function getClaims(): array {
        $stmt = $this->pdo->query(
            "SELECT c.claim_code AS claim_id,
                    c.item_id,
                    i.item_code AS related_item,
                    u.full_name AS claimant,
                    c.submitted_at AS submitted,
                    c.claim_status AS status,
                    c.ownership_proof_desc,
                    c.proof_file_url,
                    c.officer_note
             FROM claims c
             LEFT JOIN items i ON c.item_id = i.item_id
             LEFT JOIN users u ON c.claimant_id = u.id
             WHERE c.claim_status IN ('Pending', 'Need Proof')
             ORDER BY c.submitted_at ASC"
        );
        return $stmt->fetchAll();
    }
    public function getInventory(): array {
        $stmt = $this->pdo->query(
            "SELECT i.item_id,
                    i.item_code,
                    i.title AS item_name,
                    l.location_name AS found_location,
                    cl.locker_id,
                    cl.storage_status,
                    cl.updated_at AS last_updated
             FROM items i
             INNER JOIN custody_logs cl ON i.item_id = cl.item_id
             LEFT JOIN locations l ON i.location_id = l.location_id
             WHERE i.report_type = 'found'
               AND cl.storage_status = 'Stored'
             ORDER BY cl.updated_at DESC"
        );
        $inventory = $stmt->fetchAll();
        for ($i = 0; $i < count($inventory); $i++) {
            $inventory[$i]['item_id'] = $inventory[$i]['item_code'];
            $inventory[$i]['storage_status'] = 'In Storage';
        }
        return $inventory;
    }
    public function getActivityLog(): array {
        $stmt = $this->pdo->query(
            "SELECT a.log_id,
                    i.item_code AS item_id,
                    a.action_category AS activity,
                    a.details,
                    a.created_at AS date,
                    u.full_name AS recorded_by
             FROM system_audit_logs a
             LEFT JOIN items i ON a.target_item_id = i.item_id
             INNER JOIN users u ON a.actor_user_id = u.id
             WHERE u.role = 'security'
             ORDER BY a.created_at DESC
             LIMIT 100"
        );
        $activityLog = $stmt->fetchAll();
        for ($i = 0; $i < count($activityLog); $i++) {
            $activityLog[$i]['record_id'] = 'LOG-' . $activityLog[$i]['log_id'];
            $activityLog[$i]['item_id'] = $activityLog[$i]['item_id'] ?: '-';
            $activityLog[$i]['date'] = date('Y-m-d', strtotime($activityLog[$i]['date']));
        }
        return $activityLog;
    }
    public function getProfile(int $officerId): array {
        $stmt = $this->pdo->prepare(
            "SELECT id, full_name, campus_id, email, department, phone,
                    profile_photo, notify_reports, notify_claims, notify_retention
             FROM users
             WHERE id = ? AND role = 'security'
             LIMIT 1"
        );
        $stmt->execute([$officerId]);
        $profile = $stmt->fetch();
        if (!$profile) {
            return [
                'full_name' => '',
                'officer_id' => '',
                'email' => '',
                'department' => '',
                'phone' => '',
                'picture_name' => '',
                'notify_reports' => 1,
                'notify_claims' => 1,
                'notify_retention' => 1
            ];
        }
        return [
            'full_name' => (string)$profile['full_name'],
            'officer_id' => (string)($profile['campus_id'] ?? ''),
            'email' => (string)$profile['email'],
            'department' => (string)($profile['department'] ?? ''),
            'phone' => (string)($profile['phone'] ?? ''),
            'picture_name' => (string)($profile['profile_photo'] ?? ''),
            'notify_reports' => (int)$profile['notify_reports'],
            'notify_claims' => (int)$profile['notify_claims'],
            'notify_retention' => (int)$profile['notify_retention']
        ];
    }
    private function getItemId(string $itemCode): int {
        $stmt = $this->pdo->prepare(
            "SELECT item_id FROM items WHERE item_code = ? LIMIT 1"
        );
        $stmt->execute([$itemCode]);
        return (int)$stmt->fetchColumn();
    }
    private function addActivity(int $officerId, ?int $itemId, string $activity, string $details): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO system_audit_logs (actor_user_id, target_item_id, action_category, details)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$officerId, $itemId > 0 ? $itemId : null, $activity, $details]);
    }
    public function saveReportReview(string $reportId, string $note, int $officerId): bool {
        $itemId = $this->getItemId($reportId);
        if ($itemId <= 0) {
            return false;
        }
        $stmt = $this->pdo->prepare(
            "UPDATE items SET security_review_note = ? WHERE item_id = ?"
        );
        $stmt->execute([$note, $itemId]);
        $this->addActivity($officerId, $itemId, 'Report review saved', $note);
        return true;
    }
    public function updateReportStatus(string $reportId, string $status, int $officerId): bool {
        if (!in_array($status, ['Approved', 'Rejected'], true)) {
            return false;
        }
        $itemId = $this->getItemId($reportId);
        if ($itemId <= 0) {
            return false;
        }
        $stmt = $this->pdo->prepare(
            "UPDATE items SET status = ? WHERE item_id = ?"
        );
        $stmt->execute([$status, $itemId]);
        $this->addActivity($officerId, $itemId, 'Report status updated', 'Report ' . $reportId . ' marked as ' . $status . '.');
        return true;
    }
    public function updateClaimStatus(string $claimId, string $status, string $note, int $officerId): bool {
        if (!in_array($status, ['Approved', 'Rejected', 'Need Proof'], true)) {
            return false;
        }
        if (ctype_digit($claimId)) {
            $findStmt = $this->pdo->prepare(
                "SELECT claim_id, item_id, claim_code FROM claims WHERE claim_id = ? LIMIT 1"
            );
        } else {
            $findStmt = $this->pdo->prepare(
                "SELECT claim_id, item_id, claim_code FROM claims WHERE claim_code = ? LIMIT 1"
            );
        }
        $findStmt->execute([$claimId]);
        $claim = $findStmt->fetch();

        if (!$claim) {
            return false;
        }
        $resolvedAt = null;
        if ($status === 'Approved' || $status === 'Rejected') {
            $resolvedAt = date('Y-m-d H:i:s');
        }
        $stmt = $this->pdo->prepare(
            "UPDATE claims
             SET claim_status = ?, officer_note = ?, verified_by = ?, resolved_at = ?
             WHERE claim_id = ?"
        );
        $stmt->execute([$status, $note, $officerId, $resolvedAt, (int)$claim['claim_id']]);
        $itemId = (int)$claim['item_id'];
        if ($itemId > 0) {
            if ($status === 'Approved') {
                $itemStmt = $this->pdo->prepare(
                    "UPDATE items SET status = 'Approved' WHERE item_id = ?"
                );
                $itemStmt->execute([$itemId]);
            } else if ($status === 'Rejected') {
                $pendingStmt = $this->pdo->prepare(
                    "SELECT COUNT(*) FROM claims
                     WHERE item_id = ? AND claim_status IN ('Pending', 'Need Proof')"
                );
                $pendingStmt->execute([$itemId]);
                $pendingClaims = (int)$pendingStmt->fetchColumn();

                if ($pendingClaims === 0) {
                    $custodyStmt = $this->pdo->prepare(
                        "SELECT COUNT(*) FROM custody_logs WHERE item_id = ? AND storage_status = 'Stored'"
                    );
                    $custodyStmt->execute([$itemId]);
                    $newItemStatus = (int)$custodyStmt->fetchColumn() > 0 ? 'In Custody' : 'Active';

                    $itemStmt = $this->pdo->prepare(
                        "UPDATE items SET status = ? WHERE item_id = ? AND status = 'Pending Verification'"
                    );
                    $itemStmt->execute([$newItemStatus, $itemId]);
                }
            }
            $this->addActivity($officerId, $itemId, 'Ownership claim updated', 'Claim ' . $claim['claim_code'] . ' marked as ' . $status . '. ' . $note);
        }
        return true;
    }

    public function findInventoryItem(string $itemCode): ?array {
        $stmt = $this->pdo->prepare(
            "SELECT i.item_id, i.item_code, i.title, i.status,
                    cl.storage_status, cl.locker_id
             FROM items i
             LEFT JOIN custody_logs cl ON i.item_id = cl.item_id
             WHERE i.item_code = ? AND i.report_type = 'found'
             LIMIT 1"
        );
        $stmt->execute([$itemCode]);
        $item = $stmt->fetch();
        return $item ?: null;
    }
    public function assignLocker(string $itemCode, string $lockerId, string $note, int $officerId): bool {
        $item = $this->findInventoryItem($itemCode);
        if (!$item || in_array($item['storage_status'], ['Handed Over', 'Disposed'], true)) {
            return false;
        }
        $checkStmt = $this->pdo->prepare(
            "SELECT custody_id FROM custody_logs WHERE item_id = ? LIMIT 1"
        );
        $checkStmt->execute([(int)$item['item_id']]);
        $custodyId = $checkStmt->fetchColumn();
        if ($custodyId) {
            $stmt = $this->pdo->prepare(
                "UPDATE custody_logs
                 SET officer_id = ?, locker_id = ?, storage_note = ?, storage_status = 'Stored'
                 WHERE item_id = ?"
            );
            $stmt->execute([$officerId, $lockerId, $note, (int)$item['item_id']]);
        } else {
            $stmt = $this->pdo->prepare(
                "INSERT INTO custody_logs (item_id, officer_id, locker_id, storage_note, storage_status)
                 VALUES (?, ?, ?, ?, 'Stored')"
            );
            $stmt->execute([(int)$item['item_id'], $officerId, $lockerId, $note]);
        }
        $itemStmt = $this->pdo->prepare(
            "UPDATE items SET status = 'In Custody' WHERE item_id = ?"
        );
        $itemStmt->execute([(int)$item['item_id']]);

        $this->addActivity($officerId, (int)$item['item_id'], 'Locker assigned / relocated', 'Locker: ' . $lockerId . '. ' . $note);
        return true;
    }
    public function recordHandover(string $itemCode, string $recipient, string $recipientId, string $handoverDate, string $signaturePath, string $verificationReference, string $note, int $officerId): bool {
        $item = $this->findInventoryItem($itemCode);
        if (!$item || $item['storage_status'] !== 'Stored') {
            return false;
        }
        $stmt = $this->pdo->prepare(
            "UPDATE custody_logs
             SET officer_id = ?, locker_id = NULL, recipient_name = ?,
                 recipient_campus_id = ?, handover_date = ?,
                 recipient_signature_url = ?, verification_reference = ?,
                 handover_note = ?, storage_status = 'Handed Over'
             WHERE item_id = ?"
        );
        $stmt->execute([$officerId, $recipient, $recipientId, $handoverDate, $signaturePath, $verificationReference, $note, (int)$item['item_id']]);
        $itemStmt = $this->pdo->prepare(
            "UPDATE items SET status = 'Resolved', recovered_at = NOW() WHERE item_id = ?"
        );
        $itemStmt->execute([(int)$item['item_id']]);

        $this->addActivity($officerId, (int)$item['item_id'], 'Item handed over', 'Recipient: ' . $recipient . ' (' . $recipientId . '), date: ' . $handoverDate . ', verification reference: ' . $verificationReference . '. ' . $note);
        return true;
    }

    public function disposeItem(string $itemCode, string $reason, string $details, int $officerId): bool {
        $item = $this->findInventoryItem($itemCode);
        if (!$item || in_array($item['storage_status'], ['Handed Over', 'Disposed'], true)) {
            return false;
        }
        $checkStmt = $this->pdo->prepare(
            "SELECT custody_id FROM custody_logs WHERE item_id = ? LIMIT 1"
        );
        $checkStmt->execute([(int)$item['item_id']]);
        $custodyId = $checkStmt->fetchColumn();
        if ($custodyId) {
            $stmt = $this->pdo->prepare(
                "UPDATE custody_logs
                 SET officer_id = ?, locker_id = NULL, disposal_reason = ?,
                     disposal_details = ?, storage_status = 'Disposed'
                 WHERE item_id = ?"
            );
            $stmt->execute([$officerId, $reason, $details, (int)$item['item_id']]);
        } else {
            $stmt = $this->pdo->prepare(
                "INSERT INTO custody_logs (item_id, officer_id, disposal_reason, disposal_details, storage_status)
                 VALUES (?, ?, ?, ?, 'Disposed')"
            );
            $stmt->execute([(int)$item['item_id'], $officerId, $reason, $details]);
        }

        $itemStmt = $this->pdo->prepare(
            "UPDATE items SET status = 'Disposed' WHERE item_id = ?"
        );
        $itemStmt->execute([(int)$item['item_id']]);

        $this->addActivity($officerId, (int)$item['item_id'], 'Item disposed', $reason . '. ' . $details);
        return true;
    }

    public function voidDispatchSlip(string $slipId, string $reason, int $officerId): bool {
        if (ctype_digit($slipId)) {
            $findStmt = $this->pdo->prepare(
                "SELECT slip_id, dispatch_slip_code, custody_id
                 FROM dispatch_slips WHERE slip_id = ? LIMIT 1"
            );
        } else {
            $findStmt = $this->pdo->prepare(
                "SELECT slip_id, dispatch_slip_code, custody_id
                 FROM dispatch_slips WHERE dispatch_slip_code = ? LIMIT 1"
            );
        }
        $findStmt->execute([$slipId]);
        $slip = $findStmt->fetch();

        if (!$slip) {
            return false;
        }
        $stmt = $this->pdo->prepare(
            "UPDATE dispatch_slips
             SET slip_status = 'Voided', void_reason = ?, voided_by = ?
             WHERE slip_id = ? AND slip_status = 'Valid'"
        );
        $stmt->execute([$reason, $officerId, (int)$slip['slip_id']]);

        if ($stmt->rowCount() === 0) {
            return false;
        }
        $itemStmt = $this->pdo->prepare(
            "SELECT item_id FROM custody_logs WHERE custody_id = ? LIMIT 1"
        );
        $itemStmt->execute([(int)$slip['custody_id']]);
        $itemId = (int)$itemStmt->fetchColumn();

        $this->addActivity($officerId, $itemId, 'Dispatch slip voided', 'Slip: ' . $slip['dispatch_slip_code'] . '. Reason: ' . $reason);
        return true;
    }

    public function updateProfile(int $officerId, string $fullName, string $campusId, string $email, string $department, string $phone, string $picturePath): bool {
        if ($picturePath !== '') {
            $stmt = $this->pdo->prepare(
                "UPDATE users
                 SET full_name = ?, campus_id = ?, email = ?, department = ?, phone = ?, profile_photo = ?
                 WHERE id = ? AND role = 'security'"
            );
            return $stmt->execute([$fullName, $campusId, $email, $department, $phone, $picturePath, $officerId]);
        }
        $stmt = $this->pdo->prepare(
            "UPDATE users
             SET full_name = ?, campus_id = ?, email = ?, department = ?, phone = ?
             WHERE id = ? AND role = 'security'"
        );
        return $stmt->execute([$fullName, $campusId, $email, $department, $phone, $officerId]);
    }
    public function changePassword(int $officerId, string $currentPassword, string $newPassword): array {
        $stmt = $this->pdo->prepare(
            "SELECT password_hash FROM users WHERE id = ? AND role = 'security' LIMIT 1"
        );
        $stmt->execute([$officerId]);
        $passwordHash = $stmt->fetchColumn();

        if (!$passwordHash || !password_verify($currentPassword, (string)$passwordHash)) {
            return ['status' => false, 'message' => 'Current password is incorrect.'];
        }
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateStmt = $this->pdo->prepare(
            "UPDATE users SET password_hash = ? WHERE id = ? AND role = 'security'"
        );
        $updateStmt->execute([$newHash, $officerId]);

        return ['status' => true, 'message' => 'Password updated successfully.'];
    }

    public function updateNotifications(int $officerId, int $notifyReports, int $notifyClaims, int $notifyRetention): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE users
             SET notify_reports = ?, notify_claims = ?, notify_retention = ?
             WHERE id = ? AND role = 'security'"
        );
        return $stmt->execute([$notifyReports, $notifyClaims, $notifyRetention, $officerId]);
    }
}
?>
