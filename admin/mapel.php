<?php
session_start();
require_once "../includes/config.php";

// cek apakah sudah login dan role admin
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Tambah mapel
if (isset($_POST['tambah'])) {
    $nama_mapel = mysqli_real_escape_string($conn, $_POST['nama_mapel']);
    $sql = "INSERT INTO mapel (nama_mapel) VALUES ('$nama_mapel')";
    mysqli_query($conn, $sql);
    header("Location: mapel.php");
    exit;
}

// Edit mapel
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $nama_mapel = mysqli_real_escape_string($conn, $_POST['nama_mapel']);
    $sql = "UPDATE mapel SET nama_mapel='$nama_mapel' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: mapel.php");
    exit;
}

// Hapus mapel via POST (modal)
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    // Cek relasi di guru_mapel_kelas
    $cek = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM guru_mapel_kelas WHERE mapel_id=$id");
    $data = mysqli_fetch_assoc($cek);

    if ($data && (int)$data['jml'] > 0) {
        $_SESSION['error'] = "Tidak bisa menghapus mapel karena masih terhubung ke penugasan guru ({$data['jml']} data).";
    } else {
        if (mysqli_query($conn, "DELETE FROM mapel WHERE id=$id")) {
            $_SESSION['success'] = "Mapel berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus mapel: " . mysqli_error($conn);
        }
    }

    header("Location: mapel.php");
    exit;
}



// Ambil semua data mapel
$result = mysqli_query($conn, "SELECT * FROM mapel ORDER BY id DESC");

include "header.php";
?>
<?php if (!empty($_SESSION['success'])): ?>
  <div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= $_SESSION['success']; unset($_SESSION['success']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
  <div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
<?php endif; ?>


<div class="container">
    <h2 class="mb-4"><i class="bi bi-journal-bookmark"></i> Kelola Mata Pelajaran</h2>

    <!-- Tombol tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-circle"></i> Tambah Mapel
    </button>

    <!-- Tabel daftar mapel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Mapel</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_mapel']) ?></td>
                        <td>
                            <!-- Tombol Edit -->
                            <button 
                                class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal<?= $row['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <!-- Tombol Hapus -->
                            <button 
                                class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#hapusModal<?= $row['id'] ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Mapel</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="mb-3">
                                            <label>Nama Mapel</label>
                                            <input type="text" name="nama_mapel" class="form-control" value="<?= htmlspecialchars($row['nama_mapel']) ?>" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="edit" class="btn btn-warning">Simpan Perubahan</button>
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
                                        <h5 class="modal-title text-danger">Hapus Mapel</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        Yakin ingin menghapus mapel <b><?= htmlspecialchars($row['nama_mapel']) ?></b>?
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
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Mapel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Mapel</label>
                        <input type="text" name="nama_mapel" class="form-control" placeholder="Nama mata pelajaran" required>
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
