<?php
require_once __DIR__ . '/../config/Database.php';

class PeriodDetails
{
	private $conn;
	private $table = 'period_details';

	public function __construct()
	{
		$this->conn = Database::getConnection();
	}

	public function create($data)
	{
		// Expected $data keys: user_id, start_date, end_date, notes (optional)
		$sql = "INSERT INTO {$this->table} (user_id, start_date, end_date, notes) VALUES (?, ?, ?, ?)";
		$stmt = $this->conn->prepare($sql);
		$notes = $data['notes'] ?? null;
		$stmt->bind_param('isss', $data['user_id'], $data['start_date'], $data['end_date'], $notes);
		$res = $stmt->execute();
		$stmt->close();
		return $res;
	}

	public function fetchByUser($user_id)
	{
		$sql = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY start_date DESC";
		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param('i', $user_id);
		$stmt->execute();
		$result = $stmt->get_result();
		$rows = [];
		while ($r = $result->fetch_assoc()) {
			$rows[] = $r;
		}
		$stmt->close();
		return $rows;
	}
}

