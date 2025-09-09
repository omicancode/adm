<?php
include "header.php";
require_once "../includes/config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nip      = mysqli_real_escape_string($conn, $_POST['nip']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jabatan  = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    // validasi password
    if ($password !== $password2) {
        $_SESSION['error'] = "Password dan Ulangi Password tidak sama!";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // upload foto (boleh kosong)
        $foto = "";
        if (!empty($_FILES['foto']['name'])) {
            $targetDir = "../uploads/guru/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $foto = time() . "_" . basename($_FILES['foto']['name']);
            move_uploaded_file($_FILES['foto']['tmp_name'], $targetDir . $foto);
        }

        $sql = "INSERT INTO guru (nama, username, nip, email, password, jabatan, no_hp, alamat, foto) 
                VALUES ('$nama','$username','$nip','$email','$passwordHash','$jabatan','$no_hp','$alamat','$foto')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Guru berhasil ditambahkan!";
            header("Location: guru.php");
            exit;
        } else {
            $_SESSION['error'] = "Gagal menambahkan guru: " . mysqli_error($conn);
        }
    }
}
?>

<div class="container" style="max-width:700px;">
    <h4 class="mb-3"><i class="bi bi-person-plus"></i> Tambah Guru</h4>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger py-2"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jabatan</label>
                <select name="jabatan" class="form-select" required>
                    <option value="guru">Guru</option>
                    <option value="kepsek">Kepala Sekolah</option>
                    <option value="editor">editor</option>
                    
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2"></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Ulangi Password</label>
                <div class="input-group">
                    <input type="password" name="password2" id="password2" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password2', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto (Opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
            <a href="guru.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector("i");
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}
</script>

<?php include "../includes/footer.php"; ?>
