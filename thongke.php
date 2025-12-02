<?php
$current_page = "thongke";
$page_title = "Thống kê Doanh thu";
require 'includes/login_check.php';
include (__DIR__ . '/includes/header.php'); 
include 'includes/connect.php';

// --- 1. XỬ LÝ BỘ LỌC ---
$view_mode = isset($_GET['view_mode']) ? $_GET['view_mode'] : 'day';
$inp_date_start = isset($_GET['date_start']) ? $_GET['date_start'] : date('Y-m-01');
$inp_date_end   = isset($_GET['date_end']) ? $_GET['date_end'] : date('Y-m-d');
$inp_month_start = isset($_GET['month_start']) ? $_GET['month_start'] : date('Y-01');
$inp_month_end   = isset($_GET['month_end']) ? $_GET['month_end'] : date('Y-12');

if ($view_mode == 'month') {
    $sql_start = $inp_month_start . '-01';
    $sql_end   = date('Y-m-t', strtotime($inp_month_end . '-01'));
} else {
    $sql_start = $inp_date_start;
    $sql_end   = $inp_date_end;
}

// --- 2. PHÂN TRANG ---
$rowsPerPage = 10; // 10 dòng mỗi trang
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($currentPage - 1) * $rowsPerPage;
$where_sql = "WHERE Ngay_HD BETWEEN '$sql_start' AND '$sql_end'";

if ($view_mode == 'month') {
    $sql_count = "SELECT COUNT(DISTINCT DATE_FORMAT(Ngay_HD, '%Y-%m')) as total FROM hoa_don $where_sql";
} else {
    $sql_count = "SELECT COUNT(DISTINCT Ngay_HD) as total FROM hoa_don $where_sql";
}
$rs_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($rs_count);
$maxPage   = ceil($row_count['total'] / $rowsPerPage);

// --- 3. QUERY BIỂU ĐỒ ---
if ($view_mode == 'month') {
    $sql_chart = "SELECT DATE_FORMAT(Ngay_HD, '%Y-%m') as ThoiGian, SUM(Tri_gia) as TongTien FROM hoa_don $where_sql GROUP BY DATE_FORMAT(Ngay_HD, '%Y-%m') ORDER BY ThoiGian ASC";
} else {
    $sql_chart = "SELECT Ngay_HD as ThoiGian, SUM(Tri_gia) as TongTien FROM hoa_don $where_sql GROUP BY Ngay_HD ORDER BY ThoiGian ASC";
}
$rs_chart = mysqli_query($conn, $sql_chart);
$chart_labels = [];
$chart_data = [];
$total_revenue = 0;
while ($row = mysqli_fetch_assoc($rs_chart)) {
    $display = ($view_mode == 'month') ? date('m/Y', strtotime($row['ThoiGian'].'-01')) : date('d/m/Y', strtotime($row['ThoiGian']));
    $chart_labels[] = $display;
    $chart_data[]   = $row['TongTien'];
    $total_revenue += $row['TongTien'];
}

