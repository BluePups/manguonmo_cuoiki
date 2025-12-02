<?php
    require_once 'includes/rule_check.php';
    kiemTraQuyen(1);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa thông tin khách hàng - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(135deg, #f6b26b 0%, #f093fb 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .admin-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .admin-nav {
            background: #34495e;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .admin-nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
            display: inline-block;
            background: #3498db;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .admin-nav a:hover {
            background: #2980b9;
        }

        .admin-nav a.active {
            background: #e74c3c;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        h2 {
            background: linear-gradient(135deg, #f6b26b 0%, #f093fb 100%);
            color: white;
            padding: 25px;
            text-align: center;
            font-size: 28px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .form-wrapper {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #f6b26b;
            box-shadow: 0 0 0 3px rgba(246, 178, 107, 0.1);
        }

        .form-group input[readonly] {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-submit {
            background: linear-gradient(135deg, #f6b26b 0%, #f093fb 100%);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(246, 178, 107, 0.4);
        }

        .btn-back {
            background: #95a5a6;
            color: white;
        }

        .btn-back:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .required {
            color: #e74c3c;
        }

        @media (max-width: 768px) {
            .form-wrapper {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }
        }

        .wrapper-popup {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 20px 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ SỬA THÔNG TIN KHÁCH HÀNG</h2>
        
        <div class="form-wrapper">
            <?php
            // Kết nối database
            include 'includes/connect.php';
            
            // Khởi tạo biến
            $message = '';
            $messageType = '';
            
            // Lấy ID khách hàng từ URL
            if (isset($_GET['id'])) {
                $ma_kh = $_GET['id'];
                
                // Xử lý khi form được submit
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $ten_kh = mysqli_real_escape_string($conn, $_POST['ten_khach_hang']);
                    $phai = $_POST['phai'];
                    $dia_chi = mysqli_real_escape_string($conn, $_POST['dia_chi']);
                    $dien_thoai = mysqli_real_escape_string($conn, $_POST['dien_thoai']);
                    $email = mysqli_real_escape_string($conn, $_POST['email']);
                    
                    // Cập nhật thông tin
                    $sql_update = "UPDATE khach_hang SET 
                                   Ten_khach_hang = '$ten_kh',
                                   Phai = '$phai',
                                   Dia_chi = '$dia_chi',
                                   Dien_thoai = '$dien_thoai',
                                   Email = '$email'
                                   WHERE Ma_khach_hang = '$ma_kh'";
                    
                    if (mysqli_query($conn, $sql_update)) {
                        $message = '✅ Cập nhật thông tin khách hàng thành công!';
                        $messageType = 'success';
                    } else {
                        $message = '❌ Lỗi: ' . mysqli_error($conn);
                        $messageType = 'error';
                    }
                }
                
                // Lấy thông tin khách hàng
                $sql = "SELECT * FROM khach_hang WHERE Ma_khach_hang = '$ma_kh'";
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
            ?>
            
            <?php if ($message != ''): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Mã khách hàng <span class="required">*</span></label>
                    <input type="text" name="ma_khach_hang" value="<?php echo $row['Ma_khach_hang']; ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label>Tên khách hàng <span class="required">*</span></label>
                    <input type="text" name="ten_khach_hang" value="<?php echo $row['Ten_khach_hang']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Giới tính <span class="required">*</span></label>
                    <select name="phai" required>
                        <option value="0" <?php echo ($row['Phai'] == '0') ? 'selected' : ''; ?>>Nam</option>
                        <option value="1" <?php echo ($row['Phai'] == '1') ? 'selected' : ''; ?>>Nữ</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Địa chỉ <span class="required">*</span></label>
                    <input type="text" name="dia_chi" value="<?php echo $row['Dia_chi']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Số điện thoại <span class="required">*</span></label>
                    <input type="text" name="dien_thoai" value="<?php echo $row['Dien_thoai']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" value="<?php echo $row['Email']; ?>" required>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-submit">💾 Lưu thay đổi</button>
                    <a href="admin_quan_ly_noi_that.php" class="btn btn-back">↩️ Quay lại</a>
                </div>
            </form>
            
            <?php
                } else {
                    echo '<div class="message error">❌ Không tìm thấy khách hàng!</div>';
                    echo '<div class="button-group"><a href="admin_quan_ly_noi_that.php" class="btn btn-back">↩️ Quay lại</a></div>';
                }
            } else {
                echo '<div class="message error">❌ Không có mã khách hàng!</div>';
                echo '<div class="button-group"><a href="admin_quan_ly_noi_that.php" class="btn btn-back">↩️ Quay lại</a></div>';
            }
            
            mysqli_close($conn);
            ?>
        </div>
    </div>
</body>
</html>