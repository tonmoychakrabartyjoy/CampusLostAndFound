<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class DashboardModel {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getCurrentUser(?int $userId = null, ?string $email = null): array {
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
                'id'       => 0,
                'userName' => 'Student',
                'userRole' => 'Student'
            ];
        }

        $nameParts = explode(' ', trim($user['full_name']));
        $firstName = $nameParts[0] !== '' ? $nameParts[0] : $user['full_name'];

        return [
            'id'       => (int)$user['id'],
            'userName' => $firstName,
            'userRole' => ucfirst($user['role'])
        ];
    }

    public function saveSearchKeyword(int $userId, string $keyword): void {
        $clean = $this->validateSearchQuery($keyword);
        if ($userId <= 0 || $clean === '') {
            return;
        }

        $deactivateStmt = $this->pdo->prepare(
            "UPDATE saved_searches
             SET is_active = 0
             WHERE user_id = :uid AND is_active = 1"
        );
        $deactivateStmt->execute([':uid' => $userId]);

        $insertStmt = $this->pdo->prepare(
            "INSERT INTO saved_searches (user_id, keyword, report_type, is_active)
             VALUES (:uid, :keyword, 'found', 1)"
        );
        $insertStmt->execute([
            ':uid'     => $userId,
            ':keyword' => mb_substr($clean, 0, 100)
        ]);
    }

    public function getLatestSavedSearch(int $userId): string {
        if ($userId <= 0) {
            return '';
        }

        $stmt = $this->pdo->prepare(
            "SELECT keyword
             FROM saved_searches
             WHERE user_id = :uid
               AND is_active = 1
               AND keyword IS NOT NULL
               AND keyword <> ''
             ORDER BY created_at DESC, search_id DESC
             LIMIT 1"
        );
        $stmt->execute([':uid' => $userId]);
        $keyword = $stmt->fetchColumn();

        return $keyword !== false ? (string)$keyword : '';
    }

    public function getDashboardData(?int $userId = null, ?string $email = null, string $cookieSearchQuery = ''): array {
        $user = $this->getCurrentUser($userId, $email);
        $uid  = (int)$user['id'];

        // 1. Live activity counters for this user
        $stats = $this->getUserStats($uid);

        // 2. Unread notification count
        $unreadCount = $this->getUnreadNotificationCount($uid);

        // 3. Latest system / campus announcement
        $announcement = $this->getLatestAnnouncement();

        // 4. User-specific claim & match notifications
        $notifications = $this->getUserNotifications($uid);

        // 5. Saved search query (cookie first, fallback to saved_searches table)
        $lastSearchQuery = $this->validateSearchQuery($cookieSearchQuery);
        if ($lastSearchQuery === '') {
            $lastSearchQuery = $this->getLatestSavedSearch($uid);
        }

        $searchMatchAlert = $this->findFoundMatchForQuery($lastSearchQuery);

        // Add 1 to header badge if the search alert points to a found item not already listed
        if ($searchMatchAlert !== null) {
            $alreadyListed = false;
            foreach ($notifications as $n) {
                if ((int)$n['id'] === (int)$searchMatchAlert['id']) {
                    $alreadyListed = true;
                    break;
                }
            }
            if (!$alreadyListed) {
                $unreadCount++;
            }
        }

        return [
            'userId'            => $uid,
            'userName'          => $user['userName'],
            'userRole'          => $user['userRole'],
            'notificationCount' => $unreadCount,
            'stats'             => $stats,
            'announcement'      => $announcement,
            'notifications'     => $notifications,
            'lastSearchQuery'   => $lastSearchQuery,
            'searchMatchAlert'  => $searchMatchAlert
        ];
    }

    private function getUserStats(int $uid): array {
        if ($uid <= 0) {
            return [
                'activeLost'     => '00',
                'foundItems'     => '00',
                'pendingClaims'  => '00',
                'itemsRecovered' => '00'
            ];
        }

        $lostStmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM items
             WHERE reporter_id = :uid
               AND report_type = 'lost'
               AND status IN ('Active', 'Pending Verification')"
        );
        $lostStmt->execute([':uid' => $uid]);
        $activeLost = (int)$lostStmt->fetchColumn();

        $foundStmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM items
             WHERE reporter_id = :uid
               AND report_type = 'found'"
        );
        $foundStmt->execute([':uid' => $uid]);
        $foundItems = (int)$foundStmt->fetchColumn();

        $claimsStmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM claims
             WHERE claimant_id = :uid
               AND claim_status IN ('Pending', 'Need Proof')"
        );
        $claimsStmt->execute([':uid' => $uid]);
        $pendingClaims = (int)$claimsStmt->fetchColumn();

        $recoveredStmt = $this->pdo->prepare(
            "SELECT COUNT(DISTINCT i.item_id)
             FROM items i
             LEFT JOIN claims c
                 ON i.item_id = c.item_id
                AND c.claimant_id = :claim_uid
                AND c.claim_status = 'Approved'
             WHERE (i.reporter_id = :rep_uid AND i.status = 'Resolved')
                OR (c.claim_id IS NOT NULL)"
        );
        $recoveredStmt->execute([
            ':claim_uid' => $uid,
            ':rep_uid'   => $uid
        ]);
        $itemsRecovered = (int)$recoveredStmt->fetchColumn();

        return [
            'activeLost'     => str_pad((string)$activeLost, 2, '0', STR_PAD_LEFT),
            'foundItems'     => str_pad((string)$foundItems, 2, '0', STR_PAD_LEFT),
            'pendingClaims'  => str_pad((string)$pendingClaims, 2, '0', STR_PAD_LEFT),
            'itemsRecovered' => str_pad((string)$itemsRecovered, 2, '0', STR_PAD_LEFT)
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

    private function getLatestAnnouncement(): array {
        $stmt = $this->pdo->query(
            "SELECT n.title,
                    n.message,
                    n.created_at,
                    u.role AS sender_role
             FROM notifications n
             LEFT JOIN users u ON n.sender_id = u.id
             WHERE n.type IN ('system_announcement', 'departmental_notice')
             ORDER BY n.created_at DESC, n.notification_id DESC
             LIMIT 1"
        );
        $row = $stmt->fetch();

        if (!$row) {
            return [
                'title' => 'No Active Campus Announcements',
                'meta'  => 'Source: Campus Lost & Found Administration',
                'body'  => 'There are currently no new announcements posted by Campus Security or Administration.'
            ];
        }

        $sourceMap = [
            'security' => 'Security Office Administration',
            'admin'    => 'System Administration',
            'staff'    => 'Faculty & Departmental Office'
        ];
        $source = $sourceMap[$row['sender_role'] ?? ''] ?? 'Campus Lost & Found Administration';
        $dateText = !empty($row['created_at']) ? date('d F Y', strtotime($row['created_at'])) : date('d F Y');

        return [
            'title' => $row['title'],
            'meta'  => "Published: {$dateText} | Source: {$source}",
            'body'  => $row['message']
        ];
    }

    private function getUserNotifications(int $uid): array {
        if ($uid <= 0) {
            return [];
        }

        $stmt = $this->pdo->prepare(
            "SELECT n.notification_id,
                    n.related_item_id,
                    n.title,
                    n.message,
                    n.type,
                    n.created_at
             FROM notifications n
             WHERE n.user_id = :uid
               AND n.type IN ('match_alert', 'claim_update')
             ORDER BY n.created_at DESC, n.notification_id DESC
             LIMIT 5"
        );
        $stmt->execute([':uid' => $uid]);
        $rows = $stmt->fetchAll();

        $results = [];
        foreach ($rows as $row) {
            $loggedDate = !empty($row['created_at']) ? date('j M Y', strtotime($row['created_at'])) : 'Recent';
            $results[] = [
                'notification_id' => (int)$row['notification_id'],
                'id'              => $row['related_item_id'] !== null ? (int)$row['related_item_id'] : 0,
                'title'           => $row['title'],
                'date'            => 'Logged: ' . $loggedDate,
                'note'            => 'Note: "' . $row['message'] . '"',
                'type'            => $row['type']
            ];
        }

        return $results;
    }

    public function findFoundMatchForQuery(string $lastSearchQuery): ?array {
        $q = strtolower(trim($lastSearchQuery));
        if ($q === '') {
            return null;
        }

        $rawWords = preg_split('/\s+/', $q);
        $keywords = [];
        foreach ($rawWords as $word) {
            if (strlen($word) >= 2) {
                $keywords[] = $word;
            }
        }

        if (empty($keywords)) {
            return null;
        }

        $conditions = [];
        $params     = [];
        foreach ($keywords as $idx => $word) {
            $like = '%' . $word . '%';
            $conditions[] = "(LOWER(i.title) LIKE :kw_t_{$idx}
                              OR LOWER(COALESCE(i.description, '')) LIKE :kw_d_{$idx}
                              OR LOWER(COALESCE(c.category_name, '')) LIKE :kw_c_{$idx})";
            $params[":kw_t_{$idx}"] = $like;
            $params[":kw_d_{$idx}"] = $like;
            $params[":kw_c_{$idx}"] = $like;
        }

        $sql = "SELECT i.item_id,
                       i.title,
                       i.description,
                       i.event_date,
                       i.created_at,
                       c.category_name,
                       l.location_name
                FROM items i
                LEFT JOIN categories c ON i.category_id = c.category_id
                LEFT JOIN locations l ON i.location_id = l.location_id
                WHERE i.report_type = 'found'
                  AND i.visibility_status = 'Published'
                  AND i.status IN ('Active', 'In Custody', 'Pending Verification')
                  AND (" . implode(' OR ', $conditions) . ")
                ORDER BY i.created_at DESC, i.item_id DESC
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $rawDate = $row['event_date'] ?: $row['created_at'];
        $formattedDate = $rawDate ? date('d M Y', strtotime($rawDate)) : 'N/A';

        return [
            'id'          => (int)$row['item_id'],
            'title'       => $row['title'],
            'category'    => $row['category_name'] ?? 'Uncategorized',
            'location'    => $row['location_name'] ?? 'Campus',
            'date'        => $formattedDate,
            'description' => $row['description'] ?? ''
        ];
    }

    public function validateSearchQuery(string $rawQuery): string {
        return stripslashes(trim($rawQuery));
    }
}

?>