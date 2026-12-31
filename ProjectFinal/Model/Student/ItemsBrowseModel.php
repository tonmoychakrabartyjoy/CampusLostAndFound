<?php

$dbPath = __DIR__ . '/../../Database/Database.php';
if (!file_exists($dbPath)) {$dbPath = __DIR__ . '/../Database.php';
}
require_once $dbPath;

class ItemsBrowseModel {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo =$db->getConnection();
    }

    public function getUserInfo(?int $userId = null, ?string $email = null, int $alertCount = 0): array {$user = false;

        if ($userId !== null &&$userId > 0) {
            $stmt =$this->pdo->prepare(
                "SELECT id, full_name, email, role
                 FROM users
                 WHERE id = :id
                 LIMIT 1"
            );
            $stmt->execute([':id' =>$userId]);
            $user =$stmt->fetch();
        } elseif ($email !== null &&$email !== '') {
            $stmt =$this->pdo->prepare(
                "SELECT id, full_name, email, role
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );
            $stmt->execute([':email' =>$email]);
            $user =$stmt->fetch();
        }

        if (!$user) {
            $stmt =$this->pdo->query(
                "SELECT id, full_name, email, role
                 FROM users
                 WHERE role = 'student'
                 ORDER BY id ASC
                 LIMIT 1"
            );
            $user =$stmt->fetch();
        }

        if (!$user) {
            return [
                'id'                => 0,
                'userName'          => 'Student',
                'userRole'          => 'Student',
                'notificationCount' => $alertCount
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
        $dbUnread = (int)$notifStmt->fetchColumn();

        $nameParts = explode(' ', trim((string)$user['full_name']));
        $firstName =$nameParts[0] !== '' ? $nameParts[0] : (string)$user['full_name'];

        return [
            'id'                => $uid,
            'userName'          => $firstName,
            'userRole'          => ucfirst((string)$user['role']),
            'notificationCount' => $dbUnread +$alertCount
        ];
    }

    public function getActiveCategories(): array {
        $stmt =$this->pdo->query(
            "SELECT category_id, category_name
             FROM categories
             WHERE status = 'Active'
             ORDER BY category_name ASC"
        );
        return $stmt->fetchAll();
    }

    public function getActiveLocations(): array {
        $stmt =$this->pdo->query(
            "SELECT location_id, location_name
             FROM locations
             WHERE status = 'Active'
             ORDER BY location_name ASC"
        );
        return $stmt->fetchAll();
    }

    public function getAllItems(): array {
        return $this->filterItems('', '', '', '', '');
    }

    public function filterItems(string $query, string$categoryId, string $locationId, string$type, string $date = ''): array {$sql = "SELECT i.item_id,
                       i.item_code,
                       i.reporter_id,
                       i.report_type,
                       i.title,
                       i.description,
                       i.photo_url,
                       i.event_date,
                       i.created_at,
                       i.status,
                       c.category_id,
                       c.category_name,
                       l.location_id,
                       l.location_name
                FROM items i
                LEFT JOIN categories c ON i.category_id = c.category_id
                LEFT JOIN locations l ON i.location_id = l.location_id
                WHERE i.visibility_status = 'Published'
                  AND i.status IN ('Active', 'In Custody', 'Pending Verification', 'Approved')";

        $params = [];

        $q = strtolower(trim($query));
        if ($q !== '') {$like = '%' . $q . '\%';$sql .= " AND (
                        LOWER(i.title) LIKE :q1
                        OR LOWER(COALESCE(i.description, '')) LIKE :q2
                        OR LOWER(i.item_code) LIKE :q3
                        OR LOWER(COALESCE(c.category_name, '')) LIKE :q4
                        OR LOWER(COALESCE(l.location_name, '')) LIKE :q5
                      )";
            $params[':q1'] =$like;
            $params[':q2'] =$like;
            $params[':q3'] =$like;
            $params[':q4'] =$like;
            $params[':q5'] =$like;
        }

        if ($categoryId !== '' && ctype_digit($categoryId)) {$sql .= " AND i.category_id = :category_id";
            $params[':category_id'] = (int)$categoryId;
        }

        if ($locationId !== '' && ctype_digit($locationId)) {$sql .= " AND i.location_id = :location_id";
            $params[':location_id'] = (int)$locationId;
        }

        $cleanType = strtolower(trim($type));
        if ($cleanType === 'found' || $cleanType === 'lost') {$sql .= " AND i.report_type = :report_type";
            $params[':report_type'] =$cleanType;
        }

        if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {$sql .= " AND COALESCE(i.event_date, DATE(i.created_at)) = :event_date";
            $params[':event_date'] =$date;
        }

        $sql .= " ORDER BY i.created_at DESC, i.item_id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows =$stmt->fetchAll();

        $formatted = [];
        foreach ($rows as $row) {$formatted[] = $this->formatItemRow($row);
        }

        return $formatted;
    }

    public function getMatchingFoundAlerts(string $lastSearchQuery, int$excludeUserId = 0): array {
        $q = strtolower(trim($lastSearchQuery));
        if ($q === '') {
            return [];
        }

        $rawWords = preg_split('/\s+/', $q);$keywords = [];
        foreach ($rawWords as$word) {
            if (strlen($word) >= 2) {
                $keywords[] =$word;
            }
        }

        if (empty($keywords)) {
            return [];
        }

        $conditions = [];$params = [];
        foreach ($keywords as $idx =>$word) {
            $like = '\%' .$word . '%';
            $conditions[] = "(LOWER(i.title) LIKE :kw_t_{$idx}
                              OR LOWER(COALESCE(i.description, '')) LIKE :kw_d_{$idx}
                              OR LOWER(COALESCE(c.category_name, '')) LIKE :kw_c_{$idx}
                              OR LOWER(COALESCE(l.location_name, '')) LIKE :kw_l_{$idx})";
            $params[":kw_t_{$idx}"] = $like;
            $params[":kw_d_{$idx}"] = $like;
            $params[":kw_c_{$idx}"] = $like;
            $params[":kw_l_{$idx}"] = $like;
        }

        $sql = "SELECT i.item_id,
                       i.item_code,
                       i.reporter_id,
                       i.report_type,
                       i.title,
                       i.description,
                       i.photo_url,
                       i.event_date,
                       i.created_at,
                       i.status,
                       c.category_id,
                       c.category_name,
                       l.location_id,
                       l.location_name
                FROM items i
                LEFT JOIN categories c ON i.category_id = c.category_id
                LEFT JOIN locations l ON i.location_id = l.location_id
                WHERE i.report_type = 'found'
                  AND i.visibility_status = 'Published'
                  AND i.status IN ('Active', 'In Custody', 'Pending Verification')
                  AND (i.reporter_id IS NULL OR i.reporter_id <> :exclude_uid)
                  AND (" . implode(' OR ', $conditions) . ")
                ORDER BY i.created_at DESC, i.item_id DESC";

        $params[':exclude_uid'] =$excludeUserId;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows =$stmt->fetchAll();

        $matches = [];
        foreach ($rows as $row) {$matches[] = $this->formatItemRow($row);
        }

        return $matches;
    }

    public function saveUserSearch(int $userId, string $keyword, string$categoryId, string $locationId, string$type): void {
        if ($userId <= 0) {
            return;
        }

        $cleanKeyword = trim($keyword);
        $catId = ($categoryId !== '' && ctype_digit($categoryId)) ? (int)$categoryId : null;
        $locId = ($locationId !== '' && ctype_digit($locationId)) ? (int)$locationId : null;
        $cleanType = strtolower(trim($type));
        $reportType = ($cleanType === 'found' || $cleanType === 'lost') ?$cleanType : 'all';

        if ($cleanKeyword === '' &&$catId === null && $locId === null &&$reportType === 'all') {
            return;
        }

        $deactivate =$this->pdo->prepare(
            "UPDATE saved_searches
             SET is_active = 0
             WHERE user_id = :uid AND is_active = 1"
        );
        $deactivate->execute([':uid' =>$userId]);

        $insert =$this->pdo->prepare(
            "INSERT INTO saved_searches (user_id, keyword, category_id, location_id, report_type, is_active)
             VALUES (:uid, :keyword, :category_id, :location_id, :report_type, 1)"
        );
        $insert->execute([
            ':uid'         => $userId,
            ':keyword'     => $cleanKeyword !== '' ? mb_substr($cleanKeyword, 0, 100) : null,
            ':category_id' => $catId,
            ':location_id' => $locId,
            ':report_type' => $reportType
        ]);
    }

    public function getLatestSavedSearch(int $userId): ?array {
        if ($userId <= 0) {
            return null;
        }

        $stmt =$this->pdo->prepare(
            "SELECT keyword, category_id, location_id, report_type
             FROM saved_searches
             WHERE user_id = :uid
               AND is_active = 1
             ORDER BY created_at DESC, search_id DESC
             LIMIT 1"
        );
        $stmt->execute([':uid' =>$userId]);
        $row =$stmt->fetch();

        if (!$row) {
            return null;
        }

        return [
            'q'        => (string)($row['keyword'] ?? ''),
            'category' => $row['category_id'] !== null ? (string)$row['category_id'] : '',
            'location' => $row['location_id'] !== null ? (string)$row['location_id'] : '',
            'type'     => ($row['report_type'] === 'found' || $row['report_type'] === 'lost') ?$row['report_type'] : ''
        ];
    }

    public function clearUserSavedAlert(int $userId): void {
        if ($userId <= 0) {
            return;
        }

        $stmt =$this->pdo->prepare(
            "UPDATE saved_searches
             SET keyword = NULL
             WHERE user_id = :uid AND is_active = 1"
        );
        $stmt->execute([':uid' =>$userId]);
    }

    public function clearAllUserSavedSearches(int $userId): void {
        if ($userId <= 0) {
            return;
        }

        $stmt =$this->pdo->prepare(
            "UPDATE saved_searches
             SET is_active = 0
             WHERE user_id = :uid AND is_active = 1"
        );
        $stmt->execute([':uid' =>$userId]);
    }

    public function cleanFilterParam(string $value): string {
        return stripslashes(trim($value));
    }

    private function formatItemRow(array $row): array {$isFound = (strtolower((string)$row['report_type']) === 'found');$rawDate = $row['event_date'] ?:$row['created_at'];
        $formattedDate =$rawDate ? date('d M Y', strtotime($rawDate)) : 'N/A';$dateIso = $rawDate ? date('Y-m-d', strtotime($rawDate)) : '';

        return [
            'id'          => (int)$row['item_id'],
            'code'        => (string)$row['item_code'],
            'reporterId'  => isset($row['reporter_id']) ? (int)$row['reporter_id'] : 0, 'status'      =>$isFound ? 'Found' : 'Lost',
            'badgeClass'  => $isFound ? 'badge-found' : 'badge-lost',
            'cardLabel'   => (string)$row['title'],
            'title'       => (string)$row['title'],
            'category'    => (string)($row['category_name'] ?? 'Uncategorized'),
            'categoryId'  => $row['category_id'] !== null ? (string)$row['category_id'] : '',
            'location'    => (string)($row['location_name'] ?? 'Campus'),
            'locationId'  => $row['location_id'] !== null ? (string)$row['location_id'] : '',
            'date'        => $formattedDate,
            'dateIso'     => $dateIso,
            'description' => (string)($row['description'] ?? 'No additional description provided.'),
            'photoUrl'    => (string)($row['photo_url'] ?? '')
        ];
    }
}

?>