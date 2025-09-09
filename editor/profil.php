<?php
session_start();
require_once "../includes/config.php";

if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'editor') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua konten profil
$result = mysqli_query($conn, "SELECT * FROM profil_sekolah ORDER BY created_at DESC");

include "header.php";
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-building"></i> Kelola Profil Sekolah</h2>
        <a href="profil_tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Konten
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Konten berhasil disimpan.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Konten berhasil dihapus.</div>
    <?php elseif (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Konten berhasil diperbarui.</div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Tipe</th>
                        <th>Judul</th>
                        <th width="20%">Tanggal</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?php
                                        if ($row['tipe'] == 'sambutan') echo "Sambutan";
                                        elseif ($row['tipe'] == 'visi_misi') echo "Visi & Misi";
                                        elseif ($row['tipe'] == 'sejarah') echo "Sejarah";
                                        else echo "Profil";
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                                <td>
                                    <a href="profile_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="profile_hapus.php?id=<?= $row['id'] ?>" 
                                       onclick="return confirm('Yakin ingin menghapus konten ini?')" 
                                       class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada konten profil sekolah.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
