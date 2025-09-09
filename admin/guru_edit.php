<?php
include "../includes/header.php";
require_once "../includes/config.php";

if (!isset($_GET['id'])) {
    header("Location: guru.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data guru
$result = mysqli_query($conn, "SELECT * FROM guru WHERE id=$id AND jabatan='guru'");
if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Guru tidak ditemukan!";
    header("Location: guru.php");
    exit;
}

$guru = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nip      = mysqli_real_escape_string($conn, $_POST['nip']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    $updatePass = "";
    if (!empty($password)) {
        if ($password !== $password2) {
            $_SESSION['error'] = "Password dan Ulangi Password tidak sama!";
        } else {
            $updatePass = ", password='" . password_hash($password, PASSWORD_DEFAULT) . "'";
        }
    }

    // Upload foto
    $foto = $guru['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "../uploads/guru/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $foto = time() . "_" . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $targetDir . $foto);
    }

    if (!isset($_SESSION['error'])) {
        $sql = "UPDATE guru SET 
                nama='$nama', username='$username', nip='$nip', email='$email', 
                no_hp='$no_hp', alamat='$alamat', foto='$foto' $updatePass
                WHERE id=$id AND jabatan='guru'";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Data guru berhasil diperbarui!";
            header("Location: guru.php");
            exit;
        } else {
            $_SESSION['error'] = "Gagal update guru: " . mysqli_error($conn);
        }
    }
}
?>

<div class="container" style="max-width:700px;">
    <h4 class="mb-3"><i class="bi bi-pencil-square"></i> Edit Guru</h4>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger py-2"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($guru['nama']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($guru['username']); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control" value="<?= htmlspecialchars($guru['nip']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($guru['email']); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($guru['no_hp']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($guru['jabatan']); ?>" readonly>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($guru['alamat']); ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password Baru</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Ulangi Password</label>
                <div class="input-group">
                    <input type="password" name="password2" id="password2" class="form-control">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password2', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto (Opsional)</label><br>
            <?php if (!empty($guru['foto'])): ?>
                <img src="../uploads/guru/<?= $guru['foto']; ?>" style="width:70px;height:70px;" class="img-thumbnail mb-2">
            <?php endif; ?>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Perubahan</button>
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
