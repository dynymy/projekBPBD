<?php
session_start();
if (!isset($_SESSION['loggedin'])) header('Location: index.php');
include 'config.php';

$id = $_GET['id'];
$query = "SELECT file_path FROM dokumen WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
unlink("uploads/" . $row['file_path']); // Hapus file

mysqli_query($conn, "DELETE FROM dokumen WHERE id=$id");
header('Location: dashboard.php');
?>