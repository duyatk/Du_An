<!-- Dạt -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $allowAccess = false;
  
  
  if(isset($row_acc) && $row_acc['MaChucVu'] == 'ad') {
    $allowAccess = true;
  }
  
  
  else if(isset($row_acc) && $row_acc['MaNV']) {
    
    $maNV = $row_acc['MaNV'];
    $queryPhongBan = "SELECT nv.MaPb, pb.TenPhongBan 
                      FROM NhanVien nv 
                      JOIN PhongBan pb ON nv.MaPb = pb.MaPb 
                      WHERE nv.MaNV = '$maNV'";
    $resultPhongBan = mysqli_query($conn, $queryPhongBan);
    
    if($resultPhongBan && mysqli_num_rows($resultPhongBan) > 0) {
      $rowPhongBan = mysqli_fetch_assoc($resultPhongBan);
      
      
      if($rowPhongBan['TenPhongBan'] == 'Nhân sự' || $rowPhongBan['TenPhongBan'] == 'Phòng Nhân sự') {
        $allowAccess = true;
      }
    }
  }
  
  
  if(!$allowAccess) {
    echo "<script>
      alert('Bạn không có quyền truy cập trang này!');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }

  
  $maKTKL = 'KT' . time() . rand(10, 99);

  
  $queryNhanVien = "SELECT nv.MaNV, nv.Hoten, nv.MaChucVu, pb.TenPhongBan 
                   FROM NhanVien nv
                   LEFT JOIN PhongBan pb ON nv.MaPb = pb.MaPb
                   ORDER BY nv.Hoten ASC";
  $resultNhanVien = mysqli_query($conn, $queryNhanVien);
  $arrNhanVien = array();
  while ($row = mysqli_fetch_array($resultNhanVien)) {
    $arrNhanVien[] = $row;
  }
  
  
  if(isset($_POST['save'])) {
    $error = array();
    $success = array();
    $showMess = false;
    
    
    $maNhanVien = $_POST['maNhanVien'];
    $moTa = $_POST['moTa'];
    $soTien = str_replace(',', '', $_POST['soTien']);
    $ngayApDung = $_POST['ngayApDung'];
    $ghiChu = $_POST['ghiChu'];
    
    
    $nguoiThem = '';
    if(isset($row_acc) && isset($row_acc['MaNV'])) {
      $maNVThem = $row_acc['MaNV'];
      $queryNguoiThem = "SELECT Hoten FROM NhanVien WHERE MaNV = '$maNVThem'";
      $resultNguoiThem = mysqli_query($conn, $queryNguoiThem);
      if($resultNguoiThem && mysqli_num_rows($resultNguoiThem) > 0) {
        $rowNguoiThem = mysqli_fetch_assoc($resultNguoiThem);
        $nguoiThem = $rowNguoiThem['Hoten'];
      }
    }
    
    
    $ghiChu = $ghiChu . "\nNgười thực hiện: " . $nguoiThem;
    
    
    if(empty($maNhanVien)) {
      $error['maNhanVien'] = 'Vui lòng chọn nhân viên';
    }
    
    if(empty($moTa)) {
      $error['moTa'] = 'Vui lòng nhập mô tả khen thưởng';
    }
    
    if(empty($soTien) || !is_numeric($soTien)) {
      $error['soTien'] = 'Vui lòng nhập số tiền hợp lệ';
    }
    
    if(empty($ngayApDung)) {
      $error['ngayApDung'] = 'Vui lòng chọn ngày áp dụng';
    }
    
    
    $hinhAnh = '';
    if(isset($_FILES['hinhAnh']) && $_FILES['hinhAnh']['error'] == 0) {
      $allowed = array('jpg', 'jpeg', 'png', 'gif');
      $filename = $_FILES['hinhAnh']['name'];
      $ext = pathinfo($filename, PATHINFO_EXTENSION);
      
      if(!in_array(strtolower($ext), $allowed)) {
        $error['hinhAnh'] = 'Chỉ chấp nhận file hình ảnh: jpg, jpeg, png, gif';
      } else {
        $newFileName = 'khenthuong_' . time() . '.' . $ext;
        $upload = move_uploaded_file($_FILES['hinhAnh']['tmp_name'], '../uploads/khenthuong/' . $newFileName);
        if($upload) {
          $hinhAnh = $newFileName;
        } else {
          $error['hinhAnh'] = 'Không thể upload hình ảnh';
        }
      }
    }
    
    if(empty($error)) {
      
      $insert = "INSERT INTO KTKL(MaKTKL, MaNV, LoaiSuKien, MoTa, HinhAnh, SoTien, NgayApDung, GhiChu) 
                VALUES('$maKTKL', '$maNhanVien', 'Khen thưởng', '$moTa', '$hinhAnh', '$soTien', '$ngayApDung', '$ghiChu')";
      $result = mysqli_query($conn, $insert);
      
      if($result) {
        $showMess = true;
        $success['success'] = 'Thêm khen thưởng thành công!';
        
        
        echo "<script>
          setTimeout(function() {
            window.location.href='danhsachkhenthuong.php?p=bonus-discipline&a=bonus';
          }, 2000);
        </script>";
      } else {
        $error['db'] = 'Lỗi khi thêm khen thưởng: ' . mysqli_error($conn);
      }
    }
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Thêm khen thưởng
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachkhenthuong.php?p=bonus-discipline&a=bonus">Danh sách khen thưởng</a></li>
      <li class="active">Thêm khen thưởng</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Thêm khen thưởng mới</h3>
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
            
            <form action="" method="POST" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Mã khen thưởng:</label>
                    <input type="text" class="form-control" name="maKTKL" value="<?php echo $maKTKL; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Chọn nhân viên: <span style="color: red;">*</span></label>
                    <select name="maNhanVien" class="form-control" required>
                      <option value="">-- Chọn nhân viên --</option>
                      <?php foreach($arrNhanVien as $nv): ?>
                        <option value="<?php echo $nv['MaNV']; ?>" <?php echo (isset($_POST['maNhanVien']) && $_POST['maNhanVien'] == $nv['MaNV']) ? 'selected' : ''; ?>>
                          <?php echo $nv['Hoten'] . ' - ' . $nv['MaNV'] . ' (' . $nv['MaChucVu'] . ' - ' . $nv['TenPhongBan'] . ')'; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <small style="color: red;"><?php if(isset($error['maNhanVien'])) echo $error['maNhanVien']; ?></small>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Số tiền khen thưởng: <span style="color: red;">*</span></label>
                    <input type="text" name="soTien" class="form-control currency" placeholder="Nhập số tiền" value="<?php echo isset($_POST['soTien']) ? number_format($_POST['soTien']) : ''; ?>" required>
                    <small style="color: red;"><?php if(isset($error['soTien'])) echo $error['soTien']; ?></small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Ngày áp dụng: <span style="color: red;">*</span></label>
                    <input type="date" name="ngayApDung" class="form-control" value="<?php echo isset($_POST['ngayApDung']) ? $_POST['ngayApDung'] : date('Y-m-d'); ?>" required>
                    <small style="color: red;"><?php if(isset($error['ngayApDung'])) echo $error['ngayApDung']; ?></small>
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label>Mô tả khen thưởng: <span style="color: red;">*</span></label>
                <textarea name="moTa" class="form-control" rows="3" placeholder="Nhập mô tả khen thưởng" required><?php echo isset($_POST['moTa']) ? $_POST['moTa'] : ''; ?></textarea>
                <small style="color: red;"><?php if(isset($error['moTa'])) echo $error['moTa']; ?></small>
              </div>
              
              <div class="form-group">
                <label>Hình ảnh (nếu có):</label>
                <input type="file" name="hinhAnh" class="form-control">
                <small style="color: red;"><?php if(isset($error['hinhAnh'])) echo $error['hinhAnh']; ?></small>
                <p class="help-block">Chấp nhận file jpg, jpeg, png, gif.</p>
              </div>
              
              <div class="form-group">
                <label>Ghi chú:</label>
                <textarea name="ghiChu" class="form-control" rows="3" placeholder="Nhập nội dung ghi chú"><?php echo isset($_POST['ghiChu']) ? $_POST['ghiChu'] : ''; ?></textarea>
                <p class="help-block">Ghi chú sẽ tự động thêm tên người thực hiện.</p>
              </div>
              
              <div class="form-group">
                <button type="submit" name="save" class="btn btn-primary">
                  <i class="fa fa-plus"></i> Thêm khen thưởng
                </button>
                <a href="danhsachkhenthuong.php?p=bonus-discipline&a=bonus" class="btn btn-default">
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