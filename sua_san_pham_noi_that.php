<?php
    require_once 'includes/rule_check.php';
    kiemTraQuyen(1);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }


        /* Popup-style container */
        .wrapper-popup {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 20px 25px;
        }

        /* Header nhỏ gọn */
        .header {
            background: #2196F3;
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .breadcrumb {
            font-size: 12px;
        }

        .breadcrumb a {
            color: #fff;
        }

        /* Card chỉnh sửa cực gọn cho popup */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-header {
            background: #2196F3;
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            padding: 15px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
        }

        .card-body {
            padding: 25px;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: bold;
            color: #2196F3;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #2196F3;
            box-shadow: 0 0 6px rgba(33,150,243,0.2);
        }

        textarea {
            min-height: 80px;
        }

        /* Thông báo */
        .alert {
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
            text-align: center;
        }

        /* Buttons */
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .btn {
            padding: 10px 28px;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-submit {
            background: #2196F3;
            color: white;
        }

        .btn-cancel {
            background: #9e9e9e;
            color: white;
        }
    </style>
</head>
<body>
<div class="wrapper-popup">
    <div class="container">
        <div class="card">
            <?php
            // Kết nối database
            require ('includes/connect.php');

            $success = false;
            $error_msg = "";
            $product = null;

            // Lấy mã sản phẩm từ URL
            $ma_san_pham = $_GET['id'] ?? '';

            if (empty($ma_san_pham)) {
                echo "<div class='card-body'>";
                echo "<div class='alert alert-error'>❌ Không tìm thấy mã sản phẩm!</div>";
                echo "<div style='text-align:center;'><a href='admin_quan_ly_noi_that.php' class='btn btn-cancel'>← Quay lại Dashboard</a></div>";
                echo "</div></div></div></body></html>";
                exit;
            }

            // Lấy thông tin sản phẩm hiện tại
            $sql = "SELECT * FROM san_pham WHERE Ma_san_pham = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $ma_san_pham);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 0) {
                echo "<div class='card-body'>";
                echo "<div class='alert alert-error'>❌ Không tìm thấy sản phẩm với mã: $ma_san_pham</div>";
                echo "<div style='text-align:center;'><a href='admin_quan_ly_noi_that.php' class='btn btn-cancel'>← Quay lại Dashboard</a></div>";
                echo "</div></div></div></body></html>";
                exit;
            }

            $product = $result->fetch_assoc();

            // Xử lý khi submit form
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $ten_san_pham = trim($_POST['ten_san_pham'] ?? '');
                $ma_thuong_hieu = trim($_POST['ma_thuong_hieu'] ?? '');
                $ma_loai = trim($_POST['ma_loai'] ?? '');
                $chat_lieu = trim($_POST['chat_lieu'] ?? '');
                $don_gia = trim($_POST['don_gia'] ?? '');
                $mo_ta = trim($_POST['mo_ta'] ?? '');
                $hinh_anh = $product['Hinh_anh']; // Mặc định giữ ảnh cũ

                if (!empty($_FILES['hinh_anh']['name'])) {
                    include 'includes/xu_ly_hinh_anh.php';
                }


                if (empty($ten_san_pham) || empty($ma_thuong_hieu) || 
                    empty($ma_loai) || empty($chat_lieu) || empty($don_gia)) {
                    $error_msg = "⚠️ Vui lòng điền đầy đủ các trường bắt buộc!";
                } 
                else if (!is_numeric($don_gia) || $don_gia <= 0) {
                    $error_msg = "⚠️ Đơn giá phải là số dương!";
                }
                else {
                    $update_sql = "UPDATE san_pham 
                                SET Ten_san_pham = ?, Ma_thuong_hieu = ?, Ma_loai = ?, 
                                    Chat_lieu = ?, Don_gia = ?, Mo_ta = ?, Hinh_anh = ?
                                WHERE Ma_san_pham = ?";
                    
                    $stmt = $conn->prepare($update_sql);
                    $stmt->bind_param("ssssdsss", $ten_san_pham, $ma_thuong_hieu, $ma_loai, 
                                    $chat_lieu, $don_gia, $mo_ta, $hinh_anh, $ma_san_pham);
                    
                    if ($stmt->execute()) {
                        $success = true;
                        $product['Ten_san_pham'] = $ten_san_pham;
                        $product['Ma_thuong_hieu'] = $ma_thuong_hieu;
                        $product['Ma_loai'] = $ma_loai;
                        $product['Chat_lieu'] = $chat_lieu;
                        $product['Don_gia'] = $don_gia;
                        $product['Mo_ta'] = $mo_ta;
                        $product['Hinh_anh'] = $hinh_anh;
                    } else {
                        $error_msg = "⚠️ Lỗi khi cập nhật: " . $stmt->error;
                    }
                    $stmt->close();
                }
            }
            ?>

            <div class="card-header">
                📝 Thông tin sản phẩm
            </div>

            <div class="card-body">
                <?php
                if ($success) {
                    echo "<div class='alert alert-success'>✅ Cập nhật sản phẩm thành công!</div>";
                } else if (!empty($error_msg)) {
                    echo "<div class='alert alert-error'>$error_msg</div>";
                }
                ?>

                <div class="alert alert-info">
                    📦 Đang sửa: <strong><?php echo htmlspecialchars($product['Ten_san_pham']); ?></strong>
                </div>

                <form method="POST" action="" enctype="multipart/form-data">
                    
                    <div class="form-group">
                        <label for="ma_san_pham">Mã sản phẩm</label>
                        <input type="text" id="ma_san_pham" name="ma_san_pham" 
                            value="<?php echo htmlspecialchars($product['Ma_san_pham']); ?>"
                            readonly>
                        <div class="note">⚠️ Mã sản phẩm không thể thay đổi</div>
                    </div>

                    <div class="form-group">
                        <label for="ten_san_pham">Tên sản phẩm<span class="required">*</span></label>
                        <input type="text" id="ten_san_pham" name="ten_san_pham" 
                            value="<?php echo htmlspecialchars($product['Ten_san_pham']); ?>"
                            placeholder="Nhập tên sản phẩm" required>
                    </div>

                    <div class="form-group">
                        <label for="ma_thuong_hieu">Thương hiệu<span class="required">*</span></label>
                        <select id="ma_thuong_hieu" name="ma_thuong_hieu" required>
                            <option value="">-- Chọn thương hiệu --</option>
                            <?php
                            $result = $conn->query("SELECT Ma_thuong_hieu, Ten_thuong_hieu FROM thuong_hieu ORDER BY Ten_thuong_hieu");
                            if ($result) {
                                while ($row = $result->fetch_assoc()) {
                                    $selected = ($product['Ma_thuong_hieu'] == $row['Ma_thuong_hieu']) ? 'selected' : '';
                                    echo "<option value='{$row['Ma_thuong_hieu']}' $selected>{$row['Ten_thuong_hieu']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="ma_loai">Loại sản phẩm<span class="required">*</span></label>
                        <select id="ma_loai" name="ma_loai" required>
                            <option value="">-- Chọn loại sản phẩm --</option>
                            <?php
                            $result = $conn->query("SELECT Ma_loai, Ten_loai FROM loai_san_pham ORDER BY Ten_loai");
                            if ($result) {
                                while ($row = $result->fetch_assoc()) {
                                    $selected = ($product['Ma_loai'] == $row['Ma_loai']) ? 'selected' : '';
                                    echo "<option value='{$row['Ma_loai']}' $selected>{$row['Ten_loai']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="chat_lieu">Chất liệu<span class="required">*</span></label>
                        <input type="text" id="chat_lieu" name="chat_lieu" 
                            value="<?php echo htmlspecialchars($product['Chat_lieu']); ?>"
                            placeholder="VD: Gỗ sồi, Gỗ MDF..." required>
                    </div>

                    <div class="form-group">
                        <label for="don_gia">Đơn giá (VNĐ)<span class="required">*</span></label>
                        <input type="number" id="don_gia" name="don_gia" 
                            value="<?php echo htmlspecialchars($product['Don_gia']); ?>"
                            placeholder="VD: 2500000" min="0" step="1000" required>
                    </div>

                    <div class="form-group">
                        <label for="mo_ta">Mô tả</label>
                        <textarea id="mo_ta" name="mo_ta" 
                                placeholder="Nhập mô tả chi tiết..."><?php echo htmlspecialchars($product['Mo_ta']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="hinh_anh">Hình ảnh</label>
                        <?php if (!empty($product['Hinh_anh'])): ?>
                            <img src="images/<?php echo $product['Hinh_anh']; ?>" width="120" style="display:block;margin-bottom:10px;border-radius:6px;">
                        <?php endif; ?>
                        <input type="file" id="hinh_anh" name="hinh_anh" accept="image/*">
                    </div>

                    <div class="btn-container">
                        <button type="submit" class="btn btn-submit">✓ Cập nhật</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
?>

</body>
</html>