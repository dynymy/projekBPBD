<?php
$host = 'localhost';
$db = 'arsip_db';
$user = 'root';
$pass = ''; // Default XAMPP/Laragon

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>