<?php
session_start();
if (!isset($_SESSION['loggedin'])) header('Location: index.php');
include 'config.php';

$id = $_GET['id'];
$query = "SELECT * FROM dokumen WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];

    // Jika upload file baru
    if ($_FILES['file']['name']) {
        $target_dir = "uploads/";
        $file_name = basename($_FILES["file"]["name"]);
        $target_file = $target_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_type, ['jpg', 'png', 'pdf'])) {
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
            unlink("uploads/" . $row['file_path']); // Hapus file lama
            $update_file = ", file_path='$file_name'";
        }
    } else {
        $update_file = "";
    }

    $query = "UPDATE dokumen SET nama='$nama', deskripsi='$deskripsi' $update_file WHERE id=$id";
    mysqli_query($conn, $query);
    header('Location: dashboard.php');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Dokumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Edit Dokumen</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block text-gray-700">Nama Dokumen</label>
                <input type="text" name="nama" value="<?php echo $row['nama']; ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" class="w-full px-3 py-2 border rounded"><?php echo $row['deskripsi']; ?></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">File Saat Ini: <?php echo $row['file_path']; ?></label>
                <input type="file" name="file" class="w-full">
            </div>
            <button type="submit" class="w-full bg-yellow-500 text-white py-2 rounded">Update</button>
        </form>
    </div>
</body>
</html>