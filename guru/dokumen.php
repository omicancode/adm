<?php
session_start();
require_once "../includes/config.php";

// cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

$guru_id = $_SESSION['user_id'];
$gmk_id = isset($_GET['gmk_id']) ? (int)$_GET['gmk_id'] : 0;

// ambil detail kelas & mapel
$q = "SELECT gmk.id, k.nama_kelas, m.nama_mapel
      FROM guru_mapel_kelas gmk
      JOIN kelas k ON gmk.kelas_id = k.id
      JOIN mapel m ON gmk.mapel_id = m.id
      WHERE gmk.id=$gmk_id AND gmk.guru_id=$guru_id";
$res = mysqli_query($conn, $q);
$info = mysqli_fetch_assoc($res);

if (!$info) {
    echo "<script>alert('Data tidak ditemukan'); window.location='kelas_mapel.php';</script>";
    exit;
}

// ambil dokumen
$docs = mysqli_query($conn, "
    SELECT * FROM dokumen_pembelajaran 
    WHERE guru_id=$guru_id 
      AND kelas_id=(SELECT kelas_id FROM guru_mapel_kelas WHERE id=$gmk_id) 
      AND mapel_id=(SELECT mapel_id FROM guru_mapel_kelas WHERE id=$gmk_id)
    ORDER BY created_at DESC
");

include "header.php";
?>

<div class="container">
    <h2 class="mb-4">
        📂 Dokumen - <?= htmlspecialchars($info['nama_kelas']) ?> / <?= htmlspecialchars($info['nama_mapel']) ?>
    </h2>

    <?php if (mysqli_num_rows($docs) > 0): ?>
        <div class="row g-3">
            <?php while ($row = mysqli_fetch_assoc($docs)) : ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($row['judul']) ?></h5>
                            <p class="small text-muted">
                                <?= htmlspecialchars($row['deskripsi']) ?: '<em>Tidak ada deskripsi</em>' ?>
                            </p>
                            <p class="small">
                                <strong>Kurikulum:</strong> <?= htmlspecialchars($row['kurikulum']) ?>
                            </p>
                            <a href="../uploads/<?= $row['file_path'] ?>" target="_blank" 
                               class="btn btn-sm btn-success">
                                <i class="bi bi-eye"></i> Lihat File
                            </a>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <small class="text-muted">📅 <?= date("d M Y H:i", strtotime($row['created_at'])) ?></small>
                            <div>
                                <!-- Tombol Edit -->
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <!-- Tombol Hapus -->
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapusModal<?= $row['id'] ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form method="POST" enctype="multipart/form-data" action="upload.php">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Dokumen</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <div class="mb-3">
                                        <label>Judul</label>
                                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Kurikulum</label>
                                        <select name="kurikulum" class="form-control" required>
                                            <option value="Merdeka" <?= $row['kurikulum']=='Merdeka'?'selected':'' ?>>Kurikulum Merdeka</option>
                                            <option value="K13" <?= $row['kurikulum']=='K13'?'selected':'' ?>>Kurikulum 2013</option>
                                            <option value="Pembelajaran Mendalam" <?= $row['kurikulum']=='Pembelajaran Mendalam'?'selected':'' ?>>Pembelajaran Mendalam</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>Ganti File (opsional)</label>
                                        <input type="file" name="file" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="update" class="btn btn-warning">Update</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Hapus -->
                <div class="modal fade" id="hapusModal<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="upload.php">
                                <div class="modal-header">
                                    <h5 class="modal-title text-danger">Hapus Dokumen</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    Yakin ingin menghapus <b><?= htmlspecialchars($row['judul']) ?></b>?
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Belum ada dokumen di kelas/mapel ini.</div>
    <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>
