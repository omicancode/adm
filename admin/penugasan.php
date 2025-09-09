<?php
session_start();
require_once "../includes/config.php";

if (!isset($_SESSION['jabatan']) || $_SESSION['jabatan'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$guru = mysqli_query($conn, "SELECT * FROM guru WHERE jabatan='guru' ORDER BY nama");
$mapel = mysqli_query($conn, "SELECT * FROM mapel ORDER BY nama_mapel");
$kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas");

// tambah penugasan
if (isset($_POST['tambah'])) {
    $guru_id = (int) $_POST['guru_id'];
    $mapel_id = (int) $_POST['mapel_id'];
    $kelas_id = (int) $_POST['kelas_id'];

    $cek = mysqli_query($conn, "SELECT * FROM guru_mapel_kelas 
                                WHERE guru_id=$guru_id AND mapel_id=$mapel_id AND kelas_id=$kelas_id");
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($conn, "INSERT INTO guru_mapel_kelas (guru_id, mapel_id, kelas_id) 
                             VALUES ($guru_id, $mapel_id, $kelas_id)");
    }

    header("Location: penugasan.php");
    exit;
}

// hapus
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM guru_mapel_kelas WHERE id=$id");
    header("Location: penugasan.php");
    exit;
}

$result = mysqli_query($conn, "
    SELECT gmk.id, guru.nama AS guru, mapel.nama_mapel, kelas.nama_kelas
    FROM guru_mapel_kelas gmk
    JOIN guru ON gmk.guru_id = guru.id
    JOIN mapel ON gmk.mapel_id = mapel.id
    JOIN kelas ON gmk.kelas_id = kelas.id
    ORDER BY guru.nama, mapel.nama_mapel, kelas.nama_kelas
");

include "header.php";
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-people"></i> Penugasan Guru</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="bi bi-plus-circle"></i> Tambah Penugasan
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Guru</th>
                        <th>Mapel</th>
                        <th>Kelas</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['guru']) ?></td>
                        <td><?= htmlspecialchars($row['nama_mapel']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                        <td>
                            <a href="penugasan.php?hapus=<?= $row['id'] ?>" 
                               onclick="return confirm('Yakin hapus penugasan ini?')" 
                               class="btn btn-sm btn-danger">
                               <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Penugasan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <div class="col-md-4">
              <label class="form-label">Guru</label>
              <select name="guru_id" class="form-select" required>
                  <option value="">Pilih Guru</option>
                  <?php mysqli_data_seek($guru, 0); while($g = mysqli_fetch_assoc($guru)): ?>
                      <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nama']) ?></option>
                  <?php endwhile; ?>
              </select>
          </div>
          <div class="col-md-4">
              <label class="form-label">Mapel</label>
              <select name="mapel_id" class="form-select" required>
                  <option value="">Pilih Mapel</option>
                  <?php mysqli_data_seek($mapel, 0); while($m = mysqli_fetch_assoc($mapel)): ?>
                      <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama_mapel']) ?></option>
                  <?php endwhile; ?>
              </select>
          </div>
          <div class="col-md-4">
              <label class="form-label">Kelas</label>
              <select name="kelas_id" class="form-select" required>
                  <option value="">Pilih Kelas</option>
                  <?php mysqli_data_seek($kelas, 0); while($k = mysqli_fetch_assoc($kelas)): ?>
                      <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
                  <?php endwhile; ?>
              </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah" class="btn btn-success">
            <i class="bi bi-save"></i> Simpan
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
