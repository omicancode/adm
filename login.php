<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Administrasi Guru</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-50 to-indigo-100 flex flex-col min-h-screen">

  <!-- Navbar -->
  <!-- Navbar Include -->
  <?php include 'navbar.php'; ?>

  <!-- Halaman Utama (Login Card) -->
  <main class="flex-1 flex items-center justify-center px-4">
    <div class="bg-white shadow-lg rounded-xl w-full max-w-md p-8 mt-6">
      <!-- Logo / Judul -->
      <div class="text-center mb-6">
        <div class="text-4xl text-blue-600 mb-2">📘</div>
        <h1 class="text-2xl font-bold text-gray-800">Login AdminGuru</h1>
        <p class="text-gray-500 text-sm">Masuk untuk melanjutkan</p>
      </div>

      <!-- Form Login -->
      <form action="proses_login.php" method="POST" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input type="text" name="username" required 
                 class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" 
                 placeholder="nama@email.com">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input type="password" name="password" required 
                 class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" 
                 placeholder="••••••••">
        </div>
        <button type="submit" 
                class="w-full bg-blue-600 text-white py-2 rounded-lg shadow hover:bg-blue-700 hover:scale-105 transition transform">
          Masuk
        </button>
      </form>
      <?php if (isset($_SESSION['error'])): ?>
   <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>
      <!-- Tambahan -->
      <div class="text-center mt-6">
        <p class="text-sm text-gray-500">Belum punya akun? <a href="register.php" class="text-blue-600 hover:underline">Daftar</a></p>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-gray-300 py-4 text-center">
    <p>© <?= date('Y'); ?> AdminGuru. Dibuat dengan ❤️ untuk Pendidikan.</p>
  </footer>

  <!-- Script mobile menu -->
  <script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
  </script>

</body>
</html>
