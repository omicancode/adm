<?php
require_once "../includes/config.php";
include "header.php";

// Ambil data hanya guru
$result = mysqli_query($conn, "SELECT id, nama, username, email FROM guru WHERE jabatan='guru' OR jabatan='editor'");
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Daftar Guru</h4>
        <a href="tambah_guru.php" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus"></i> Tambah Guru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td class="text-center">
                            <a href="guru_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="guru_hapus.php?id=<?= $row['id']; ?>" 
                               onclick="return confirm('Yakin ingin menghapus guru ini?');" 
                               class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
