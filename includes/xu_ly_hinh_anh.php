<?php
$upload_dir = __DIR__ . "/../images/";

if (!empty($_FILES['hinh_anh']['name'])) {

    $file_name = time() . "_" . basename($_FILES['hinh_anh']['name']);
    $target_file = $upload_dir . $file_name;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
        $hinh_anh = $file_name; // Trả về file mới
    } else {
        $error_msg = "⚠️ Không thể upload ảnh!";
    }
}
?>