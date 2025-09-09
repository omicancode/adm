<?php
session_start();
require_once "../includes/config.php";

// cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

$guru_id = $_SESSION['user_id'];

// ambil daftar kelas-mapel yang dia ampu
$gmk_sql = "SELECT gmk.id, k.nama_kelas, m.nama_mapel 
            FROM guru_mapel_kelas gmk
            JOIN kelas k ON gmk.kelas_id = k.id
            JOIN mapel m ON gmk.mapel_id = m.id
            WHERE gmk.guru_id = $guru_id";
$gmk_result = mysqli_query($conn, $gmk_sql);

// tambah link ujian
if (isset($_POST['tambah'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $gmk_id = (int)$_POST['gmk_id'];

    $sql = "INSERT INTO link_ujian (guru_id, gmk_id, judul, url) 
            VALUES ($guru_id, $gmk_id, '$judul', '$url')";
    mysqli_query($conn, $sql);
    header("Location: ujian.php?success=1");
    exit;
}

// edit link ujian
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);

    $sql = "UPDATE link_ujian SET judul='$judul', url='$url' 
            WHERE id=$id AND guru_id=$guru_id";
    mysqli_query($conn, $sql);
    header("Location: ujian.php?updated=1");
    exit;
}

// hapus link ujian
if (isset($_POST['hapus'])) {
    $id = (int)$_POST['id'];
    mysqli_query($conn, "DELETE FROM link_ujian WHERE id=$id AND guru_id=$guru_id");
    header("Location: ujian.php?deleted=1");
    exit;
}

// ambil semua link ujian guru
$sql = "SELECT lu.*, k.nama_kelas, m.nama_mapel 
        FROM link_ujian lu
        JOIN guru_mapel_kelas gmk ON lu.gmk_id = gmk.id
        JOIN kelas k ON gmk.kelas_id = k.id
        JOIN mapel m ON gmk.mapel_id = m.id
        WHERE lu.guru_id = $guru_id
        ORDER BY lu.created_at DESC";
$result = mysqli_query($conn, $sql);

include "header.php";
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-link-45deg"></i> Link Ujian</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="bi bi-plus-circle"></i> Tambah Link
        </button>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row g-3">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($row['judul']) ?></h5>
                            <p class="card-text small text-muted">
                                <i class="bi bi-building"></i> <?= htmlspecialchars($row['nama_kelas']) ?><br>
                                <i class="bi bi-book"></i> <?= htmlspecialchars($row['nama_mapel']) ?>
                            </p>
                            <a href="<?= htmlspecialchars($row['url']) ?>" target="_blank" class="btn btn-sm btn-success">
                                <i class="bi bi-box-arrow-up-right"></i> Buka Link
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
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Link Ujian</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <div class="mb-3">
                                        <label>Judul</label>
                                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>URL</label>
                                        <input type="url" name="url" class="form-control" value="<?= htmlspecialchars($row['url']) ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="edit" class="btn btn-warning">Update</button>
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
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title text-danger">Hapus Link</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    Yakin ingin menghapus link <b><?= htmlspecialchars($row['judul']) ?></b>?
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
        <div class="alert alert-info">Belum ada link ujian yang ditambahkan.</div>
    <?php endif; ?>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Link Ujian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>URL</label>
                        <input type="url" name="url" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kelas & Mapel</label>
                        <select name="gmk_id" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php mysqli_data_seek($gmk_result, 0);
                            while ($g = mysqli_fetch_assoc($gmk_result)): ?>
                                <option value="<?= $g['id'] ?>">
                                    <?= $g['nama_kelas'] ?> - <?= $g['nama_mapel'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
