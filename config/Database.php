<?php
/**
 * Simple mysqli-based Database singleton used by model classes.
 * Keeps the same DB configuration as the original procedural files.
 */
class Database {
	private static $instance = null;
	private $conn;

	private $host = 'localhost';
	private $user = 'root';
	private $pass = '';
	private $name = 'periodtrackerdb';

	private function __construct()
	{
		$this->conn = new mysqli($this->host, $this->user, $this->pass, $this->name);
		if ($this->conn->connect_error) {
			throw new Exception('Database connection error: ' . $this->conn->connect_error);
		}
		$this->conn->set_charset('utf8mb4');
	}

	/**
	 * Returns the underlying mysqli connection.
	 * @return mysqli
	 */
	public static function getConnection()
	{
		if (self::$instance === null) {
			self::$instance = new Database();
		}
		return self::$instance->conn;
	}
}

// Backwards compatible helper: if some scripts include config/Database.php and expect
// a $conn variable, we expose it.
try {
	if (!isset($conn)) {
		$conn = Database::getConnection();
	}
} catch (Exception $e) {
	// If DB not available, keep behaviour similar to previous scripts (they died on connect error).
	die($e->getMessage());
}

