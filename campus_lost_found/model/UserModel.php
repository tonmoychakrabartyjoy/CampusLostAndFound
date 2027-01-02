<?php
require_once(__DIR__ . "/../db/Database.php");

class UserModel
{
	private $pdo;

	function __construct() {
		$this->pdo = (new Database())->getConnection();
	}

	private function run($sql, $params = []) {
		$stmt = $this->pdo->prepare($sql); // prepared statement: stops SQL injection
		$stmt->execute($params);
		return $stmt;
	}

	function findByEmail($email) {
		return $this->run("SELECT * FROM users WHERE email = ?", [$email])->fetch();
	}

	function findById($id) {
		return $this->run("SELECT * FROM users WHERE id = ?", [$id])->fetch();
	}

	function getUserList($search = "") {
		$like = "%$search%";
		return $this->run("SELECT id, campus_id, full_name, email, role, status FROM users
			WHERE full_name LIKE ? OR email LIKE ? OR campus_id LIKE ? ORDER BY id DESC",
			[$like, $like, $like])->fetchAll();
	}

	// is the email / campus id used by a DIFFERENT user?
	function emailTaken($email, $exceptId = 0) {
		return (bool) $this->run("SELECT id FROM users WHERE email = ? AND id <> ?", [$email, $exceptId])->fetch();
	}

	function campusIdTaken($campusId, $exceptId = 0) {
		return (bool) $this->run("SELECT id FROM users WHERE campus_id = ? AND id <> ?", [$campusId, $exceptId])->fetch();
	}

	function createUser($d) {
		$this->run("INSERT INTO users (campus_id, full_name, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?, ?)",
			[$d['campus_id'], $d['full_name'], $d['email'], password_hash($d['password'], PASSWORD_DEFAULT), $d['role'], $d['status']]);
	}

	function updateUser($id, $d) {
		$this->run("UPDATE users SET campus_id = ?, full_name = ?, email = ?, role = ?, status = ? WHERE id = ?",
			[$d['campus_id'], $d['full_name'], $d['email'], $d['role'], $d['status'], $id]);
		if ($d['password'] !== "") {
			$this->run("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash($d['password'], PASSWORD_DEFAULT), $id]);
		}
	}

	function setStatus($id, $status) {
		$this->run("UPDATE users SET status = ? WHERE id = ?", [$status, $id]);
	}

	function deleteUser($id) {
		$this->run("DELETE FROM users WHERE id = ?", [$id]);
	}
}
