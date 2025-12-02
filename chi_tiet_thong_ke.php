<?php
require 'includes/login_check.php';
include 'includes/connect.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'day';
$time = isset($_GET['time']) ? $_GET['time'] : '';

if (empty($time)) {
    echo '<div class="alert alert-warning">Dữ liệu không hợp lệ.</div>';
    exit();
}

// 2. Xây dựng SQL lấy Hóa đơn
if ($mode == 'month') {
    $sql = "SELECT h.So_hoa_don, h.Ngay_HD, h.Tri_gia, k.Ten_khach_hang, n.Ten_nhan_vien 
            FROM hoa_don h
            JOIN khach_hang k ON h.Ma_khach_hang = k.Ma_khach_hang
            JOIN nhan_vien n ON h.Ma_nhan_vien = n.Ma_nhan_vien
            WHERE DATE_FORMAT(h.Ngay_HD, '%Y-%m') = '$time'
            ORDER BY h.Ngay_HD DESC";
} else {
    $sql = "SELECT h.So_hoa_don, h.Ngay_HD, h.Tri_gia, k.Ten_khach_hang, n.Ten_nhan_vien 
            FROM hoa_don h
            JOIN khach_hang k ON h.Ma_khach_hang = k.Ma_khach_hang
            JOIN nhan_vien n ON h.Ma_nhan_vien = n.Ma_nhan_vien
            WHERE h.Ngay_HD = '$time'";
}

$result = mysqli_query($conn, $sql);

// 3. Trả về HTML (Chỉ trả về phần Bảng, không có <html> hay <body>)
if (mysqli_num_rows($result) > 0) {
    echo '<div class="table-responsive">';
    echo '<table class="table table-striped table-bordered align-middle mb-0">';
    echo '<thead class="table-dark">
            <tr>
                <th>Số HĐ</th>
                <th>Thông tin chung</th>
                <th>Sản phẩm đã mua</th>
                <th class="text-end">Tổng tiền</th>
            </tr>
          </thead>';
    echo '<tbody>';
    
    $total = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $total += $row['Tri_gia'];
        $so_hd = $row['So_hoa_don'];
        
        // --- QUERY CON: Lấy sản phẩm ---
        $sql_detail = "SELECT sp.Ten_san_pham, ct.So_luong, ct.Don_gia 
                       FROM ct_hoa_don ct 
                       JOIN san_pham sp ON ct.Ma_san_pham = sp.Ma_san_pham 
                       WHERE ct.So_hoa_don = '$so_hd'";
        $rs_detail = mysqli_query($conn, $sql_detail);

        echo '<tr>';
        echo '<td class="fw-bold text-primary">'.$row['So_hoa_don'].'</td>';
        echo '<td>
                <small class="d-block text-muted">'.date('d/m/Y', strtotime($row['Ngay_HD'])).'</small>
                <div class="fw-bold">'.$row['Ten_khach_hang'].'</div>
                <small>NV: '.$row['Ten_nhan_vien'].'</small>
              </td>';
        
        // Cột Sản phẩm
        echo '<td><ul class="list-unstyled mb-0 small">';
        if(mysqli_num_rows($rs_detail) > 0) {
            while($prod = mysqli_fetch_assoc($rs_detail)) {
                echo '<li class="border-bottom border-light pb-1 mb-1">';
                echo '<strong>'.$prod['Ten_san_pham'].'</strong>';
                echo ' <span class="badge bg-secondary rounded-pill">SL: '.$prod['So_luong'].'</span>';
                echo ' <span class="text-muted fst-italic">('.number_format($prod['Don_gia']).'đ)</span>';
                echo '</li>';
            }
        } else {
            echo '<span class="text-muted">Không có sản phẩm</span>';
        }
        echo '</ul></td>';

        echo '<td class="text-end fw-bold text-success">'.number_format($row['Tri_gia']).' đ</td>';
        echo '</tr>';
    }
    
    echo '<tr class="table-warning fw-bold">
            <td colspan="3" class="text-end">TỔNG CỘNG:</td>
            <td class="text-end text-danger fs-5">'.number_format($total).' đ</td>
          </tr>';
    echo '</tbody></table></div>';
} else {
    echo '<div class="alert alert-info text-center m-3">Không có hóa đơn nào trong thời gian này.</div>';
}
?>