// --- 4. QUERY BẢNG ---
if ($view_mode == 'month') {
    $sql_table = "SELECT DATE_FORMAT(Ngay_HD, '%Y-%m') as ThoiGian, SUM(Tri_gia) as TongTien, COUNT(*) as SoDon FROM hoa_don $where_sql GROUP BY DATE_FORMAT(Ngay_HD, '%Y-%m') ORDER BY ThoiGian DESC LIMIT $offset, $rowsPerPage";
} else {
    $sql_table = "SELECT Ngay_HD as ThoiGian, SUM(Tri_gia) as TongTien, COUNT(*) as SoDon FROM hoa_don $where_sql GROUP BY Ngay_HD ORDER BY ThoiGian DESC LIMIT $offset, $rowsPerPage";
}
$rs_table = mysqli_query($conn, $sql_table);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê Doanh thu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-header { background: #2c3e50; color: white; font-weight: bold; }
        .bg-gradient-primary { background: linear-gradient(45deg, #4e73df, #224abe); color: white; }
    </style>
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold">📊 BÁO CÁO DOANH THU</h2>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Chế độ xem:</label>
                    <select name="view_mode" id="viewMode" class="form-select" onchange="toggleInputs()">
                        <option value="day" <?php if($view_mode=='day') echo 'selected'; ?>>Theo Ngày</option>
                        <option value="month" <?php if($view_mode=='month') echo 'selected'; ?>>Theo Tháng</option>
                    </select>
                </div>
                <div class="col-md-3 input-day">
                    <label class="form-label fw-bold">Từ ngày:</label>
                    <input type="date" name="date_start" class="form-control" value="<?php echo $inp_date_start; ?>">
                </div>
                <div class="col-md-3 input-day">
                    <label class="form-label fw-bold">Đến ngày:</label>
                    <input type="date" name="date_end" class="form-control" value="<?php echo $inp_date_end; ?>">
                </div>
                <div class="col-md-3 input-month d-none">
                    <label class="form-label fw-bold">Từ tháng:</label>
                    <input type="month" name="month_start" class="form-control" value="<?php echo $inp_month_start; ?>">
                </div>
                <div class="col-md-3 input-month d-none">
                    <label class="form-label fw-bold">Đến tháng:</label>
                    <input type="month" name="month_end" class="form-control" value="<?php echo $inp_month_end; ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">🔍 Xem Báo Cáo</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-gradient-primary shadow text-center p-3">
                <h5 class="text-uppercase">Tổng Doanh Thu</h5>
                <h2 class="fw-bold mb-0"><?php echo number_format($total_revenue); ?> VNĐ</h2>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">📈 Biểu đồ xu hướng</div>
        <div class="card-body"><canvas id="revenueChart" style="max-height: 350px;"></canvas></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">📋 Chi tiết số liệu</div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0 text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Thời gian</th>
                        <th>Số lượng đơn</th>
                        <th>Doanh thu</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($rs_table) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($rs_table)): 
                            $time_val = $row['ThoiGian']; 
                            $display_time = ($view_mode == 'month') ? date('m/Y', strtotime($time_val.'-01')) : date('d/m/Y', strtotime($time_val));
                        ?>
                        <tr>
                            <td><strong><?php echo $display_time; ?></strong></td>
                            <td><span class="badge bg-info text-dark"><?php echo $row['SoDon']; ?> đơn</span></td>
                            <td class="fw-bold text-success"><?php echo number_format($row['TongTien']); ?> đ</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        onclick="showDetail('<?php echo $view_mode; ?>', '<?php echo $time_val; ?>', '<?php echo $display_time; ?>')">
                                   👁️ Xem chi tiết
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-muted py-3">Không có dữ liệu.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($maxPage > 1): ?>
        <div class="card-footer bg-white d-flex justify-content-center">
            <nav>
                <ul class="pagination mb-0">
                    <?php 
                        $params = "&view_mode=$view_mode&date_start=$inp_date_start&date_end=$inp_date_end&month_start=$inp_month_start&month_end=$inp_month_end";
                        if ($currentPage > 1) echo '<li class="page-item"><a class="page-link" href="?page='.($currentPage-1).$params.'">«</a></li>';
                        for ($i = 1; $i <= $maxPage; $i++) {
                            $active = ($i == $currentPage) ? 'active' : '';
                            echo '<li class="page-item '.$active.'"><a class="page-link" href="?page='.$i.$params.'">'.$i.'</a></li>';
                        }
                        if ($currentPage < $maxPage) echo '<li class="page-item"><a class="page-link" href="?page='.($currentPage+1).$params.'">»</a></li>';
                    ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl"> <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold" id="modalTitle">Chi tiết</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalContent">
        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function toggleInputs() {
        var mode = document.getElementById('viewMode').value;
        if (mode === 'month') {
            document.querySelectorAll('.input-day').forEach(el => el.classList.add('d-none'));
            document.querySelectorAll('.input-month').forEach(el => el.classList.remove('d-none'));
        } else {
            document.querySelectorAll('.input-day').forEach(el => el.classList.remove('d-none'));
            document.querySelectorAll('.input-month').forEach(el => el.classList.add('d-none'));
        }
    }
    toggleInputs();

    // === HÀM GỌI AJAX ===
    function showDetail(mode, time, display) {
        // 1. Đặt tiêu đề
        $('#modalTitle').text('Chi tiết doanh thu: ' + display);
        // 2. Hiện loading
        $('#modalContent').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2">Đang tải dữ liệu...</p></div>');
        // 3. Hiện Modal
        var myModal = new bootstrap.Modal(document.getElementById('detailModal'));
        myModal.show();
        // 4. Gọi AJAX
        $.get("chi_tiet_thong_ke.php", { mode: mode, time: time }, function(data) {
            $('#modalContent').html(data);
        }).fail(function() {
            $('#modalContent').html('<p class="text-danger text-center">Lỗi tải dữ liệu!</p>');
        });
    }

    // Chart JS
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#4e73df', backgroundColor: 'rgba(78, 115, 223, 0.1)', borderWidth: 2, fill: true, tension: 0.3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
</script>

</body>
</html>