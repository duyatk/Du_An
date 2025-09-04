<?php
session_start();

if (isset($_SESSION['username'])) {
    include('../layouts/header.php');
    include('../layouts/topbar.php');
    include('../layouts/sidebar.php');

    // Kiểm tra quyền admin
    $isAdmin = isset($row_acc) && $row_acc['MaChucVu'] == 'ad';
    
    // Kiểm tra kết nối database
    if (!isset($conn) || !$conn) {
        die("Lỗi: Không thể kết nối database.");
    }

    // Lấy thông tin người dùng hiện tại
    $currentUser = $row_acc;
    $currentDate = date('Y-m-d');
    
    // Lấy tên thật từ bảng nhanvien nếu có MaNV
    $tenNguoiDung = "Bạn";
    if ($currentUser && !empty($currentUser['MaNV'])) {
        $queryUser = "SELECT Hoten FROM nhanvien WHERE MaNV = '{$currentUser['MaNV']}'";
        $resultUser = mysqli_query($conn, $queryUser);
        if ($resultUser && mysqli_num_rows($resultUser) > 0) {
            $userInfo = mysqli_fetch_assoc($resultUser);
            $tenNguoiDung = $userInfo['Hoten'];
        }
    }
    
    // Stats cơ bản
    function getCount($conn, $table, $condition = "") {
        $query = "SELECT COUNT(*) as total FROM $table $condition";
        $result = mysqli_query($conn, $query);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            return $row['total'];
        }
        return 0;
    }

    $donPhepChoXuLy = $isAdmin ? getCount($conn, "nghiphep", "WHERE TrangThai = 'Chờ duyệt'") : 0;
    $nhanVienVangMat = $isAdmin ? getCount($conn, "nhanvien") - getCount($conn, "chamcong", "WHERE Ngay = '$currentDate' AND TrangThai NOT LIKE '%Vắng mặt%'") : 0;
    $tongNhanVien = $isAdmin ? getCount($conn, "nhanvien") : 0;

    // Chấm công của user hôm nay
    $chamCongHomNay = null;
    if ($currentUser && $currentUser['MaNV']) {
        $query = "SELECT * FROM chamcong WHERE MaNV = '{$currentUser['MaNV']}' AND Ngay = '$currentDate'";
        $result = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $chamCongHomNay = mysqli_fetch_assoc($result);
        }
    }

    // Thông báo đơn giản
    $thongBao = [];
    if ($isAdmin && $donPhepChoXuLy > 0) {
        $thongBao[] = [
            'type' => 'info',
            'message' => "Có $donPhepChoXuLy đơn nghỉ phép cần duyệt"
        ];
    }
    if (!$isAdmin && !$chamCongHomNay) {
        $thongBao[] = [
            'type' => 'info', 
            'message' => 'Bạn chưa chấm công hôm nay'
        ];
    }
    if ($isAdmin && $nhanVienVangMat > 5) {
        $thongBao[] = [
            'type' => 'info',
            'message' => "Có $nhanVienVangMat nhân viên vắng mặt hôm nay"
        ];
    }

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trang chủ - HPSOFT</title>
    <style>
        /* Animation keyframes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Welcome card styling */
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .welcome-card h2 {
            margin: 0 0 15px 0;
            font-weight: 300;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: bounce 2s infinite;
        }

        .welcome-card p {
            font-size: 1.2em;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Small box enhancements */
        .small-box {
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            animation: slideInLeft 0.6s ease-out;
            position: relative;
        }

        .small-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .small-box .inner h3 {
            font-size: 2.5em;
            font-weight: bold;
        }

        .small-box .icon {
            transition: all 0.3s ease;
        }

        .small-box:hover .icon {
            animation: bounce 1s ease-in-out;
        }

        /* Weather specific styling */
        .weather-box {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        }

        .weather-box:hover {
            background: linear-gradient(135deg, #0984e3 0%, #74b9ff 100%);
        }

        /* Clock specific styling */
        .clock-box {
            background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
        }

        .clock-box:hover {
            background: linear-gradient(135deg, #e84393 0%, #fd79a8 100%);
        }

        /* Status card styling */
        .status-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            animation: fadeInUp 1s ease-out;
        }

        .status-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .status-success {
            border-left: 5px solid #28a745;
        }

        .status-warning {
            border-left: 5px solid #ffc107;
        }

        .status-card i {
            transition: all 0.3s ease;
        }

        .status-card:hover i {
            animation: bounce 1s ease-in-out;
        }

        /* Box styling */
        .box {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            animation: fadeInUp 1.2s ease-out;
        }

        .box:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .box-header {
            border-radius: 12px 12px 0 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        /* Quick button styling */
        .quick-btn {
            display: block;
            width: 100%;
            padding: 20px;
            margin-bottom: 15px;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .quick-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .quick-btn:hover::before {
            left: 100%;
        }

        .quick-btn:hover {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border-color: #007bff;
            color: white;
            text-decoration: none;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,123,255,0.3);
        }

        .quick-btn i {
            margin-right: 10px;
            font-size: 1.2em;
            transition: all 0.3s ease;
        }

        .quick-btn:hover i {
            animation: bounce 1s ease-in-out;
        }

        /* Alert styling */
        .alert-simple {
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 5px solid;
            animation: slideInLeft 0.8s ease-out;
            transition: all 0.3s ease;
        }

        .alert-simple:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #b8daff 100%);
            border-left-color: #17a2b8;
            color: #0c5460;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-left-color: #ffc107;
            color: #856404;
        }

        /* Content wrapper animation */
        .content-wrapper {
            animation: fadeInUp 0.5s ease-out;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .welcome-card {
                padding: 30px 20px;
            }
            
            .welcome-card h2 {
                font-size: 2em;
            }
            
            .status-card {
                padding: 20px;
            }
            
            .quick-btn {
                padding: 15px;
            }
        }

        /* Loading animation for time */
        .loading-time {
            animation: pulse 1.5s infinite;
        }

        /* Hover effects for small boxes */
        .small-box.weather-box .inner {
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .small-box.weather-box:hover .inner {
            background: rgba(255,255,255,0.2);
        }

        .small-box.clock-box .inner {
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .small-box.clock-box:hover .inner {
            background: rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Trang chủ</h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
        </ol>
    </section>

    <section class="content">
        
        <!-- Welcome -->
        <div class="welcome-card">
            <h2>Chào mừng, <?php echo htmlspecialchars($tenNguoiDung); ?>!</h2>
            <p><?php echo date('l, d/m/Y'); ?> - Chúc bạn một ngày làm việc tốt lành</p>
        </div>

        <!-- Stats -->
        <div class="row">
            <div class="col-lg-6 col-xs-12">
                <div class="small-box weather-box">
                    <div class="inner">
                        <h3><span id="temperature">25°C</span></h3>
                        <p>Thời tiết Hải Phòng</p>
                        <small id="weather-desc">Trời nắng, độ ẩm 70%</small>
                    </div>
                    <div class="icon"><i class="fa fa-sun-o"></i></div>
                </div>
            </div>
            
            <div class="col-lg-6 col-xs-12">
                <div class="small-box clock-box">
                    <div class="inner">
                        <h3><span id="current-time" class="loading-time">--:--:--</span></h3>
                        <p>Giờ hiện tại</p>
                        <small id="current-date">Loading...</small>
                    </div>
                    <div class="icon"><i class="fa fa-clock-o"></i></div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Trạng thái chấm công hoặc Thông tin quản lý -->
            <div class="col-md-6">
                <div class="box">
                    <?php if ($isAdmin): ?>
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-tachometer"></i> Tổng quan hôm nay</h3>
                        </div>
                        <div class="box-body">
                            <div class="status-card">
                                <i class="fa fa-dashboard fa-3x text-primary" style="margin-bottom: 15px;"></i>
                                <h4>Quản lý hệ thống</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <p><strong><?php echo $tongNhanVien; ?></strong></p>
                                        <small>Tổng NV</small>
                                    </div>
                                    <div class="col-md-4">
                                        <p><strong><?php echo $nhanVienVangMat; ?></strong></p>
                                        <small>Vắng mặt</small>
                                    </div>
                                    <div class="col-md-4">
                                        <p><strong><?php echo $donPhepChoXuLy; ?></strong></p>
                                        <small>Đơn phép</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-clock-o"></i> Chấm công hôm nay</h3>
                        </div>
                        <div class="box-body">
                            <?php if ($chamCongHomNay): ?>
                                <div class="status-card status-success">
                                    <i class="fa fa-check-circle fa-3x text-success" style="margin-bottom: 15px;"></i>
                                    <h4>Đã chấm công</h4>
                                    <p><strong>Vào:</strong> <?php echo $chamCongHomNay['GioVao'] ?? 'Chưa có'; ?></p>
                                    <p><strong>Ra:</strong> <?php echo $chamCongHomNay['GioRa'] ?? 'Chưa chấm'; ?></p>
                                    <small class="text-muted"><?php echo $chamCongHomNay['TrangThai']; ?></small>
                                </div>
                            <?php else: ?>
                                <div class="status-card status-warning">
                                    <i class="fa fa-exclamation-triangle fa-3x text-warning" style="margin-bottom: 15px;"></i>
                                    <h4>Chưa chấm công</h4>
                                    <p>Bạn chưa chấm công hôm nay</p>
                                    <a href="chamcong.php" class="btn btn-primary btn-sm">
                                        <i class="fa fa-clock-o"></i> Chấm công ngay
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Thao tác nhanh -->
            <div class="col-md-6">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bolt"></i> Thao tác nhanh</h3>
                    </div>
                    <div class="box-body">
                        <?php if ($isAdmin): ?>
                            <a href="danhsachnhanvien.php" class="quick-btn">
                                <i class="fa fa-users"></i>
                                <strong>Quản lý nhân viên</strong>
                            </a>
                            
                            <a href="dulieuchamcong.php" class="quick-btn">
                                <i class="fa fa-clock-o"></i>
                                <strong>Quản lý chấm công</strong>
                            </a>
                            
                            <a href="xemdonnghiphep.php" class="quick-btn">
                                <i class="fa fa-calendar"></i>
                                <strong>Duyệt nghỉ phép</strong>
                            </a>
                            
                            <a href="thongketongquan.php" class="quick-btn">
                                <i class="fa fa-bar-chart"></i>
                                <strong>Báo cáo thống kê</strong>
                            </a>
                        <?php else: ?>
                            <a href="chamcong.php" class="quick-btn">
                                <i class="fa fa-clock-o"></i>
                                <strong>Chấm công</strong>
                            </a>
                            
                            <a href="xinnghiphep.php" class="quick-btn">
                                <i class="fa fa-calendar"></i>
                                <strong>Xin nghỉ phép</strong>
                            </a>
                            
                            <a href="chitietluong.php" class="quick-btn">
                                <i class="fa fa-money"></i>
                                <strong>Xem lương</strong>
                            </a>
                            
                            <a href="chitietnhanvien.php" class="quick-btn">
                                <i class="fa fa-user"></i>
                                <strong>Thông tin cá nhân</strong>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông báo -->
        <?php if (!empty($thongBao)): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bell"></i> Thông báo</h3>
                    </div>
                    <div class="box-body">
                        <?php foreach ($thongBao as $tb): ?>
                            <div class="alert-simple alert-<?php echo $tb['type']; ?>">
                                <i class="fa fa-info-circle"></i>
                                <span style="color: black;"><?php echo $tb['message']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </section>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Đảm bảo jQuery được load trước
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard DOM loaded, initializing...');
    
    // Cập nhật đồng hồ
    function updateClock() {
        const now = new Date();
        
        // Format time
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const timeString = `${hours}:${minutes}:${seconds}`;
        
        // Format date
        const days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
        const dayName = days[now.getDay()];
        const day = String(now.getDate()).padStart(2, '0');
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const year = now.getFullYear();
        const dateString = `${dayName}, ${day}/${month}/${year}`;
        
        // Update DOM elements
        const timeElement = document.getElementById('current-time');
        const dateElement = document.getElementById('current-date');
        
        if (timeElement) {
            timeElement.classList.remove('loading-time');
            timeElement.textContent = timeString;
        }
        if (dateElement) {
            dateElement.textContent = dateString;
        }
        
        console.log('Clock updated:', timeString);
    }
    
    // Cập nhật thời tiết (giả lập)
    function updateWeather() {
        const weathers = [
            { temp: '25°C', desc: 'Trời nắng, độ ẩm 70%', icon: 'fa-sun-o' },
            { temp: '23°C', desc: 'Nhiều mây, độ ẩm 80%', icon: 'fa-cloud' },
            { temp: '27°C', desc: 'Nắng gắt, độ ẩm 65%', icon: 'fa-sun-o' },
            { temp: '22°C', desc: 'Mưa nhỏ, độ ẩm 90%', icon: 'fa-tint' }
        ];
        
        const randomWeather = weathers[Math.floor(Math.random() * weathers.length)];
        const tempElement = document.getElementById('temperature');
        const descElement = document.getElementById('weather-desc');
        const iconElement = document.querySelector('.weather-box .icon i');
        
        if (tempElement) tempElement.textContent = randomWeather.temp;
        if (descElement) descElement.textContent = randomWeather.desc;
        if (iconElement) {
            iconElement.className = 'fa ' + randomWeather.icon;
        }
        
        console.log('Weather updated:', randomWeather.temp);
    }
    
    // Khởi tạo ngay lập tức
    updateClock();
    updateWeather();
    
    // Cập nhật đồng hồ mỗi giây
    setInterval(updateClock, 1000);
    
    // Cập nhật thời tiết mỗi 5 phút
    setInterval(updateWeather, 300000);
    
    console.log('Dashboard initialized successfully!');
    console.log('Clock will update every second');
    console.log('Weather will update every 5 minutes');
});

// jQuery ready function as backup
$(document).ready(function() {
    console.log('jQuery ready executed as well');
    
    // Animation effects (chỉ khi jQuery available)
    $('.quick-btn').each(function(index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
    });
    
    $('.small-box').each(function(index) {
        $(this).css('animation-delay', (index * 0.2) + 's');
    });
    
    $('.alert-simple').each(function(index) {
        $(this).css('animation-delay', (index * 0.3) + 's');
    });
});

// Fun easter egg - click welcome card 5 times
let clickCount = 0;
document.addEventListener('click', function(e) {
    if (e.target.closest('.welcome-card')) {
        clickCount++;
        const welcomeCard = e.target.closest('.welcome-card');
        if (clickCount === 5) {
            welcomeCard.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #feca57 50%, #48dbfb 100%)';
            setTimeout(() => {
                welcomeCard.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                clickCount = 0;
            }, 3000);
        }
    }
});
</script>

<?php
    include('../layouts/footer.php');
} else {
    header('Location: login.php');
    exit();
}
?>