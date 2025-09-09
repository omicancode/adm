<?php
session_start();
require_once "../includes/config.php";

// cek login admin
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Tambah AI
if (isset($_POST['tambah'])) {
    $nama_ai = mysqli_real_escape_string($conn, $_POST['nama_ai']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);

    // Upload gambar
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/ai/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
        $image = "uploads/ai/" . $fileName;
    }

    $sql = "INSERT INTO ai_tools (nama_ai, deskripsi, link, image) 
            VALUES ('$nama_ai', '$deskripsi', '$link', '$image')";
    mysqli_query($conn, $sql);
    header("Location: ai_tools.php");
    exit;
}

// Edit AI
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $nama_ai = mysqli_real_escape_string($conn, $_POST['nama_ai']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);

    // cek upload gambar baru
    $imageUpdate = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/ai/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
        $imagePath = "uploads/ai/" . $fileName;
        $imageUpdate = ", image='$imagePath'";
    }

    $sql = "UPDATE ai_tools SET 
                nama_ai='$nama_ai', 
                deskripsi='$deskripsi', 
                link='$link'
                $imageUpdate 
            WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: ai_tools.php");
    exit;
}

// Hapus AI
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    // hapus gambar jika ada
    $res = mysqli_query($conn, "SELECT image FROM ai_tools WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if ($row['image'] && file_exists("../" . $row['image'])) {
        unlink("../" . $row['image']);
    }

    mysqli_query($conn, "DELETE FROM ai_tools WHERE id=$id");
    header("Location: ai_tools.php");
    exit;
}

// Ambil semua data
$result = mysqli_query($conn, "SELECT * FROM ai_tools ORDER BY id DESC");

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-robot"></i> Kelola AI Tools</h2>

    <!-- Tombol tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-circle"></i> Tambah AI
    </button>

    <!-- Tabel daftar AI -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Logo</th>
                        <th>Nama AI</th>
                        <th>Deskripsi</th>
                        <th>Link</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if($row['image']): ?>
                                <img src="../<?= $row['image'] ?>" alt="logo" width="50" class="rounded">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['nama_ai']) ?></td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                        <td>
                            <?php if($row['link']): ?>
                                <a href="<?= htmlspecialchars($row['link']) ?>" target="_blank" class="btn btn-sm btn-info">
                                    <i class="bi bi-box-arrow-up-right"></i> Kunjungi
                                </a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Edit -->
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <!-- Hapus -->
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapusModal<?= $row['id'] ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit AI Tool</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="mb-3">
                                            <label>Nama AI</label>
                                            <input type="text" name="nama_ai" class="form-control" value="<?= htmlspecialchars($row['nama_ai']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Deskripsi</label>
                                            <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label>Link</label>
                                            <input type="url" name="link" class="form-control" value="<?= htmlspecialchars($row['link']) ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label>Logo AI (opsional)</label><br>
                                            <?php if($row['image']): ?>
                                                <img src="../<?= $row['image'] ?>" width="80" class="mb-2 rounded"><br>
                                            <?php endif; ?>
                                            <input type="file" name="image" class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="edit" class="btn btn-warning">Simpan</button>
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
                                        <h5 class="modal-title text-danger">Hapus AI Tool</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        Yakin ingin menghapus <b><?= htmlspecialchars($row['nama_ai']) ?></b>?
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
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah AI Tool</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama AI</label>
                        <input type="text" name="nama_ai" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Link</label>
                        <input type="url" name="link" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Logo AI (opsional)</label>
                        <input type="file" name="image" class="form-control">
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
