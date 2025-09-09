<?php
// /guru/ai.php
session_start();
require_once "../includes/config.php";

// pastikan login (boleh dibatasi hanya untuk guru jika mau)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

include "header.php";
?>

<div class="container mt-4">
    <div class="row mb-3 align-items-center">
        <div class="col-12 col-md-6">
            <h2 class="h4 mb-1"><i class="bi bi-robot"></i> Referensi AI untuk Guru</h2>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <small class="text-muted">Daftar AI & penjelasan singkat — diisi oleh admin</small>
        </div>
    </div>

    <?php
    $res = mysqli_query($conn, "SELECT * FROM ai_tools ORDER BY id DESC");
    if (!$res || mysqli_num_rows($res) == 0): ?>
        <div class="alert alert-secondary">Belum ada daftar AI. Hubungi admin untuk menambahkan.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php while ($row = mysqli_fetch_assoc($res)): 
                $imgPath = !empty($row['image']) ? '../'.htmlspecialchars($row['image']) : null;
                $nama = htmlspecialchars($row['nama_ai']);
                $des = htmlspecialchars($row['deskripsi']);
                $link = htmlspecialchars($row['link']);
            ?>
                <div class="col-sm-6 col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="d-flex align-items-center p-3 gap-3">
                            <?php if ($imgPath): ?>
                                <img src="<?= $imgPath ?>" alt="<?= $nama ?>" style="width:72px;height:72px;object-fit:cover;border-radius:8px;">
                            <?php else: ?>
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="width:72px;height:72px;font-weight:600;color:#6c757d;">
                                     AI
                                </div>
                            <?php endif; ?>

                            <div class="flex-fill">
                                <h5 class="mb-1" style="font-size:1rem;"><?= $nama ?></h5>
                                <p class="mb-2 text-muted small" style="line-height:1.15;">
                                    <?= (strlen($des) > 180) ? substr($des,0,180)."..." : $des ?>
                                </p>
                                <?php if (!empty($link)): ?>
                                    <a href="<?= $link ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-box-arrow-up-right"></i> Buka
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Tanpa link</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>
