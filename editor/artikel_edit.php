<?php
session_start();
require_once "../includes/config.php";

// Cek login & role
if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'editor') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: artikel.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data artikel
$q = mysqli_query($conn, "SELECT * FROM artikel WHERE id=$id");
$artikel = mysqli_fetch_assoc($q);

if (!$artikel) {
    header("Location: artikel.php?error=notfound");
    exit;
}

// Update artikel
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $update_gambar = "";
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $new_name = time() . "_" . uniqid() . "." . $ext;
        $upload_dir = "../uploads/artikel/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $new_name)) {
            // Hapus gambar lama
            if ($artikel['gambar'] && file_exists($upload_dir . $artikel['gambar'])) {
                unlink($upload_dir . $artikel['gambar']);
            }
            $update_gambar = ", gambar='$new_name'";
        }
    }

    $sql = "UPDATE artikel SET judul='$judul', isi='$isi' $update_gambar WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: artikel.php?updated=1");
        exit;
    } else {
        header("Location: artikel.php?error=updatefail");
        exit;
    }
}

include "header.php";
?>

<div class="container">
    <h2 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Artikel</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Judul Artikel</label>
            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($artikel['judul']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Gambar Cover</label><br>
            <?php if ($artikel['gambar']): ?>
                <img src="../uploads/artikel/<?= htmlspecialchars($artikel['gambar']) ?>" class="img-thumbnail mb-2" style="max-height:120px;">
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti</small>
        </div>
        <div class="mb-3">
            <label>Isi Artikel</label>
            <textarea id="summernote" name="isi"><?= htmlspecialchars($artikel['isi']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update</button>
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
