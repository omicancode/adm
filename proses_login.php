<?php
session_start();
require_once "includes/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM guru WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['jabatan'] = $row['jabatan'];

            // redirect sesuai role
            if ($row['jabatan'] == "guru") {
                header("Location: guru/index.php");
            } elseif ($row['jabatan'] == "kepsek") {
                header("Location: kepsek/index.php");
            } elseif ($row['jabatan'] == "editor") {
                header("Location: editor/index.php");
            } else {
                header("Location: admin/index.php");
            } 
            exit;
        } else {
            $_SESSION['error'] = "Password salah!";
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan!";
    }
}
header("Location: login.php");
exit;
