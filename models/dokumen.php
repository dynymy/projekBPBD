<?php
require_once '../config/database.php';

class Dokumen {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $query = "SELECT * FROM dokumen ORDER BY tanggal_upload DESC";
        return mysqli_query($this->db->conn, $query);
    }

    public function getById($id) {
        $id = mysqli_real_escape_string($this->db->conn, $id);
        $query = "SELECT * FROM dokumen WHERE id=$id";
        return mysqli_fetch_assoc(mysqli_query($this->db->conn, $query));
    }

    public function create($nama, $deskripsi, $file_path, $tanggal) {
        $nama = mysqli_real_escape_string($this->db->conn, $nama);
        $deskripsi = mysqli_real_escape_string($this->db->conn, $deskripsi);
        $file_path = mysqli_real_escape_string($this->db->conn, $file_path);
        $query = "INSERT INTO dokumen (nama, deskripsi, file_path, tanggal_upload) VALUES ('$nama', '$deskripsi', '$file_path', '$tanggal')";
        return mysqli_query($this->db->conn, $query);
    }

    public function update($id, $nama, $deskripsi, $file_path = null) {
        $id = mysqli_real_escape_string($this->db->conn, $id);
        $nama = mysqli_real_escape_string($this->db->conn, $nama);
        $deskripsi = mysqli_real_escape_string($this->db->conn, $deskripsi);
        $file_update = $file_path ? ", file_path='$file_path'" : '';
        $query = "UPDATE dokumen SET nama='$nama', deskripsi='$deskripsi' $file_update WHERE id=$id";
        return mysqli_query($this->db->conn, $query);
    }

    public function delete($id) {
        $id = mysqli_real_escape_string($this->db->conn, $id);
        $query = "SELECT file_path FROM dokumen WHERE id=$id";
        $result = mysqli_query($this->db->conn, $query);
        $file_path = mysqli_fetch_assoc($result)['file_path'];
        if ($file_path) unlink("../uploads/$file_path");
        return mysqli_query($this->db->conn, "DELETE FROM dokumen WHERE id=$id");
    }
}
?>