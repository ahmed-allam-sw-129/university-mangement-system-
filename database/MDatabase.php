<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbName = "fms_db";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbName);
        if ($this->conn->connect_error) {
            die("Connection Failed: " . $this->conn->connect_error);
  }
 }
}
?>