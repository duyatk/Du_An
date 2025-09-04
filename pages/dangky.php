<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username']))
{
  
  include('../config.php');
  
  
  $username = $_SESSION['username'];
  // SỬA: Sử dụng tên bảng đúng
  $checkAdmin = mysqli_query($conn, "SELECT MaChucVu FROM taikhoan WHERE Taikhoan = '$username'");
  $userData = mysqli_fetch_assoc($checkAdmin);
  
  
  if (!$userData || $userData['MaChucVu'] != 'ad') {
    $_SESSION['error_message'] = "Bạn không có quyền truy cập trang này!";
    header('Location: index.php');
    exit();
  }
  
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');
  
  
  $message = "";
  
  // SỬA: Thêm JOIN với ChucVu để lấy tên chức vụ và sử dụng tên bảng đúng
  $query = "SELECT nv.MaNV, nv.Hoten, nv.MaChucVu, cv.TenChucVu, pb.TenPhongBan
            FROM nhanvien nv 
            LEFT JOIN taikhoan tk ON nv.MaNV = tk.MaNV 
            LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
            LEFT JOIN phongban pb ON nv.MaPb = pb.MaPb
            WHERE tk.MaNV IS NULL 
            ORDER BY nv.Hoten ASC";
  $result = mysqli_query($conn, $query);
  
  
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $employeeCode = mysqli_real_escape_string($conn, $_POST['employee-code']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];
    
    
    if (empty($employeeCode)) {
        $message = "<div class='alert alert-danger'><i class='fa fa-exclamation-triangle'></i> Vui lòng chọn nhân viên!</div>";
    }
    
    else if ($password !== $confirmPassword) {
        $message = "<div class='alert alert-danger'><i class='fa fa-exclamation-triangle'></i> Mật khẩu không khớp!</div>";
    } 
    
    else if (strlen($password) < 6) {
        $message = "<div class='alert alert-danger'><i class='fa fa-exclamation-triangle'></i> Mật khẩu phải có ít nhất 6 ký tự!</div>";
    }
    
    else if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
        $message = "<div class='alert alert-warning'><i class='fa fa-info-circle'></i> Khuyến nghị: Mật khẩu nên có ít nhất 1 chữ hoa, 1 chữ thường và 1 số để bảo mật tốt hơn.</div>";
    }
    
    if (empty($message) || strpos($message, 'Khuyến nghị') !== false) {
        // SỬA: Sử dụng tên bảng đúng
        $queryNV = "SELECT Hoten, MaChucVu FROM nhanvien WHERE MaNV = '$employeeCode'";
        $resultNV = mysqli_query($conn, $queryNV);
        $rowNV = mysqli_fetch_assoc($resultNV);
        
        if (!$rowNV) {
            $message = "<div class='alert alert-danger'><i class='fa fa-exclamation-triangle'></i> Không tìm thấy thông tin nhân viên!</div>";
        } else {
            
            $role = $rowNV['MaChucVu'];
            
            // SỬA: Sử dụng tên bảng đúng
            $checkAccount = mysqli_query($conn, "SELECT Taikhoan FROM taikhoan WHERE MaNV = '$employeeCode'");
            
            if (mysqli_num_rows($checkAccount) > 0) {
                $message = "<div class='alert alert-danger'><i class='fa fa-exclamation-triangle'></i> Nhân viên này đã có tài khoản!</div>";
            } else {
                
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                
                $username = $employeeCode;
                
                // SỬA: Sử dụng tên bảng đúng
                $insertAccount = "INSERT INTO taikhoan (Taikhoan, Matkhau, MaChucVu, MaNV, created_at) 
                                 VALUES ('$username', '$hashedPassword', '$role', '$employeeCode', NOW())";
                
                if(mysqli_query($conn, $insertAccount)) {
                    $message = "<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Tạo tài khoản thành công!</strong><br>Tên đăng nhập: <strong>$username</strong><br>Nhân viên: <strong>".$rowNV['Hoten']."</strong></div>";
                    
                    // Refresh danh sách nhân viên chưa có tài khoản
                    $result = mysqli_query($conn, $query);
                    echo "<script>
                        setTimeout(function() {
                            window.location.href = 'danhsachtaikhoan.php?p=account&a=list-account';
                        }, 3000);
                    </script>";
                } else {
                    $message = "<div class='alert alert-danger'><i class='fa fa-exclamation-triangle'></i> <strong>Lỗi tạo tài khoản:</strong> " . mysqli_error($conn) . "</div>";
                }
            }
        }
    }
  }
  
  // Đếm số nhân viên chưa có tài khoản
  $countNoAccount = mysqli_num_rows($result);
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Tạo tài khoản mới
      <small>Quản lý tài khoản hệ thống</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachtaikhoan.php?p=account&a=list-account">Danh sách tài khoản</a></li>
      <li class="active">Tạo tài khoản</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-8 col-md-offset-2">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">
              <i class="fa fa-user-plus"></i> Tạo tài khoản mới
            </h3>
          </div>
          <!-- /.box-header -->
          
          <!-- Hiển thị thông báo -->
          <?php if (!empty($message)) echo $message; ?>
          
          <?php if ($countNoAccount == 0): ?>
            <div class="box-body">
              <div class="alert alert-success text-center">
                <i class="fa fa-check-circle fa-3x"></i>
                <h4>Hoàn thành!</h4>
                <p>Tất cả nhân viên đã được tạo tài khoản đăng nhập hệ thống.</p>
                <a href="danhsachtaikhoan.php?p=account&a=list-account" class="btn btn-primary">
                  <i class="fa fa-list"></i> Xem danh sách tài khoản
                </a>
              </div>
            </div>
          <?php else: ?>
          
          <!-- form start -->
          <form role="form" method="POST" action="" id="createAccountForm">
            <div class="box-body">
              <div class="form-group">
                <label for="employee-code">
                  <i class="fa fa-user"></i> Chọn nhân viên <span class="text-danger">*</span>
                </label>
                <select class="form-control select2" id="employee-code" name="employee-code" required onchange="fetchEmployeeInfo()" style="width: 100%;">
                  <option value="">-- Chọn nhân viên cần tạo tài khoản --</option>
                  <?php
                  if (mysqli_num_rows($result) > 0) {
                    // Reset pointer để đọc lại
                    mysqli_data_seek($result, 0);
                    while($row = mysqli_fetch_assoc($result)) {
                      $tenChucVu = !empty($row['TenChucVu']) ? $row['TenChucVu'] : 'Chưa xác định';
                      $tenPhongBan = !empty($row['TenPhongBan']) ? $row['TenPhongBan'] : 'Chưa xác định';
                      echo '<option value="' . $row['MaNV'] . '" 
                              data-name="' . htmlspecialchars($row['Hoten']) . '" 
                              data-role="' . htmlspecialchars($tenChucVu) . '"
                              data-department="' . htmlspecialchars($tenPhongBan) . '">' 
                              . $row['MaNV'] . ' - ' . $row['Hoten'] . ' (' . $tenChucVu . ' - ' . $tenPhongBan . ')</option>';
                    }
                  }
                  ?>
                </select>
                <small class="text-muted">Chỉ hiển thị nhân viên chưa có tài khoản</small>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="full-name">
                      <i class="fa fa-user"></i> Họ tên nhân viên
                    </label>
                    <input type="text" class="form-control" id="full-name" name="full-name" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="department">
                      <i class="fa fa-building"></i> Phòng ban
                    </label>
                    <input type="text" class="form-control" id="department" name="department" readonly>
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label for="role">
                  <i class="fa fa-tags"></i> Chức vụ
                </label>
                <input type="text" class="form-control" id="role" name="role" readonly>
                <small class="text-muted">Quyền tài khoản sẽ được thiết lập dựa trên chức vụ này</small>
              </div>
              
              <hr>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="password">
                      <i class="fa fa-lock"></i> Mật khẩu <span class="text-danger">*</span>
                    </label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Nhập mật khẩu (ít nhất 6 ký tự)" required minlength="6">
                    <small class="text-muted">Khuyến nghị: Có ít nhất 1 chữ hoa, 1 chữ thường và 1 số</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="confirm-password">
                      <i class="fa fa-lock"></i> Xác nhận mật khẩu <span class="text-danger">*</span>
                    </label>
                    <input type="password" class="form-control" id="confirm-password" name="confirm-password" 
                           placeholder="Nhập lại mật khẩu" required>
                    <small id="password-match" class="text-muted"></small>
                  </div>
                </div>
              </div>
              
              <!-- Thông tin bổ sung -->
              <div class="alert alert-info">
                <h4><i class="fa fa-info-circle"></i> Lưu ý quan trọng:</h4>
                <ul style="margin-bottom: 0;">
                  <li><strong>Tên đăng nhập:</strong> Sẽ sử dụng mã nhân viên đã chọn</li>
                  <li><strong>Quyền hạn:</strong> Được thiết lập tự động dựa trên chức vụ nhân viên</li>
                  <li><strong>Bảo mật:</strong> Hãy thông báo mật khẩu cho nhân viên và yêu cầu đổi mật khẩu ngay lần đầu đăng nhập</li>
                  <li><strong>Quản lý:</strong> Bạn có thể thay đổi mật khẩu cho nhân viên bất kỳ lúc nào</li>
                </ul>
              </div>
            </div>
            <!-- /.box-body -->

            <div class="box-footer">
              <button type="submit" class="btn btn-primary btn-lg">
                <i class="fa fa-plus-circle"></i> Tạo tài khoản
              </button>
              <a href="danhsachtaikhoan.php?p=account&a=list-account" class="btn btn-default btn-lg">
                <i class="fa fa-arrow-left"></i> Quay lại
              </a>
            </div>
          </form>
          <?php endif; ?>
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

