<?php
require_once __DIR__ . '/../config/Database.php';

class Kit
{
	private $conn;
	private $table = 'kit';

	public function __construct()
	{
		$this->conn = Database::getConnection();
	}

	public function create($data)
	{
		$sql = "INSERT INTO {$this->table} (name, description, stock) VALUES (?, ?, ?)";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('ssi', $data['name'], $data['description'], $data['stock']);
		$res = $stmt->execute();
		$stmt->close();
		return $res;
	}

	public function getById($id)
	{
		$sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('i', $id);
		$stmt->execute();
		$result = $stmt->get_result();
		$row = $result->fetch_assoc();
		$stmt->close();
		return $row ?: null;
	}

	public function checkStock($id)
	{
		$row = $this->getById($id);
		return $row ? (int)$row['stock'] : 0;
	}
}

