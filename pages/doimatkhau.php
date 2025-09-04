<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $isAdmin = false;
  if(isset($row_acc) && $row_acc['MaChucVu'] == 'ad') {
    $isAdmin = true;
  }

  
  $taiKhoanEdit = isset($_GET['id']) ? $_GET['id'] : $_SESSION['username'];
  
  
  if(!$isAdmin && $taiKhoanEdit != $_SESSION['username']) {
    echo "<script>
      alert('Bạn không có quyền đổi mật khẩu tài khoản khác!');
      window.location.href='doimatkhau.php';
    </script>";
    exit;
  }
  
  // SỬA: Thêm JOIN với ChucVu và PhongBan để lấy tên đầy đủ
  $queryTaiKhoan = "SELECT tk.*, nv.Hoten, cv.TenChucVu, pb.TenPhongBan
                   FROM taikhoan tk 
                   LEFT JOIN nhanvien nv ON tk.MaNV = nv.MaNV 
                   LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
                   LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
                   WHERE tk.Taikhoan = '$taiKhoanEdit'";
  $resultTaiKhoan = mysqli_query($conn, $queryTaiKhoan);
  
  if(mysqli_num_rows($resultTaiKhoan) > 0) {
    $taiKhoan = mysqli_fetch_assoc($resultTaiKhoan);
  } else {
    echo "<script>
      alert('Không tìm thấy thông tin tài khoản!');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }
  
  
  if(isset($_POST['doimatkhau'])) {
    $error = array();
    $success = array();
    $showMess = false;
    
    
    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];
    
    
    
    if(!$isAdmin || $taiKhoanEdit == $_SESSION['username']) {
      
      if(!password_verify($oldPassword, $taiKhoan['Matkhau'])) {
        $error['oldPassword'] = 'Mật khẩu cũ không chính xác';
      }
    }
    
    
    if(empty($newPassword)) {
      $error['newPassword'] = 'Vui lòng nhập mật khẩu mới';
    } else if(strlen($newPassword) < 6) {
      $error['newPassword'] = 'Mật khẩu mới phải có ít nhất 6 ký tự';
    }
    
    
    if(empty($confirmPassword)) {
      $error['confirmPassword'] = 'Vui lòng xác nhận mật khẩu mới';
    } else if($newPassword != $confirmPassword) {
      $error['confirmPassword'] = 'Xác nhận mật khẩu không khớp';
    }
    
    if(empty($error)) {
      
      $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
      
      // SỬA: Sử dụng tên bảng đúng
      $updatePassword = "UPDATE taikhoan SET Matkhau = ? WHERE Taikhoan = ?";
      $stmt = mysqli_prepare($conn, $updatePassword);
      mysqli_stmt_bind_param($stmt, "ss", $hashedNewPassword, $taiKhoanEdit);
      $resultUpdate = mysqli_stmt_execute($stmt);
      
      if($resultUpdate) {
        $showMess = true;
        $success['success'] = 'Đổi mật khẩu thành công!';
        
        
        if($taiKhoanEdit == $_SESSION['username']) {
          echo "<script>
            setTimeout(function() {
              alert('Mật khẩu đã được thay đổi. Vui lòng đăng nhập lại!');
              window.location.href='logout.php';
            }, 2000);
          </script>";
        }
      } else {
        $error['db'] = 'Lỗi khi cập nhật mật khẩu: ' . mysqli_error($conn);
      }
    }
  }
  
  // SỬA: Thêm JOIN để lấy đầy đủ thông tin cho dropdown
  if($isAdmin) {
    $queryAllAccount = "SELECT tk.Taikhoan, nv.Hoten, cv.TenChucVu, pb.TenPhongBan
                        FROM taikhoan tk 
                        LEFT JOIN nhanvien nv ON tk.MaNV = nv.MaNV 
                        LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
                        LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
                        ORDER BY nv.Hoten ASC";
    $resultAllAccount = mysqli_query($conn, $queryAllAccount);
    $arrTaiKhoan = array();
    while ($row = mysqli_fetch_array($resultAllAccount)) {
      $arrTaiKhoan[] = $row;
    }
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <i class="fa fa-key"></i> Đổi mật khẩu
      <small>Quản lý bảo mật tài khoản</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <?php if($isAdmin): ?>
      <li><a href="danhsachtaikhoan.php?p=account&a=list-account">Danh sách tài khoản</a></li>
      <?php endif; ?>
      <li class="active">Đổi mật khẩu</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-8 col-md-offset-2">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">
              <i class="fa fa-lock"></i> 
              <?php 
                if($isAdmin && $taiKhoanEdit != $_SESSION['username']) {
                  echo 'Đổi mật khẩu cho: ' . ($taiKhoan['Hoten'] ?: $taiKhoan['Taikhoan']);
                } else {
                  echo 'Đổi mật khẩu của bạn';
                }
              ?>
            </h3>
            <div class="box-tools pull-right">
              <?php if($taiKhoanEdit == $_SESSION['username']): ?>
                <span class="label label-success">Tài khoản của bạn</span>
              <?php else: ?>
                <span class="label label-warning">Quyền admin</span>
              <?php endif; ?>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php 
              
              if(isset($error) && !empty($error)) {
                echo "<div class='alert alert-danger alert-dismissible'>";
                echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>";
                echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                foreach ($error as $err) {
                  echo $err . "<br/>";
                }
                echo "</div>";
              }
              
              
              if(isset($success) && !empty($success) && isset($showMess) && $showMess == true) {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>";
                echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
                foreach ($success as $suc) {
                  echo $suc . "<br/>";
                }
                echo "</div>";
              }
            ?>
            
            <?php if($isAdmin): ?>
            <div class="form-group">
              <label><i class="fa fa-users"></i> Chọn tài khoản cần đổi mật khẩu:</label>
              <select class="form-control select2" id="accountSelect" onchange="changeAccount(this.value)" style="width: 100%;">
                <?php 
                  foreach($arrTaiKhoan as $tk) {
                    $selected = $tk['Taikhoan'] == $taiKhoanEdit ? 'selected' : '';
                    
                    // SỬA: Hiển thị đầy đủ thông tin
                    $tenChucVu = !empty($tk['TenChucVu']) ? $tk['TenChucVu'] : 'Chưa xác định';
                    $tenPhongBan = !empty($tk['TenPhongBan']) ? $tk['TenPhongBan'] : 'Chưa xác định';
                    $hoTen = !empty($tk['Hoten']) ? $tk['Hoten'] : 'Không có tên';
                    
                    $displayText = $tk['Taikhoan'] . ' - ' . $hoTen . ' (' . $tenChucVu . ' - ' . $tenPhongBan . ')';
                    
                    echo "<option value='".$tk['Taikhoan']."' ".$selected.">".$displayText."</option>";
                  }
                ?>
              </select>
              <small class="text-muted">Chọn tài khoản bạn muốn thay đổi mật khẩu</small>
            </div>
            <hr>
            <?php endif; ?>
            
            <!-- Thông tin tài khoản hiện tại -->
            <div class="row">
              <div class="col-md-6">
                <div class="info-box bg-light-blue">
                  <span class="info-box-icon"><i class="fa fa-user"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Tài khoản đang chỉnh sửa</span>
                    <span class="info-box-number"><?php echo $taiKhoan['Taikhoan']; ?></span>
                    <div class="progress">
                      <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                      <?php echo $taiKhoan['Hoten'] ?: 'Không có tên'; ?>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-box bg-green">
                  <span class="info-box-icon"><i class="fa fa-shield"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Thông tin bổ sung</span>
                    <span class="info-box-number">
                      <?php echo !empty($taiKhoan['TenChucVu']) ? $taiKhoan['TenChucVu'] : 'Chưa xác định'; ?>
                    </span>
                    <div class="progress">
                      <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                      <?php echo !empty($taiKhoan['TenPhongBan']) ? $taiKhoan['TenPhongBan'] : 'Chưa xác định'; ?>
                    </span>
                  </div>
                </div>
              </div>
            </div>
            
            <form action="" method="POST" id="changePasswordForm">
              <?php if(!$isAdmin || $taiKhoanEdit == $_SESSION['username']): ?>
              <div class="form-group">
                <label><i class="fa fa-lock"></i> Mật khẩu hiện tại: <span class="text-danger">*</span></label>
                <input type="password" name="oldPassword" class="form-control" placeholder="Nhập mật khẩu hiện tại" required>
                <small class="text-red"><?php if(isset($error['oldPassword'])) echo $error['oldPassword']; ?></small>
              </div>
              <?php endif; ?>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label><i class="fa fa-key"></i> Mật khẩu mới: <span class="text-danger">*</span></label>
                    <input type="password" name="newPassword" class="form-control" placeholder="Nhập mật khẩu mới (ít nhất 6 ký tự)" required minlength="6">
                    <small class="text-red"><?php if(isset($error['newPassword'])) echo $error['newPassword']; ?></small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label><i class="fa fa-check"></i> Xác nhận mật khẩu mới: <span class="text-danger">*</span></label>
                    <input type="password" name="confirmPassword" class="form-control" placeholder="Nhập lại mật khẩu mới" required>
                    <small class="text-red"><?php if(isset($error['confirmPassword'])) echo $error['confirmPassword']; ?></small>
                  </div>
                </div>
              </div>
              
              <!-- Thông tin bảo mật -->
              <div class="alert alert-info">
                <h4><i class="fa fa-info-circle"></i> Lưu ý bảo mật:</h4>
                <ul style="margin-bottom: 0;">
                  <li><strong>Mật khẩu mạnh:</strong> Nên sử dụng ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường và số</li>
                  <li><strong>Bảo mật:</strong> Không chia sẻ mật khẩu với người khác</li>
                  <li><strong>Thay đổi định kỳ:</strong> Nên đổi mật khẩu định kỳ để đảm bảo an toàn</li>
                  <?php if($isAdmin && $taiKhoanEdit != $_SESSION['username']): ?>
                  <li><strong>Admin:</strong> Bạn đang đổi mật khẩu cho người khác, hãy thông báo mật khẩu mới cho họ</li>
                  <?php endif; ?>
                </ul>
              </div>
              
              <div class="form-group text-center">
                <button type="submit" name="doimatkhau" class="btn btn-primary btn-lg">
                  <i class="fa fa-key"></i> Đổi mật khẩu
                </button>
                <a href="<?php echo $isAdmin ? 'danhsachtaikhoan.php?p=account&a=list-account' : 'index.php?p=index&a=statistic'; ?>" class="btn btn-default btn-lg">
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
  
  function changeAccount(taikhoan) {
    window.location.href = 'doimatkhau.php?p=account&a=change-password&id=' + taikhoan;
  }
  
  // Initialize Select2 if available
  $(document).ready(function() {
    if (typeof $.fn.select2 !== 'undefined') {
      $('.select2').select2({
        placeholder: "Chọn tài khoản cần đổi mật khẩu",
        allowClear: false
      });
    }
  });
</script>

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
  exit;
}
?>