<!-- Script để tự động điền thông tin nhân viên và validation -->
<script>
function fetchEmployeeInfo() {
  var select = document.getElementById('employee-code');
  var option = select.options[select.selectedIndex];
  var fullNameInput = document.getElementById('full-name');
  var roleInput = document.getElementById('role');
  var departmentInput = document.getElementById('department');
  
  if (option.value != '') {
    fullNameInput.value = option.getAttribute('data-name');
    roleInput.value = option.getAttribute('data-role');
    departmentInput.value = option.getAttribute('data-department');
    
    // Hiển thị thông tin tài khoản sẽ được tạo
    var accountInfo = document.getElementById('account-info');
    if (accountInfo) {
      accountInfo.style.display = 'block';
    }
  } else {
    fullNameInput.value = '';
    roleInput.value = '';
    departmentInput.value = '';
  }
}

// Kiểm tra mật khẩu khớp
document.getElementById('confirm-password').addEventListener('input', function() {
  var password = document.getElementById('password').value;
  var confirmPassword = this.value;
  var matchText = document.getElementById('password-match');
  
  if (confirmPassword.length > 0) {
    if (password === confirmPassword) {
      matchText.innerHTML = '<i class="fa fa-check text-success"></i> Mật khẩu khớp';
      matchText.className = 'text-success';
    } else {
      matchText.innerHTML = '<i class="fa fa-times text-danger"></i> Mật khẩu không khớp';
      matchText.className = 'text-danger';
    }
  } else {
    matchText.innerHTML = '';
  }
});

