<?php
session_start();
require_once "../includes/config.php";

// Cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

$guru_id = $_SESSION['user_id'];

// Ambil kelas & mapel yang diampu guru
$sql = "SELECT gmk.id, k.nama_kelas, m.nama_mapel, m.id AS mapel_id, k.id AS kelas_id
        FROM guru_mapel_kelas gmk
        JOIN kelas k ON gmk.kelas_id = k.id
        JOIN mapel m ON gmk.mapel_id = m.id
        WHERE gmk.guru_id = $guru_id";
$result = mysqli_query($conn, $sql);

// ===== Proses Upload =====
if (isset($_POST['upload'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kelas_id = (int)$_POST['kelas_id'];
    $mapel_id = (int)$_POST['mapel_id'];
    $kurikulum = mysqli_real_escape_string($conn, $_POST['kurikulum']);

    // Upload file
    $file_name = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $new_name = time() . "_" . uniqid() . "." . $file_ext;
    $upload_dir = "../uploads/";
    $file_path = $upload_dir . $new_name;

    if (move_uploaded_file($file_tmp, $file_path)) {
        $sql = "INSERT INTO dokumen_pembelajaran 
                (guru_id, mapel_id, kelas_id, judul, deskripsi, file_path, tipe_file, kurikulum) 
                VALUES ('$guru_id', '$mapel_id', '$kelas_id', '$judul', '$deskripsi', '$new_name', '$file_ext', '$kurikulum')";
        mysqli_query($conn, $sql);
        header("Location: upload.php?success=1");
        exit;
    } else {
        echo "<script>alert('Gagal upload file!');</script>";
    }
}

// ===== Update Dokumen =====
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kurikulum = mysqli_real_escape_string($conn, $_POST['kurikulum']);

    $update_file = "";
    if (!empty($_FILES['file']['name'])) {
        $file_name = $_FILES['file']['name'];
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_name = time() . "_" . uniqid() . "." . $file_ext;
        $upload_dir = "../uploads/";
        $file_path = $upload_dir . $new_name;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $update_file = ", file_path='$new_name', tipe_file='$file_ext'";
        }
    }

    $sql = "UPDATE dokumen_pembelajaran 
            SET judul='$judul', deskripsi='$deskripsi', kurikulum='$kurikulum' $update_file 
            WHERE id=$id AND guru_id=$guru_id";
    mysqli_query($conn, $sql);
    header("Location: upload.php?updated=1");
    exit;
}

// ===== Hapus Dokumen =====
if (isset($_POST['hapus'])) {
    $id = (int)$_POST['id'];

    // Hapus file fisik
    $q = mysqli_query($conn, "SELECT file_path FROM dokumen_pembelajaran WHERE id=$id AND guru_id=$guru_id");
    $f = mysqli_fetch_assoc($q);
    if ($f && file_exists("../uploads/".$f['file_path'])) {
        unlink("../uploads/".$f['file_path']);
    }

    // Hapus dari database
    mysqli_query($conn, "DELETE FROM dokumen_pembelajaran WHERE id=$id AND guru_id=$guru_id");
    header("Location: upload.php?deleted=1");
    exit;
}

// ===== Ambil Dokumen Guru (SETELAH proses CRUD) =====
$q = "SELECT d.*, k.nama_kelas, m.nama_mapel 
      FROM dokumen_pembelajaran d
      JOIN kelas k ON d.kelas_id = k.id
      JOIN mapel m ON d.mapel_id = m.id
      WHERE d.guru_id = $guru_id
      ORDER BY d.created_at DESC";
$docs = mysqli_query($conn, $q);

include "header.php";
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-upload"></i> Upload Dokumen Pembelajaran</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="bi bi-plus-circle"></i> Upload Dokumen
        </button>
    </div>

    <?php if (mysqli_num_rows($docs) > 0): ?>
        <div class="row g-3">
            <?php while ($row = mysqli_fetch_assoc($docs)) : ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($row['judul']) ?></h5>
                            <p class="card-text small text-muted">
                                <i class="bi bi-journal-bookmark"></i> <?= htmlspecialchars($row['nama_mapel']) ?> <br>
                                <i class="bi bi-building"></i> <?= htmlspecialchars($row['nama_kelas']) ?> <br>
                                <i class="bi bi-mortarboard"></i> <?= htmlspecialchars($row['kurikulum']) ?>
                            </p>
                            <p>
                                <a href="../uploads/<?= $row['file_path'] ?>" target="_blank" class="btn btn-sm btn-success">
                                    <i class="bi bi-download"></i> Download File
                                </a>
                            </p>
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
                                            <option value="Merdeka" <?= $row['kurikulum'] == 'Merdeka' ? 'selected' : '' ?>>Kurikulum Merdeka</option>
                                            <option value="K13" <?= $row['kurikulum'] == 'K13' ? 'selected' : '' ?>>Kurikulum 2013</option>
                                            <option value="Pembelajaran Mendalam" <?= $row['kurikulum'] == 'Pembelajaran Mendalam' ? 'selected' : '' ?>>Pembelajaran Mendalam</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>Ganti File (opsional)</label>
                                        <input type="file" name="file" class="form-control">
                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti</small>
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
                                    Yakin ingin menghapus dokumen <b><?= htmlspecialchars($row['judul']) ?></b>?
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
        <div class="alert alert-info">Belum ada dokumen yang diupload.</div>
    <?php endif; ?>
</div>

<!-- Modal Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" action="upload.php">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Kelas</label>
                        <select name="kelas_id" class="form-control" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php
                            mysqli_data_seek($result, 0);
                            $kelas_list = [];
                            while ($row = mysqli_fetch_assoc($result)) {
                                if (!in_array($row['kelas_id'], $kelas_list)) {
                                    $kelas_list[] = $row['kelas_id'];
                                    echo "<option value='{$row['kelas_id']}'>{$row['nama_kelas']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Mapel</label>
                        <select name="mapel_id" class="form-control" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php
                            mysqli_data_seek($result, 0);
                            $mapel_list = [];
                            while ($row = mysqli_fetch_assoc($result)) {
                                if (!in_array($row['mapel_id'], $mapel_list)) {
                                    $mapel_list[] = $row['mapel_id'];
                                    echo "<option value='{$row['mapel_id']}'>{$row['nama_mapel']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Kurikulum</label>
                        <select name="kurikulum" class="form-control" required>
                            <option value="Merdeka">Kurikulum Merdeka</option>
                            <option value="K13">Kurikulum 2013</option>
                            <option value="Pembelajaran Mendalam">Pembelajaran Mendalam</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>File</label>
                        <input type="file" name="file" class="form-control" required>
                        <small class="text-muted">Format: PDF, DOCX, PPTX</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="upload" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
