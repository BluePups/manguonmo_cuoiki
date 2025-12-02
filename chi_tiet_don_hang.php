<?php
require 'includes/login_check.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết hóa đơn</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(135deg, #f6b26b 0%, #f093fb 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        h2 {
            background: linear-gradient(135deg, #f6b26b 0%, #f093fb 100%);
            color: white;
            padding: 25px;
            text-align: center;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table-wrapper { padding: 20px; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #f6b26b;
        }

        th {
            background: #f6b26b;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 13px;
            border: 1px solid #e89f54;
        }

        td {
            padding: 12px 15px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }

        tr:nth-child(even) { background: #fff2cc; }
        tr:nth-child(odd) { background: #fff; }
        tr:hover { background: #ffd966; transition: 0.3s; }

        .img-sp {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .ten-sp { font-weight: 600; text-align: left; }

        .tong-tien {
            text-align: right;
            font-size: 20px;
            padding: 20px;
            font-weight: bold;
            color: #d35400;
        }

        a.back-btn {
            display: inline-block;
            margin-left: 20px;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #f093fb;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        a.back-btn:hover { background: #f6b26b; }
    </style>
</head>
<body>

<div class="container">
    <h2>📄 CHI TIẾT HÓA ĐƠN</h2>

    <?php
    include 'includes/connect.php';

    if (!isset($_GET['id'])) {
        die("<p style='padding:20px; text-align:center;'>❌ Không tìm thấy số hóa đơn!</p>");
    }

    $soHD = $_GET['id'];

    // Lấy chi tiết hóa đơn + thông tin sản phẩm
    $sql = "SELECT ct.*, sp.Ten_san_pham, sp.Hinh_anh 
            FROM ct_hoa_don ct 
            JOIN san_pham sp ON ct.Ma_san_pham = sp.Ma_san_pham
            WHERE ct.So_hoa_don = '$soHD'";

    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        die("<p style='padding:20px; text-align:center;'>❌ Không có dữ liệu chi tiết hóa đơn!</p>");
    }
    ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th width="50">STT</th>
                    <th width="120">Ảnh</th>
                    <th width="250">Tên sản phẩm</th>
                    <th width="100">Số lượng</th>
                    <th width="120">Đơn giá</th>
                    <th width="150">Thành tiền</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $stt = 1;
            $tongTien = 0;

            while ($row = mysqli_fetch_assoc($result)) {
                $thanhTien = $row['So_luong'] * $row['Don_gia'];
                $tongTien += $thanhTien;
            ?>
                <tr>
                    <td><?php echo $stt++; ?></td>

                    <td>
                        <img src="images/<?php echo $row['Hinh_anh']; ?>" class="img-sp">
                    </td>

                    <td class="ten-sp"><?php echo $row['Ten_san_pham']; ?></td>

                    <td><?php echo $row['So_luong']; ?></td>

                    <td><?php echo number_format($row['Don_gia']); ?> đ</td>

                    <td style="font-weight:600; color:#c0392b;">
                        <?php echo number_format($thanhTien); ?> đ
                    </td>
                </tr>
            <?php } ?>

            </tbody>
        </table>
    </div>

    <p class="tong-tien">
        💰 Tổng tiền hóa đơn: <?php echo number_format($tongTien); ?> đ
    </p>

    <a href="quan_ly_don_hang.php" class="back-btn">⬅ Quay lại</a>

</div>

</body>
</html>
