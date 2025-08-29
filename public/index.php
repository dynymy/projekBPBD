<?php
require_once '../config/database.php';

// Buat instance Database
$db = new Database();

// Uji koneksi dengan query sederhana
$result = mysqli_query($db->conn, "SHOW TABLES");

// Cek apakah query berhasil
if ($result) {
    echo "Koneksi ke database berhasil!<br>";
    echo "Daftar tabel di database 'arsip_db':<br>";
    while ($row = mysqli_fetch_array($result)) {
        echo $row[0] . "<br>";
    }
} else {
    echo "Gagal menjalankan query: " . mysqli_error($db->conn);
}

// Tutup koneksi
mysqli_close($db->conn);