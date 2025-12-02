<?php
require_once __DIR__ . '/../config/Database.php';

class User
{
	private $conn;
	private $table = 'user';

	public function __construct()
	{
		$this->conn = Database::getConnection();
	}

	public function create($data)
	{
		$sql = "INSERT INTO {$this->table} (name, phone, email, address, password) VALUES (?, ?, ?, ?, ? )";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('sssss', $data['name'], $data['phone'], $data['email'], $data['address'], $data['password']);
		$res = $stmt->execute();
		$stmt->close();
		return $res;
	}

	public function existsByEmailOrPhone($email, $phone)
	{
		$sql = "SELECT U_ID FROM {$this->table} WHERE email = ? OR phone = ? LIMIT 1";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('ss', $email, $phone);
		$stmt->execute();
		$result = $stmt->get_result();
		$exists = $result->num_rows > 0;
		$stmt->close();
		return $exists;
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

	public function getById($id)
	{
		$sql = "SELECT * FROM {$this->table} WHERE U_ID = ? LIMIT 1";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('i', $id);
		$stmt->execute();
		$result = $stmt->get_result();
		$row = $result->fetch_assoc();
		$stmt->close();
		return $row ?: null;
	}

	public function update($id, $fields)
	{
		$sets = [];
		$types = '';
		$values = [];
		foreach ($fields as $k => $v) {
			$sets[] = "$k = ?";
			$types .= is_int($v) ? 'i' : 's';
			$values[] = $v;
		}
		if (empty($sets)) return false;
		$sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE U_ID = ?";
		$types .= 'i';
		$values[] = $id;
		$stmt = $this->conn->prepare($sql);
		// bind params dynamically
		$stmt->bind_param($types, ...$values);
		$res = $stmt->execute();
		$stmt->close();
		return $res;
	}
}

