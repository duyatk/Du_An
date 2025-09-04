<!-- Minh -->
<!-- Đạt -->
 
<?php
session_start();

if (isset($_SESSION['username'])) {
    include('../layouts/header.php');
    include('../layouts/topbar.php');
    include('../layouts/sidebar.php');

    // Kiểm tra quyền admin
    $isAdmin = isset($row_acc) && $row_acc['MaChucVu'] == 'ad';

    // FIXED: Kiểm tra kết nối database
    if (!isset($conn) || !$conn) {
        die("Lỗi: Không thể kết nối database. Vui lòng kiểm tra file header.php");
    }

    // Query danh sách nhân viên với error handling
    $query = "SELECT nv.MaNV, nv.Hoten, nv.SDT, nv.CCCD, nv.GioiTinh, 
              DATE_FORMAT(nv.NgaySinh, '%d/%m/%Y') as NgaySinh, 
              DATE_FORMAT(nv.NgayVaoLam, '%d/%m/%Y') as NgayVaoLam, 
              nv.MaChucVu, COALESCE(pb.TenPhongBan, 'Chưa phân phòng') as PhongBan
              FROM nhanvien nv
              LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
              ORDER BY nv.MaNV";
    
    $result = mysqli_query($conn, $query);
    if (!$result) {
        echo "<div class='alert alert-danger'>Lỗi query nhân viên: " . mysqli_error($conn) . "</div>";
    }

    // Thống kê với error handling
    function getStatistic($conn, $query, $field) {
        $result = mysqli_query($conn, $query);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            return $row[$field] ?? 0;
        }
        return 0;
    }

    $tongNV = getStatistic($conn, "SELECT COUNT(*) as tongNV FROM nhanvien", 'tongNV');
    $tongPB = getStatistic($conn, "SELECT COUNT(*) as tongPB FROM phongban", 'tongPB');
    $tongTK = getStatistic($conn, "SELECT COUNT(*) as tongTK FROM taikhoan", 'tongTK');
    $tongKhenThuong = getStatistic($conn, "SELECT COUNT(*) as tongKhenThuong FROM ktkl WHERE LoaiSuKien = 'Khen thưởng'", 'tongKhenThuong');
    $tongTienKhenThuong = getStatistic($conn, "SELECT COALESCE(SUM(SoTien), 0) as tongTienKhenThuong FROM ktkl WHERE LoaiSuKien = 'Khen thưởng'", 'tongTienKhenThuong');
    $tongNghiViec = getStatistic($conn, "SELECT COUNT(*) as tongNghiViec FROM nghiviec", 'tongNghiViec');

    // Thống kê vắng mặt hôm nay
    $ngayHienTai = date('Y-m-d');
    $queryVang = "SELECT COUNT(*) as tongVang FROM nhanvien nv 
                  WHERE nv.MaNV NOT IN (
                      SELECT DISTINCT MaNV FROM chamcong WHERE Ngay = '$ngayHienTai' AND MaNV IS NOT NULL
                  )";
    $tongVang = getStatistic($conn, $queryVang, 'tongVang');

    // Thống kê lương tháng
    $thangHienTai = date('m');
    $namHienTai = date('Y');
    $queryLuongThang = "SELECT COALESCE(SUM(ThucLanh), 0) as tongLuongThang 
                        FROM bangluongthang 
                        WHERE Thang = '$thangHienTai' AND Nam = '$namHienTai'";
    $tongLuongThang = getStatistic($conn, $queryLuongThang, 'tongLuongThang');

    // FIXED: Dữ liệu biểu đồ với kiểm tra lỗi
    function getChartData($conn, $query) {
        $result = mysqli_query($conn, $query);
        $data = array();
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // Dữ liệu biểu đồ - Nhân viên theo phòng ban
    $queryNVPhongBan = "SELECT COALESCE(pb.TenPhongBan, 'Chưa phân phòng') as TenPhongBan, 
                               COUNT(nv.MaNV) as SoNV 
                        FROM phongban pb 
                        LEFT JOIN nhanvien nv ON pb.MaPb = nv.MaPb 
                        WHERE pb.TenPhongBan IS NOT NULL
                        GROUP BY pb.MaPb, pb.TenPhongBan
                        HAVING SoNV > 0";
    $dataNVPhongBan = getChartData($conn, $queryNVPhongBan);

    // Dữ liệu biểu đồ - Giới tính  
    $queryGioiTinh = "SELECT GioiTinh, COUNT(*) as SoLuong 
                      FROM nhanvien 
                      WHERE GioiTinh IS NOT NULL AND GioiTinh != '' 
                      GROUP BY GioiTinh";
    $dataGioiTinh = getChartData($conn, $queryGioiTinh);

    // Dữ liệu biểu đồ - Trạng thái chấm công hôm nay
    $queryTrangThaiCC = "SELECT TrangThai, COUNT(*) as SoLuong 
                         FROM chamcong 
                         WHERE Ngay = '$ngayHienTai' AND TrangThai IS NOT NULL
                         GROUP BY TrangThai";
    $dataTrangThaiCC = getChartData($conn, $queryTrangThaiCC);

    // Dữ liệu biểu đồ - Top 5 nhân viên được khen thưởng lớn nhất tháng
    $queryTop5KhenThuong = "SELECT nv.Hoten, SUM(ktkl.SoTien) as TongKhenThuong
                           FROM ktkl ktkl 
                           INNER JOIN nhanvien nv ON ktkl.MaNV = nv.MaNV 
                           WHERE ktkl.LoaiSuKien = 'Khen thưởng' 
                           AND MONTH(ktkl.NgayApDung) = '$thangHienTai' 
                           AND YEAR(ktkl.NgayApDung) = '$namHienTai'
                           AND ktkl.SoTien > 0
                           GROUP BY ktkl.MaNV, nv.Hoten
                           ORDER BY TongKhenThuong DESC 
                           LIMIT 5";
    $dataTop5KhenThuong = getChartData($conn, $queryTop5KhenThuong);

    // =========================== THÊM CÁC QUERY MỚI ===========================

    // Query Top nhân viên đi muộn nhiều nhất (30 ngày gần nhất)
    $queryTopDiMuon = "SELECT nv.MaNV, nv.Hoten, nv.SDT, pb.TenPhongBan, COUNT(*) as SoLanDiMuon
                       FROM chamcong cc
                       INNER JOIN nhanvien nv ON cc.MaNV = nv.MaNV
                       LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
                       WHERE cc.TrangThai LIKE '%Đi muộn%' 
                       AND cc.Ngay >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                       GROUP BY cc.MaNV, nv.Hoten, nv.SDT, pb.TenPhongBan
                       ORDER BY SoLanDiMuon DESC
                       LIMIT 10";
    $resultTopDiMuon = mysqli_query($conn, $queryTopDiMuon);

    // Query Thống kê nhân viên theo độ tuổi
    $queryDoTuoi = "SELECT 
        CASE 
            WHEN YEAR(CURDATE()) - YEAR(NgaySinh) < 25 THEN 'Dưới 25 tuổi'
            WHEN YEAR(CURDATE()) - YEAR(NgaySinh) BETWEEN 25 AND 35 THEN '25-35 tuổi'
            WHEN YEAR(CURDATE()) - YEAR(NgaySinh) BETWEEN 36 AND 45 THEN '36-45 tuổi'
            WHEN YEAR(CURDATE()) - YEAR(NgaySinh) > 45 THEN 'Trên 45 tuổi'
            ELSE 'Chưa có thông tin'
        END as NhomTuoi,
        nv.MaNV, nv.Hoten, nv.SDT, pb.TenPhongBan,
        YEAR(CURDATE()) - YEAR(NgaySinh) as Tuoi,
        DATE_FORMAT(nv.NgaySinh, '%d/%m/%Y') as NgaySinh
        FROM nhanvien nv
        LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
        WHERE NgaySinh IS NOT NULL AND NgaySinh != '0000-00-00'
        ORDER BY Tuoi DESC";
    $resultDoTuoi = mysqli_query($conn, $queryDoTuoi);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thống kê - HPSOFT</title>
    <!-- Thêm jQuery trước Chart.js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap.min.js"></script>
</head>
<body>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <h1>
            Thống kê tổng quan
            <small>Phần mềm quản lý nhân viên công ty HPSOFT</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Trang chủ</a></li>
            <li class="active">Thống kê</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Stats boxes -->
        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-aqua">
                    <div class="inner">
                        <h3><?php echo number_format($tongNV); ?></h3>
                        <p>Tổng nhân viên</p>
                    </div>
                    <div class="icon"><i class="fa fa-user"></i></div>
                    <a href="#" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3><?php echo number_format($tongKhenThuong); ?></h3>
                        <p>Lượt khen thưởng</p>
                    </div>
                    <div class="icon"><i class="fa fa-trophy"></i></div>
                    <a href="#" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3><?php echo number_format($tongTK); ?></h3>
                        <p>Tài khoản</p>
                    </div>
                    <div class="icon"><i class="fa fa-users"></i></div>
                    <a href="#" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3><?php echo number_format($tongVang); ?></h3>
                        <p>Vắng mặt hôm nay</p>
                    </div>
                    <div class="icon"><i class="fa fa-calendar-times-o"></i></div>
                    <a href="#" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Info boxes -->
        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-blue"><i class="fa fa-building"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Phòng ban</span>
                        <span class="info-box-number"><?php echo number_format($tongPB); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="fa fa-money"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Tiền khen thưởng</span>
                        <span class="info-box-number"><?php echo number_format($tongTienKhenThuong); ?> VNĐ</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-green"><i class="fa fa-credit-card"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Lương tháng</span>
                        <span class="info-box-number"><?php echo number_format($tongLuongThang); ?> VNĐ</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-red"><i class="fa fa-user-times"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Nghỉ việc</span>
                        <span class="info-box-number"><?php echo number_format($tongNghiViec); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <!-- Nhân viên theo phòng ban -->
            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Nhân viên theo phòng ban</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataNVPhongBan)): ?>
                            <canvas id="chartPhongBan" height="300"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">Không có dữ liệu phòng ban</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Giới tính -->
            <div class="col-md-6">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Tỷ lệ giới tính</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataGioiTinh)): ?>
                            <canvas id="chartGioiTinh" height="300"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">Không có dữ liệu giới tính</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Chấm công -->
            <div class="col-md-6">
                <div class="box box-warning">
                    <div class="box-header with-border">
                        <h3 class="box-title">Trạng thái chấm công hôm nay</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataTrangThaiCC)): ?>
                            <canvas id="chartChamCong" height="300"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">Chưa có dữ liệu chấm công hôm nay</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Top khen thưởng -->
            <div class="col-md-6">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title">Top 5 nhân viên được khen thưởng lớn nhất tháng</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataTop5KhenThuong)): ?>
                            <canvas id="chartKhenThuong" height="300"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i>
                                Chưa có dữ liệu khen thưởng trong tháng <?php echo $thangHienTai; ?>/<?php echo $namHienTai; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- =========================== THÊM CÁC BẢNG MỚI =========================== -->

        <!-- Bảng Top nhân viên đi muộn nhiều nhất -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-clock-o"></i> Top nhân viên đi muộn nhiều nhất (30 ngày gần nhất)
                        </h3>
                    </div>
                    <div class="box-body">
                        <?php if ($resultTopDiMuon && mysqli_num_rows($resultTopDiMuon) > 0): ?>
                            <table id="tableTopDiMuon" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Mã NV</th>
                                        <th>Họ tên</th>
                                        <th>SĐT</th>
                                        <th>Phòng ban</th>
                                        <th>Số lần đi muộn</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stt = 1;
                                    while ($row = mysqli_fetch_assoc($resultTopDiMuon)) {
                                        $mauSac = '';
                                        if ($row['SoLanDiMuon'] >= 10) $mauSac = 'danger';
                                        elseif ($row['SoLanDiMuon'] >= 5) $mauSac = 'warning';
                                        else $mauSac = 'info';
                                        
                                        echo "<tr class='$mauSac'>";
                                        echo "<td>" . $stt . "</td>";
                                        echo "<td>" . htmlspecialchars($row['MaNV']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['Hoten']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['SDT'] ?? '') . "</td>";
                                        echo "<td>" . htmlspecialchars($row['TenPhongBan'] ?? 'Chưa phân phòng') . "</td>";
                                        echo "<td><span class='label label-danger'>" . $row['SoLanDiMuon'] . " lần</span></td>";
                                        echo "<td>";
                                        if ($row['SoLanDiMuon'] >= 10) {
                                            echo "<span class='label label-danger'>Cần xử lý</span>";
                                        } elseif ($row['SoLanDiMuon'] >= 5) {
                                            echo "<span class='label label-warning'>Cảnh báo</span>";
                                        } else {
                                            echo "<span class='label label-info'>Bình thường</span>";
                                        }
                                        echo "</td>";
                                        echo "</tr>";
                                        $stt++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-success">
                                <i class="fa fa-check-circle"></i>
                                <strong>Tuyệt vời!</strong> Không có nhân viên nào đi muộn trong 30 ngày qua.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng thống kê nhân viên theo độ tuổi -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-users"></i> Thống kê nhân viên theo độ tuổi
                        </h3>
                    </div>
                    <div class="box-body">
                        <?php if ($resultDoTuoi && mysqli_num_rows($resultDoTuoi) > 0): ?>
                            <table id="tableDoTuoi" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Mã NV</th>
                                        <th>Họ tên</th>
                                        <th>SĐT</th>
                                        <th>Phòng ban</th>
                                        <th>Ngày sinh</th>
                                        <th>Tuổi</th>
                                        <th>Nhóm tuổi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stt = 1;
                                    while ($row = mysqli_fetch_assoc($resultDoTuoi)) {
                                        echo "<tr>";
                                        echo "<td>" . $stt . "</td>";
                                        echo "<td>" . htmlspecialchars($row['MaNV']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['Hoten']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['SDT'] ?? '') . "</td>";
                                        echo "<td>" . htmlspecialchars($row['TenPhongBan'] ?? 'Chưa phân phòng') . "</td>";
                                        echo "<td>" . htmlspecialchars($row['NgaySinh']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['Tuoi']) . " tuổi</td>";
                                        echo "<td>";
                                        $nhomTuoi = $row['NhomTuoi'];
                                        $labelClass = '';
                                        switch($nhomTuoi) {
                                            case 'Dưới 25 tuổi': $labelClass = 'success'; break;
                                            case '25-35 tuổi': $labelClass = 'primary'; break;
                                            case '36-45 tuổi': $labelClass = 'warning'; break;
                                            case 'Trên 45 tuổi': $labelClass = 'danger'; break;
                                            default: $labelClass = 'default';
                                        }
                                        echo "<span class='label label-$labelClass'>" . htmlspecialchars($nhomTuoi) . "</span>";
                                        echo "</td>";
                                        echo "</tr>";
                                        $stt++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fa fa-exclamation-triangle"></i>
                                Không có dữ liệu ngày sinh của nhân viên.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    console.log('Đang khởi tạo thống kê...');
    
    // Khởi tạo DataTables cho các bảng
    $('#tableTopDiMuon').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"
        },
        "pageLength": 10,
        "order": [[ 5, "desc" ]] // Sắp xếp theo số lần đi muộn giảm dần
    });
    
    $('#tableDoTuoi').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"
        },
        "pageLength": 15,
        "order": [[ 6, "desc" ]] // Sắp xếp theo tuổi giảm dần
    });

    // Biểu đồ nhân viên theo phòng ban
    <?php if (!empty($dataNVPhongBan)): ?>
    const ctxPhongBan = document.getElementById('chartPhongBan').getContext('2d');
    const chartPhongBan = new Chart(ctxPhongBan, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_column($dataNVPhongBan, 'TenPhongBan')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($dataNVPhongBan, 'SoNV')); ?>,
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
                    '#9966FF', '#FF9F40', '#FF6384', '#C9CBCF'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    <?php endif; ?>

    // Biểu đồ giới tính
    <?php if (!empty($dataGioiTinh)): ?>
    const ctxGioiTinh = document.getElementById('chartGioiTinh').getContext('2d');
    const chartGioiTinh = new Chart(ctxGioiTinh, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode(array_column($dataGioiTinh, 'GioiTinh')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($dataGioiTinh, 'SoLuong')); ?>,
                backgroundColor: ['#36A2EB', '#FF6384']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    <?php endif; ?>

    // Biểu đồ chấm công
    <?php if (!empty($dataTrangThaiCC)): ?>
    const ctxChamCong = document.getElementById('chartChamCong').getContext('2d');
    const chartChamCong = new Chart(ctxChamCong, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_column($dataTrangThaiCC, 'TrangThai')); ?>,
            datasets: [{
                label: 'Số lượng',
                data: <?php echo json_encode(array_column($dataTrangThaiCC, 'SoLuong')); ?>,
                backgroundColor: [
                    '#28a745', '#ffc107', '#dc3545', '#6c757d', '#17a2b8'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    <?php endif; ?>

    // Biểu đồ khen thưởng
    <?php if (!empty($dataTop5KhenThuong)): ?>
    const ctxKhenThuong = document.getElementById('chartKhenThuong').getContext('2d');
    const chartKhenThuong = new Chart(ctxKhenThuong, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_column($dataTop5KhenThuong, 'Hoten')); ?>,
            datasets: [{
                label: 'Số tiền khen thưởng (VNĐ)',
                data: <?php echo json_encode(array_column($dataTop5KhenThuong, 'TongKhenThuong')); ?>,
                backgroundColor: '#FFC107'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' VNĐ';
                        }
                    }
                }
            }
        }
    });
    <?php endif; ?>
});

