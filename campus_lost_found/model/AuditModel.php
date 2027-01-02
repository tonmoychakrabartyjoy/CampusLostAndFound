<?php
require_once(__DIR__ . "/../db/Database.php");

class AuditModel
{
	private $pdo;

	function __construct() {
		$this->pdo = (new Database())->getConnection();
	}

	private function run($sql, $params = []) {
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute($params);
		return $stmt;
	}

	function log($actorId, $category, $details) {
		$this->run("INSERT INTO system_audit_logs (actor_user_id, action_category, details) VALUES (?, ?, ?)",
			[$actorId, $category, $details]);
	}

	function recentLogs() {
		return $this->run("SELECT l.created_at, l.action_category, l.details, u.full_name
			FROM system_audit_logs l LEFT JOIN users u ON u.id = l.actor_user_id
			ORDER BY l.log_id DESC LIMIT 15")->fetchAll();
	}

	// numbers for the dashboard; the resolution rate is for reports created between $from and $to
	function metrics($from, $to) {
		$row = $this->run("SELECT COUNT(*) AS total, SUM(status = 'Resolved') AS done FROM items
			WHERE DATE(created_at) BETWEEN ? AND ?", [$from, $to])->fetch();
		return [
			"users" => $this->run("SELECT COUNT(*) FROM users WHERE status = 'Active'")->fetchColumn(),
			"lost" => $this->run("SELECT COUNT(*) FROM items WHERE report_type = 'lost' AND status = 'Active'")->fetchColumn(),
			"custody" => $this->run("SELECT COUNT(*) FROM custody_logs WHERE storage_status = 'Stored'")->fetchColumn(),
			"rate" => $row['total'] > 0 ? round($row['done'] * 100 / $row['total'], 2) : 0
		];
	}

	function saveSnapshot($userId, $month, $from, $to, $m, $note) {
		$this->run("INSERT INTO audit_snapshots (generated_by, audit_month, date_from, date_to,
			total_users, open_lost_reports, items_in_custody, resolution_rate, admin_note) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
			[$userId, $month, $from, $to, $m['users'], $m['lost'], $m['custody'], $m['rate'], $note]);
	}

	function snapshots() {
		return $this->run("SELECT * FROM audit_snapshots ORDER BY snapshot_id DESC LIMIT 10")->fetchAll();
	}
}
