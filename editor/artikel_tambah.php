<?php
session_start();
require_once "../includes/config.php";

// Cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'editor') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $penulis_id = $_SESSION['user_id'];

    // Proses upload cover gambar (opsional)
    $gambar = NULL;
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $new_name = time() . "_" . uniqid() . "." . $ext;
        $upload_dir = "../uploads/artikel/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $new_name)) {
            $gambar = $new_name;
        }
    }

    // Simpan ke DB
    $sql = "INSERT INTO artikel (judul, isi, gambar, penulis_id) 
            VALUES ('$judul', '$isi', " . ($gambar ? "'$gambar'" : "NULL") . ", '$penulis_id')";
    if (mysqli_query($conn, $sql)) {
        header("Location: artikel.php?success=1");
        exit;
    } else {
        echo "<script>alert('Gagal simpan artikel!');</script>";
    }
}

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-journal-plus"></i> Tambah Artikel</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Judul Artikel</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Gambar Cover (opsional)</label>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Format disarankan: JPG, PNG</small>
        </div>
        <div class="mb-3">
            <label>Isi Artikel</label>
            <textarea id="summernote" name="isi"></textarea>
        </div>
        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
        <a href="artikel.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Summernote -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function() {
    $('#summernote').summernote({
    placeholder: 'Tulis artikel di sini...',
    tabsize: 2,
    height: 300,
    callbacks: {
        onImageUpload: function(files) {
            let data = new FormData();
            data.append("file", files[0]);
            $.ajax({
                url: 'upload_image.php',
                method: 'POST',
                data: data,
                contentType: false,
                processData: false,
                success: function(url) {
                    $('#summernote').summernote('insertImage', url);
                }
            });
        },
        onMediaDelete: function(target) {
            let imageUrl = target[0].src;
            $.ajax({
                url: 'delete_image.php',
                method: 'POST',
                data: {src: imageUrl},
                success: function(res) {
                    console.log("Gambar dihapus:", res);
                }
            });
        }
    }
});

});
</script>

<?php include "footer.php"; ?>
