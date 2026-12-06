<?php
class Database {
    private $host = '127.0.0.1';
    private $db_name = 'shopgenie';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            // Ideally log this error instead of outputting it, but returning null works for now.
            error_log("Database connection error: " . $exception->getMessage());
        }

        return $this->conn;
    }
}
?>
