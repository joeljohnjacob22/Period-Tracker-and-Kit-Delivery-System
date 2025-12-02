<?php
require_once __DIR__ . '/../config/Database.php';

class Admin
{
	private $conn;
	private $table = 'admin';

	public function __construct()
	{
		$this->conn = Database::getConnection();
	}

	public function findByEmailAndPassword($email, $password)
	{
		$sql = "SELECT * FROM {$this->table} WHERE email = ? AND password = ? LIMIT 1";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('ss', $email, $password);
		$stmt->execute();
		$result = $stmt->get_result();
		$row = $result->fetch_assoc();
		$stmt->close();
		return $row ?: null;
	}
}
