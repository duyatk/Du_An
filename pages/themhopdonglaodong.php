<!-- Minh -->

<?php


session_start();

if (isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  
  $userMaNV = $row_acc['MaNV'];
  $getUserDept = "SELECT NV.MaPb, PB.TenPhongBan FROM NhanVien NV 
                 JOIN PhongBan PB ON NV.MaPb = PB.MaPb 
                 WHERE NV.MaNV = '$userMaNV'";
  $resultUserDept = mysqli_query($conn, $getUserDept);
  $userDept = mysqli_fetch_assoc($resultUserDept);
  
  
  $isAdminOrHR = ($row_acc['MaChucVu'] == 'ad' || 
                 ($userDept && $userDept['TenPhongBan'] == 'Nhân sự'));

  
  if (!$isAdminOrHR) {
    echo "<script>location.href='index.php'</script>";
    exit();
  }

  
  $showData = "SELECT NV.MaNV, NV.HoTen, PB.TenPhongBan 
               FROM NhanVien NV 
               LEFT JOIN PhongBan PB ON NV.MaPb = PB.MaPb 
               ORDER BY NV.MaNV";
  $result = mysqli_query($conn, $showData);
  $arrShow = array();
  while ($row = mysqli_fetch_array($result)) {
    $arrShow[] = $row;
  }

  
  $error = array();
  $success = array();
  $showMess = false;

  
  if (isset($_POST['submit'])) {
    
    if (empty($_POST['maNV'])) {
      $error['maNV'] = 'Vui lòng chọn nhân viên';
    }

    if (empty($_POST['tenHopDong'])) {
      $error['tenHopDong'] = 'Vui lòng nhập tên hợp đồng';
    }

    
    if (empty($_FILES['fileHopDong']['name'])) {
      $error['fileHopDong'] = 'Vui lòng chọn file hợp đồng';
    } else {
      
      $file_type = strtolower(pathinfo($_FILES['fileHopDong']['name'], PATHINFO_EXTENSION));
      if ($file_type != "pdf") {
        $error['fileHopDong'] = 'Chỉ chấp nhận file PDF';
      }

      
      if ($_FILES['fileHopDong']['size'] > 10 * 1024 * 1024) {
        $error['fileHopDong'] = 'Kích thước file không được vượt quá 10MB';
      }
    }

    
    if (empty($error)) {
      $maNV = $_POST['maNV'];
      $tenHopDong = $_POST['tenHopDong'];
      $ngayHetHan = !empty($_POST['ngayHetHan']) ? "'" . $_POST['ngayHetHan'] . "'" : 'NULL';
      $ghiChu = !empty($_POST['ghiChu']) ? "'" . $_POST['ghiChu'] . "'" : 'NULL';

      
      $uploadDir = '../uploads/contracts/';
      if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
      }

      
      $fileName = $maNV . '_' . time() . '.pdf';
      $target_file = $uploadDir . $fileName;

      
      if (move_uploaded_file($_FILES['fileHopDong']['tmp_name'], $target_file)) {
        
        $insert = "INSERT INTO HopDongLaoDong(MaNV, TenHopDong, FilePath, NgayHetHan, GhiChu) 
                  VALUES ('$maNV', '$tenHopDong', '$fileName', $ngayHetHan, $ghiChu)";
        $result = mysqli_query($conn, $insert);

        if ($result) {
          $showMess = true;
          $success['success'] = 'Thêm hợp đồng thành công';
          echo '<script>setTimeout("window.location=\'hopdonglaodong.php?p=contract&a=list-contract\'",1000);</script>';
        } else {
          $error['database'] = 'Lỗi: ' . mysqli_error($conn);
        }
      } else {
        $error['upload'] = 'Có lỗi xảy ra khi upload file';
      }
    }
  }
  ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Thêm hợp đồng lao động
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
        <li><a href="hopdonglaodong.php?p=contract&a=list-contract">Hợp đồng</a></li>
        <li class="active">Thêm hợp đồng lao động</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Thêm hợp đồng lao động</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <?php
              
              if (isset($error) && !empty($error)) {
                if ($showMess == false) {
                  echo "<div class='alert alert-danger alert-dismissible'>";
                  echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>";
                  echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                  foreach ($error as $err) {
                    echo $err . "<br/>";
                  }
                  echo "</div>";
                }
              }
              ?>
              <?php
              
              if (isset($success) && !empty($success)) {
                if ($showMess == true) {
                  echo "<div class='alert alert-success alert-dismissible'>";
                  echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
                  foreach ($success as $suc) {
                    echo $suc . "<br/>";
                  }
                  echo "</div>";
                }
              }
              ?>
              <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Chọn nhân viên: <span style="color: red;">*</span></label>
                      <select class="form-control" name="maNV">
                        <option value="">--- Chọn nhân viên ---</option>
                        <?php
                        foreach ($arrShow as $arrS) {
                          echo "<option value='" . $arrS['MaNV'] . "'>" . $arrS['MaNV'] . " - " . $arrS['HoTen'] . " (" . $arrS['TenPhongBan'] . ")</option>";
                        }
                        ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Tên hợp đồng: <span style="color: red;">*</span></label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Nhập tên hợp đồng" name="tenHopDong" value="<?php echo isset($_POST['tenHopDong']) ? $_POST['tenHopDong'] : ''; ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Ngày hết hạn: </label>
                      <input type="date" class="form-control" id="exampleInputEmail1" name="ngayHetHan" value="<?php echo isset($_POST['ngayHetHan']) ? $_POST['ngayHetHan'] : ''; ?>">
                    </div>
                  </div>
                  <!-- /.col -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">File hợp đồng: <span style="color: red;">*</span></label>
                      <input type="file" class="form-control" id="exampleInputEmail1" name="fileHopDong" accept=".pdf">
                      <p class="help-block">Chỉ chấp nhận file PDF, kích thước tối đa 10MB</p>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Ghi chú: </label>
                      <textarea class="form-control" rows="5" name="ghiChu"><?php echo isset($_POST['ghiChu']) ? $_POST['ghiChu'] : ''; ?></textarea>
                    </div>
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
                <button type="submit" class="btn btn-primary" name="submit">Thêm hợp đồng</button>
                <a href="hopdonglaodong.php?p=contract&a=list-contract" class="btn btn-default">Quay lại</a>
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

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
}

?>