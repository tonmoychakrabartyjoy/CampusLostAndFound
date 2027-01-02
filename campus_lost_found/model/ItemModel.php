<?php
require_once(__DIR__ . "/../db/Database.php");

class ItemModel
{
	// published items that are still open, with optional filters
	function getLiveItems($search, $category, $location, $type) {
		$sql = "SELECT i.item_code, i.title, i.description, i.report_type, i.status, i.event_date,
				c.category_name, l.location_name
			FROM items i
			LEFT JOIN categories c ON c.category_id = i.category_id
			LEFT JOIN locations l ON l.location_id = i.location_id
			WHERE i.visibility_status = 'Published' AND i.status NOT IN ('Resolved', 'Disposed', 'Rejected')";
		$params = [];
		if ($search !== "") {
			$sql .= " AND (i.title LIKE ? OR i.description LIKE ?)";
			array_push($params, "%$search%", "%$search%");
		}
		if ($category > 0) { $sql .= " AND i.category_id = ?"; $params[] = $category; }
		if ($location > 0) { $sql .= " AND i.location_id = ?"; $params[] = $location; }
		if ($type === "lost" || $type === "found") { $sql .= " AND i.report_type = ?"; $params[] = $type; }

		$stmt = (new Database())->getConnection()->prepare($sql . " ORDER BY i.created_at DESC");
		$stmt->execute($params);
		return $stmt->fetchAll();
	}
}
