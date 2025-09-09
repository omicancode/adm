<?php
session_start();
require_once "../includes/config.php";

// Cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

$guru_id = $_SESSION['user_id'];

// Ambil ID dokumen
if (!isset($_GET['id'])) {
    die("Dokumen tidak ditemukan!");
}
$id = (int)$_GET['id'];

// Ambil data dokumen
$sql = "SELECT * FROM dokumen_pembelajaran WHERE id=$id AND guru_id=$guru_id";
$result = mysqli_query($conn, $sql);
$dokumen = mysqli_fetch_assoc($result);

if (!$dokumen) {
    die("Dokumen tidak ditemukan atau bukan milik Anda.");
}

$file_path = "../uploads/" . $dokumen['file_path'];
$tipe = strtolower($dokumen['tipe_file']);
$judul = htmlspecialchars($dokumen['judul']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Preview: <?= $judul ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📂 Preview Dokumen: <?= $judul ?></h5>
            <a href="upload.php" class="btn btn-sm btn-secondary">⬅ Kembali</a>
        </div>
        <div class="card-body">
            <?php if ($tipe == 'pdf'): ?>
                <iframe src="<?= $file_path ?>" width="100%" height="600px"></iframe>
            <?php elseif (in_array($tipe, ['jpg','jpeg','png'])): ?>
                <img src="<?= $file_path ?>" alt="<?= $judul ?>" class="img-fluid">
            <?php else: ?>
                <div class="alert alert-info">
                    Preview tidak tersedia untuk file <b><?= strtoupper($tipe) ?></b>.  
                    Silakan <a href="<?= $file_path ?>" target="_blank">unduh file</a>.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
