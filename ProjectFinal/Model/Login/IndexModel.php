<?php

require_once __DIR__ . '/../../Database/Database.php';
class IndexModel {
    private PDO $pdo;
    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getRecentItems(): array {
        $stmt = $this->pdo->query(
            "SELECT i.item_code,
                    i.title,
                    i.description,
                    i.report_type,
                    i.created_at,
                    c.category_name,
                    l.location_name
             FROM items i
             LEFT JOIN categories c ON i.category_id = c.category_id
             LEFT JOIN locations l ON i.location_id = l.location_id
            WHERE i.visibility_status = 'Published'
  AND i.status = 'Approved'
             ORDER BY i.created_at DESC
             LIMIT 6"
        );
        $items = $stmt->fetchAll();
        for ($i = 0; $i < count($items); $i++) {
            $category = strtolower((string)($items[$i]['category_name'] ?? ''));

            if (strpos($category, 'electronic') !== false) {
                $items[$i]['display_category'] = 'Electronics';
            } else if (strpos($category, 'bag') !== false || strpos($category, 'wallet') !== false) {
                $items[$i]['display_category'] = 'Bags';
            } else if (strpos($category, 'document') !== false || strpos($category, 'student id') !== false) {
                $items[$i]['display_category'] = 'ID Cards';
            } else if (strpos($category, 'book') !== false || strpos($category, 'stationery') !== false) {
                $items[$i]['display_category'] = 'Books';
            } else {
                $items[$i]['display_category'] = 'Other';
            }

            $items[$i]['created_date'] = date('d M Y', strtotime($items[$i]['created_at']));
        }
        return $items;
    }
}
?>
