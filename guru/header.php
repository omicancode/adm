<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah login dan role guru
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'guru') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">📘 Guru Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="upload.php"><i class="bi bi-upload"></i> Upload Dokumen</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="ujian.php"><i class="bi bi-link-45deg"></i> Link Ujian</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="ai.php"><i class="bi bi-robot"></i> AI Tools</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
