<!-- Đạt -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  if(isset($row_acc)) {
    
    if($row_acc['MaChucVu'] != 'ad') {
      
      $username = $_SESSION['username'];
      $sqlCheckDept = "SELECT pb.TenPhongBan FROM NhanVien nv 
                        JOIN TaiKhoan tk ON nv.MaNV = tk.MaNV 
                        JOIN PhongBan pb ON nv.MaPb = pb.MaPb 
                        WHERE tk.Taikhoan = '$username'";
      $resultCheckDept = mysqli_query($conn, $sqlCheckDept);
      $rowCheckDept = mysqli_fetch_array($resultCheckDept);
      
      
      if(!isset($rowCheckDept['TenPhongBan']) || $rowCheckDept['TenPhongBan'] != 'Kế toán') {
        echo "<script>
          alert('Bạn không có quyền truy cập trang này! Chỉ admin và nhân viên phòng Kế toán được phép.');
          window.location.href='index.php?p=index&a=statistic';
        </script>";
        exit;
      }
    }
  }

  
  $nhanVien = array();
  $bangLuong = array();
  $isEdit = false;
  $maLuong = "L" . time();
  
  
  $username = $_SESSION['username'];
  $sqlUserInfo = "SELECT nv.Hoten, nv.MaNV FROM NhanVien nv 
                  JOIN TaiKhoan tk ON nv.MaNV = tk.MaNV 
                  WHERE tk.Taikhoan = '$username'";
  $resultUserInfo = mysqli_query($conn, $sqlUserInfo);
  $userInfo = mysqli_fetch_array($resultUserInfo);

  // SỬA: Thêm JOIN với bảng ChucVu để lấy tên chức vụ
  $queryDanhSachNV = "SELECT nv.MaNV, nv.Hoten, pb.TenPhongBan, cv.TenChucVu 
                      FROM NhanVien nv 
                      JOIN PhongBan pb ON nv.MaPb = pb.MaPb 
                      LEFT JOIN ChucVu cv ON nv.MaChucVu = cv.MaChucVu
                      WHERE nv.MaNV NOT IN (
                        SELECT MaNV FROM Luong
                      )
                      ORDER BY nv.Hoten ASC";
  $resultDanhSachNV = mysqli_query($conn, $queryDanhSachNV);
  $arrNhanVien = array();
  while ($row = mysqli_fetch_array($resultDanhSachNV)) {
    $arrNhanVien[] = $row;
  }

  
  if(isset($_POST['save'])) {
    $error = array();
    $success = array();
    $showMess = false;
    
    
    $maNhanVien = $_POST['maNhanVien'];
    $luongCoBan = str_replace(',', '', $_POST['luongCoBan']);
    $phuCapAnTrua = str_replace(',', '', $_POST['phuCapAnTrua']);
    $phuCapDiLai = str_replace(',', '', $_POST['phuCapDiLai']);
    $bhxh = str_replace(',', '', $_POST['bhxh']);
    $bhyt = str_replace(',', '', $_POST['bhyt']);
    $thueTNCN = str_replace(',', '', $_POST['thueTNCN']);
    $ghiChu = $_POST['ghiChu'];
    $ngayCapNhat = date('Y-m-d');
    
    
    $username = $_SESSION['username'];
    $sqlNguoiTao = "SELECT nv.Hoten FROM NhanVien nv 
                    JOIN TaiKhoan tk ON nv.MaNV = tk.MaNV 
                    WHERE tk.Taikhoan = '$username'";
    $resultNguoiTao = mysqli_query($conn, $sqlNguoiTao);
    $rowNguoiTao = mysqli_fetch_array($resultNguoiTao);
    $tenNguoiTao = isset($rowNguoiTao['Hoten']) ? $rowNguoiTao['Hoten'] : $username;
    
    
    $ghiChu = trim($ghiChu);
    if(!empty($ghiChu)) {
      $ghiChu .= "\n\n";
    }
    $ghiChu .= "Được tạo bởi: " . $tenNguoiTao . " vào ngày " . date('d/m/Y H:i:s');
    
    
    if(empty($maNhanVien)) {
      $error['maNhanVien'] = 'Vui lòng chọn nhân viên';
    }
    
    if(empty($luongCoBan) || !is_numeric($luongCoBan)) {
      $error['luongCoBan'] = 'Vui lòng nhập lương cơ bản hợp lệ';
    }
    
    
    $queryCheck = "SELECT * FROM Luong WHERE MaNV = '$maNhanVien'";
    $resultCheck = mysqli_query($conn, $queryCheck);
    if(mysqli_num_rows($resultCheck) > 0) {
      $error['exists'] = 'Nhân viên này đã có bảng lương. Vui lòng sử dụng chức năng cập nhật.';
    }
    
    if(empty($error)) {
      
      $insert = "INSERT INTO Luong(MaLuong, MaNV, LuongCoBan, PhuCapAnTrua, PhuCapDiLai, 
                 Thuong, Phat, BHXH, BHYT, ThueTNCN, NgayCapNhat, GhiChu) 
                 VALUES('$maLuong', '$maNhanVien', '$luongCoBan', '$phuCapAnTrua', '$phuCapDiLai', 
                 0, 0, '$bhxh', '$bhyt', '$thueTNCN', '$ngayCapNhat', '$ghiChu')";
      $result = mysqli_query($conn, $insert);
      
      if($result) {
        $showMess = true;
        $success['success'] = 'Thêm bảng lương thành công!';
        
        
        echo "<script>
          setTimeout(function() {
            window.location.href = 'danhsachbangluong.php?p=salary&a=list';
          }, 2000);
        </script>";
      } else {
        $error['db'] = 'Lỗi khi thêm bảng lương: ' . mysqli_error($conn);
      }
    }
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Thêm mới bảng lương</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachbangluong.php?p=salary&a=list">Bảng lương</a></li>
      <li class="active">Thêm mới bảng lương</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Thêm mới bảng lương</h3>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php 
              
              if(isset($error) && !empty($error)) {
                echo "<div class='alert alert-danger alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                foreach ($error as $err) {
                  echo $err . "<br/>";
                }
                echo "</div>";
              }
              
              
              if(isset($success) && !empty($success) && isset($showMess) && $showMess == true) {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
                foreach ($success as $suc) {
                  echo $suc . "<br/>";
                }
                echo "</div>";
              }
            ?>
            
            <form action="" method="POST">
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Mã bảng lương:</label>
                    <input type="text" class="form-control" name="maLuong" value="<?php echo $maLuong; ?>" readonly>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Chọn nhân viên: <span style="color: red;">*</span></label>
                    <select name="maNhanVien" class="form-control" required>
                      <option value="">-- Chọn nhân viên --</option>
                      <?php 
                        if(count($arrNhanVien) > 0) {
                          foreach($arrNhanVien as $nv) {
                            // SỬA: Hiển thị tên chức vụ thay vì mã chức vụ
                            $tenChucVu = !empty($nv['TenChucVu']) ? $nv['TenChucVu'] : 'Chưa cập nhật';
                            echo "<option value='".$nv['MaNV']."'>".$nv['Hoten']." - ".$tenChucVu." (".$nv['TenPhongBan'].")</option>";
                          }
                        } else {
                          echo "<option value='' disabled>Tất cả nhân viên đã có bảng lương</option>";
                        }
                      ?>
                    </select>
                    <small style="color: red;"><?php if(isset($error['maNhanVien'])) echo $error['maNhanVien']; ?></small>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Lương cơ bản: <span style="color: red;">*</span></label>
                    <input type="text" name="luongCoBan" class="form-control currency" required placeholder="Nhập lương cơ bản">
                    <small style="color: red;"><?php if(isset($error['luongCoBan'])) echo $error['luongCoBan']; ?></small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Phụ cấp ăn trưa:</label>
                    <input type="text" name="phuCapAnTrua" class="form-control currency" value="0" placeholder="Nhập phụ cấp ăn trưa">
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Phụ cấp đi lại:</label>
                    <input type="text" name="phuCapDiLai" class="form-control currency" value="0" placeholder="Nhập phụ cấp đi lại">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>BHXH (%):</label>
                    <input type="number" name="bhxh" class="form-control" min="0" max="100" step="0.1" value="8" placeholder="8">
                    <small class="text-muted">Phần trăm trích từ lương cơ bản</small>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>BHYT (%):</label>
                    <input type="number" name="bhyt" class="form-control" min="0" max="100" step="0.1" value="1.5" placeholder="1.5">
                    <small class="text-muted">Phần trăm trích từ lương cơ bản</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Thuế TNCN (%):</label>
                    <input type="number" name="thueTNCN" class="form-control" min="0" max="100" step="0.1" value="10" placeholder="10">
                    <small class="text-muted">Phần trăm trích từ thu nhập tính thuế</small>
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label>Ghi chú:</label>
                <textarea name="ghiChu" class="form-control" rows="3" placeholder="Nhập ghi chú (tùy chọn)"></textarea>
              </div>
              
              <div class="form-group">
                <button type="submit" name="save" class="btn btn-primary">
                  <i class="fa fa-save"></i> Lưu bảng lương
                </button>
                <a href="danhsachbangluong.php?p=salary&a=list" class="btn btn-default">
                  <i class="fa fa-arrow-left"></i> Quay lại
                </a>
              </div>
            </form>
          </div>
          <!-- /.box-body -->
        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
  
  document.addEventListener('DOMContentLoaded', function() {
    const currencyInputs = document.querySelectorAll('.currency');
    
    currencyInputs.forEach(function(input) {
      input.addEventListener('input', function(e) {
        
        let value = this.value.replace(/[^\d]/g, '');
        
        
        if (value.length > 0) {
          value = parseInt(value).toLocaleString('en-US');
        }
        
        this.value = value;
      });
      
      // Xử lý khi focus out để đảm bảo format đúng
      input.addEventListener('blur', function(e) {
        let value = this.value.replace(/[^\d]/g, '');
        if (value.length > 0) {
          value = parseInt(value).toLocaleString('en-US');
          this.value = value;
        }
      });
    });
  });
</script>

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
  exit;
}
?>