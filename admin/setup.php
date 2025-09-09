<?php
require_once "../includes/config.php";

// Data admin default
$username = "admin";
$password_plain = "admin123"; // password default
$hashed_password = password_hash($password_plain, PASSWORD_DEFAULT);

// Cek apakah sudah ada admin
$check = mysqli_query($conn, "SELECT * FROM guru WHERE username='$username' LIMIT 1");

if (mysqli_num_rows($check) > 0) {
    echo "⚠️ Admin sudah ada. Username: $username<br>";
    echo "Gunakan password yang sudah tersimpan di database.";
} else {
    $sql = "INSERT INTO guru (nama, username, nip, email, password, jabatan, mapel_spesialisasi, no_hp, alamat, foto) 
            VALUES (
                'Administrator',
                '$username',
                '-',
                'admin@sekolah.com',
                '$hashed_password',
                'admin',
                '-',
                '-',
                'Sistem',
                NULL
            )";

    if (mysqli_query($conn, $sql)) {
        echo "✅ Admin berhasil dibuat.<br>";
        echo "Username: <b>$username</b><br>";
        echo "Password: <b>$password_plain</b>";
    } else {
        echo "❌ Gagal membuat admin: " . mysqli_error($conn);
    }
}
