<?php
session_start();
function kiemTraQuyen($role_can_co) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Bạn chưa đăng nhập!'); window.location.href='login.php';</script>";
        exit();
    }

    if ($_SESSION['user_role'] != 1) {
        echo "<script>alert('Bạn không có quyền thực hiện hành động này!'); history.back();</script>";
        exit();
    }
}
?>
