<?php
session_start();
require_once "../includes/config.php";

if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'editor') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    // cek apakah artikel ada
    $q = mysqli_query($conn, "SELECT * FROM artikel WHERE id=$id");
    $row = mysqli_fetch_assoc($q);

    if ($row) {
        // hapus gambar utama kalau ada
        if (!empty($row['gambar']) && file_exists("../uploads/artikel/" . $row['gambar'])) {
            unlink("../uploads/artikel/" . $row['gambar']);
        }

        // hapus record artikel
        mysqli_query($conn, "DELETE FROM artikel WHERE id=$id");

        $_SESSION['success'] = "Artikel berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Artikel tidak ditemukan!";
    }
}

header("Location: artikel.php");
exit;
