<?php
session_start();
if (!isset($_SESSION['loggedin'])) header('Location: index.php');
include 'config.php';

$query = "SELECT * FROM dokumen";
$result = mysqli_query($conn, $query);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=dokumen_arsip.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Nama', 'Deskripsi', 'File Path', 'Tanggal Upload'));

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}
?>