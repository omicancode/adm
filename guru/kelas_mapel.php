<?php
session_start();
require_once "../includes/config.php";

// cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

$guru_id = $_SESSION['user_id'];

// ambil data kelas & mapel yang diampu guru
$sql = "SELECT gmk.id, k.nama_kelas, m.nama_mapel 
        FROM guru_mapel_kelas gmk
        JOIN kelas k ON gmk.kelas_id = k.id
        JOIN mapel m ON gmk.mapel_id = m.id
        WHERE gmk.guru_id = $guru_id
        ORDER BY k.nama_kelas ASC, m.nama_mapel ASC";
$result = mysqli_query($conn, $sql);

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-journal-text"></i> Kelas & Mapel Saya</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row g-3">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <?php
                // cek dokumen terbaru untuk kelas & mapel ini
                $dok = mysqli_query($conn, "
                    SELECT id, judul 
                    FROM dokumen_pembelajaran 
                    WHERE guru_id=$guru_id 
                      AND kelas_id=(SELECT kelas_id FROM guru_mapel_kelas WHERE id={$row['id']}) 
                      AND mapel_id=(SELECT mapel_id FROM guru_mapel_kelas WHERE id={$row['id']})
                    ORDER BY created_at DESC
                    LIMIT 3
                ");
                ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <i class="bi bi-building"></i> <?= htmlspecialchars($row['nama_kelas']) ?>
                            </h5>
                            <p class="card-text">
                                <i class="bi bi-book"></i> <?= htmlspecialchars($row['nama_mapel']) ?>
                            </p>

                            <div class="mb-2">
                                <strong>Dokumen:</strong><br>
                                <?php if (mysqli_num_rows($dok) > 0): ?>
                                    <ul class="list-unstyled small">
                                        <?php while($d = mysqli_fetch_assoc($dok)): ?>
                                            <li>📄 <?= htmlspecialchars($d['judul']) ?></li>
                                        <?php endwhile; ?>
                                    </ul>
                                <?php else: ?>
                                    <span class="text-muted">Belum upload dokumen pembelajaran</span>
                                <?php endif; ?>
                            </div>

                            <a href="dokumen.php?gmk_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-folder"></i> Lihat Semua
                            </a>
                        </div>
                        <div class="card-footer text-muted small">
                            Penugasan Aktif
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Belum ada penugasan kelas & mapel untuk Anda.</div>
    <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>
