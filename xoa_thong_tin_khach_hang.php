<?php
    require_once 'includes/rule_check.php';
    kiemTraQuyen(1);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xóa khách hàng - Admin</title>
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
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        h2 {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 25px;
            text-align: center;
            font-size: 28px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .content-wrapper {
            padding: 40px;
        }

        .confirm-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .confirm-box .icon {
            text-align: center;
            font-size: 60px;
            margin-bottom: 20px;
        }

        .confirm-box h3 {
            text-align: center;
            color: #856404;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .customer-info {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-top: 15px;
        }

        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #555;
            width: 150px;
            flex-shrink: 0;
        }

        .info-value {
            color: #333;
            flex: 1;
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

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        .btn-cancel {
            background: #95a5a6;
            color: white;
        }

        .btn-cancel:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        .message {
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
            text-align: center;
            font-size: 16px;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .content-wrapper {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .info-row {
                flex-direction: column;
            }

            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>🏠 Quản lý Nội thất Cửa hàng HD Sofa Admin</h1>
        <p style="font-size: 14px; margin-top: 5px;">Phần mềm quản lý bán hàng</p>
    </div>

    <div class="admin-nav">
        <a href="admin_quan_ly_noi_that.php">Trang chủ</a>
        <a href="admin_dang_ky.php">Đăng ký</a>
        <a href="admin_quan_ly_khach_hang.php" class="active">Quản lý khách hàng</a>
        <a href="admin_doi_mat_khau.php">Đổi mật khẩu</a>
        <a href="admin_quan_ly_san_pham_noi_that.php">Quản lý Sản phẩm Nội thất</a>
    </div>

    <div class="container">
        <h2>🗑️ XÓA KHÁCH HÀNG</h2>
        
        <div class="content-wrapper">
            <?php
            // Kết nối database
            include 'includes/connect.php';
            
            // Lấy ID khách hàng từ URL
            if (isset($_GET['id'])) {
                $ma_kh = $_GET['id'];
                
                // Xử lý xác nhận xóa
                if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
                    $sql_delete = "DELETE FROM khach_hang WHERE Ma_khach_hang = '$ma_kh'";
                    
                    if (mysqli_query($conn, $sql_delete)) {
                        echo '<div class="message success">';
                        echo '✅ Xóa khách hàng thành công!';
                        echo '</div>';
                        echo '<div class="back-link">';
                        echo '<a href="admin_quan_ly_khach_hang.php" class="btn btn-cancel">↩️ Quay lại danh sách</a>';
                        echo '</div>';
                    } else {
                        echo '<div class="message error">';
                        echo '❌ Lỗi khi xóa: ' . mysqli_error($conn);
                        echo '</div>';
                        echo '<div class="back-link">';
                        echo '<a href="admin_quan_ly_khach_hang.php" class="btn btn-cancel">↩️ Quay lại danh sách</a>';
                        echo '</div>';
                    }
                } else {
                    // Hiển thị thông tin khách hàng và form xác nhận
                    $sql = "SELECT * FROM khach_hang WHERE Ma_khach_hang = '$ma_kh'";
                    $result = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        $gioitinh = $row['Phai'] == "0" ? "Nam" : "Nữ";
            ?>
            
            <div class="confirm-box">
                <div class="icon">⚠️</div>
                <h3>BẠN CÓ CHẮC CHẮN MUỐN XÓA KHÁCH HÀNG NÀY?</h3>
                
                <div class="customer-info">
                    <div class="info-row">
                        <div class="info-label">Mã khách hàng:</div>
                        <div class="info-value"><strong><?php echo $row['Ma_khach_hang']; ?></strong></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Tên khách hàng:</div>
                        <div class="info-value"><strong><?php echo $row['Ten_khach_hang']; ?></strong></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Giới tính:</div>
                        <div class="info-value"><?php echo $gioitinh; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Địa chỉ:</div>
                        <div class="info-value"><?php echo $row['Dia_chi']; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Số điện thoại:</div>
                        <div class="info-value"><?php echo $row['Dien_thoai']; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Email:</div>
                        <div class="info-value"><?php echo $row['Email']; ?></div>
                    </div>
                </div>
            </div>
            
            <div class="button-group">
                <a href="?id=<?php echo $ma_kh; ?>&confirm=yes" class="btn btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa? Hành động này không thể hoàn tác!')">
                    🗑️ Xác nhận xóa
                </a>
                <a href="admin_quan_ly_noi_that.php" class="btn btn-cancel">
                    ❌ Hủy bỏ
                </a>
            </div>
            
            <?php
                    } else {
                        echo '<div class="message error">';
                        echo '❌ Không tìm thấy khách hàng!';
                        echo '</div>';
                        echo '<div class="back-link">';
                        echo '<a href="admin_quan_ly_noi_that.php" class="btn btn-cancel">↩️ Quay lại danh sách</a>';
                        echo '</div>';
                    }
                }
            } else {
                echo '<div class="message error">';
                echo '❌ Không có mã khách hàng!';
                echo '</div>';
                echo '<div class="back-link">';
                echo '<a href="admin_quan_ly_noi_that.php" class="btn btn-cancel">↩️ Quay lại danh sách</a>';
                echo '</div>';
            }
            
            mysqli_close($conn);
            ?>
        </div>
    </div>
</body>
</html>