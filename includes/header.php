<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $page_title; ?></title>	
	<!-- <link rel="stylesheet" href="../css/style.css" type="text/css" media="screen" /> -->
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<style>
/* header */
.page-header { 
    background:#2c3e50; 
    padding:25px 0; 
    text-align:center; 
    border-bottom:5px solid #3498db; 
}
.site-title { 
    font-size:32px; color:#ecf0f1; font-weight:700; 
    margin-bottom:5px; letter-spacing:1px; 
}
.site-slogan { font-size:16px; color:#bdc3c7; font-style:italic; }


.floating-nav {
    position: fixed;
    top: 80px;
    left: 20px;
    z-index: 999;
}

.nav-box {
    width: 180px;
    background-color: #2c3e50;
    border-radius: 10px;
    padding: 10px 0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}

.nav-box ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav-box ul li a {
    display: block;
    padding: 12px 18px;
    color: #ecf0f1;
    text-decoration: none;
    font-size: 15px;
    border-left: 4px solid transparent;
    transition: background 0.25s, padding-left 0.25s, border-color 0.25s;
    border-radius: 5px;
}

.nav-box ul li a:hover {
    background-color: #34495e;
    padding-left: 26px;
    border-left-color: #e74c3c;
}

.nav-box ul li a.active {
    background-color: #34495e;
    border-left-color: #e74c3c;
    font-weight: 600;
    padding-left: 26px;
}

.main-nav {
	/* background:#ecf0f1;  */
	border-top:1px solid #ccc; 
	border-bottom:1px solid #ccc; 
	padding:0; 
	margin-bottom:25px; }
.main-nav ul { 
	list-style:none; 
	display:flex; 
	justify-content:center; 
}
.main-nav ul li { 
	border-right:1px solid #ddd; 
}
.main-nav ul li:first-child { 
	border-left:1px solid #ddd; 
}
.main-nav ul li a { 
	display:block; 
	padding:12px 20px; 
	text-decoration:none; 
	color:#34495e; font-weight:600; 
	transition:all 0.2s ease; 
}
.main-nav ul li a:hover, .main-nav ul li a.active { 
	background:#3498db; 
	color:white;  
}
.user-name {
    font-weight: bold;
    color: white;
    margin-right: 15px;
}

/* footer */
#footer {
	text-align: center;
    padding: 15px;
    background: #f5f5f5;
    color: #666;
    font-size: 13px;
    border-top: 1px solid #e0e0e0;
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: none;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: #fff;
    width: 700px;
    padding: 20px;
    border-radius: 10px;
    position: relative;
}

.close-btn {
    position: absolute;
    top: 10px;
    right: 10px;
}

.form-box {
    width: 380px;
    margin: 25px auto;
    background: white;
    padding: 25px 30px;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.form-box h1 {
    text-align: center;
    font-size: 22px;
    margin-bottom: 20px;
    color: #333;
}

.form-box p {
    margin: 12px 0;
    font-size: 15px;
}

.form-box input[type="text"],
.form-box input[type="password"] {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    margin-top: 5px;
}

.form-box input[type="checkbox"] {
    transform: scale(1.1);
    margin-right: 5px;
}

.form-box input[type="submit"] {
    width: 100%;
    padding: 10px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 15px;
    cursor: pointer;
    margin-top: 10px;
    font-weight: bold;
}

.form-box input[type="submit"]:hover {
    background: #2c82c9;
}
	</style>
</head>
<body>
	<div class="page-header">
        <div class="container">
            <p class="site-title">Quản lý Nội thất Cửa hàng HD Sofa Admin</p>
            <p class="site-slogan">Phần mềm quản lý bán hàng</p>
        </div>
    </div>

    <div class="main-nav">
        <div class="container">
            <ul>
                <li><a href="admin_quan_ly_noi_that.php" class="<?php if($current_page=='sanpham') echo 'active'; ?>">Quản lý Sản phẩm Nội thất</a></li>
                <li><a href="quan_ly_don_hang.php" class="<?php if($current_page=='donhang') echo 'active'; ?>">Quản lý Đơn hàng</a></li>
                <li><a href="hien_thi_khach_hang.php" class="<?php if($current_page=='khachhang') echo 'active'; ?>">Quản lý Khách hàng</a></li>
                <li><a href="thongke.php" class="<?php if($current_page=='thongke') echo 'active'; ?>">📊 Thống kê Doanh thu</a></li>
            </ul>
        </div>
    </div>
	<div class="floating-nav">
		<nav class="nav-box">
			<ul>
				<li><span class="user-name">👋 Xin chào, <?php echo isset($_SESSION['first_name']) ? $_SESSION['first_name'] : 'Bạn nhỏ'; ?>!</span></li>
				<li><a href="register.php" class="<?php if($current_page=='dangky') echo 'active'; ?>">Tạo tài khoản mới</a></li>
				<li><a href="password.php" class="<?php if($current_page=='doimatkhau') echo 'active'; ?>">Đổi mật khẩu</a></li>
				<li><a href="logout.php">Đăng xuất</a></li>
			</ul>
		</nav>
	</div>
	<div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal()">X</button>
            <iframe id="editFrame" style="width:100%; height:500px; border:none;"></iframe>
        </div>
    </div>
	<div id="content"><!-- Start of the page-specific content. -->
<!-- Script 9.1 - header.html -->