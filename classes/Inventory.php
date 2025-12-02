<?php
require_once __DIR__ . '/../config/Database.php';

class Inventory
{
	private $conn;
	private $table = 'inventory';

	public function __construct()
	{
		$this->conn = Database::getConnection();
	}

	public function getAll()
	{
		$sql = "SELECT * FROM {$this->table}";
		$res = $this->conn->query($sql);
		$rows = [];
		while ($r = $res->fetch_assoc()) {
			$rows[] = $r;
		}
		return $rows;
	}

	public function updateStock($inventory_id, $newStock)
	{
		$sql = "UPDATE {$this->table} SET stock = ? WHERE id = ?";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('ii', $newStock, $inventory_id);
		$res = $stmt->execute();
		$stmt->close();
		return $res;
	}
}

