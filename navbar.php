<?php
// navbar.php
?>
<nav class="bg-white shadow-md fixed w-full z-10 top-0">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-14">
    <a href="index.php" class="text-blue-600 font-bold text-lg">📘 AdminGuru</a>
    <div class="space-x-6 hidden md:block">
      <a href="index.php" class="text-gray-700 hover:text-blue-600 transition">Home</a>
      <a href="#tentang" class="text-gray-700 hover:text-blue-600 transition">Tentang</a>
      <a href="login.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">Login</a>
    </div>
    <!-- Mobile menu button -->
    <button id="menuBtn" class="md:hidden text-gray-700 focus:outline-none text-2xl">
      ☰
    </button>
  </div>
  <!-- Mobile menu -->
  <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200 px-4 py-2">
    <a href="index.php" class="block py-2 text-gray-700 hover:text-blue-600">Home</a>
    <a href="#tentang" class="block py-2 text-gray-700 hover:text-blue-600">Tentang</a>
    <a href="login.php" class="block py-2 text-blue-600 font-semibold">Login</a>
  </div>
</nav>

<script>
  const menuBtn = document.getElementById('menuBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  menuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });
</script>
