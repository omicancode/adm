<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['jabatan'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<?php include "header.php"; ?>

<div class="container mt-4">
    <div class="text-center mb-4">
        <h1 class="fw-bold">Dashboard Admin</h1>
        <p class="text-muted">Selamat datang, <?php echo $_SESSION['nama']; ?> 👋</p>
    </div>

    <div class="row g-4">
        <!-- Kelola Guru -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people display-4 text-primary"></i>
                    <h5 class="mt-3">Kelola Guru</h5>
                    <p class="text-muted">Tambah, ubah, dan hapus data guru</p>
                    <a href="guru.php" class="btn btn-primary btn-sm">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Kelola Kelas -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-door-open display-4 text-success"></i>
                    <h5 class="mt-3">Kelola Kelas</h5>
                    <p class="text-muted">Tambah dan kelola data kelas</p>
                    <a href="kelas.php" class="btn btn-success btn-sm">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Kelola Mapel -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-journal-bookmark display-4 text-warning"></i>
                    <h5 class="mt-3">Kelola Mapel</h5>
                    <p class="text-muted">Tambah dan kelola data mata pelajaran</p>
                    <a href="mapel.php" class="btn btn-warning btn-sm text-white">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Penugasan Guru -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-clipboard-check display-4 text-danger"></i>
                    <h5 class="mt-3">Penugasan Guru</h5>
                    <p class="text-muted">Atur guru mengajar di kelas dan mapel</p>
                    <a href="penugasan.php" class="btn btn-danger btn-sm">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Kelola AI Tools -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-cpu display-4 text-info"></i>
                    <h5 class="mt-3">AI Tools</h5>
                    <p class="text-muted">Kelola daftar AI yang bisa digunakan guru</p>
                    <a href="ai_tools.php" class="btn btn-info btn-sm text-white">Kelola</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