// Debug script
console.log('=== DEBUG THỐNG KÊ ===');
console.log('Tổng nhân viên:', <?php echo $tongNV; ?>);
console.log('Tổng phòng ban:', <?php echo $tongPB; ?>);
console.log('Tổng tài khoản:', <?php echo $tongTK; ?>);
console.log('Tổng khen thưởng:', <?php echo $tongKhenThuong; ?>);
console.log('Dữ liệu phòng ban:', <?php echo json_encode($dataNVPhongBan); ?>);
console.log('Dữ liệu giới tính:', <?php echo json_encode($dataGioiTinh); ?>);
console.log('Dữ liệu chấm công:', <?php echo json_encode($dataTrangThaiCC); ?>);
console.log('Dữ liệu khen thưởng:', <?php echo json_encode($dataTop5KhenThuong); ?>);

// Kiểm tra jQuery và các thư viện
$(document).ready(function() {
    console.log('jQuery loaded:', typeof $ !== 'undefined');
    console.log('Chart.js loaded:', typeof Chart !== 'undefined');
    console.log('DataTables loaded:', typeof $.fn.DataTable !== 'undefined');
    
    // Hiển thị thông báo khi tất cả đã load xong
    setTimeout(function() {
        console.log('Trang thống kê đã load hoàn tất!');
    }, 1000);
});

// Error handler
window.addEventListener('error', function(e) {
    console.error('Lỗi JavaScript:', e.error);
});
</script>

<?php
    include('../layouts/footer.php');
} else {
    header('Location: login.php');
    exit();
}
?>