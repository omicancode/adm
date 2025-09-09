<?php
if (isset($_POST['src'])) {
    $src = $_POST['src'];

    // pastikan hanya dari folder artikel
    $path = parse_url($src, PHP_URL_PATH);
    $file = ".." . $path;

    if (file_exists($file)) {
        unlink($file);
        echo "deleted";
    } else {
        echo "not found";
    }
}
