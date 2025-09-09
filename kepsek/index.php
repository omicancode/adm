<?php
session_start();
require_once "../includes/config.php";

// cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'kepsek') {
    header("Location: ../login.php");
    exit;
}

// ambil jumlah guru (hanya guru, exclude admin & kepsek)
$jml_guru = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM guru WHERE jabatan='guru'"))['total'];

// ambil jumlah dokumen
$jml_dokumen = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM dokumen_pembelajaran"))['total'];

// ambil jumlah link ujian
$jml_link = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM link_ujian"))['total'];

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Kepala Sekolah</h2>

    <div class="row g-3">
        <!-- Jumlah Guru -->
        <div class="col-md-4 col-sm-6">
            <div class="card text-white bg-primary shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h5 class="card-title"><i class="bi bi-people"></i> Jumlah Guru</h5>
                    <h2><?= $jml_guru ?></h2>
                </div>
            </div>
        </div>

        <!-- Jumlah Dokumen -->
        <div class="col-md-4 col-sm-6">
            <div class="card text-white bg-success shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h5 class="card-title"><i class="bi bi-folder2"></i> Dokumen Terunggah</h5>
                    <h2><?= $jml_dokumen ?></h2>
                </div>
            </div>
        </div>

        <!-- Jumlah Link Ujian -->
        <div class="col-md-4 col-sm-6">
            <div class="card text-white bg-warning shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h5 class="card-title"><i class="bi bi-link-45deg"></i> Link Ujian</h5>
                    <h2><?= $jml_link ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="monitoring.php" class="btn btn-outline-primary">
            <i class="bi bi-eye"></i> Lihat Monitoring Guru
        </a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
