<!-- Đạt -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $canEdit = false;
  $isAdmin = false;
  
  
  if(isset($row_acc) && $row_acc['MaChucVu'] == 'ad') {
    $canEdit = true;
    $isAdmin = true;
  }
  
  
  if(!$canEdit && isset($row_acc) && isset($row_acc['MaNV'])) {
    $maNV = $row_acc['MaNV'];
    $queryPhongBan = "SELECT pb.TenPhongBan 
                      FROM nhanvien nv 
                      JOIN phongban pb ON nv.MaPb = pb.MaPb 
                      WHERE nv.MaNV = '$maNV'";
    $resultPhongBan = mysqli_query($conn, $queryPhongBan);
    
    if($resultPhongBan && mysqli_num_rows($resultPhongBan) > 0) {
      $phongBan = mysqli_fetch_assoc($resultPhongBan);
      if($phongBan['TenPhongBan'] == 'Kế toán') {
        $canEdit = true;
      }
    }
  }
  
  if(!$canEdit) {
    echo "<script>
      alert('Bạn không có quyền truy cập trang này!');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }

  
  if(isset($_GET['id'])) {
    $maLuong = $_GET['id'];
    
    
    $queryLuong = "SELECT l.*, nv.MaNV, nv.Hoten, nv.MaChucVu, pb.TenPhongBan 
                  FROM Luong l 
                  JOIN nhanvien nv ON l.MaNV = nv.MaNV 
                  JOIN phongban pb ON nv.MaPb = pb.MaPb
                  WHERE l.MaLuong = '$maLuong'";
    $resultLuong = mysqli_query($conn, $queryLuong);
    
    if(mysqli_num_rows($resultLuong) > 0) {
      $bangLuong = mysqli_fetch_assoc($resultLuong);
    } else {
      echo "<script>
        alert('Không tìm thấy thông tin bảng lương!');
        window.location.href='danhsachbangluong.php?p=salary&a=list';
      </script>";
      exit;
    }
    
    
    if(isset($_POST['update'])) {
      $error = array();
      $success = array();
      $showMess = false;
      
      
      $luongCoBan = str_replace(',', '', $_POST['luongCoBan']);
      $phuCapAnTrua = str_replace(',', '', $_POST['phuCapAnTrua']);
      $phuCapDiLai = str_replace(',', '', $_POST['phuCapDiLai']);
      $bhxh = str_replace(',', '', $_POST['bhxh']);
      $bhyt = str_replace(',', '', $_POST['bhyt']);
      $thueTNCN = str_replace(',', '', $_POST['thueTNCN']);
      $thuong = str_replace(',', '', $_POST['thuong']);
      $phat = str_replace(',', '', $_POST['phat']);
      $ghiChu = $_POST['ghiChu'];
      $ngayCapNhat = date('Y-m-d');
      
      
      if(empty($luongCoBan) || !is_numeric($luongCoBan)) {
        $error['luongCoBan'] = 'Vui lòng nhập lương cơ bản hợp lệ';
      }
      
      if(empty($error)) {
        
        $update = "UPDATE Luong SET 
                  LuongCoBan = '$luongCoBan', 
                  PhuCapAnTrua = '$phuCapAnTrua', 
                  PhuCapDiLai = '$phuCapDiLai', 
                  Thuong = '$thuong', 
                  Phat = '$phat', 
                  BHXH = '$bhxh', 
                  BHYT = '$bhyt', 
                  ThueTNCN = '$thueTNCN', 
                  NgayCapNhat = '$ngayCapNhat', 
                  GhiChu = '$ghiChu'
                  WHERE MaLuong = '$maLuong'";
        $result = mysqli_query($conn, $update);
        
        if($result) {
          $showMess = true;
          $success['success'] = 'Cập nhật bảng lương thành công!';
          
          
          $resultLuong = mysqli_query($conn, $queryLuong);
          $bangLuong = mysqli_fetch_assoc($resultLuong);
        } else {
          $error['db'] = 'Lỗi khi cập nhật bảng lương: ' . mysqli_error($conn);
        }
      }
    }
  } else {
    echo "<script>
      alert('Không tìm thấy ID bảng lương!');
      window.location.href='danhsachbangluong.php?p=salary&a=list';
    </script>";
    exit;
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Chỉnh sửa bảng lương</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachbangluong.php?p=salary&a=list">Bảng lương</a></li>
      <li class="active">Chỉnh sửa bảng lương</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Chỉnh sửa bảng lương nhân viên: <?php echo $bangLuong['Hoten']; ?></h3>
            <?php if(!$isAdmin && $canEdit): ?>
            <div class="pull-right">
              <span class="label label-info">Quyền: Nhân viên Kế toán</span>
            </div>
            <?php endif; ?>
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
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Mã bảng lương:</label>
                    <input type="text" class="form-control" value="<?php echo $bangLuong['MaLuong']; ?>" readonly>
                  </div>
                  <div class="form-group">
                    <label>Mã nhân viên:</label>
                    <input type="text" class="form-control" value="<?php echo $bangLuong['MaNV']; ?>" readonly>
                  </div>
                  <div class="form-group">
                    <label>Họ tên nhân viên:</label>
                    <input type="text" class="form-control" value="<?php echo $bangLuong['Hoten']; ?>" readonly>
                  </div>
                  <div class="form-group">
                    <label>Chức vụ:</label>
                    <input type="text" class="form-control" value="<?php echo $bangLuong['MaChucVu']; ?>" readonly>
                  </div>
                  <div class="form-group">
                    <label>Phòng ban:</label>
                    <input type="text" class="form-control" value="<?php echo $bangLuong['TenPhongBan']; ?>" readonly>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Lương cơ bản: <span style="color: red;">*</span></label>
                    <input type="text" name="luongCoBan" class="form-control currency" value="<?php echo number_format($bangLuong['LuongCoBan']); ?>" required>
                    <small style="color: red;"><?php if(isset($error['luongCoBan'])) echo $error['luongCoBan']; ?></small>
                  </div>
                  <div class="form-group">
                    <label>Phụ cấp ăn trưa:</label>
                    <input type="text" name="phuCapAnTrua" class="form-control currency" value="<?php echo number_format($bangLuong['PhuCapAnTrua']); ?>">
                  </div>
                  <div class="form-group">
                    <label>Phụ cấp đi lại:</label>
                    <input type="text" name="phuCapDiLai" class="form-control currency" value="<?php echo number_format($bangLuong['PhuCapDiLai']); ?>">
                  </div>
                  <div class="form-group">
                    <label>Thưởng:</label>
                    <input type="text" name="thuong" class="form-control currency" value="<?php echo number_format($bangLuong['Thuong']); ?>">
                  </div>
                  <div class="form-group">
                    <label>Phạt:</label>
                    <input type="text" name="phat" class="form-control currency" value="<?php echo number_format($bangLuong['Phat']); ?>">
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>BHXH (%):</label>
                    <input type="number" name="bhxh" class="form-control" min="0" max="100" step="0.1" value="<?php echo $bangLuong['BHXH']; ?>">
                    <small class="text-muted">Phần trăm trích từ lương cơ bản</small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>BHYT (%):</label>
                    <input type="number" name="bhyt" class="form-control" min="0" max="100" step="0.1" value="<?php echo $bangLuong['BHYT']; ?>">
                    <small class="text-muted">Phần trăm trích từ lương cơ bản</small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Thuế TNCN (%):</label>
                    <input type="number" name="thueTNCN" class="form-control" min="0" max="100" step="0.1" value="<?php echo $bangLuong['ThueTNCN']; ?>">
                    <small class="text-muted">Phần trăm trích từ thu nhập tính thuế</small>
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label>Ghi chú:</label>
                <textarea name="ghiChu" class="form-control" rows="3"><?php echo $bangLuong['GhiChu']; ?></textarea>
              </div>
              
              <div class="form-group">
                <button type="submit" name="update" class="btn btn-primary">
                  <i class="fa fa-save"></i> Cập nhật bảng lương
                </button>
                <a href="danhsachbangluong.php?p=salary&a=list" class="btn btn-default">
                  <i class="fa fa-arrow-left"></i> Quay lại
                </a>
                <a href="tinhluong.php?p=salary&a=calculate&id=<?php echo $bangLuong['MaNV']; ?>" class="btn btn-info">
                  <i class="fa fa-calculator"></i> Tính lương tháng này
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