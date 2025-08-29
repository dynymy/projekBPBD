<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Arsip Dokumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function searchDokumen() {
            let input = document.getElementById('search').value.toLowerCase();
            let table = document.querySelector('table');
            let tr = table.getElementsByTagName('tr');
            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName('td')[1];
                if (td) {
                    if (td.textContent.toLowerCase().indexOf(input) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-3xl font-bold mb-6">Dashboard Sistem Arsip Dokumen</h1>
        <a href="/arsip-dokumen/public/logout" class="bg-red-500 text-white px-4 py-2 rounded mb-4 inline-block">Logout</a>
        <a href="/arsip-dokumen/public/dokumen/add" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Dokumen</a>
        <a href="/arsip-dokumen/public/dokumen/export" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Export ke Excel</a>
        <input type="text" id="search" onkeyup="searchDokumen()" placeholder="Cari nama dokumen..." class="mb-4 px-3 py-2 border rounded">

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
                <?php while ($row = mysqli_fetch_assoc($dokumen)) { ?>
                    <tr>
                        <td class="p-2"><?php echo $row['id']; ?></td>
                        <td class="p-2"><?php echo $row['nama']; ?></td>
                        <td class="p-2"><?php echo $row['deskripsi']; ?></td>
                        <td class="p-2"><a href="/arsip-dokumen/uploads/<?php echo $row['file_path']; ?>" target="_blank">Lihat File</a></td>
                        <td class="p-2"><?php echo $row['tanggal_upload']; ?></td>
                        <td class="p-2">
                            <a href="/arsip-dokumen/public/dokumen/edit?id=<?php echo $row['id']; ?>" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <a href="/arsip-dokumen/public/dokumen/delete?id=<?php echo $row['id']; ?>" class="bg-red-500 text-white px-2 py-1 rounded" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>