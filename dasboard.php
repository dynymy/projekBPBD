<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: index.php');
    exit;
}
include 'config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Arsip Dokumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-3xl font-bold mb-6">Dashboard Sistem Arsip Dokumen</h1>
        <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded mb-4 inline-block">Logout</a>
        <a href="add_dokumen.php" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Dokumen</a>
        <a href="export_excel.php" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Export ke Excel</a>

        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">ID</th>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Deskripsi</th>
                    <th class="p-2">File</th>
                    <th class="p-2">Tanggal Upload</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM dokumen ORDER BY tanggal_upload DESC";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td class='p-2'>{$row['id']}</td>";
                    echo "<td class='p-2'>{$row['nama']}</td>";
                    echo "<td class='p-2'>{$row['deskripsi']}</td>";
                    echo "<td class='p-2'><a href='uploads/{$row['file_path']}' target='_blank'>Lihat File</a></td>";
                    echo "<td class='p-2'>{$row['tanggal_upload']}</td>";
                    echo "<td class='p-2'>
                            <a href='edit_dokumen.php?id={$row['id']}' class='bg-yellow-500 text-white px-2 py-1 rounded'>Edit</a>
                            <a href='delete_dokumen.php?id={$row['id']}' class='bg-red-500 text-white px-2 py-1 rounded' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>