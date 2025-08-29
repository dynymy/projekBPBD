<?php
require_once '../models/Dokumen.php';

class DokumenController {
    private $dokumen;

    public function __construct() {
        $this->dokumen = new Dokumen();
    }

    public function index() {
        if (!isset($_SESSION['loggedin'])) {
            header('Location: /arsip-dokumen/public/login');
            exit;
        }
        $dokumen = $this->dokumen->getAll();
        require_once '../views/dokumen/dashboard.php';
    }

    public function add() {
        if (!isset($_SESSION['loggedin'])) {
            header('Location: /arsip-dokumen/public/login');
            exit;
        }
        require_once '../views/dokumen/add.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama'];
            $deskripsi = $_POST['deskripsi'];
            $tanggal = date('Y-m-d');
            $target_dir = "../uploads/";
            $file_name = basename($_FILES["file"]["name"]);
            $target_file = $target_dir . $file_name;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            if (in_array($file_type, ['jpg', 'png', 'pdf'])) {
                if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
                    $this->dokumen->create($nama, $deskripsi, $file_name, $tanggal);
                    header('Location: /arsip-dokumen/public/dashboard');
                } else {
                    echo "Gagal upload file.";
                }
            } else {
                echo "Hanya JPG, PNG, PDF yang diizinkan.";
            }
        }
    }

    public function edit($id) {
        if (!isset($_SESSION['loggedin'])) {
            header('Location: /arsip-dokumen/public/login');
            exit;
        }
        $dokumen = $this->dokumen->getById($id);
        require_once '../views/dokumen/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama'];
            $deskripsi = $_POST['deskripsi'];
            $file_path = null;
            if ($_FILES['file']['name']) {
                $target_dir = "../uploads/";
                $file_name = basename($_FILES["file"]["name"]);
                $target_file = $target_dir . $file_name;
                $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                if (in_array($file_type, ['jpg', 'png', 'pdf'])) {
                    $old_file = $this->dokumen->getById($id)['file_path'];
                    unlink("../uploads/$old_file");
                    move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
                    $file_path = $file_name;
                }
            }
            $this->dokumen->update($id, $nama, $deskripsi, $file_path);
            header('Location: /arsip-dokumen/public/dashboard');
        }
    }

    public function delete($id) {
        $this->dokumen->delete($id);
        header('Location: /arsip-dokumen/public/dashboard');
    }

    public function export() {
        $dokumen = $this->dokumen->getAll();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=dokumen_arsip.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nama', 'Deskripsi', 'File Path', 'Tanggal Upload']);
        while ($row = mysqli_fetch_assoc($dokumen)) {
            fputcsv($output, $row);
        }
        exit;
    }
}
?>