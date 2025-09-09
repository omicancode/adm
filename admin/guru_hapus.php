<?php
session_start();
require_once "../includes/config.php";

// cek id
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID guru tidak ditemukan!";
    header("Location: guru.php");
    exit;
}

$id = intval($_GET['id']);

// cek apakah guru ada dan jabatan = 'guru'
$result = mysqli_query($conn, "SELECT foto FROM guru WHERE id=$id AND jabatan='guru' OR jabatan='editor'");
if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Guru tidak ditemukan atau tidak dapat dihapus!";
    header("Location: guru.php");
    exit;
}

$guru = mysqli_fetch_assoc($result);

// hapus foto jika ada
if (!empty($guru['foto']) && file_exists("../uploads/guru/" . $guru['foto'])) {
    unlink("../uploads/guru/" . $guru['foto']);
}

// hapus data guru
$sql = "DELETE FROM guru WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    $_SESSION['success'] = "Data  berhasil dihapus!";
} else {
    $_SESSION['error'] = "Gagal menghapus Data: " . mysqli_error($conn);
}

header("Location: guru.php");
exit;
