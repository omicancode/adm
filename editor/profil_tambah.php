<?php
session_start();
require_once "../includes/config.php";

// Cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'editor') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipe  = mysqli_real_escape_string($conn, $_POST['tipe']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);

    $sql = "INSERT INTO profil_sekolah (tipe, judul, isi) VALUES ('$tipe', '$judul', '$isi')";
    if (mysqli_query($conn, $sql)) {
        header("Location: profil.php?success=1");
        exit;
    } else {
        echo "<script>alert('Gagal simpan profil!');</script>";
    }
}

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-journal-plus"></i> Tambah Konten Profil</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Tipe Konten</label>
            <select name="tipe" class="form-control" required>
                <option value="visi_misi">Visi & Misi</option>
                <option value="sambutan">Sambutan Kepala Sekolah</option>
                <option value="sejarah">Sejarah Singkat</option>
                <option value="profil">Profil Sekolah</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Isi Konten</label>
            <textarea id="summernote" name="isi"></textarea>
        </div>
        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
        <a href="profil.php" class="btn btn-secondary">Kembali</a>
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
        placeholder: 'Tulis konten profil di sini...',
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
