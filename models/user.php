<?php
require_once '../config/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function login($username, $password) {
        $username = mysqli_real_escape_string($this->db->conn, $username);
        $password = md5($password); // Ganti dengan password_hash di produksi
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = mysqli_query($this->db->conn, $query);
        return mysqli_num_rows($result) == 1;
    }
}
?>