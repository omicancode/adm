<?php
session_start();
require_once "../includes/config.php";

// cek login role guru
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

$nama_guru = $_SESSION['nama']; // ambil nama guru dari session
include "header.php";
?>

<div class="container mt-4">
    <!-- Judul & salam -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">
                <i class="bi bi-person-badge"></i> Selamat Datang, <?= htmlspecialchars($nama_guru) ?>
            </h2>
            <p class="text-muted">Ini adalah halaman utama guru. Pilih menu di bawah untuk mulai.</p>
        </div>
    </div>

    <!-- Menu cepat -->
    <div class="row g-4">
        <!-- Jadwal -->
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-calendar-event display-4 text-primary"></i>
                    <h5 class="mt-3">Jadwal</h5>
                    <a href="jadwal.php" class="btn btn-sm btn-primary mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Mapel -->
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-journal-bookmark display-4 text-success"></i>
                    <h5 class="mt-3">Mata Pelajaran</h5>
                    <a href="kelas_mapel.php" class="btn btn-sm btn-success mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- AI Tools -->
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-robot display-4 text-info"></i>
                    <h5 class="mt-3">AI Tools</h5>
                    <a href="ai.php" class="btn btn-sm btn-info mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Siswa -->
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-exam display-4 text-warning"></i>
                    <h5 class="mt-3">Ujian</h5>
                    <a href="ujian.php" class="btn btn-sm btn-warning mt-2">Lihat</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Info tambahan -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="alert alert-info shadow-sm">
                <i class="bi bi-info-circle"></i> 
                Pengumuman terbaru akan ditampilkan di sini.
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
