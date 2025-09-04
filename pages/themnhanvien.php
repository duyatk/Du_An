<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  function formatDateForDB($date) {
    if(empty($date)) return null;
    $dateObj = DateTime::createFromFormat('Y-m-d', $date);
    if($dateObj) {
      return $dateObj->format('d-m-Y'); 
    }
    return $date;
  }

  // Hàm validate số điện thoại Việt Nam
  function validateVietnamesePhone($phone) {
    // Loại bỏ khoảng trắng và dấu gạch ngang
    $phone = preg_replace('/[\s\-]/', '', $phone);
    
    // Các đầu số hợp lệ của Việt Nam (cập nhật theo quy định mới)
    $validPrefixes = [
      // Viettel
      '086', '096', '097', '098', '032', '033', '034', '035', '036', '037', '038', '039',
      // Vinaphone  
      '088', '091', '094', '081', '082', '083', '084', '085',
      // Mobifone
      '089', '090', '093', '070', '079', '077', '076', '078',
      // Vietnamobile
      '092', '056', '058',
      // Gmobile
      '099', '059'
    ];
    
    // Kiểm tra độ dài (10 hoặc 11 số)
    if (!preg_match('/^0\d{9,10}$/', $phone)) {
      return false;
    }
    
    // Kiểm tra đầu số
    $prefix = substr($phone, 0, 3);
    return in_array($prefix, $validPrefixes);
  }

  // Hàm validate CCCD Việt Nam
  function validateVietnameseCCCD($cccd) {
    // Loại bỏ khoảng trắng
    $cccd = preg_replace('/\s/', '', $cccd);
    
    // CCCD phải có 12 số
    if (!preg_match('/^\d{12}$/', $cccd)) {
      return false;
    }
    
    // Mã tỉnh/thành phố (2 số đầu) phải từ 001 đến 096
    $provinceCode = (int)substr($cccd, 0, 3);
    if ($provinceCode < 1 || $provinceCode > 96) {
      return false;
    }
    
    // Giới tính và thế kỷ sinh (số thứ 4): 0,1,2,3,8,9
    $genderCentury = substr($cccd, 3, 1);
    if (!in_array($genderCentury, ['0', '1', '2', '3', '8', '9'])) {
      return false;
    }
    
    return true;
  }

  $hasPermission = false;
  
  if(isset($row_acc)) {
    
    if($row_acc['MaChucVu'] == 'ad') {
      $hasPermission = true;
    } else {
      
      $currentUserMaNV = $row_acc['MaNV'];
      if($currentUserMaNV) {
        $queryCurrentUser = "SELECT nv.MaPb FROM nhanvien nv WHERE nv.MaNV = '$currentUserMaNV'";
        $resultCurrentUser = mysqli_query($conn, $queryCurrentUser);
        if($rowCurrentUser = mysqli_fetch_array($resultCurrentUser)) {
          $currentUserMaPb = $rowCurrentUser['MaPb'];
          
          
          $queryCheckHR = "SELECT pb.MaPb FROM phongban pb WHERE pb.TenPhongBan LIKE '%Nhân sự%' AND pb.MaPb = '$currentUserMaPb'";
          $resultCheckHR = mysqli_query($conn, $queryCheckHR);
          
          if(mysqli_num_rows($resultCheckHR) > 0) {
            
            $hasPermission = true;
          }
        }
      }
    }
  }

  
  $prefix = "HPSF";
  
  
  $queryMaxID = "SELECT MAX(MaNV) as maxid FROM nhanvien WHERE MaNV LIKE '$prefix%'";
  $resultMaxID = mysqli_query($conn, $queryMaxID);
  $rowMaxID = mysqli_fetch_assoc($resultMaxID);
  $maxID = $rowMaxID['maxid'];
  
  if ($maxID) {
    
    $number = intval(substr($maxID, strlen($prefix)));
    $number++;
    $maNhanVien = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
  } else {
    
    $maNhanVien = $prefix . "001";
  }

  
  if(isset($_POST['save']) && $hasPermission) {
    
    $error = array();
    $success = array();
    $showMess = false;

    
    $hoTen = $_POST['hoTen'];
    $sdt = $_POST['sdt'];
    $email = $_POST['email'];
    $cccd = $_POST['cccd'];
    $diaChi = $_POST['diaChi'];
    $gioiTinh = $_POST['gioiTinh'];
    $ngaySinh = $_POST['ngaySinh'];
    $ngayVaoLam = $_POST['ngayVaoLam'];
    $chucVu = $_POST['chucVu'];
    $MaPb = $_POST['maPhongBan'];
    
    
    $avatar = '';
    if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
      $allowed = array('jpg', 'jpeg', 'png', 'gif');
      $filename = $_FILES['avatar']['name'];
      $ext = pathinfo($filename, PATHINFO_EXTENSION);
      
      if(!in_array(strtolower($ext), $allowed)) {
        $error['avatar'] = 'error';
      } else {
        $newFileName = $maNhanVien . '_' . time() . '.' . $ext;
        $uploadPath = '../uploads/avatars/';
        
        
        if(!file_exists($uploadPath)) {
          mkdir($uploadPath, 0777, true);
        }
        
        $upload = move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadPath . $newFileName);
        if($upload) {
          $avatar = $newFileName;
        } else {
          $error['avatar'] = 'error';
        }
      }
    }

    
    if(empty($hoTen))
      $error['hoTen'] = 'error';
    if(empty($sdt))
      $error['sdt'] = 'error';
    if(empty($cccd))
      $error['cccd'] = 'error';
    if($gioiTinh == 'chon')
      $error['gioiTinh'] = 'error';
    if(empty($ngayVaoLam))
      $error['ngayVaoLam'] = 'error';
    if(empty($chucVu))
      $error['chucVu'] = 'error';
    if($MaPb == 'chon')
      $error['MaPb'] = 'error';
    
    
    if(!empty($email)) {
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email_format'] = 'error';
      } else {
        
        $checkEmail = "SELECT * FROM nhanvien WHERE Email = '$email'";
        $resultEmail = mysqli_query($conn, $checkEmail);
        if(mysqli_num_rows($resultEmail) > 0)
          $error['email_exists'] = 'error';
      }
    }

    // Validate số điện thoại Việt Nam
    if(!empty($sdt)) {
      if(!validateVietnamesePhone($sdt)) {
        $error['sdt_format'] = 'error';
      } else {
        $checkSDT = "SELECT * FROM nhanvien WHERE SDT = '$sdt'";
        $resultSDT = mysqli_query($conn, $checkSDT);
        if(mysqli_num_rows($resultSDT) > 0)
          $error['sdt_exists'] = 'error';
      }
    }

    // Validate CCCD Việt Nam
    if(!empty($cccd)) {
      if(!validateVietnameseCCCD($cccd)) {
        $error['cccd_format'] = 'error';
      } else {
        $checkCCCD = "SELECT * FROM nhanvien WHERE CCCD = '$cccd'";
        $resultCCCD = mysqli_query($conn, $checkCCCD);
        if(mysqli_num_rows($resultCCCD) > 0)
          $error['cccd_exists'] = 'error';
      }
    }

    
    if(!empty($ngaySinh)) {
      $birthDate = new DateTime($ngaySinh);
      $today = new DateTime('today');
      $age = $birthDate->diff($today)->y;
      if($age < 18)
        $error['underage'] = 'error';
    }

    if(!$error) {
      $showMess = true;
      $ngaySinhDB = !empty($ngaySinh) ? formatDateForDB($ngaySinh) : null;
      $ngayVaoLamDB = formatDateForDB($ngayVaoLam);
      
      $insert = "INSERT INTO nhanvien(MaNV, Avatar, Hoten, SDT, Email, CCCD, DiaChi, GioiTinh, NgaySinh, NgayVaoLam, MaChucVu, MaPb) 
                VALUES('$maNhanVien', '$avatar', '$hoTen', '$sdt', " . (!empty($email) ? "'$email'" : "NULL") . ", '$cccd', " . 
                (!empty($diaChi) ? "'$diaChi'" : "NULL") . ", '$gioiTinh', " . 
                (!empty($ngaySinhDB) ? "'$ngaySinhDB'" : "NULL") . ", '$ngayVaoLamDB', '$chucVu', '$MaPb')";
      $result = mysqli_query($conn, $insert);
      
      if($result) {
        $success['success'] = 'Thêm nhân viên thành công';
        
        
        $queryMaxID = "SELECT MAX(MaNV) as maxid FROM nhanvien WHERE MaNV LIKE '$prefix%'";
        $resultMaxID = mysqli_query($conn, $queryMaxID);
        $rowMaxID = mysqli_fetch_assoc($resultMaxID);
        $maxID = $rowMaxID['maxid'];
        $number = intval(substr($maxID, strlen($prefix)));
        $number++;
        $maNhanVien = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
        
        echo '<script>setTimeout("window.location=\'themnhanvien.php?p=staff&a=add-staff\'",1000);</script>';
      } else {
        $error['db'] = 'Lỗi khi thêm nhân viên: ' . mysqli_error($conn);
      }
    }
  }

  
  $phongBan = "SELECT * FROM phongban";
  $resultPhongBan = mysqli_query($conn, $phongBan);
  $arrPhongBan = array();
  while ($rowPhongBan = mysqli_fetch_array($resultPhongBan)) {
    $arrPhongBan[] = $rowPhongBan;
  }
  
  
  $chucVu = "SELECT * FROM chucvu";
  $resultChucVu = mysqli_query($conn, $chucVu);
  $arrChucVu = array();
  while ($rowChucVu = mysqli_fetch_array($resultChucVu)) {
    $arrChucVu[] = $rowChucVu;
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Thêm mới nhân viên</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachnhanvien.php?p=staff&a=list-staff">Nhân viên</a></li>
      <li class="active">Thêm mới nhân viên</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Thêm mới nhân viên</h3> &emsp;
            <small>Những ô nhập có dấu <span style="color: red;">*</span> là bắt buộc</small>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php 
              
              if(!$hasPermission) {
                echo "<div class='alert alert-warning alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Thông báo!</h4>";
                echo "Bạn <b> không có quyền </b> thực hiện chức năng này. Chỉ admin và nhân viên phòng nhân sự mới có quyền thêm nhân viên mới.";
                echo "</div>";
              } else if($hasPermission && $row_acc['MaChucVu'] != 'ad') {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<h4><i class='icon fa fa-check'></i> Thông báo!</h4>";
                echo "Bạn là nhân viên phòng nhân sự và có quyền thêm nhân viên mới.";
                echo "</div>";
              }
            ?>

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
              
              if(isset($error['db'])) {
                echo "<div class='alert alert-danger alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                echo $error['db'];
                echo "</div>";
              }
            ?>

            <form action="" method="POST" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Mã nhân viên: </label>
                    <input type="text" class="form-control" name="maNhanVien" value="<?php echo $maNhanVien; ?>" readonly>
                    <small class="text-muted">Mã nhân viên được tự động tạo theo định dạng HPSF001, HPSF002, ...</small>
                  </div>
                  
                  <div class="form-group">
                    <label>Ảnh đại diện: </label>
                    <input type="file" class="form-control" name="avatar" accept="image/*" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                    <small style="color: red;"><?php if(isset($error['avatar'])) echo "Lỗi khi tải lên ảnh. Chỉ chấp nhận các file jpg, jpeg, png, gif."; ?></small>
                  </div>
                  
                  <div class="form-group">
                    <label>Họ tên nhân viên <span style="color: red;">*</span>: </label>
                    <input type="text" class="form-control" placeholder="Nhập họ tên nhân viên" name="hoTen" value="<?php echo isset($_POST['hoTen']) ? $_POST['hoTen'] : ''; ?>" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                    <small style="color: red;"><?php if(isset($error['hoTen'])) echo "Họ tên nhân viên không được để trống"; ?></small>
                  </div>
                  
                  <div class="form-group">
                    <label>Số điện thoại <span style="color: red;">*</span>: </label>
                    <input type="text" class="form-control" placeholder="Nhập số điện thoại (VD: 0901234567)" name="sdt" value="<?php echo isset($_POST['sdt']) ? $_POST['sdt'] : ''; ?>" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                    <small style="color: red;"><?php if(isset($error['sdt'])) echo "Số điện thoại không được để trống"; ?></small>
                    <small style="color: red;"><?php if(isset($error['sdt_format'])) echo "Số điện thoại không đúng định dạng Việt Nam (10-11 số, bắt đầu bằng 0 và đầu số hợp lệ)"; ?></small>
                    <small style="color: red;"><?php if(isset($error['sdt_exists'])) echo "Số điện thoại đã tồn tại"; ?></small>
                  </div>
                  
                  <div class="form-group">
                    <label>Email: </label>
                    <input type="email" class="form-control" placeholder="Nhập email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                    <small style="color: red;"><?php if(isset($error['email_format'])) echo "Email không đúng định dạng"; ?></small>
                    <small style="color: red;"><?php if(isset($error['email_exists'])) echo "Email đã tồn tại"; ?></small>
                  </div>
                  
                  <div class="form-group">
                    <label>Số CCCD <span style="color: red;">*</span>: </label>
                    <input type="text" class="form-control" placeholder="Nhập số CCCD (12 số, VD: 031203000456)" name="cccd" value="<?php echo isset($_POST['cccd']) ? $_POST['cccd'] : ''; ?>" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                    <small style="color: red;"><?php if(isset($error['cccd'])) echo "Số CCCD không được để trống"; ?></small>
                    <small style="color: red;"><?php if(isset($error['cccd_format'])) echo "Số CCCD không đúng định dạng Việt Nam (12 số, mã tỉnh hợp lệ)"; ?></small>
                    <small style="color: red;"><?php if(isset($error['cccd_exists'])) echo "Số CCCD đã tồn tại"; ?></small>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Địa chỉ: </label>
                    <textarea class="form-control" name="diaChi" rows="3" placeholder="Nhập địa chỉ" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>><?php echo isset($_POST['diaChi']) ? $_POST['diaChi'] : ''; ?></textarea>
                  </div>
                  
                  <div class="form-group">
                    <label>Giới tính <span style="color: red;">*</span>: </label>
                    <select class="form-control" name="gioiTinh" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                      <option value="chon">--- Chọn giới tính ---</option>
                      <option value="Nam" <?php echo (isset($_POST['gioiTinh']) && $_POST['gioiTinh'] == 'Nam') ? 'selected' : ''; ?>>Nam</option>
                      <option value="Nữ" <?php echo (isset($_POST['gioiTinh']) && $_POST['gioiTinh'] == 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                    </select>
                    <small style="color: red;"><?php if(isset($error['gioiTinh'])) echo "Vui lòng chọn giới tính"; ?></small>
                  </div>
                  
                  <div class="form-group">
                    <label>Ngày sinh: </label>
                    <input type="date" class="form-control" name="ngaySinh" value="<?php echo isset($_POST['ngaySinh']) ? $_POST['ngaySinh'] : date("Y-m-d"); ?>" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                    <small style="color: red;"><?php if(isset($error['underage'])) echo "Nhân viên phải đủ 18 tuổi"; ?></small>                  
                  </div>
                  
                  <div class="form-group">
                    <label>Ngày vào làm <span style="color: red;">*</span>: </label>
                    <input type="date" class="form-control" name="ngayVaoLam" value="<?php echo isset($_POST['ngayVaoLam']) ? $_POST['ngayVaoLam'] : date("Y-m-d"); ?>" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                    <small style="color: red;"><?php if(isset($error['ngayVaoLam'])) echo "Vui lòng chọn ngày vào làm"; ?></small>
                  </div>
                  
                  <div class="form-group">
                    <label>Chức vụ <span style="color: red;">*</span>: </label>
                    <select class="form-control" name="chucVu" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                      <option value="">--- Chọn chức vụ ---</option>
                      <?php 
                        foreach ($arrChucVu as $cv) {
                          $selected = (isset($_POST['chucVu']) && $_POST['chucVu'] == $cv['MaChucVu']) ? 'selected' : '';
                          echo "<option value='".$cv['MaChucVu']."' ".$selected.">".$cv['TenChucVu']."</option>";
                        }
                      ?>
                    </select>
                    <small style="color: red;"><?php if(isset($error['chucVu'])) echo "Vui lòng chọn chức vụ"; ?></small>
                  </div>
                  
                  <div class="form-group">
                    <label>Phòng ban <span style="color: red;">*</span>: </label>
                    <select class="form-control" name="maPhongBan" <?php echo (!$hasPermission) ? 'disabled' : ''; ?>>
                      <option value="chon">--- Chọn phòng ban ---</option>
                      <?php 
                        foreach ($arrPhongBan as $pb) {
                          $selected = (isset($_POST['maPhongBan']) && $_POST['maPhongBan'] == $pb['MaPb']) ? 'selected' : '';
                          echo "<option value='".$pb['MaPb']."' ".$selected.">".$pb['TenPhongBan']."</option>";
                        }
                      ?>
                    </select>
                    <small style="color: red;"><?php if(isset($error['MaPb'])) echo "Vui lòng chọn phòng ban"; ?></small>
                  </div>
                </div>
              </div>

              <?php 
                if($hasPermission) {
                  echo "<button type='submit' class='btn btn-primary' name='save'><i class='fa fa-plus'></i> Thêm mới nhân viên</button>";
                }
              ?>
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