<?php # register.php
require_once 'includes/rule_check.php';
kiemTraQuyen(1);
// Script này thực hiện câu lệnh INSERT để thêm bản ghi vào bảng nguoi_dung
$current_page = 'dangky';
$page_title = 'Đăng Ký Tài Khoản';
// Dùng __DIR__ để lấy đường dẫn chính xác đến header
include (__DIR__ . '/includes/header.php'); 

// Check for form submission:
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    require ('includes/connect.php'); // Kết nối đến CSDL (nằm cùng thư mục BaiTapLon)
        
    $errors = array(); // Initialize an error array.
    
    // 1. Kiểm tra Họ (Thay cho Last Name)
    if (empty($_POST['ho'])) {
        $errors[] = 'Bạn quên nhập Họ.';
    } else {
        $ln = mysqli_real_escape_string($conn, trim($_POST['ho']));
    }
    
    // 2. Kiểm tra Tên (Thay cho First Name)
    if (empty($_POST['ten'])) {
        $errors[] = 'Bạn quên nhập Tên.';
    } else {
        $fn = mysqli_real_escape_string($conn, trim($_POST['ten']));
    }
    
    // 3. Kiểm tra Email
    if (empty($_POST['email'])) {
        $errors[] = 'Bạn quên nhập Email.';
    } else {
        $e = mysqli_real_escape_string($conn, trim($_POST['email']));
    }
    
    // 4. Kiểm tra Mật khẩu và xác nhận mật khẩu
    if (!empty($_POST['pass1'])) {
        if ($_POST['pass1'] != $_POST['pass2']) {
            $errors[] = 'Mật khẩu nhập lại không khớp.';
        } else {
            $p = mysqli_real_escape_string($conn, trim($_POST['pass1']));
        }
    } else {
        $errors[] = 'Bạn quên nhập mật khẩu.';
    }
    // 5. Quyền Admin (true/false)
    if (isset($_POST['is_admin'])) {
        $is_admin = 1;   // TRUE
    } else {
        $is_admin = 0;   // FALSE
    }

    if (empty($errors)) { // Nếu không có lỗi nào (If everything's OK)
    
        // Đăng ký user vào database...
        // Mặc định Quyen = 0 (Khách hàng)
        
        // Make the query:
        // Lưu ý: Sử dụng hàm SHA1() để mã hóa mật khẩu theo đúng template bạn yêu cầu
        $q = "INSERT INTO nguoi_dung (Ho, Ten, Email, Mat_khau, Quyen) VALUES ('$ln', '$fn', '$e', SHA1('$p'), $is_admin)";       
        $r = @mysqli_query ($conn, $q); // Run the query.
        
        if ($r) { // If it ran OK.
        
            // Print a message:
            echo '<h1>Đăng ký thành công!</h1>
            <p>Bạn đã đăng ký tài khoản mới thành công. </p>';    
        
        } else { // If it did not run OK.
            
            // Public message:
            echo '<h1>Lỗi Hệ Thống</h1>
            <p class="error">Bạn không thể đăng ký do lỗi hệ thống (Hoặc Email này đã tồn tại).</p>'; 
            
            // Debugging message:
            echo '<p>' . mysqli_error($conn) . '<br /><br />Query: ' . $q . '</p>';
                        
        } // End of if ($r) IF.
        
        mysqli_close($conn); // Close the database connection.

        // Include the footer and quit the script:
        include (__DIR__ . 'includes/footer.php'); 
        exit();
        
    } else { // Report the errors.
    
        echo '<h1>Lỗi!</h1>
        <p class="error">Đã xảy ra các lỗi sau:<br />';
        foreach ($errors as $msg) { // Print each error.
            echo " - $msg<br />\n";
        }
        echo '</p><p>Vui lòng thử lại.</p><p><br /></p>';
        
    } // End of if (empty($errors)) IF.
    
    mysqli_close($conn); // Close the database connection.

} // End of the main Submit conditional.
?>

<div class="form-box">
    <h1>Đăng Ký Tài Khoản</h1>
    <form action="register.php" method="post">

        <p>Họ:
            <input type="text" name="ho" maxlength="40"
            value="<?php if(isset($_POST['ho'])) echo $_POST['ho']; ?>">
        </p>

        <p>Tên:
            <input type="text" name="ten" maxlength="20"
            value="<?php if(isset($_POST['ten'])) echo $_POST['ten']; ?>">
        </p>

        <p>Địa chỉ Email:
            <input type="text" name="email" maxlength="60"
            value="<?php if(isset($_POST['email'])) echo $_POST['email']; ?>">
        </p>

        <p>Mật khẩu:
            <input type="password" name="pass1" maxlength="20">
        </p>

        <p>Nhập lại mật khẩu:
            <input type="password" name="pass2" maxlength="20">
        </p>

        <p>
            <label>
                <input type="checkbox" name="is_admin" value="1"
                <?php if(isset($_POST['is_admin'])) echo 'checked'; ?>>
                Cấp quyền Admin
            </label>
        </p>

        <p><input type="submit" name="submit" value="Đăng Ký"></p>
    </form>
</div>

<?php include (__DIR__ . '/includes/footer.php'); ?>