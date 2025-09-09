<?php
session_start();
require_once "../includes/config.php";

// cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'editor') {
    header("Location: ../login.php");
    exit;
}

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Editor</h2>
    <div class="row g-3">
        <!-- Artikel & Berita -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-journal-text"></i> Artikel & Berita</h5>
                    <p class="card-text">Kelola artikel atau berita terbaru untuk website sekolah.</p>
                    <a href="artikel.php" class="btn btn-primary">
                        <i class="bi bi-pencil-square"></i> Kelola Artikel
                    </a>
                </div>
            </div>
        </div>

        <!-- Pengumuman -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-megaphone"></i> Pengumuman</h5>
                    <p class="card-text">Tambahkan pengumuman penting untuk siswa dan guru.</p>
                    <a href="pengumuman.php" class="btn btn-primary">
                        <i class="bi bi-clipboard-check"></i> Kelola Pengumuman
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
