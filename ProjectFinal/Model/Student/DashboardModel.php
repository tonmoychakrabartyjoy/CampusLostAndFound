<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {
    $dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class DashboardModel {
    private PDO $pdo;

    private array $stopWords = [
        'the', 'and', 'for', 'with', 'from', 'this', 'that', 'near', 'room',
        'lost', 'found', 'item', 'items', 'left', 'inside', 'campus', 'aiub',
        'building', 'floor', 'color', 'black', 'white', 'blue', 'red', 'green',
        'navy', 'grey', 'gray', 'silver', 'gold', 'dark', 'light', 'small',
        'large', 'new', 'old', 'very', 'some', 'have', 'has', 'was', 'were',
        'are', 'its', 'your', 'mine', 'please', 'help', 'desk', 'study', 'area'
    ];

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

        $nameParts = explode(' ', trim((string)$user['full_name']));
        $firstName = $nameParts[0] !== '' ? $nameParts[0] : (string)$user['full_name'];

        return [
            'id'       => (int)$user['id'],
            'userName' => $firstName,
            'userRole' => ucfirst((string)$user['role'])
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

        $stats           = $this->getUserStats($uid);
        $dbUnreadCount   = $this->getUnreadNotificationCount($uid);
        $announcement    = $this->getLatestAnnouncement();
        $lostItemMatches = $this->getRealTimeLostItemMatches($uid);
        $notifications   = $this->getUserNotifications($uid);

        // Collect matched found item IDs to avoid duplicate notification counting
        $listedFoundIds = [];
        foreach ($lostItemMatches as $m) {
            $listedFoundIds[] = (int)$m['foundItemId'];
        }
        foreach ($notifications as $n) {
            if (!empty($n['id'])) {
                $listedFoundIds[] = (int)$n['id'];
            }
        }

        $lastSearchQuery = $this->validateSearchQuery($cookieSearchQuery);
        if ($lastSearchQuery === '') {
            $lastSearchQuery = $this->getLatestSavedSearch($uid);
        }

        $searchMatchAlert = $this->findFoundMatchForQuery($lastSearchQuery, $uid);

        $totalBadgeCount = $dbUnreadCount + count($lostItemMatches);
        if ($searchMatchAlert !== null && !in_array((int)$searchMatchAlert['id'], $listedFoundIds, true)) {
            $totalBadgeCount++;
        }

        return [
            'userId'            => $uid,
            'userName'          => $user['userName'],
            'userRole'          => $user['userRole'],
            'dbUnreadCount'     => $dbUnreadCount,
            'notificationCount' => $totalBadgeCount,
            'stats'             => $stats,
            'announcement'      => $announcement,
            'lostItemMatches'   => $lostItemMatches,
            'notifications'     => $notifications,
            'lastSearchQuery'   => $lastSearchQuery,
            'searchMatchAlert'  => $searchMatchAlert
        ];
    }

    private function extractKeywords(string $text): array {
        $clean = strtolower(preg_replace('/[^a-z0-9\s]/i', ' ', $text));
        $parts = preg_split('/\s+/', trim($clean));
        $keywords = [];

        foreach ($parts as $word) {
            if ($word === '') {
                continue;
            }
            if ((strlen($word) >= 3 || $word === 'id') && !in_array($word, $this->stopWords, true)) {
                $keywords[$word] = true;
            }
        }

        return array_keys($keywords);
    }

    private function getRealTimeLostItemMatches(int $uid): array {
        if ($uid <= 0) {
            return [];
        }

        // 1. Fetch this user's active LOST reports
        $lostStmt = $this->pdo->prepare(
            "SELECT i.item_id,
                    i.item_code,
                    i.title,
                    i.description,
                    i.category_id,
                    i.location_id
             FROM items i
             WHERE i.reporter_id = :uid
               AND i.report_type = 'lost'
               AND i.status IN ('Active', 'Pending Verification')
             ORDER BY i.created_at DESC, i.item_id DESC"
        );
        $lostStmt->execute([':uid' => $uid]);
        $lostItems = $lostStmt->fetchAll();

        if (empty($lostItems)) {
            return [];
        }

        // 2. Fetch published FOUND items posted by OTHER users
        $foundStmt = $this->pdo->prepare(
            "SELECT i.item_id,
                    i.item_code,
                    i.title,
                    i.description,
                    i.category_id,
                    i.location_id,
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
               AND (i.reporter_id IS NULL OR i.reporter_id <> :uid)
             ORDER BY i.created_at DESC, i.item_id DESC"
        );
        $foundStmt->execute([':uid' => $uid]);
        $foundItems = $foundStmt->fetchAll();

        if (empty($foundItems)) {
            return [];
        }

        $matches = [];
        $seenFoundIds = [];

        foreach ($lostItems as $lost) {
            $lostTitleKeywords = $this->extractKeywords((string)$lost['title']);
            $lostAllText = strtolower((string)$lost['title'] . ' ' . (string)($lost['description'] ?? ''));

            foreach ($foundItems as $found) {
                $foundId = (int)$found['item_id'];
                if (isset($seenFoundIds[$foundId])) {
                    continue;
                }

                $foundTitleKeywords = $this->extractKeywords((string)$found['title']);
                $foundAllText = strtolower((string)$found['title'] . ' ' . (string)($found['description'] ?? ''));

                $isMatched = false;

                // Check if any keyword from the user's lost item title appears in the found item
                foreach ($lostTitleKeywords as $kw) {
                    if ($kw === 'id') {
                        if (preg_match('/\bid\b/', $foundAllText)) {
                            $isMatched = true;
                            break;
                        }
                    } elseif (strpos($foundAllText, $kw) !== false) {
                        $isMatched = true;
                        break;
                    }
                }

                // Reverse check: if any keyword from the found item title appears in the lost item
                if (!$isMatched) {
                    foreach ($foundTitleKeywords as $kw) {
                        if ($kw === 'id') {
                            if (preg_match('/\bid\b/', $lostAllText)) {
                                $isMatched = true;
                                break;
                            }
                        } elseif (strpos($lostAllText, $kw) !== false) {
                            $isMatched = true;
                            break;
                        }
                    }
                }

                if ($isMatched) {
                    $seenFoundIds[$foundId] = true;
                    $rawDate = $found['event_date'] ?: $found['created_at'];
                    $formattedDate = $rawDate ? date('j M Y', strtotime($rawDate)) : 'Recent';

                    $matches[] = [
                        'foundItemId'    => $foundId,
                        'foundItemCode'  => (string)$found['item_code'],
                        'foundTitle'     => (string)$found['title'],
                        'foundLocation'  => (string)($found['location_name'] ?? 'Campus'),
                        'foundCategory'  => (string)($found['category_name'] ?? 'Uncategorized'),
                        'foundDate'      => 'Logged: ' . $formattedDate,
                        'lostItemTitle'  => (string)$lost['title'],
                        'lostItemCode'   => (string)$lost['item_code']
                    ];
                }
            }
        }

        return $matches;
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

        // Only show claim_update alerts, or match_alert rows whose related found item still exists & is active
        $stmt = $this->pdo->prepare(
            "SELECT n.notification_id,
                    n.related_item_id,
                    n.title,
                    n.message,
                    n.type,
                    n.created_at
             FROM notifications n
             LEFT JOIN items i ON n.related_item_id = i.item_id
             WHERE n.user_id = :uid
               AND (
                   n.type = 'claim_update'
                   OR (
                       n.type = 'match_alert'
                       AND i.item_id IS NOT NULL
                       AND i.report_type = 'found'
                       AND i.visibility_status = 'Published'
                       AND i.status IN ('Active', 'In Custody', 'Pending Verification')
                   )
               )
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
                'title'           => (string)$row['title'],
                'date'            => 'Logged: ' . $loggedDate,
                'note'            => 'Note: "' . (string)$row['message'] . '"',
                'type'            => (string)$row['type']
            ];
        }

        return $results;
    }

    public function findFoundMatchForQuery(string $lastSearchQuery, int $excludeUserId = 0): ?array {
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
                  AND (i.reporter_id IS NULL OR i.reporter_id <> :exclude_uid)
                  AND (" . implode(' OR ', $conditions) . ")
                ORDER BY i.created_at DESC, i.item_id DESC
                LIMIT 1";

        $params[':exclude_uid'] = $excludeUserId;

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
            'title'       => (string)$row['title'],
            'category'    => (string)($row['category_name'] ?? 'Uncategorized'),
            'location'    => (string)($row['location_name'] ?? 'Campus'),
            'date'        => $formattedDate,
            'description' => (string)($row['description'] ?? '')
        ];
    }

    public function validateSearchQuery(string $rawQuery): string {
        return stripslashes(trim($rawQuery));
    }

    public function markAllNotificationsRead(int $uid): void {
        if ($uid <= 0) {
            return;
        }

        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO notification_reads (notification_id, user_id)
             SELECT n.notification_id, :insert_uid
             FROM notifications n
             WHERE n.user_id = :target_uid OR n.user_id IS NULL"
        );
        $stmt->execute([
            ':insert_uid' => $uid,
            ':target_uid' => $uid
        ]);
    }
}

?>