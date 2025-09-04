<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $userMaNV = $row_acc['MaNV'];
  $getUserDept = "SELECT NV.MaPb, PB.TenPhongBan FROM NhanVien NV 
                 JOIN PhongBan PB ON NV.MaPb = PB.MaPb 
                 WHERE NV.MaNV = '$userMaNV'";
  $resultUserDept = mysqli_query($conn, $getUserDept);
  $userDept = mysqli_fetch_assoc($resultUserDept);
  
  
  $isadOrHR = ($row_acc['MaChucVu'] == 'ad' || 
               ($userDept && $userDept['TenPhongBan'] == 'Nhân sự'));
               
  
  if(!$isadOrHR) {
    echo "<script>
      alert('Bạn không có quyền thực hiện chức năng này!');
      window.location.href='danhsachnhanvien.php?p=staff&a=list-staff';
    </script>";
    exit;
  }

  
  if(isset($_GET['id'])) {
    $maNhanVien = $_GET['id'];
    
    
    $queryNhanVien = "SELECT NV.*, CV.TenChucVu, PB.TenPhongBan 
                     FROM NhanVien NV 
                     LEFT JOIN ChucVu CV ON NV.MaChucVu = CV.MaChucVu
                     LEFT JOIN PhongBan PB ON NV.MaPb = PB.MaPb
                     WHERE NV.MaNV = '$maNhanVien'";
    $resultNhanVien = mysqli_query($conn, $queryNhanVien);
    $nhanVien = mysqli_fetch_assoc($resultNhanVien);
    
    
    if(!$nhanVien) {
      echo "<script>
        alert('Nhân viên không tồn tại!');
        window.location.href='danhsachnhanvien.php?p=staff&a=list-staff';
      </script>";
      exit;
    }
  } else {
    echo "<script>
      alert('Không có ID nhân viên!');
      window.location.href='danhsachnhanvien.php?p=staff&a=list-staff';
    </script>";
    exit;
  }

  
  if(isset($_POST['add-history'])) {
    
    $error = array();
    $success = array();
    $showMess = false;

    
    $ngayBatDau = $_POST['ngayBatDau'];
    $ngayKetThuc = empty($_POST['ngayKetThuc']) ? NULL : $_POST['ngayKetThuc'];
    $maChucVu = $_POST['maChucVu'];
    $maPhongBan = $_POST['maPhongBan'];
    $luong = $_POST['luong'];
    $lyDoThayDoi = $_POST['lyDoThayDoi'];
    
    
    if(empty($ngayBatDau)) 
      $error['ngayBatDau'] = 'error';
    if(empty($maChucVu)) 
      $error['maChucVu'] = 'error';
    if($maPhongBan == 'chon') 
      $error['maPhongBan'] = 'error';
    if(empty($luong)) 
      $error['luong'] = 'error';
    if(empty($lyDoThayDoi)) 
      $error['lyDoThayDoi'] = 'error';
    
    
    if(!empty($ngayKetThuc) && strtotime($ngayKetThuc) <= strtotime($ngayBatDau)) {
      $error['ngayKetThuc'] = 'error';
    }

    if(!$error) {
      $showMess = true;
      
      
      $ngayKetThucCu = date('Y-m-d', strtotime($ngayBatDau . ' -1 day'));
      
      
      $updateOldPosition = "UPDATE LichSuCongTac SET NgayKetThuc = '$ngayKetThucCu' WHERE MaNV = '$maNhanVien' AND NgayKetThuc IS NULL";
      mysqli_query($conn, $updateOldPosition);
      
      
      $insert = "INSERT INTO LichSuCongTac (MaNV, NgayBatDau, NgayKetThuc, MaChucVu, MaPhongBan, Luong, LyDoThayDoi, NguoiCapNhat) 
                VALUES ('$maNhanVien', '$ngayBatDau', " . ($ngayKetThuc ? "'$ngayKetThuc'" : "NULL") . ", '$maChucVu', '$maPhongBan', '$luong', '$lyDoThayDoi', '$userMaNV')";
      $result = mysqli_query($conn, $insert);
      
      if($result) {
        $success['success'] = 'Thêm lịch sử công tác thành công';
        
        
        if(empty($ngayKetThuc)) {
          $updateNhanVien = "UPDATE NhanVien SET MaChucVu = '$maChucVu', MaPb = '$maPhongBan' WHERE MaNV = '$maNhanVien'";
          mysqli_query($conn, $updateNhanVien);
          
          
          $checkLuong = "SELECT * FROM Luong WHERE MaNV = '$maNhanVien'";
          $resultCheckLuong = mysqli_query($conn, $checkLuong);
          
          if(mysqli_num_rows($resultCheckLuong) > 0) {
            
            $updateLuong = "UPDATE Luong SET LuongCoBan = '$luong', NgayCapNhat = CURDATE() WHERE MaNV = '$maNhanVien'";
            mysqli_query($conn, $updateLuong);
          } else {
            
            $insertLuong = "INSERT INTO Luong (MaLuong, MaNV, LuongCoBan, NgayCapNhat) 
                          VALUES (CONCAT('L', UNIX_TIMESTAMP()), '$maNhanVien', '$luong', CURDATE())";
            mysqli_query($conn, $insertLuong);
          }
        }
        
        echo '<script>setTimeout("window.location=\'lichsucongtac.php?p=staff&a=history-staff&id='.$maNhanVien.'\'",1500);</script>';
      } else {
        $error['db'] = 'Lỗi khi thêm lịch sử công tác: ' . mysqli_error($conn);
      }
    }
  }

  
  $chucVu = "SELECT * FROM ChucVu";
  $resultChucVu = mysqli_query($conn, $chucVu);
  $arrChucVu = array();
  while ($rowChucVu = mysqli_fetch_array($resultChucVu)) {
    $arrChucVu[] = $rowChucVu;
  }

  
  $phongBan = "SELECT * FROM PhongBan";
  $resultPhongBan = mysqli_query($conn, $phongBan);
  $arrPhongBan = array();
  while ($rowPhongBan = mysqli_fetch_array($resultPhongBan)) {
    $arrPhongBan[] = $rowPhongBan;
  }
  
  
  $queryLuong = "SELECT LuongCoBan FROM Luong WHERE MaNV = '$maNhanVien' ORDER BY NgayCapNhat DESC LIMIT 1";
  $resultLuong = mysqli_query($conn, $queryLuong);
  $luongHienTai = 0;
  if($resultLuong && mysqli_num_rows($resultLuong) > 0) {
    $rowLuong = mysqli_fetch_assoc($resultLuong);
    $luongHienTai = $rowLuong['LuongCoBan'];
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Thêm lịch sử công tác</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachnhanvien.php?p=staff&a=list-staff">Nhân viên</a></li>
      <li><a href="lichsucongtac.php?p=staff&a=history-staff&id=<?php echo $maNhanVien; ?>">Lịch sử công tác</a></li>
      <li class="active">Thêm lịch sử công tác</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Thông tin nhân viên</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <div class="row">
              <div class="col-md-3 text-center">
                <?php if(!empty($nhanVien['Avatar'])): ?>
                  <img src="../uploads/avatars/<?php echo $nhanVien['Avatar']; ?>" alt="<?php echo $nhanVien['Hoten']; ?>" class="img-circle" style="width: 150px; height: 150px; object-fit: cover;">
                <?php else: ?>
                  <img src="../uploads/avatars/default-avatar.png" alt="Default Avatar" class="img-circle" style="width: 150px; height: 150px; object-fit: cover;">
                <?php endif; ?>
              </div>
              <div class="col-md-9">
                <table class="table table-bordered">
                  <tr>
                    <th style="width: 150px;">Mã nhân viên:</th>
                    <td><?php echo $nhanVien['MaNV']; ?></td>
                  </tr>
                  <tr>
                    <th>Họ tên:</th>
                    <td><?php echo $nhanVien['Hoten']; ?></td>
                  </tr>
                  <tr>
                    <th>Chức vụ hiện tại:</th>
                    <td><?php echo $nhanVien['TenChucVu']; ?></td>
                  </tr>
                  <tr>
                    <th>Phòng ban hiện tại:</th>
                    <td><?php echo $nhanVien['TenPhongBan']; ?></td>
                  </tr>
                  <tr>
                    <th>Ngày vào làm:</th>
                    <td><?php echo date('d/m/Y', strtotime($nhanVien['NgayVaoLam'])); ?></td>
                  </tr>
                  <?php if($luongHienTai > 0): ?>
                  <tr>
                    <th>Lương cơ bản:</th>
                    <td><?php echo number_format($luongHienTai, 0, ',', '.') . ' VNĐ'; ?></td>
                  </tr>
                  <?php endif; ?>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Form thêm lịch sử công tác mới -->
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title">Thêm lịch sử công tác</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php 
              
              if(isset($success) && $showMess == true) {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
                foreach ($success as $suc) {
                  echo $suc . "<br/>";
                }
                echo "</div>";
              }
            ?>

            <?php 
              
              if(isset($error)) {
                if(isset($error['db'])) {
                  echo "<div class='alert alert-danger alert-dismissible'>";
                  echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                  echo $error['db'];
                  echo "</div>";
                }
              }
            ?>

            <form action="" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Ngày bắt đầu <span style="color: red;">*</span>: </label>
                    <input type="date" class="form-control" name="ngayBatDau" value="<?php echo isset($_POST['ngayBatDau']) ? $_POST['ngayBatDau'] : date('Y-m-d'); ?>">
                    <small style="color: red;"><?php if(isset($error['ngayBatDau'])) echo "Ngày bắt đầu không được để trống"; ?></small>
                    <small>Nếu có vị trí hiện tại, hệ thống sẽ tự động cập nhật ngày kết thúc cho vị trí đó là ngày trước ngày bắt đầu mới</small>
                  </div>
                  <div class="form-group">
                    <label>Ngày kết thúc: </label>
                    <input type="date" class="form-control" name="ngayKetThuc" value="<?php echo isset($_POST['ngayKetThuc']) ? $_POST['ngayKetThuc'] : ''; ?>">
                    <small>Để trống nếu là vị trí hiện tại</small>
                    <small style="color: red;"><?php if(isset($error['ngayKetThuc'])) echo "Ngày kết thúc phải lớn hơn ngày bắt đầu"; ?></small>
                  </div>
                  <div class="form-group">
                    <label>Lương <span style="color: red;">*</span>: </label>
                    <input type="number" step="0.01" class="form-control" placeholder="Nhập lương" name="luong" value="<?php echo isset($_POST['luong']) ? $_POST['luong'] : $luongHienTai; ?>">
                    <small style="color: red;"><?php if(isset($error['luong'])) echo "Lương không được để trống"; ?></small>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Chức vụ <span style="color: red;">*</span>: </label>
                    <select class="form-control" name="maChucVu">
                      <option value="">--- Chọn chức vụ ---</option>
                      <?php 
                        foreach ($arrChucVu as $cv) {
                          $selected = '';
                          if(isset($_POST['maChucVu']) && $_POST['maChucVu'] == $cv['MaChucVu']) {
                            $selected = 'selected';
                          } else if(!isset($_POST['maChucVu']) && $nhanVien['MaChucVu'] == $cv['MaChucVu']) {
                            $selected = 'selected';
                          }
                          echo "<option value='".$cv['MaChucVu']."' ".$selected.">".$cv['TenChucVu']."</option>";
                        }
                      ?>
                    </select>
                    <small style="color: red;"><?php if(isset($error['maChucVu'])) echo "Vui lòng chọn chức vụ"; ?></small>
                  </div>
                  <div class="form-group">
                    <label>Phòng ban <span style="color: red;">*</span>: </label>
                    <select class="form-control" name="maPhongBan">
                      <option value="chon">--- Chọn phòng ban ---</option>
                      <?php 
                        foreach ($arrPhongBan as $pb) {
                          $selected = '';
                          if(isset($_POST['maPhongBan']) && $_POST['maPhongBan'] == $pb['MaPb']) {
                            $selected = 'selected';
                          } else if(!isset($_POST['maPhongBan']) && $nhanVien['MaPb'] == $pb['MaPb']) {
                            $selected = 'selected';
                          }
                          echo "<option value='".$pb['MaPb']."' ".$selected.">".$pb['TenPhongBan']."</option>";
                        }
                      ?>
                    </select>
                    <small style="color: red;"><?php if(isset($error['maPhongBan'])) echo "Vui lòng chọn phòng ban"; ?></small>
                  </div>
                  <div class="form-group">
                    <label>Lý do thay đổi <span style="color: red;">*</span>: </label>
                    <input type="text" class="form-control" placeholder="Nhập lý do thay đổi" name="lyDoThayDoi" value="<?php echo isset($_POST['lyDoThayDoi']) ? $_POST['lyDoThayDoi'] : ''; ?>">
                    <small style="color: red;"><?php if(isset($error['lyDoThayDoi'])) echo "Lý do thay đổi không được để trống"; ?></small>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <button type="submit" class="btn btn-primary" name="add-history"><i class="fa fa-plus"></i> Thêm lịch sử</button>
                <a href="lichsucongtac.php?p=staff&a=history-staff&id=<?php echo $maNhanVien; ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Quay lại</a>
              </div>
            </form>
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