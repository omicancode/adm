<?php
if ($_FILES['file']['name']) {
    $file_name = $_FILES['file']['name'];
    $tmp_name = $_FILES['file']['tmp_name'];
    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $new_name = time() . "_" . uniqid() . "." . $ext;
    $upload_dir = "../uploads/artikel/";
    $file_path = $upload_dir . $new_name;

    if (move_uploaded_file($tmp_name, $file_path)) {
        echo "../uploads/artikel/" . $new_name;
    } else {
        http_response_code(400);
        echo "Gagal upload gambar.";
    }
}
