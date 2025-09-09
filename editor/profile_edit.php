<?php
session_start();
require_once "../includes/config.php";

if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'editor') {
    header("Location: ../login.php");
    exit;
}

$id = (int)$_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM profile WHERE id=$id");
$profil = mysqli_fetch_assoc($q);

if (!$profil) {
    die("Profil tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $update_gambar = "";
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $new_name = time() . "_" . uniqid() . "." . $ext;
        $upload_dir = "../uploads/profile/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir.$new_name)) {
            // hapus file lama
            if ($profil['gambar'] && file_exists($upload_dir.$profil['gambar'])) {
                unlink($upload_dir.$profil['gambar']);
            }
            $update_gambar = ", gambar='$new_name'";
        }
    }

    $sql = "UPDATE profile 
            SET kategori='$kategori', judul='$judul', isi='$isi' $update_gambar 
            WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: profile.php?updated=1");
        exit;
    } else {
        echo "<script>alert('Gagal update profil!');</script>";
    }
}

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-pencil"></i> Edit Profil</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="visi_misi" <?= $profil['kategori']=='visi_misi'?'selected':'' ?>>Visi & Misi</option>
                <option value="sejarah" <?= $profil['kategori']=='sejarah'?'selected':'' ?>>Sejarah</option>
                <option value="sambutan" <?= $profil['kategori']=='sambutan'?'selected':'' ?>>Sambutan Kepala Sekolah</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($profil['judul']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Gambar (opsional)</label><br>
            <?php if ($profil['gambar']): ?>
                <img src="../uploads/profile/<?= $profil['gambar'] ?>" width="150" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control">
        </div>
        <div class="mb-3">
            <label>Isi</label>
            <textarea id="summernote" name="isi"><?= htmlspecialchars($profil['isi']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update</button>
        <a href="profile.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<!-- jQuery + Summernote -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 300
    });
});
</script>

<?php include "footer.php"; ?>
