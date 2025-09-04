<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $hasAccess = false;
  
  
  if(isset($row_acc) && $row_acc['MaChucVu'] == 'ad') {
    $hasAccess = true;
  } 
  
  else if(isset($row_acc) && $row_acc['MaNV']) {
    
    $userMaNV = $row_acc['MaNV'];
    $queryPhongBan = "SELECT nv.MaNV, pb.TenPhongBan, pb.MaPb 
                      FROM nhanvien nv 
                      JOIN phongban pb ON nv.MaPb = pb.MaPb
                      WHERE nv.MaNV = '$userMaNV'";
    $resultPhongBan = mysqli_query($conn, $queryPhongBan);
    
    if(mysqli_num_rows($resultPhongBan) > 0) {
      $phongBanInfo = mysqli_fetch_assoc($resultPhongBan);
      
      if($phongBanInfo['TenPhongBan'] == 'Nhân sự') {
        $hasAccess = true;
      }
    }
  }
  
  
  if(!$hasAccess) {
    echo "<script>
      alert('Bạn không có quyền truy cập trang này! Chỉ admin và nhân viên phòng Nhân sự mới được phép.');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }

  
  $nhanVien = array();
  $chamCong = array();
  $maChiTiet = "";
  $ngayChiTiet = "";
  $isEdit = false;
  
  
  $currentUser = isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown';

  
  if(isset($_GET['id']) && isset($_GET['date'])) {
    $maChiTiet = $_GET['id'];
    $ngayChiTiet = $_GET['date'];
    $isEdit = true;
    
    // SỬA: Sử dụng tên bảng đúng và thêm JOIN với ChucVu
    $queryNhanVien = "SELECT nv.*, pb.TenPhongBan, cv.TenChucVu 
                      FROM nhanvien nv 
                      JOIN phongban pb ON nv.MaPb = pb.MaPb
                      LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
                      WHERE nv.MaNV = '$maChiTiet'";
    $resultNhanVien = mysqli_query($conn, $queryNhanVien);
    
    if(mysqli_num_rows($resultNhanVien) > 0) {
      $nhanVien = mysqli_fetch_assoc($resultNhanVien);
    } else {
      echo "<script>
        alert('Không tìm thấy thông tin nhân viên!');
        window.location.href='dulieuchamcong.php?p=attendance&a=data';
      </script>";
      exit;
    }
    
    // SỬA: Sử dụng tên bảng đúng
    $queryChamCong = "SELECT * FROM chamcong WHERE MaNV = '$maChiTiet' AND Ngay = '$ngayChiTiet'";
    $resultChamCong = mysqli_query($conn, $queryChamCong);
    if(mysqli_num_rows($resultChamCong) > 0) {
      $chamCong = mysqli_fetch_assoc($resultChamCong);
    }
  } else {
    // SỬA: Thêm JOIN với ChucVu để lấy tên chức vụ
    $queryDanhSachNV = "SELECT nv.MaNV, nv.Hoten, pb.TenPhongBan, cv.TenChucVu 
                        FROM nhanvien nv 
                        JOIN phongban pb ON nv.MaPb = pb.MaPb 
                        LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
                        ORDER BY nv.Hoten ASC";
    $resultDanhSachNV = mysqli_query($conn, $queryDanhSachNV);
    $arrNhanVien = array();
    while ($row = mysqli_fetch_array($resultDanhSachNV)) {
      $arrNhanVien[] = $row;
    }
  }

  
  if(isset($_POST['save'])) {
    $error = array();
    $success = array();
    $showMess = false;
    
    
    $maNhanVien = isset($_POST['maNhanVien']) ? $_POST['maNhanVien'] : $maChiTiet;
    $ngay = isset($_POST['ngay']) ? $_POST['ngay'] : $ngayChiTiet;
    $gioVao = isset($_POST['gioVao']) ? $_POST['gioVao'] : '';
    $gioRa = isset($_POST['gioRa']) ? $_POST['gioRa'] : '';
    $soGioLam = isset($_POST['soGioLam']) ? $_POST['soGioLam'] : 0;
    $gioTangCa = isset($_POST['gioTangCa']) ? $_POST['gioTangCa'] : 0;
    $trangThai = isset($_POST['trangThai']) ? $_POST['trangThai'] : 'Chưa chấm công';
    $ghiChu = isset($_POST['ghiChu']) ? trim($_POST['ghiChu']) : '';
    
    
    $nguoiThucHien = $currentUser;
    if(!empty($ghiChu)) {
      $ghiChu .= " | Người thực hiện: " . $nguoiThucHien;
    } else {
      $ghiChu = "Người thực hiện: " . $nguoiThucHien;
    }
    
    
    if(empty($maNhanVien)) {
      $error['maNhanVien'] = 'Vui lòng chọn nhân viên';
    }
    
    if(empty($ngay)) {
      $error['ngay'] = 'Vui lòng chọn ngày';
    }
    
    // Validate ngày không được trong tương lai
    if(!empty($ngay) && $ngay > date('Y-m-d')) {
      $error['ngay'] = 'Không thể chấm công cho ngày trong tương lai';
    }
    
    if(!empty($gioVao) && !empty($gioRa)) {
      
      $gioVaoObj = DateTime::createFromFormat('H:i', $gioVao);
      $gioRaObj = DateTime::createFromFormat('H:i', $gioRa);
      
      if($gioRaObj < $gioVaoObj) {
        $error['gioRa'] = 'Giờ ra phải sau giờ vào';
      } else {
        $interval = $gioVaoObj->diff($gioRaObj);
        $totalHours = $interval->h + ($interval->i / 60);
        
        // Tự động tính giờ làm và tăng ca
        if($totalHours > 8) {
          $soGioLam = 8;
          $gioTangCa = round($totalHours - 8, 2);
        } else {
          $soGioLam = round($totalHours, 2);
          $gioTangCa = 0;
        }
      }
    }
    
    // Kiểm tra trạng thái phù hợp với giờ vào/ra
    if(!empty($gioVao) && !empty($gioRa) && $trangThai == 'Chưa chấm công') {
      $trangThai = 'Đã hoàn thành';
    } elseif(empty($gioVao) && empty($gioRa) && $trangThai == 'Đã hoàn thành') {
      $trangThai = 'Vắng mặt';
    }
    
    if(empty($error)) {
      // SỬA: Sử dụng tên bảng đúng
      $queryCheck = "SELECT * FROM chamcong WHERE MaNV = '$maNhanVien' AND Ngay = '$ngay'";
      $resultCheck = mysqli_query($conn, $queryCheck);
      
      if(mysqli_num_rows($resultCheck) > 0 || $isEdit) {
        // SỬA: Sử dụng tên bảng đúng
        $update = "UPDATE chamcong SET 
                  GioVao = " . (!empty($gioVao) ? "'$gioVao'" : "NULL") . ", 
                  GioRa = " . (!empty($gioRa) ? "'$gioRa'" : "NULL") . ", 
                  SoGioLam = '$soGioLam', 
                  GioTangCa = '$gioTangCa', 
                  TrangThai = '$trangThai', 
                  GhiChu = '$ghiChu'
                  WHERE MaNV = '$maNhanVien' AND Ngay = '$ngay'";
        $result = mysqli_query($conn, $update);
        
        if($result) {
          $showMess = true;
          $success['success'] = 'Cập nhật dữ liệu chấm công thành công!';
          
          
          if($isEdit) {
            $resultChamCong = mysqli_query($conn, "SELECT * FROM chamcong WHERE MaNV = '$maChiTiet' AND Ngay = '$ngayChiTiet'");
            if(mysqli_num_rows($resultChamCong) > 0) {
              $chamCong = mysqli_fetch_assoc($resultChamCong);
            }
          } else {
            
            echo "<script>
              setTimeout(function() {
                window.location.href = 'dulieuchamcong.php?p=attendance&a=data&date=$ngay';
              }, 2000);
            </script>";
          }
        } else {
          $error['db'] = 'Lỗi khi cập nhật: ' . mysqli_error($conn);
        }
      } else {
        // SỬA: Sử dụng tên bảng đúng và format MaCC phù hợp
        $maCC = "CC" . uniqid();
        $insert = "INSERT INTO chamcong(MaCC, MaNV, Ngay, GioVao, GioRa, SoGioLam, GioTangCa, TrangThai, GhiChu) 
                  VALUES('$maCC', '$maNhanVien', '$ngay', " . 
                  (!empty($gioVao) ? "'$gioVao'" : "NULL") . ", " . 
                  (!empty($gioRa) ? "'$gioRa'" : "NULL") . ", 
                  '$soGioLam', '$gioTangCa', '$trangThai', '$ghiChu')";
        $result = mysqli_query($conn, $insert);
        
        if($result) {
          $showMess = true;
          $success['success'] = 'Thêm dữ liệu chấm công thành công!';
          
          
          echo "<script>
            setTimeout(function() {
              window.location.href = 'dulieuchamcong.php?p=attendance&a=data&date=$ngay';
            }, 2000);
          </script>";
        } else {
          $error['db'] = 'Lỗi khi thêm: ' . mysqli_error($conn);
        }
      }
    }
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1><?php echo ($isEdit ? "Chỉnh sửa" : "Thêm mới"); ?> dữ liệu chấm công</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="dulieuchamcong.php?p=attendance&a=data">Dữ liệu chấm công</a></li>
      <li class="active"><?php echo ($isEdit ? "Chỉnh sửa" : "Thêm mới"); ?> chấm công</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">
              <?php 
                if($isEdit) {
                  $tenChucVu = !empty($nhanVien['TenChucVu']) ? $nhanVien['TenChucVu'] : 'Chưa cập nhật';
                  echo "Chỉnh sửa chấm công: " . $nhanVien['Hoten'] . " (" . $tenChucVu . ") - Ngày: " . date('d/m/Y', strtotime($ngayChiTiet));
                } else {
                  echo "Thêm mới dữ liệu chấm công";
                }
              ?>
            </h3>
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
            
            <form action="" method="POST">
              <?php if(!$isEdit): ?>
              <div class="form-group">
                <label>Chọn nhân viên: <span style="color: red;">*</span></label>
                <select name="maNhanVien" class="form-control select2" required>
                  <option value="">-- Chọn nhân viên --</option>
                  <?php 
                    foreach($arrNhanVien as $nv) {
                      $tenChucVu = !empty($nv['TenChucVu']) ? $nv['TenChucVu'] : 'Chưa cập nhật';
                      $selected = (isset($_POST['maNhanVien']) && $_POST['maNhanVien'] == $nv['MaNV']) ? 'selected' : '';
                      echo "<option value='".$nv['MaNV']."' $selected>".$nv['Hoten']." - ".$tenChucVu." (".$nv['TenPhongBan'].")</option>";
                    }
                  ?>
                </select>
                <small style="color: red;"><?php if(isset($error['maNhanVien'])) echo $error['maNhanVien']; ?></small>
              </div>
              <?php else: ?>
              <div class="form-group">
                <label>Nhân viên:</label>
                <?php 
                  $tenChucVu = !empty($nhanVien['TenChucVu']) ? $nhanVien['TenChucVu'] : 'Chưa cập nhật';
                  $displayText = $nhanVien['Hoten'].' - '.$tenChucVu.' ('.$nhanVien['TenPhongBan'].')';
                ?>
                <input type="text" class="form-control" value="<?php echo $displayText; ?>" readonly>
                <input type="hidden" name="maNhanVien" value="<?php echo $maChiTiet; ?>">
              </div>
              <?php endif; ?>
              
              <div class="form-group">
                <label>Ngày: <span style="color: red;">*</span></label>
                <input type="date" name="ngay" class="form-control" 
                       value="<?php echo $isEdit ? $ngayChiTiet : (isset($_POST['ngay']) ? $_POST['ngay'] : date('Y-m-d')); ?>" 
                       <?php echo $isEdit ? 'readonly' : ''; ?> 
                       max="<?php echo date('Y-m-d'); ?>"
                       required>
                <small style="color: red;"><?php if(isset($error['ngay'])) echo $error['ngay']; ?></small>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Giờ vào:</label>
                    <input type="time" name="gioVao" class="form-control" 
                           value="<?php echo isset($chamCong['GioVao']) && $chamCong['GioVao'] ? date('H:i', strtotime($chamCong['GioVao'])) : (isset($_POST['gioVao']) ? $_POST['gioVao'] : ''); ?>">
                    <small class="text-muted">Để trống nếu nhân viên vắng mặt</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Giờ ra:</label>
                    <input type="time" name="gioRa" class="form-control" 
                           value="<?php echo isset($chamCong['GioRa']) && $chamCong['GioRa'] ? date('H:i', strtotime($chamCong['GioRa'])) : (isset($_POST['gioRa']) ? $_POST['gioRa'] : ''); ?>">
                    <small style="color: red;"><?php if(isset($error['gioRa'])) echo $error['gioRa']; ?></small>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Số giờ làm:</label>
                    <input type="number" name="soGioLam" class="form-control" step="0.01" min="0" max="24" 
                           value="<?php echo isset($chamCong['SoGioLam']) ? $chamCong['SoGioLam'] : (isset($_POST['soGioLam']) ? $_POST['soGioLam'] : '0'); ?>" readonly>
                    <small class="text-muted">Tự động tính toán từ giờ vào/ra</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Giờ tăng ca:</label>
                    <input type="number" name="gioTangCa" class="form-control" step="0.01" min="0" 
                           value="<?php echo isset($chamCong['GioTangCa']) ? $chamCong['GioTangCa'] : (isset($_POST['gioTangCa']) ? $_POST['gioTangCa'] : '0'); ?>" readonly>
                    <small class="text-muted">Tự động tính nếu làm trên 8 giờ</small>
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label>Trạng thái:</label>
                <select name="trangThai" class="form-control">
                  <option value="Chưa chấm công" <?php echo (isset($chamCong['TrangThai']) && $chamCong['TrangThai'] == 'Chưa chấm công') ? 'selected' : ''; ?>>Chưa chấm công</option>
                  <option value="Đang làm việc" <?php echo (isset($chamCong['TrangThai']) && $chamCong['TrangThai'] == 'Đang làm việc') ? 'selected' : ''; ?>>Đang làm việc</option>
                  <option value="Đã hoàn thành" <?php echo (isset($chamCong['TrangThai']) && $chamCong['TrangThai'] == 'Đã hoàn thành') ? 'selected' : ''; ?>>Đã hoàn thành</option>
                  <option value="Vắng mặt" <?php echo (isset($chamCong['TrangThai']) && $chamCong['TrangThai'] == 'Vắng mặt') ? 'selected' : ''; ?>>Vắng mặt</option>
                  <option value="Đi muộn - Đã hoàn thành" <?php echo (isset($chamCong['TrangThai']) && $chamCong['TrangThai'] == 'Đi muộn - Đã hoàn thành') ? 'selected' : ''; ?>>Đi muộn - Đã hoàn thành</option>
                  <option value="Nghỉ phép - Đã hoàn thành" <?php echo (isset($chamCong['TrangThai']) && $chamCong['TrangThai'] == 'Nghỉ phép - Đã hoàn thành') ? 'selected' : ''; ?>>Nghỉ phép - Đã hoàn thành</option>
                </select>
              </div>
              
              <div class="form-group">
                <label>Ghi chú: <small class="text-muted">(Tên người thực hiện sẽ được tự động thêm vào)</small></label>
                <textarea name="ghiChu" class="form-control" rows="3" placeholder="Nhập ghi chú (tùy chọn)"><?php 
                  
                  if(isset($chamCong['GhiChu'])) {
                    $noteText = $chamCong['GhiChu'];
                    
                    $noteText = preg_replace('/\s*\|\s*Người thực hiện:.*$/m', '', $noteText);
                    $noteText = preg_replace('/\s*Người thực hiện:.*$/m', '', $noteText);
                    echo trim($noteText);
                  } elseif(isset($_POST['ghiChu'])) {
                    echo htmlspecialchars($_POST['ghiChu']);
                  }
                ?></textarea>
              </div>
              
              <div class="form-group">
                <button type="submit" name="save" class="btn btn-primary btn-lg">
                  <i class="fa fa-save"></i> <?php echo $isEdit ? 'Cập nhật' : 'Thêm mới'; ?>
                </button>
                <a href="dulieuchamcong.php?p=attendance&a=data<?php echo $isEdit ? '&date='.$ngayChiTiet : ''; ?>" class="btn btn-default btn-lg">
                  <i class="fa fa-arrow-left"></i> Quay lại
                </a>
                
                <?php if($isEdit): ?>
                <div class="pull-right">
                  <small class="text-muted">
                    <i class="fa fa-info-circle"></i> 
                    Cập nhật lần cuối: <?php echo isset($chamCong['GhiChu']) ? 'Có ghi chú' : 'Không có ghi chú'; ?>
                  </small>
                </div>
                <?php endif; ?>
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
    const gioVaoInput = document.querySelector('input[name="gioVao"]');
    const gioRaInput = document.querySelector('input[name="gioRa"]');
    const soGioLamInput = document.querySelector('input[name="soGioLam"]');
    const gioTangCaInput = document.querySelector('input[name="gioTangCa"]');
    const trangThaiSelect = document.querySelector('select[name="trangThai"]');
    
    function calculateHours() {
      if(gioVaoInput.value && gioRaInput.value) {
        const gioVao = new Date(`2000-01-01T${gioVaoInput.value}`);
        const gioRa = new Date(`2000-01-01T${gioRaInput.value}`);
        
        if(gioRa >= gioVao) {
          
          const diffMs = gioRa - gioVao;
          const diffHrs = diffMs / (1000 * 60 * 60);
          
          
          if(diffHrs > 8) {
            soGioLamInput.value = 8;
            gioTangCaInput.value = (diffHrs - 8).toFixed(2);
          } else {
            soGioLamInput.value = diffHrs.toFixed(2);
            gioTangCaInput.value = 0;
          }
          
          // Tự động cập nhật trạng thái
          if(trangThaiSelect.value === 'Chưa chấm công') {
            trangThaiSelect.value = 'Đã hoàn thành';
          }
        }
      } else if(!gioVaoInput.value && !gioRaInput.value) {
        // Nếu không có giờ vào và giờ ra
        soGioLamInput.value = 0;
        gioTangCaInput.value = 0;
        if(trangThaiSelect.value === 'Đã hoàn thành') {
          trangThaiSelect.value = 'Vắng mặt';
        }
      }
    }
    
    function checkLateArrival() {
      if(gioVaoInput.value) {
        const gioVao = gioVaoInput.value;
        const gioChuan = '08:30'; // Giờ chuẩn vào làm
        
        if(gioVao > gioChuan && trangThaiSelect.value === 'Đã hoàn thành') {
          if(confirm('Nhân viên đi muộn. Bạn có muốn đánh dấu là "Đi muộn - Đã hoàn thành"?')) {
            trangThaiSelect.value = 'Đi muộn - Đã hoàn thành';
          }
        }
      }
    }
    
    if(gioVaoInput && gioRaInput) {
      gioVaoInput.addEventListener('change', function() {
        calculateHours();
        checkLateArrival();
      });
      gioRaInput.addEventListener('change', calculateHours);
    }
    
    // Initialize Select2 if available
    if(typeof $.fn.select2 !== 'undefined') {
      $('.select2').select2({
        placeholder: "-- Chọn nhân viên --",
        allowClear: true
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