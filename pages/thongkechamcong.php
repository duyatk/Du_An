<!-- Minh -->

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

    // Lấy thông tin filter từ GET
    $filterMonth = isset($_GET['month']) ? $_GET['month'] : date('m');
    $filterYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
    $filterDepartment = isset($_GET['department']) ? $_GET['department'] : '';
    $filterEmployee = isset($_GET['employee']) ? $_GET['employee'] : '';

    // Function thống kê với error handling
    function getStatistic($conn, $query, $field) {
        $result = mysqli_query($conn, $query);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            return $row[$field] ?? 0;
        }
        return 0;
    }

    // Function lấy dữ liệu với error handling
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

    // =========================== THỐNG KÊ TỔNG QUAN ===========================

    // Thống kê chấm công hôm nay
    $ngayHienTai = date('Y-m-d');
    $tongNVDiLam = getStatistic($conn, "SELECT COUNT(*) as tong FROM chamcong WHERE Ngay = '$ngayHienTai' AND TrangThai = 'Đã hoàn thành'", 'tong');
    $tongNVDiMuon = getStatistic($conn, "SELECT COUNT(*) as tong FROM chamcong WHERE Ngay = '$ngayHienTai' AND TrangThai LIKE '%Đi muộn%'", 'tong');
    $tongNVVangMat = getStatistic($conn, "SELECT COUNT(*) as tong FROM chamcong WHERE Ngay = '$ngayHienTai' AND TrangThai = 'Vắng mặt'", 'tong');
    $tongNVNghiPhep = getStatistic($conn, "SELECT COUNT(*) as tong FROM chamcong WHERE Ngay = '$ngayHienTai' AND TrangThai LIKE '%Nghỉ phép%'", 'tong');

    // Thống kê chấm công tháng hiện tại
    $thangHienTai = date('m');
    $namHienTai = date('Y');
    $tongGioTangCa = getStatistic($conn, "SELECT COALESCE(SUM(GioTangCa), 0) as tong FROM chamcong WHERE MONTH(Ngay) = '$thangHienTai' AND YEAR(Ngay) = '$namHienTai'", 'tong');
    $tongSoGioLam = getStatistic($conn, "SELECT COALESCE(SUM(SoGioLam), 0) as tong FROM chamcong WHERE MONTH(Ngay) = '$thangHienTai' AND YEAR(Ngay) = '$namHienTai' AND SoGioLam > 0", 'tong');
    $tongLanDiMuonThang = getStatistic($conn, "SELECT COUNT(*) as tong FROM chamcong WHERE MONTH(Ngay) = '$thangHienTai' AND YEAR(Ngay) = '$namHienTai' AND TrangThai LIKE '%Đi muộn%'", 'tong');
    $tongLanVangMatThang = getStatistic($conn, "SELECT COUNT(*) as tong FROM chamcong WHERE MONTH(Ngay) = '$thangHienTai' AND YEAR(Ngay) = '$namHienTai' AND TrangThai = 'Vắng mặt'", 'tong');

    // =========================== DỮ LIỆU BIỂU ĐỒ ===========================

    // Biểu đồ trạng thái chấm công hôm nay
    $dataTrangThaiHomNay = getChartData($conn, "
        SELECT TrangThai, COUNT(*) as SoLuong 
        FROM chamcong 
        WHERE Ngay = '$ngayHienTai' 
        GROUP BY TrangThai
        ORDER BY SoLuong DESC
    ");

    // Biểu đồ chấm công theo phòng ban hôm nay
    $dataChamCongPhongBan = getChartData($conn, "
        SELECT COALESCE(pb.TenPhongBan, 'Chưa phân phòng') as TenPhongBan,
               COUNT(CASE WHEN cc.TrangThai = 'Đã hoàn thành' THEN 1 END) as DaHoanThanh,
               COUNT(CASE WHEN cc.TrangThai LIKE '%Đi muộn%' THEN 1 END) as DiMuon,
               COUNT(CASE WHEN cc.TrangThai = 'Vắng mặt' THEN 1 END) as VangMat
        FROM chamcong cc
        INNER JOIN nhanvien nv ON cc.MaNV = nv.MaNV
        LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
        WHERE cc.Ngay = '$ngayHienTai'
        GROUP BY pb.MaPb, pb.TenPhongBan
        HAVING (DaHoanThanh + DiMuon + VangMat) > 0
    ");

    // Biểu đồ chấm công 7 ngày gần nhất
    $dataChamCong7Ngay = getChartData($conn, "
        SELECT DATE_FORMAT(Ngay, '%d/%m') as NgayThang,
               COUNT(CASE WHEN TrangThai = 'Đã hoàn thành' THEN 1 END) as DaHoanThanh,
               COUNT(CASE WHEN TrangThai LIKE '%Đi muộn%' THEN 1 END) as DiMuon,
               COUNT(CASE WHEN TrangThai = 'Vắng mặt' THEN 1 END) as VangMat,
               COUNT(CASE WHEN TrangThai LIKE '%Nghỉ phép%' THEN 1 END) as NghiPhep
        FROM chamcong 
        WHERE Ngay >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY Ngay
        ORDER BY Ngay ASC
    ");

    // Biểu đồ top nhân viên tăng ca nhiều nhất tháng
    $dataTopTangCa = getChartData($conn, "
        SELECT nv.Hoten, COALESCE(SUM(cc.GioTangCa), 0) as TongGioTangCa
        FROM chamcong cc
        INNER JOIN nhanvien nv ON cc.MaNV = nv.MaNV
        WHERE MONTH(cc.Ngay) = '$thangHienTai' AND YEAR(cc.Ngay) = '$namHienTai'
        AND cc.GioTangCa > 0
        GROUP BY cc.MaNV, nv.Hoten
        ORDER BY TongGioTangCa DESC
        LIMIT 10
    ");

    // =========================== DỮ LIỆU BẢNG ===========================

    // Danh sách chấm công hôm nay
    $queryChamCongHomNay = "
        SELECT cc.MaCC, nv.MaNV, nv.Hoten, pb.TenPhongBan, cc.GioVao, cc.GioRa, 
               cc.SoGioLam, cc.GioTangCa, cc.TrangThai, cc.GhiChu
        FROM chamcong cc
        INNER JOIN nhanvien nv ON cc.MaNV = nv.MaNV
        LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
        WHERE cc.Ngay = '$ngayHienTai'
        ORDER BY cc.TrangThai, nv.Hoten
    ";
    $resultChamCongHomNay = mysqli_query($conn, $queryChamCongHomNay);

    // Top nhân viên đi muộn nhiều nhất tháng
    $queryTopDiMuon = "
        SELECT nv.MaNV, nv.Hoten, nv.SDT, pb.TenPhongBan, 
               COUNT(*) as SoLanDiMuon,
               AVG(TIME_TO_SEC(TIMEDIFF(cc.GioVao, '08:00:00'))/60) as PhutTrungBinhMuon
        FROM chamcong cc
        INNER JOIN nhanvien nv ON cc.MaNV = nv.MaNV
        LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
        WHERE cc.TrangThai LIKE '%Đi muộn%' 
        AND MONTH(cc.Ngay) = '$thangHienTai' AND YEAR(cc.Ngay) = '$namHienTai'
        GROUP BY cc.MaNV, nv.Hoten, nv.SDT, pb.TenPhongBan
        ORDER BY SoLanDiMuon DESC, PhutTrungBinhMuon DESC
        LIMIT 15
    ";
    $resultTopDiMuon = mysqli_query($conn, $queryTopDiMuon);

    // Thống kê chấm công theo nhân viên (tháng hiện tại)
    $queryThongKeNhanVien = "
        SELECT nv.MaNV, nv.Hoten, pb.TenPhongBan,
               COUNT(CASE WHEN cc.TrangThai = 'Đã hoàn thành' THEN 1 END) as NgayDiLam,
               COUNT(CASE WHEN cc.TrangThai LIKE '%Đi muộn%' THEN 1 END) as NgayDiMuon,
               COUNT(CASE WHEN cc.TrangThai = 'Vắng mặt' THEN 1 END) as NgayVangMat,
               COUNT(CASE WHEN cc.TrangThai LIKE '%Nghỉ phép%' THEN 1 END) as NgayNghiPhep,
               COALESCE(SUM(cc.SoGioLam), 0) as TongGioLam,
               COALESCE(SUM(cc.GioTangCa), 0) as TongGioTangCa
        FROM nhanvien nv
        LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
        LEFT JOIN chamcong cc ON nv.MaNV = cc.MaNV 
            AND MONTH(cc.Ngay) = '$thangHienTai' AND YEAR(cc.Ngay) = '$namHienTai'
        GROUP BY nv.MaNV, nv.Hoten, pb.TenPhongBan
        ORDER BY NgayDiLam DESC, NgayDiMuon ASC
        LIMIT 20
    ";
    $resultThongKeNhanVien = mysqli_query($conn, $queryThongKeNhanVien);

    // Lấy danh sách phòng ban cho filter
    $queryPhongBan = "SELECT MaPb, TenPhongBan FROM phongban ORDER BY TenPhongBan";
    $resultPhongBan = mysqli_query($conn, $queryPhongBan);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thống kê chấm công - HPSOFT</title>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap.min.js"></script>
    <!-- Date picker -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
</head>
<body>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <h1>
            Thống kê chấm công
            <small>Theo dõi và phân tích dữ liệu chấm công nhân viên</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Trang chủ</a></li>
            <li class="active">Thống kê chấm công</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        
        <!-- Filter Box -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-filter"></i> Bộ lọc thống kê</h3>
                    </div>
                    <div class="box-body">
                        <form method="GET" class="form-inline">
                            <div class="form-group" style="margin-right: 15px;">
                                <label>Tháng: </label>
                                <select name="month" class="form-control" style="margin-left: 5px;">
                                    <?php for($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?php echo sprintf('%02d', $i); ?>" <?php echo ($filterMonth == sprintf('%02d', $i)) ? 'selected' : ''; ?>>
                                            Tháng <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="form-group" style="margin-right: 15px;">
                                <label>Năm: </label>
                                <select name="year" class="form-control" style="margin-left: 5px;">
                                    <?php for($i = date('Y'); $i >= date('Y') - 3; $i--): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($filterYear == $i) ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="form-group" style="margin-right: 15px;">
                                <label>Phòng ban: </label>
                                <select name="department" class="form-control" style="margin-left: 5px;">
                                    <option value="">Tất cả phòng ban</option>
                                    <?php if($resultPhongBan && mysqli_num_rows($resultPhongBan) > 0): ?>
                                        <?php while($pb = mysqli_fetch_assoc($resultPhongBan)): ?>
                                            <option value="<?php echo $pb['MaPb']; ?>" <?php echo ($filterDepartment == $pb['MaPb']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($pb['TenPhongBan']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search"></i> Lọc dữ liệu
                            </button>
                            <a href="thongkechamcong.php" class="btn btn-default" style="margin-left: 10px;">
                                <i class="fa fa-refresh"></i> Đặt lại
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats boxes - Thống kê hôm nay -->
        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3><?php echo number_format($tongNVDiLam); ?></h3>
                        <p>Đi làm hôm nay</p>
                    </div>
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                    <a href="#chamcong-homnay" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3><?php echo number_format($tongNVDiMuon); ?></h3>
                        <p>Đi muộn hôm nay</p>
                    </div>
                    <div class="icon"><i class="fa fa-clock-o"></i></div>
                    <a href="#top-dimuon" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3><?php echo number_format($tongNVVangMat); ?></h3>
                        <p>Vắng mặt hôm nay</p>
                    </div>
                    <div class="icon"><i class="fa fa-user-times"></i></div>
                    <a href="#chamcong-homnay" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-blue">
                    <div class="inner">
                        <h3><?php echo number_format($tongNVNghiPhep); ?></h3>
                        <p>Nghỉ phép hôm nay</p>
                    </div>
                    <div class="icon"><i class="fa fa-calendar"></i></div>
                    <a href="#chamcong-homnay" class="small-box-footer">
                        Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Info boxes - Thống kê tháng -->
        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="fa fa-clock-o"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Tổng giờ làm (tháng)</span>
                        <span class="info-box-number"><?php echo number_format($tongSoGioLam, 1); ?> giờ</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-green"><i class="fa fa-moon-o"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Tổng giờ tăng ca</span>
                        <span class="info-box-number"><?php echo number_format($tongGioTangCa, 1); ?> giờ</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="fa fa-exclamation-triangle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Lần đi muộn (tháng)</span>
                        <span class="info-box-number"><?php echo number_format($tongLanDiMuonThang); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-red"><i class="fa fa-ban"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Lần vắng mặt (tháng)</span>
                        <span class="info-box-number"><?php echo number_format($tongLanVangMatThang); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 1 -->
        <div class="row">
            <!-- Biểu đồ trạng thái chấm công hôm nay -->
            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Trạng thái chấm công hôm nay</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataTrangThaiHomNay)): ?>
                            <canvas id="chartTrangThaiHomNay" height="300"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">Chưa có dữ liệu chấm công hôm nay</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Biểu đồ chấm công theo phòng ban -->
            <div class="col-md-6">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Chấm công theo phòng ban hôm nay</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataChamCongPhongBan)): ?>
                            <canvas id="chartChamCongPhongBan" height="300"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">Chưa có dữ liệu chấm công theo phòng ban</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="row">
            <!-- Biểu đồ chấm công 7 ngày gần nhất -->
            <div class="col-md-8">
                <div class="box box-warning">
                    <div class="box-header with-border">
                        <h3 class="box-title">Xu hướng chấm công 7 ngày gần nhất</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataChamCong7Ngay)): ?>
                            <canvas id="chartChamCong7Ngay" height="250"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">Chưa có dữ liệu chấm công 7 ngày</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Top tăng ca -->
            <div class="col-md-4">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Top tăng ca tháng <?php echo $thangHienTai; ?></h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($dataTopTangCa)): ?>
                            <canvas id="chartTopTangCa" height="300"></canvas>
                        <?php else: ?>
                            <div class="alert alert-info">Chưa có dữ liệu tăng ca tháng này</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng chấm công hôm nay -->
        <div class="row" id="chamcong-homnay">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-list"></i> Chi tiết chấm công hôm nay (<?php echo date('d/m/Y'); ?>)
                        </h3>
                    </div>
                    <div class="box-body">
                        <?php if ($resultChamCongHomNay && mysqli_num_rows($resultChamCongHomNay) > 0): ?>
                            <table id="tableChamCongHomNay" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Mã NV</th>
                                        <th>Họ tên</th>
                                        <th>Phòng ban</th>
                                        <th>Giờ vào</th>
                                        <th>Giờ ra</th>
                                        <th>Giờ làm</th>
                                        <th>Tăng ca</th>
                                        <th>Trạng thái</th>
                                        <th>Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stt = 1;
                                    while ($row = mysqli_fetch_assoc($resultChamCongHomNay)) {
                                        echo "<tr>";
                                        echo "<td>" . $stt . "</td>";
                                        echo "<td>" . htmlspecialchars($row['MaNV']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['Hoten']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['TenPhongBan'] ?? 'Chưa phân phòng') . "</td>";
                                        echo "<td><span class='badge bg-red'>" . $row['SoLanDiMuon'] . " lần</span></td>";
                                        echo "<td>" . number_format($row['PhutTrungBinhMuon'], 1) . " phút</td>";
                                        echo "<td><span class='label label-$mauSac'>$mucDo</span></td>";
                                        echo "</tr>";
                                        $hang++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-success">
                                <i class="fa fa-check-circle"></i>
                                <strong>Tuyệt vời!</strong> Không có nhân viên nào đi muộn trong tháng này.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng thống kê nhân viên -->
        <div class="row" id="thongke-nhanvien">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-users"></i> Tổng hợp chấm công theo nhân viên tháng <?php echo $thangHienTai; ?>/<?php echo $namHienTai; ?>
                        </h3>
                    </div>
                    <div class="box-body">
                        <?php if ($resultThongKeNhanVien && mysqli_num_rows($resultThongKeNhanVien) > 0): ?>
                            <table id="tableThongKeNhanVien" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Mã NV</th>
                                        <th>Họ tên</th>
                                        <th>Phòng ban</th>
                                        <th>Ngày đi làm</th>
                                        <th>Ngày đi muộn</th>
                                        <th>Ngày vắng mặt</th>
                                        <th>Ngày nghỉ phép</th>
                                        <th>Tổng giờ làm</th>
                                        <th>Tổng giờ tăng ca</th>
                                        <th>Hiệu suất</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stt = 1;
                                    while ($row = mysqli_fetch_assoc($resultThongKeNhanVien)) {
                                        $tongNgayLamViec = $row['NgayDiLam'] + $row['NgayDiMuon'] + $row['NgayVangMat'] + $row['NgayNghiPhep'];
                                        $hieuSuat = 0;
                                        if ($tongNgayLamViec > 0) {
                                            $hieuSuat = (($row['NgayDiLam'] + $row['NgayDiMuon']) / $tongNgayLamViec) * 100;
                                        }
                                        
                                        echo "<tr>";
                                        echo "<td>" . $stt . "</td>";
                                        echo "<td>" . htmlspecialchars($row['MaNV']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['Hoten']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['TenPhongBan'] ?? 'Chưa phân phòng') . "</td>";
                                        echo "<td><span class='badge bg-green'>" . $row['NgayDiLam'] . "</span></td>";
                                        echo "<td>";
                                        if ($row['NgayDiMuon'] > 0) {
                                            echo "<span class='badge bg-yellow'>" . $row['NgayDiMuon'] . "</span>";
                                        } else {
                                            echo "<span class='badge bg-gray'>0</span>";
                                        }
                                        echo "</td>";
                                        echo "<td>";
                                        if ($row['NgayVangMat'] > 0) {
                                            echo "<span class='badge bg-red'>" . $row['NgayVangMat'] . "</span>";
                                        } else {
                                            echo "<span class='badge bg-gray'>0</span>";
                                        }
                                        echo "</td>";
                                        echo "<td>";
                                        if ($row['NgayNghiPhep'] > 0) {
                                            echo "<span class='badge bg-blue'>" . $row['NgayNghiPhep'] . "</span>";
                                        } else {
                                            echo "<span class='badge bg-gray'>0</span>";
                                        }
                                        echo "</td>";
                                        echo "<td>" . number_format($row['TongGioLam'], 1) . "h</td>";
                                        echo "<td>" . number_format($row['TongGioTangCa'], 1) . "h</td>";
                                        echo "<td>";
                                        if ($hieuSuat >= 90) {
                                            echo "<span class='label label-success'>" . number_format($hieuSuat, 1) . "%</span>";
                                        } elseif ($hieuSuat >= 70) {
                                            echo "<span class='label label-warning'>" . number_format($hieuSuat, 1) . "%</span>";
                                        } else {
                                            echo "<span class='label label-danger'>" . number_format($hieuSuat, 1) . "%</span>";
                                        }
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
                                Không có dữ liệu thống kê nhân viên cho tháng này.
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
    console.log('Đang khởi tạo thống kê chấm công...');
    
    // Khởi tạo DataTables cho các bảng
    $('#tableChamCongHomNay').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"
        },
        "pageLength": 15,
        "order": [[ 8, "asc" ]], // Sắp xếp theo trạng thái
        "columnDefs": [
            { "width": "5%", "targets": 0 }, // STT
            { "width": "8%", "targets": 1 }, // Mã NV
            { "width": "15%", "targets": 2 }, // Họ tên
            { "width": "12%", "targets": 3 }, // Phòng ban
            { "width": "8%", "targets": [4, 5] }, // Giờ vào, ra
            { "width": "8%", "targets": [6, 7] }, // Giờ làm, tăng ca
            { "width": "12%", "targets": 8 }, // Trạng thái
            { "width": "20%", "targets": 9 }  // Ghi chú
        ]
    });
    
    $('#tableTopDiMuon').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"
        },
        "pageLength": 15,
        "order": [[ 5, "desc" ]], // Sắp xếp theo số lần đi muộn
        "paging": false,
        "info": false
    });
    
    $('#tableThongKeNhanVien').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/vi.json"
        },
        "pageLength": 20,
        "order": [[ 4, "desc" ]], // Sắp xếp theo ngày đi làm
        "columnDefs": [
            { "width": "5%", "targets": 0 }, // STT
            { "width": "8%", "targets": 1 }, // Mã NV
            { "width": "15%", "targets": 2 }, // Họ tên
            { "width": "12%", "targets": 3 }, // Phòng ban
            { "width": "8%", "targets": [4, 5, 6, 7] }, // Các ngày
            { "width": "10%", "targets": [8, 9] }, // Giờ làm, tăng ca
            { "width": "8%", "targets": 10 } // Hiệu suất
        ]
    });

    // Biểu đồ trạng thái chấm công hôm nay
    <?php if (!empty($dataTrangThaiHomNay)): ?>
    const chartTrangThaiHomNay = new Chart(document.getElementById('chartTrangThaiHomNay'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_column($dataTrangThaiHomNay, 'TrangThai')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($dataTrangThaiHomNay, 'SoLuong')); ?>,
                backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#17a2b8', '#6f42c1', '#fd7e14']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
    <?php endif; ?>

    // Biểu đồ chấm công theo phòng ban
    <?php if (!empty($dataChamCongPhongBan)): ?>
    const chartChamCongPhongBan = new Chart(document.getElementById('chartChamCongPhongBan'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_column($dataChamCongPhongBan, 'TenPhongBan')); ?>,
            datasets: [
                {
                    label: 'Đã hoàn thành',
                    data: <?php echo json_encode(array_column($dataChamCongPhongBan, 'DaHoanThanh')); ?>,
                    backgroundColor: '#28a745'
                },
                {
                    label: 'Đi muộn',
                    data: <?php echo json_encode(array_column($dataChamCongPhongBan, 'DiMuon')); ?>,
                    backgroundColor: '#ffc107'
                },
                {
                    label: 'Vắng mặt',
                    data: <?php echo json_encode(array_column($dataChamCongPhongBan, 'VangMat')); ?>,
                    backgroundColor: '#dc3545'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { stacked: true },
                y: { 
                    stacked: true,
                    beginAtZero: true
                }
            }
        }
    });
    <?php endif; ?>

    // Biểu đồ chấm công 7 ngày
    <?php if (!empty($dataChamCong7Ngay)): ?>
    const chartChamCong7Ngay = new Chart(document.getElementById('chartChamCong7Ngay'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_column($dataChamCong7Ngay, 'NgayThang')); ?>,
            datasets: [
                {
                    label: 'Đã hoàn thành',
                    data: <?php echo json_encode(array_column($dataChamCong7Ngay, 'DaHoanThanh')); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Đi muộn',
                    data: <?php echo json_encode(array_column($dataChamCong7Ngay, 'DiMuon')); ?>,
                    borderColor: '#ffc107',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Vắng mặt',
                    data: <?php echo json_encode(array_column($dataChamCong7Ngay, 'VangMat')); ?>,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Nghỉ phép',
                    data: <?php echo json_encode(array_column($dataChamCong7Ngay, 'NghiPhep')); ?>,
                    borderColor: '#17a2b8',
                    backgroundColor: 'rgba(23, 162, 184, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
    <?php endif; ?>

    // Biểu đồ top tăng ca
    <?php if (!empty($dataTopTangCa)): ?>
    const chartTopTangCa = new Chart(document.getElementById('chartTopTangCa'), {
        type: 'horizontalBar',
        data: {
            labels: <?php echo json_encode(array_column($dataTopTangCa, 'Hoten')); ?>,
            datasets: [{
                label: 'Giờ tăng ca',
                data: <?php echo json_encode(array_column($dataTopTangCa, 'TongGioTangCa')); ?>,
                backgroundColor: '#17a2b8'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { 
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + 'h';
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.x + ' giờ';
                        }
                    }
                }
            }
        }
    });
    <?php endif; ?>

    // Smooth scroll cho các liên kết anchor
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if( target.length ) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
});

// Debug script
console.log('=== DEBUG THỐNG KÊ CHẤM CÔNG ===');
console.log('Hôm nay:', {
    'Đi làm': <?php echo $tongNVDiLam; ?>,
    'Đi muộn': <?php echo $tongNVDiMuon; ?>,
    'Vắng mặt': <?php echo $tongNVVangMat; ?>,
    'Nghỉ phép': <?php echo $tongNVNghiPhep; ?>
});
console.log('Tháng này:', {
    'Tổng giờ làm': <?php echo $tongSoGioLam; ?>,
    'Tổng giờ tăng ca': <?php echo $tongGioTangCa; ?>,
    'Lần đi muộn': <?php echo $tongLanDiMuonThang; ?>,
    'Lần vắng mặt': <?php echo $tongLanVangMatThang; ?>
});
console.log('Dữ liệu biểu đồ:', {
    'Trạng thái hôm nay': <?php echo json_encode($dataTrangThaiHomNay); ?>,
    'Chấm công phòng ban': <?php echo json_encode($dataChamCongPhongBan); ?>,
    'Chấm công 7 ngày': <?php echo json_encode($dataChamCong7Ngay); ?>,
    'Top tăng ca': <?php echo json_encode($dataTopTangCa); ?>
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
 