<?php 
$page_title = 'Đăng Nhập Hệ Thống';
// Kiểm tra nếu người dùng nhấn nút Đăng nhập
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require ('includes/connect.php'); 
    $errors = array();
    
    // Kiểm tra Email
    if (empty($_POST['email'])) {
        $errors[] = 'Vui lòng nhập Email.';
    } else {
        $e = mysqli_real_escape_string($conn, trim($_POST['email']));
    }
    
    // Kiểm tra Mật khẩu
    if (empty($_POST['pass'])) {
        $errors[] = 'Vui lòng nhập Mật khẩu.';
    } else {
        $p = mysqli_real_escape_string($conn, trim($_POST['pass']));
    }
    
    if (empty($errors)) { 
        // Truy vấn kiểm tra đăng nhập
        $q = "SELECT Ma_nguoi_dung, Ho, Ten, Quyen FROM nguoi_dung WHERE Email='$e' AND Mat_khau=SHA1('$p')";      
        $r = @mysqli_query($conn, $q); 
        
        if (mysqli_num_rows($r) == 1) {
            $row = mysqli_fetch_array($r, MYSQLI_ASSOC);
            
            // 1. Lưu Session
            session_start();
            $_SESSION['user_id'] = $row['Ma_nguoi_dung'];
            $_SESSION['first_name'] = $row['Ten'];
            $_SESSION['user_role'] = $row['Quyen'];
            
            mysqli_close($conn); 
            header("Location: admin_quan_ly_noi_that.php");

            // 2. KIỂM TRA QUYỀN VÀ CHUYỂN HƯỚNG
            // if ($row['Quyen'] == 1) {
            //     // --- TRƯỜNG HỢP LÀ ADMIN ---
            //     // Chuyển thẳng vào trang quản lý
                // header("Location: admin_quan_ly_noi_that.php");
            //     exit();
            // } else {
            //     // --- TRƯỜNG HỢP LÀ KHÁCH HÀNG (QUYỀN 0) ---
            //     // Dùng JavaScript để hiện thông báo rồi mới về trang chủ
            //     echo '<script type="text/javascript">
            //             alert("Đăng nhập thành công! Tuy nhiên tài khoản của bạn không có quyền truy cập trang Quản trị Admin.");
            //             window.location.href = "index.php";
            //           </script>';
            //     // Dùng exit để đảm bảo code dừng lại chờ JS chạy
            //     exit();
            // }
            
        } else { 
            $errors[] = 'Email hoặc Mật khẩu không đúng!';
        }
    } 
    mysqli_close($conn); 
} 
?>

<div style="max-width: 400px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
    <h1 style="text-align: center; color: #333;">Đăng Nhập</h1>

    <?php
    if (!empty($errors)) {
        echo '<p style="color:red; font-weight:bold;">Lỗi:</p>';
        foreach ($errors as $msg) {
            echo "<p style='color:red'>- $msg</p>";
        }
    }
    ?>

    <form action="login.php" method="post">
        <p>
            <label>Email:</label><br>
            <input type="text" name="email" style="width: 100%; padding: 8px;" value="<?php if (isset($_POST['email'])) echo $_POST['email']; ?>">
        </p>
        <p>
            <label>Mật khẩu:</label><br>
            <input type="password" name="pass" style="width: 100%; padding: 8px;">
        </p>
        <p style="text-align: center;">
            <input type="submit" name="submit" value="Đăng Nhập" style="padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer;">
        </p>
    </form>
</div>