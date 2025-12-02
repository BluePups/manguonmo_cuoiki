<?php # Script 9.7 - password.php
require 'includes/login_check.php';
// Trang này cho phép người dùng đổi mật khẩu
$current_page = 'doimatkhau';
$page_title = 'Đổi Mật Khẩu';

include (__DIR__ . '/includes/header.php'); 

// Kiểm tra xem form đã được submit chưa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    require ('includes/connect.php'); // Kết nối đến CSDL 
        
    $errors = array(); // Khởi tạo mảng lỗi
    
    // Kiểm tra Email:
    if (empty($_POST['email'])) {
        $errors[] = 'Bạn quên nhập địa chỉ email.';
    } else {
        $e = mysqli_real_escape_string($conn, trim($_POST['email']));
    }

    // Kiểm tra mật khẩu hiện tại:
    if (empty($_POST['pass'])) {
        $errors[] = 'Bạn quên nhập mật khẩu hiện tại.';
    } else {
        $p = mysqli_real_escape_string($conn, trim($_POST['pass']));
    }

    // Kiểm tra mật khẩu mới và xác nhận mật khẩu mới:
    if (!empty($_POST['pass1'])) {
        if ($_POST['pass1'] != $_POST['pass2']) {
            $errors[] = 'Mật khẩu mới và mật khẩu xác nhận không khớp.';
        } else {
            $np = mysqli_real_escape_string($conn, trim($_POST['pass1']));
        }
    } else {
        $errors[] = 'Bạn quên nhập mật khẩu mới.';
    }
    
    if (empty($errors)) { // Nếu không có lỗi nhập liệu 

        // Kiểm tra xem Email và Mật khẩu cũ có đúng trong CSDL không
        // Lưu ý: Tên bảng là 'nguoi_dung', cột là 'Email' và 'Mat_khau'
        $q = "SELECT Ma_nguoi_dung FROM nguoi_dung WHERE (Email='$e' AND Mat_khau=SHA1('$p') )";
        $r = @mysqli_query($conn, $q);
        $num = @mysqli_num_rows($r);
        
        if ($num == 1) { // Tìm thấy tài khoản khớp
    
            // Lấy Ma_nguoi_dung:
            $row = mysqli_fetch_array($r, MYSQLI_NUM);

            // Tạo câu lệnh UPDATE:
            $q = "UPDATE nguoi_dung SET Mat_khau=SHA1('$np') WHERE Ma_nguoi_dung=$row[0]";     
            $r = @mysqli_query($conn, $q);
            
            if (mysqli_affected_rows($conn) == 1) { // Nếu chạy thành công

                // In thông báo thành công
                echo '<h1>Thành công!</h1>
                <p>Mật khẩu của bạn đã được cập nhật.</p><p><br /></p>';    

            } else { // Nếu không chạy thành công (có thể do lỗi hệ thống hoặc update không thay đổi gì)

                // Thông báo lỗi công khai:
                echo '<h1>Lỗi Hệ Thống</h1>
                <p class="error">Mật khẩu không thể thay đổi do lỗi hệ thống. Xin lỗi vì sự bất tiện này.</p>'; 
    
                // Thông báo debug:
                echo '<p>' . mysqli_error($conn) . '<br /><br />Query: ' . $q . '</p>';
    
            }

            mysqli_close($conn); // Đóng kết nối CSDL

            include (__DIR__ . '/includes/footer.php'); 
            exit();
                
        } else { // Email hoặc mật khẩu cũ không đúng
            echo '<h1>Lỗi!</h1>
            <p class="error">Địa chỉ email và mật khẩu hiện tại không khớp với dữ liệu lưu trữ.</p>';
        }
        
    } else { // Báo cáo các lỗi nhập liệu

        echo '<h1>Lỗi!</h1>
        <p class="error">Đã xảy ra các lỗi sau:<br />';
        foreach ($errors as $msg) { // In từng lỗi
            echo " - $msg<br />\n";
        }
        echo '</p><p>Vui lòng thử lại.</p><p><br /></p>';
    
    } // Kết thúc if (empty($errors))

    mysqli_close($conn); // Đóng kết nối CSDL
        
} // Kết thúc điều kiện Submit
?>

<div class="form-box">
    <h1>Đổi Mật Khẩu</h1>
    <form action="password.php" method="post">

        <p>Địa chỉ Email:
            <input type="text" name="email" maxlength="60"
            value="<?php if(isset($_POST['email'])) echo $_POST['email']; ?>">
        </p>

        <p>Mật khẩu hiện tại:
            <input type="password" name="pass" maxlength="20">
        </p>

        <p>Mật khẩu mới:
            <input type="password" name="pass1" maxlength="20">
        </p>

        <p>Nhập lại mật khẩu mới:
            <input type="password" name="pass2" maxlength="20">
        </p>

        <p><input type="submit" name="submit" value="Đổi Mật Khẩu"></p>
    </form>
</div>


<?php include (__DIR__ . '/includes/footer.php'); ?>