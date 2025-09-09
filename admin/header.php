<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/admin/index.php">📘 SIM Gurus</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['jabatan'])): ?>
                        <?php if ($_SESSION['jabatan'] == "admin"): ?>
                            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house"></i> Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="guru.php"><i class="bi bi-person-lines-fill"></i> Kelola Guru</a></li>
                            <li class="nav-item"><a class="nav-link" href="kelas.php"><i class="bi bi-building"></i> Kelola Kelas</a></li>
                            <li class="nav-item"><a class="nav-link" href="mapel.php"><i class="bi bi-journal-bookmark"></i> Kelola Mapel</a></li>
                            <li class="nav-item"><a class="nav-link" href="penugasan.php"><i class="bi bi-people"></i> Penugasan Guru</a></li>
                            <li class="nav-item"><a class="nav-link" href="ai_tools.php"><i class="bi bi-filetype-ai"></i> Tools AI</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="py-4">
