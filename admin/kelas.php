<?php
session_start();
require_once "../includes/config.php";

// cek apakah sudah login dan role admin
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Tambah kelas
if (isset($_POST['tambah'])) {
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $sql = "INSERT INTO kelas (nama_kelas) VALUES ('$nama_kelas')";
    mysqli_query($conn, $sql);
    header("Location: kelas.php");
    exit;
}

// Edit kelas
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    mysqli_query($conn, "UPDATE kelas SET nama_kelas='$nama_kelas' WHERE id=$id");
    header("Location: kelas.php");
    exit;
}

// Hapus kelas
// Hapus kelas
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    // cek apakah kelas dipakai di tabel lain
    $cek = mysqli_query($conn, "SELECT * FROM guru_mapel_kelas WHERE kelas_id=$id");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Kelas ini masih dipakai di data guru_mapel_kelas, tidak bisa dihapus!'); window.location='kelas.php';</script>";
        exit;
    }

    mysqli_query($conn, "DELETE FROM kelas WHERE id=$id");
    header("Location: kelas.php");
    exit;
}


// Ambil semua data kelas
$result = mysqli_query($conn, "SELECT * FROM kelas ORDER BY id DESC");

include "header.php";
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-building"></i> Kelola Kelas</h2>
        <!-- Tombol Modal Tambah -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle"></i> Tambah Kelas
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Kelas</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                        <td class="text-center">
                            <!-- Tombol Edit -->
                            <button class="btn btn-sm btn-warning" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEdit<?= $row['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <!-- Tombol Hapus -->
                            <a href="kelas.php?hapus=<?= $row['id'] ?>" 
                               onclick="return confirm('Yakin hapus kelas ini?')" 
                               class="btn btn-sm btn-danger">
                               <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Kelas</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Kelas</label>
                                            <input type="text" name="nama_kelas" class="form-control" 
                                                   value="<?= htmlspecialchars($row['nama_kelas']) ?>" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" name="edit" class="btn btn-success">Simpan</button>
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
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Nama kelas" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
