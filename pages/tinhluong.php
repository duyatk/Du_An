<!-- Đạt -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $canAccess = false;
  
  
  if(isset($row_acc) && $row_acc['Chucvu'] == 'admin') {
    $canAccess = true;
  }
  
  
  if(isset($row_acc) && isset($row_acc['MaNV'])) {
    $maNV = $row_acc['MaNV'];
    $queryPhongBan = "SELECT pb.TenPhongBan 
                      FROM NhanVien nv 
                      JOIN PhongBan pb ON nv.MaPb = pb.MaPb 
                      WHERE nv.MaNV = '$maNV'";
    $resultPhongBan = mysqli_query($conn, $queryPhongBan);
    
    if($resultPhongBan && mysqli_num_rows($resultPhongBan) > 0) {
      $phongBan = mysqli_fetch_assoc($resultPhongBan);
      if($phongBan['TenPhongBan'] == 'Kế toán') {
        $canAccess = true;
      }
    }
  }
  
  if(!$canAccess) {
    echo "<script>
      alert('Bạn không có quyền truy cập trang này!');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }

  
  $maNhanVien = isset($_GET['id']) ? $_GET['id'] : '';
  $thang = isset($_GET['thang']) ? $_GET['thang'] : date('m');
  $nam = isset($_GET['nam']) ? $_GET['nam'] : date('Y');
  
  if(empty($maNhanVien)) {
    echo "<script>
      alert('Thiếu thông tin nhân viên!');
      window.location.href='tinhluongtatca.php?p=salary&a=calculate_all&thang=$thang&nam=$nam';
    </script>";
    exit;
  }
  
  
  $queryNhanVien = "SELECT nv.MaNV, nv.Hoten, nv.ChucVu, pb.TenPhongBan, l.LuongCoBan, 
                    l.PhuCapAnTrua, l.PhuCapDiLai, l.BHXH, l.BHYT, l.ThueTNCN
                    FROM NhanVien nv 
                    JOIN PhongBan pb ON nv.MaPb = pb.MaPb
                    LEFT JOIN Luong l ON nv.MaNV = l.MaNV
                    WHERE nv.MaNV = '$maNhanVien'
                    AND l.LuongCoBan IS NOT NULL";
  $resultNhanVien = mysqli_query($conn, $queryNhanVien);
  
  if(mysqli_num_rows($resultNhanVien) == 0) {
    echo "<script>
      alert('Không tìm thấy thông tin nhân viên hoặc nhân viên chưa có bảng lương!');
      window.location.href='tinhluongtatca.php?p=salary&a=calculate_all&thang=$thang&nam=$nam';
    </script>";
    exit;
  }
  
  $nhanVien = mysqli_fetch_assoc($resultNhanVien);
  
  
  if(isset($_POST['tinhluong'])) {
    $error = array();
    $success = array();
    $showMess = false;
    
    
    $ngayDauThang = date("$nam-$thang-01");
    $ngayCuoiThang = date("Y-m-t", strtotime($ngayDauThang));
    
    $queryChamCong = "SELECT * FROM ChamCong 
                      WHERE MaNV = '$maNhanVien' 
                      AND Ngay BETWEEN '$ngayDauThang' AND '$ngayCuoiThang'
                      ORDER BY Ngay ASC";
    $resultChamCong = mysqli_query($conn, $queryChamCong);
    $tongNgayCong = 0;
    $tongGioLam = 0;
    $tongGioTangCa = 0;
    
    while ($row = mysqli_fetch_array($resultChamCong)) {
      
      if($row['TrangThai'] == 'Đã hoàn thành' || $row['TrangThai'] == 'Đi muộn - Đã hoàn thành') {
        $tongNgayCong++;
        $tongGioLam += $row['SoGioLam'];
        $tongGioTangCa += $row['GioTangCa'];
      }
    }
    
    
    $queryKTKL = "SELECT * FROM KTKL 
                  WHERE MaNV = '$maNhanVien' 
                  AND MONTH(NgayApDung) = '$thang' 
                  AND YEAR(NgayApDung) = '$nam'";
    $resultKTKL = mysqli_query($conn, $queryKTKL);
    $tongThuong = 0;
    $tongPhat = 0;
    
    while ($row = mysqli_fetch_array($resultKTKL)) {
      if($row['LoaiSuKien'] == 'Khen thưởng') {
        $tongThuong += $row['SoTien'];
      } else if($row['LoaiSuKien'] == 'Kỷ luật') {
        $tongPhat += $row['SoTien'];
      }
    }
    
    
    $luongCoBan = $nhanVien['LuongCoBan'];
    $phuCapAnTrua = $nhanVien['PhuCapAnTrua'];
    $phuCapDiLai = $nhanVien['PhuCapDiLai'];
    $bhxhRate = $nhanVien['BHXH'] / 100;
    $bhytRate = $nhanVien['BHYT'] / 100;
    $thueTNCNRate = $nhanVien['ThueTNCN'] / 100;
    
    $soNgayLamViecChuan = 22;
    
    
    if($nhanVien['ChucVu'] == 'Thực tập sinh') {
      
      $luongTheoNgayCong = ($luongCoBan * 0.75 / $soNgayLamViecChuan) * $tongNgayCong;
      $luongGioBinhThuong = ($luongCoBan * 0.75) / ($soNgayLamViecChuan * 8);
      $luongTangCa = $luongGioBinhThuong * 1.5 * $tongGioTangCa;
      $tongPhuCap = $phuCapAnTrua + $phuCapDiLai;
      $tienBHXH = 0;
      $tienBHYT = 0;
      $tienThueTNCN = 0;
      $thucLanh = $luongTheoNgayCong + $luongTangCa + $tongPhuCap + $tongThuong - $tongPhat;
    } else {
      
      $luongTheoNgayCong = ($luongCoBan / $soNgayLamViecChuan) * $tongNgayCong;
      $luongGioBinhThuong = $luongCoBan / ($soNgayLamViecChuan * 8);
      $luongTangCa = $luongGioBinhThuong * 1.5 * $tongGioTangCa;
      $tongPhuCap = $phuCapAnTrua + $phuCapDiLai;
      $tienBHXH = $luongCoBan * $bhxhRate;
      $tienBHYT = $luongCoBan * $bhytRate;
      $thuNhapTruocThue = $luongTheoNgayCong + $luongTangCa + $tongPhuCap + $tongThuong - $tongPhat;
      $thuNhapTinhThue = $thuNhapTruocThue - $tienBHXH - $tienBHYT;
      $tienThueTNCN = $thuNhapTinhThue > 0 ? $thuNhapTinhThue * $thueTNCNRate : 0;
      $thucLanh = $thuNhapTruocThue - $tienBHXH - $tienBHYT - $tienThueTNCN;
    }
    
    
    $queryCheckBangLuong = "SELECT * FROM BangLuongThang 
                            WHERE MaNV = '$maNhanVien' 
                            AND Thang = '$thang' 
                            AND Nam = '$nam'";
    $resultCheckBangLuong = mysqli_query($conn, $queryCheckBangLuong);
    
    if(mysqli_num_rows($resultCheckBangLuong) > 0) {
      
      $bangLuongThang = mysqli_fetch_assoc($resultCheckBangLuong);
      $maBangLuong = $bangLuongThang['MaBangLuong'];
      
      $updateBangLuong = "UPDATE BangLuongThang SET 
                          LuongCoBan = '$luongCoBan',
                          NgayCongThucTe = '$tongNgayCong',
                          LuongTheoNgayCong = '$luongTheoNgayCong',
                          GioTangCa = '$tongGioTangCa',
                          LuongTangCa = '$luongTangCa',
                          PhuCap = '$tongPhuCap',
                          Thuong = '$tongThuong',
                          Phat = '$tongPhat',
                          BHXH = '$tienBHXH',
                          BHYT = '$tienBHYT',
                          ThueTNCN = '$tienThueTNCN',
                          ThucLanh = '$thucLanh',
                          NgayCapNhat = NOW()
                          WHERE MaBangLuong = '$maBangLuong'";
      $resultUpdate = mysqli_query($conn, $updateBangLuong);
      
      if($resultUpdate) {
        $success['success'] = "Đã cập nhật lương cho nhân viên {$nhanVien['Hoten']} thành công!";
      } else {
        $error['error'] = "Có lỗi xảy ra khi cập nhật lương. Vui lòng thử lại!";
      }
    } else {
      
      $maBangLuong = "BL" . time() . rand(1000, 9999);
      
      $insertBangLuong = "INSERT INTO BangLuongThang(MaBangLuong, MaNV, Thang, Nam, LuongCoBan, 
                          NgayCongThucTe, LuongTheoNgayCong, GioTangCa, LuongTangCa, 
                          PhuCap, Thuong, Phat, BHXH, BHYT, ThueTNCN, ThucLanh, NgayCapNhat) 
                          VALUES('$maBangLuong', '$maNhanVien', '$thang', '$nam', '$luongCoBan', 
                          '$tongNgayCong', '$luongTheoNgayCong', '$tongGioTangCa', '$luongTangCa', 
                          '$tongPhuCap', '$tongThuong', '$tongPhat', '$tienBHXH', '$tienBHYT', 
                          '$tienThueTNCN', '$thucLanh', NOW())";
      $resultInsert = mysqli_query($conn, $insertBangLuong);
      
      if($resultInsert) {
        $success['success'] = "Đã tạo mới lương cho nhân viên {$nhanVien['Hoten']} thành công!";
      } else {
        $error['error'] = "Có lỗi xảy ra khi tạo bảng lương. Vui lòng thử lại!";
      }
    }
    
    $showMess = true;
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Tính lương nhân viên</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachbangluong.php?p=salary&a=list">Bảng lương</a></li>
      <li><a href="tinhluongtatca.php?p=salary&a=calculate_all&thang=<?php echo $thang; ?>&nam=<?php echo $nam; ?>">Tính lương tất cả</a></li>
      <li class="active"><?php echo $nhanVien['Hoten']; ?></li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <!-- Hiển thị thông báo -->
        <?php 
          
          if(isset($error) && !empty($error) && isset($showMess) && $showMess == true) {
            echo "<div class='alert alert-danger alert-dismissible'>";
            echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
            echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
            foreach ($error as $err) {
              echo $err . "<br/>";
            }
            echo "</div>";
          }
          
          
          if(isset($success) && !empty($success) && isset($showMess) && $showMess == true) {
            echo "<div class='alert alert-success alert-dismissible'>";
            echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
            echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
            foreach ($success as $suc) {
              echo $suc . "<br/>";
            }
            echo "</div>";
          }
        ?>
        
        <!-- Thông tin nhân viên -->
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title">Thông tin nhân viên</h3>
          </div>
          <div class="box-body">
            <div class="row">
              <div class="col-md-6">
                <p><strong>Mã nhân viên:</strong> <?php echo $nhanVien['MaNV']; ?></p>
                <p><strong>Họ tên:</strong> <?php echo $nhanVien['Hoten']; ?></p>
                <p><strong>Chức vụ:</strong> <?php 
                  if($nhanVien['ChucVu'] == 'Thực tập sinh') {
                    echo "<span class='label label-info'>" . $nhanVien['ChucVu'] . "</span>";
                  } else {
                    echo $nhanVien['ChucVu'];
                  }
                ?></p>
                <p><strong>Phòng ban:</strong> <?php echo $nhanVien['TenPhongBan']; ?></p>
              </div>
              <div class="col-md-6">
                <p><strong>Lương cơ bản:</strong> <?php echo number_format($nhanVien['LuongCoBan']); ?> VNĐ</p>
                <p><strong>Phụ cấp ăn trua:</strong> <?php echo number_format($nhanVien['PhuCapAnTrua']); ?> VNĐ</p>
                <p><strong>Phụ cấp đi lại:</strong> <?php echo number_format($nhanVien['PhuCapDiLai']); ?> VNĐ</p>
                <p><strong>Tháng/Năm:</strong> <?php echo $thang; ?>/<?php echo $nam; ?></p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Form xác nhận tính lương -->
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Tính lương cho nhân viên</h3>
          </div>
          <div class="box-body">
            <form method="POST" action="">
              <p>Bạn có chắc muốn tính lương cho nhân viên <strong><?php echo $nhanVien['Hoten']; ?></strong> trong tháng <strong><?php echo $thang; ?>/<?php echo $nam; ?></strong>?</p>
              
              <div class="form-group">
                <button type="submit" name="tinhluong" class="btn btn-success">
                  <i class="fa fa-calculator"></i> Xác nhận tính lương
                </button>
                <a href="tinhluongtatca.php?p=salary&a=calculate_all&thang=<?php echo $thang; ?>&nam=<?php echo $nam; ?>" class="btn btn-default">
                  <i class="fa fa-arrow-left"></i> Quay lại danh sách
                </a>
                <a href="chitietluong.php?id=<?php echo $maNhanVien; ?>&thang=<?php echo $thang; ?>&nam=<?php echo $nam; ?>" class="btn btn-info">
                  <i class="fa fa-eye"></i> Xem chi tiết lương
                </a>
              </div>
            </form>
          </div>
        </div>
        
        <!-- Ghi chú -->
        <div class="box box-warning">
          <div class="box-header with-border">
            <h3 class="box-title">Ghi chú về cách tính lương</h3>
          </div>
          <div class="box-body">
            <ul>
              <li>Hệ thống sẽ tự động thu thập dữ liệu chấm công, khen thưởng/kỷ luật của nhân viên trong tháng được chọn</li>
              <li><strong>Đối với thực tập sinh:</strong> Lương được tính = 75% lương cơ bản + phụ cấp, không trừ BHXH, BHYT và thuế TNCN</li>
              <li><strong>Đối với nhân viên chính thức:</strong> Lương được tính đầy đủ với các khoản trừ bảo hiểm và thuế</li>
              <li>Tiền phạt đi muộn đã được tính trong khoản kỷ luật (100,000 VNĐ/ngày) nên không tính thêm</li>
              <li>Nếu nhân viên đã có bảng lương trong tháng, hệ thống sẽ cập nhật lại thông tin mới nhất</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
  exit;
}
?>