// Kiểm tra độ mạnh mật khẩu
document.getElementById('password').addEventListener('input', function() {
  var password = this.value;
  var strength = 0;
  
  if (password.length >= 6) strength++;
  if (/[a-z]/.test(password)) strength++;
  if (/[A-Z]/.test(password)) strength++;
  if (/\d/.test(password)) strength++;
  if (/[^a-zA-Z\d]/.test(password)) strength++;
  
  var strengthText = '';
  var strengthClass = '';
  
  switch(strength) {
    case 0:
    case 1:
      strengthText = 'Rất yếu';
      strengthClass = 'text-danger';
      break;
    case 2:
      strengthText = 'Yếu';
      strengthClass = 'text-warning';
      break;
    case 3:
      strengthText = 'Trung bình';
      strengthClass = 'text-info';
      break;
    case 4:
      strengthText = 'Mạnh';
      strengthClass = 'text-success';
      break;
    case 5:
      strengthText = 'Rất mạnh';
      strengthClass = 'text-success';
      break;
  }
  
  // Hiển thị độ mạnh mật khẩu (có thể thêm element để hiển thị)
});

// Validation form trước khi submit
document.getElementById('createAccountForm').addEventListener('submit', function(e) {
  var employeeCode = document.getElementById('employee-code').value;
  var password = document.getElementById('password').value;
  var confirmPassword = document.getElementById('confirm-password').value;
  
  if (!employeeCode) {
    e.preventDefault();
    alert('Vui lòng chọn nhân viên!');
    return false;
  }
  
  if (password !== confirmPassword) {
    e.preventDefault();
    alert('Mật khẩu không khớp!');
    return false;
  }
  
  if (password.length < 6) {
    e.preventDefault();
    alert('Mật khẩu phải có ít nhất 6 ký tự!');
    return false;
  }
  
  // Xác nhận tạo tài khoản
  var employeeName = document.getElementById('full-name').value;
  if (!confirm('Bạn có chắc chắn muốn tạo tài khoản cho nhân viên: ' + employeeName + '?')) {
    e.preventDefault();
    return false;
  }
});

// Initialize Select2 if available
$(document).ready(function() {
  if (typeof $.fn.select2 !== 'undefined') {
    $('.select2').select2({
      placeholder: "-- Chọn nhân viên cần tạo tài khoản --",
      allowClear: true
    });
  }
});
</script>

<?php
  
  include('../layouts/footer.php');
}
else
{
  
  header('Location: login.php');
  exit();
}
?>