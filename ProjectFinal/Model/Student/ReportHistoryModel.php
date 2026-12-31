<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class ReportHistoryModel {
    private PDO $pdo;

    private array $slotLabels = [
        'morning'   => 'Morning (09:00 AM - 12:00 PM)',
        'afternoon' => 'Afternoon (01:00 PM - 03:30 PM)',
        'evening'   => 'Late Afternoon (03:30 PM - 05:00 PM)'
    ];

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
            return [
                'id'                => 0,
                'userName'          => 'Student',
                'userRole'          => 'Student',
                'notificationCount' => 0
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

    public function getReportsHistory(int $userId): array {
        if ($userId <= 0) {
            return [];
        }

        $stmt = $this->pdo->prepare(
            "SELECT i.item_id,
                    i.item_code,
                    i.report_type,
                    i.title,
                    i.event_date,
                    i.created_at,
                    i.status,
                    c.category_name,
                    l.location_name
             FROM items i
             LEFT JOIN categories c ON i.category_id = c.category_id
             LEFT JOIN locations l ON i.location_id = l.location_id
             WHERE i.reporter_id = :uid
             ORDER BY i.created_at DESC, i.item_id DESC"
        );
        $stmt->execute([':uid' => $userId]);
        $rows = $stmt->fetchAll();

        $reports = [];
        foreach ($rows as $row) {
            $rawDate = $row['event_date'] ?: $row['created_at'];
            $formattedDate = $rawDate ? date('d M Y', strtotime($rawDate)) : 'N/A';

            $reports[] = [
                'id'       => (int)$row['item_id'],
                'reportId' => (string)$row['item_code'],
                'type'     => ucfirst((string)$row['report_type']),
                'itemName' => (string)$row['title'],
                'category' => (string)($row['category_name'] ?? 'Uncategorized'),
                'location' => (string)($row['location_name'] ?? 'Campus'),
                'date'     => $formattedDate,
                'status'   => (string)$row['status']
            ];
        }

        return $reports;
    }

    public function getClaimsHistory(int $userId): array {
        if ($userId <= 0) {
            return [];
        }

        $stmt = $this->pdo->prepare(
            "SELECT c.claim_id,
                    c.claim_code,
                    c.item_id,
                    c.claimed_asset_label,
                    c.collection_time,
                    c.claim_status,
                    c.officer_note,
                    c.submitted_at,
                    i.item_code,
                    i.title AS item_title
             FROM claims c
             LEFT JOIN items i ON c.item_id = i.item_id
             WHERE c.claimant_id = :uid
             ORDER BY c.submitted_at DESC, c.claim_id DESC"
        );
        $stmt->execute([':uid' => $userId]);
        $rows = $stmt->fetchAll();

        $claims = [];
        foreach ($rows as $row) {
            $rawStatus = (string)$row['claim_status'];
            $displayStatus = ($rawStatus === 'Pending') ? 'Pending Verification' : $rawStatus;
            $slotKey = (string)($row['collection_time'] ?? '');
            $visitSlot = $this->slotLabels[$slotKey] ?? 'Not Scheduled';
            $submittedDate = !empty($row['submitted_at']) ? date('d M Y', strtotime($row['submitted_at'])) : 'N/A';

            $itemTitle = !empty($row['item_title'])
                ? (string)$row['item_title']
                : (string)($row['claimed_asset_label'] ?? 'Removed Item');

            $claims[] = [
                'id'            => (int)$row['claim_id'],
                'claimId'       => (string)$row['claim_code'],
                'itemId'        => (string)($row['item_code'] ?? 'N/A'),
                'itemName'      => $itemTitle,
                'visitSlot'     => $visitSlot,
                'submittedDate' => $submittedDate,
                'rawStatus'     => $rawStatus,
                'status'        => $displayStatus,
                'officerNote'   => (string)($row['officer_note'] ?? '')
            ];
        }

        return $claims;
    }

    public function markReportResolved(int $itemId, int $userId): array {
        if ($itemId <= 0 || $userId <= 0) {
            return ['status' => false, 'message' => 'Invalid report selection.'];
        }

        try {
            $find = $this->pdo->prepare(
                "SELECT item_code, status
                 FROM items
                 WHERE item_id = :item_id AND reporter_id = :uid
                 LIMIT 1"
            );
            $find->execute([':item_id' => $itemId, ':uid' => $userId]);
            $item = $find->fetch();

            if (!$item) {
                return ['status' => false, 'message' => 'Report not found or you do not have permission to update it.'];
            }

            if ($item['status'] === 'Resolved') {
                return ['status' => true, 'message' => "Report {$item['item_code']} is already marked as Resolved."];
            }

            $update = $this->pdo->prepare(
                "UPDATE items
                 SET status = 'Resolved', recovered_at = NOW()
                 WHERE item_id = :item_id AND reporter_id = :uid"
            );
            $update->execute([':item_id' => $itemId, ':uid' => $userId]);

            return [
                'status'  => true,
                'message' => "Report {$item['item_code']} marked as Resolved."
            ];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Database error while updating report: ' . $e->getMessage()];
        }
    }

    public function removeReport(int $itemId, int $userId): array {
        if ($itemId <= 0 || $userId <= 0) {
            return ['status' => false, 'message' => 'Invalid report selection.'];
        }

        try {
            $find = $this->pdo->prepare(
                "SELECT item_code, photo_url
                 FROM items
                 WHERE item_id = :item_id AND reporter_id = :uid
                 LIMIT 1"
            );
            $find->execute([':item_id' => $itemId, ':uid' => $userId]);
            $item = $find->fetch();

            if (!$item) {
                return ['status' => false, 'message' => 'Report not found or you do not have permission to remove it.'];
            }

            $delete = $this->pdo->prepare(
                "DELETE FROM items
                 WHERE item_id = :item_id AND reporter_id = :uid"
            );
            $delete->execute([':item_id' => $itemId, ':uid' => $userId]);

            if (!empty($item['photo_url'])) {
                $filePath = __DIR__ . '/../../' . ltrim((string)$item['photo_url'], '/');
                if (file_exists($filePath) && is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            return [
                'status'  => true,
                'message' => "Report {$item['item_code']} removed from your history."
            ];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Database error while removing report: ' . $e->getMessage()];
        }
    }

    public function withdrawClaim(int $claimId, int $userId): array {
        if ($claimId <= 0 || $userId <= 0) {
            return ['status' => false, 'message' => 'Invalid claim selection.'];
        }

        try {
            $find = $this->pdo->prepare(
                "SELECT claim_code, item_id, claim_status, proof_file_url
                 FROM claims
                 WHERE claim_id = :claim_id AND claimant_id = :uid
                 LIMIT 1"
            );
            $find->execute([':claim_id' => $claimId, ':uid' => $userId]);
            $claim = $find->fetch();

            if (!$claim) {
                return ['status' => false, 'message' => 'Claim not found or you do not have permission to withdraw it.'];
            }

            if (!in_array($claim['claim_status'], ['Pending', 'Need Proof'], true)) {
                return ['status' => false, 'message' => "Claim {$claim['claim_code']} can no longer be withdrawn."];
            }

            $this->pdo->beginTransaction();

            $delete = $this->pdo->prepare(
                "DELETE FROM claims
                 WHERE claim_id = :claim_id AND claimant_id = :uid"
            );
            $delete->execute([':claim_id' => $claimId, ':uid' => $userId]);

            // If no other active claims remain for this item, revert item status from Pending Verification
            if (!empty($claim['item_id'])) {
                $remainingStmt = $this->pdo->prepare(
                    "SELECT COUNT(*)
                     FROM claims
                     WHERE item_id = :item_id
                       AND claim_status IN ('Pending', 'Need Proof')"
                );
                $remainingStmt->execute([':item_id' => (int)$claim['item_id']]);

                if ((int)$remainingStmt->fetchColumn() === 0) {
                    $revertStmt = $this->pdo->prepare(
                        "UPDATE items
                         SET status = CASE
                             WHEN initial_custody = 'Security Desk' THEN 'In Custody'
                             ELSE 'Active'
                         END
                         WHERE item_id = :item_id
                           AND status = 'Pending Verification'"
                    );
                    $revertStmt->execute([':item_id' => (int)$claim['item_id']]);
                }
            }

            $this->pdo->commit();

            if (!empty($claim['proof_file_url'])) {
                $filePath = __DIR__ . '/../../' . ltrim((string)$claim['proof_file_url'], '/');
                if (file_exists($filePath) && is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            return [
                'status'  => true,
                'message' => "Claim {$claim['claim_code']} has been withdrawn."
            ];
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return ['status' => false, 'message' => 'Database error while withdrawing claim: ' . $e->getMessage()];
        }
    }

    public function cleanParam(string $value): string {
        return stripslashes(trim($value));
    }
}

?>