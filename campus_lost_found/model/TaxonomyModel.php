<?php
require_once(__DIR__ . "/../db/Database.php");

class TaxonomyModel
{
	private $pdo;
	// table and column names come only from this list, never from the user
	private $types = [
		"category" => ["table" => "categories", "id" => "category_id", "name" => "category_name", "off" => "Disabled"],
		"location" => ["table" => "locations", "id" => "location_id", "name" => "location_name", "off" => "Decommissioned"]
	];

	function __construct() {
		$this->pdo = (new Database())->getConnection();
	}

	private function run($sql, $params = []) {
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute($params);
		return $stmt;
	}

	function isType($type) {
		return isset($this->types[$type]);
	}

	function getAll($type) {
		$t = $this->types[$type];
		return $this->run("SELECT {$t['id']} AS id, {$t['name']} AS name, status FROM {$t['table']} ORDER BY name")->fetchAll();
	}

	function find($type, $id) {
		$t = $this->types[$type];
		return $this->run("SELECT {$t['id']} AS id, {$t['name']} AS name, status FROM {$t['table']} WHERE {$t['id']} = ?", [$id])->fetch();
	}

	function nameTaken($type, $name, $exceptId = 0) {
		$t = $this->types[$type];
		return (bool) $this->run("SELECT {$t['id']} FROM {$t['table']} WHERE {$t['name']} = ? AND {$t['id']} <> ?", [$name, $exceptId])->fetch();
	}

	function add($type, $name) {
		$t = $this->types[$type];
		$this->run("INSERT INTO {$t['table']} ({$t['name']}) VALUES (?)", [$name]);
	}

	function rename($type, $id, $name) {
		$t = $this->types[$type];
		$this->run("UPDATE {$t['table']} SET {$t['name']} = ? WHERE {$t['id']} = ?", [$name, $id]);
	}

	// Active <-> Disabled / Decommissioned. Returns the new status.
	function toggle($type, $id) {
		$t = $this->types[$type];
		$row = $this->find($type, $id);
		$status = $row['status'] === 'Active' ? $t['off'] : 'Active';
		$this->run("UPDATE {$t['table']} SET status = ? WHERE {$t['id']} = ?", [$status, $id]);
		return $status;
	}

	function delete($type, $id) {
		$t = $this->types[$type];
		$this->run("DELETE FROM {$t['table']} WHERE {$t['id']} = ?", [$id]);
	}
}
