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
        <form action="/arsip-dokumen/public/dokumen/edit?id=<?php echo $dokumen['id']; ?>" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block text-gray-700">Nama Dokumen</label>
                <input type="text" name="nama" value="<?php echo $dokumen['nama']; ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" class="w-full px-3 py-2 border rounded"><?php echo $dokumen['deskripsi']; ?></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">File Saat Ini: <?php echo $dokumen['file_path']; ?></label>
                <input type="file" name="file" class="w-full">
            </div>
            <button type="submit" class="w-full bg-yellow-500 text-white py-2 rounded">Update</button>
        </form>
    </div>
</body>
</html>