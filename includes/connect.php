<?php
// File: BaiTapLon/connect.php
// Kết nối CSDL ql_noithat
$conn = mysqli_connect('localhost', 'root', '', 'quanly_noithat');

if (!$conn) {
    die('Không thể kết nối đến CSDL: ' . mysqli_connect_error());
}

// Thiết lập font chữ tiếng Việt
mysqli_set_charset($conn, 'utf8');
?>