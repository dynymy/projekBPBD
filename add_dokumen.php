<?php
session_start();
if (!isset($_SESSION['loggedin'])) header('Location: index.php');
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = date('Y-m-d');

    // Upload file
    $target_dir = "uploads/";
    $file_name = basename($_FILES["file"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (in_array($file_type, ['jpg', 'png', 'pdf'])) {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
            $query = "INSERT INTO dokumen (nama, deskripsi, file_path, tanggal_upload) VALUES ('$nama', '$deskripsi', '$file_name', '$tanggal')";
            mysqli_query($conn, $query);
            header('Location: dashboard.php');
        } else {
            echo "Gagal upload file.";
        }
    } else {
        echo "Hanya JPG, PNG, PDF yang diizinkan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Dokumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Tambah Dokumen</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block text-gray-700">Nama Dokumen</label>
                <input type="text" name="nama" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" class="w-full px-3 py-2 border rounded"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Upload File (Scan Dokumen)</label>
                <input type="file" name="file" class="w-full" required>
            </div>
            <button type="submit" class="w-full bg-green-500 text-white py-2 rounded">Simpan</button>
        </form>
    </div>
</body>
</html>