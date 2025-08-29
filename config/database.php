<?php
class Database {
    private $host = 'localhost';
    private $db = 'arsip_db';
    private $user = 'root';
    private $pass = '';
    public $conn;

    public function __construct() {
        $this->conn = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
        if (!$this->conn) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
    }
}
?>