<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administrasi Guru</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col min-h-screen">

  <!-- Navbar Include -->
  <?php include 'navbar.php'; ?>

  <!-- Hero -->
  <section class="flex-1 flex items-center justify-center text-center px-6 bg-gradient-to-r from-blue-50 to-indigo-100 pt-20">
    <div class="max-w-2xl">
      <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 mb-4 leading-tight">
        Administrasi Guru <br class="hidden md:block"/> Era Digital
      </h1>
      <p class="text-gray-600 max-w-xl mx-auto mb-6">
        Kelola dokumen pembelajaran, bagikan link ujian interaktif, 
        dan monitoring aktivitas guru lebih mudah dalam satu aplikasi modern.
      </p>
      <a href="login.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow-lg hover:scale-105 hover:bg-blue-700 transition transform inline-block">
        🚀 Mulai Sekarang
      </a>
    </div>
  </section>

  <!-- Fitur Utama -->
  <section id="fitur" class="py-12 px-6 bg-white">
    <div class="max-w-6xl mx-auto">
      <h2 class="text-2xl font-bold text-center text-gray-800 mb-10">Fitur Utama</h2>
      <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg transition">
          <div class="text-blue-600 text-3xl mb-3">📂</div>
          <h3 class="font-semibold text-lg mb-2">Upload Dokumen</h3>
          <p class="text-gray-600 text-sm">Guru dapat mengunggah RPP, Modul Ajar, Silabus, dan dokumen penting lainnya dengan mudah.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg transition">
          <div class="text-green-600 text-3xl mb-3">🔗</div>
          <h3 class="font-semibold text-lg mb-2">Tambah Link Ujian</h3>
          <p class="text-gray-600 text-sm">Integrasi dengan Kahoot, Quizizz, atau platform lain untuk mendukung pembelajaran interaktif.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg transition">
          <div class="text-indigo-600 text-3xl mb-3">📊</div>
          <h3 class="font-semibold text-lg mb-2">Monitoring Kepala Sekolah</h3>
          <p class="text-gray-600 text-sm">Kepala sekolah dapat memantau guru yang telah melengkapi administrasi secara real-time.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Tentang -->
  <section id="tentang" class="bg-gray-50 py-12 px-6">
    <div class="max-w-4xl mx-auto text-center">
      <h2 class="text-2xl font-bold text-gray-800 mb-4">Tentang Aplikasi</h2>
      <p class="text-gray-600 leading-relaxed">
        AdminGuru adalah solusi digital untuk memudahkan guru dalam mengelola administrasi pembelajaran. 
        Dibangun dengan tampilan modern, ringan, dan bisa diakses dari perangkat apa saja.
      </p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-800 text-gray-300 py-4 text-center">
    <p>© <?= date('Y'); ?> AdminGuru. Dibuat dengan ❤️ untuk Pendidikan.</p>
  </footer>

</body>
</html>
