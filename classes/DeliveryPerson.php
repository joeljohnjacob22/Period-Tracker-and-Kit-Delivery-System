<?php
require_once __DIR__ . '/../config/Database.php';

class DeliveryPerson
{
	private $conn;
	private $table = 'delivery_person';

	public function __construct()
	{
		$this->conn = Database::getConnection();
	}

	public function create($data)
	{
		$sql = "INSERT INTO {$this->table} (name, phone, email, password) VALUES (?, ?, ?, ?)";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('ssss', $data['name'], $data['phone'], $data['email'], $data['password']);
		$res = $stmt->execute();
		$stmt->close();
		return $res;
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

