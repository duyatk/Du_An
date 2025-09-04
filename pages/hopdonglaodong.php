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
  
  
  $isAdminOrHR = (strtolower($row_acc['MaChucVu']) == 'ad' || 
                 ($userDept && $userDept['TenPhongBan'] == 'Nhân sự'));

  
  $error = array();
  $success = array();
  $showMess = false;

  
  if (isset($_POST['view'])) {
    $filePath = $_POST['filePath'];
    echo "<script>window.open('../uploads/contracts/$filePath', '_blank');</script>";
  }

  
  if (isset($_POST['delete'])) {
    if(isset($_POST['idContract']) && !empty($_POST['idContract'])) {
      $maHD = mysqli_real_escape_string($conn, $_POST['idContract']);
      
      
      
      
      
      $getFilePath = "SELECT FilePath FROM HopDongLaoDong WHERE MaHD = '$maHD'";
      $resultFile = mysqli_query($conn, $getFilePath);
      
      if ($resultFile && mysqli_num_rows($resultFile) > 0) {
        $fileInfo = mysqli_fetch_assoc($resultFile);
        $filePath = '../uploads/contracts/' . $fileInfo['FilePath'];
        
        
        if(file_exists($filePath)) {
          unlink($filePath);
        }
        
        
        $delete = "DELETE FROM HopDongLaoDong WHERE MaHD = '$maHD'";
        $resultDel = mysqli_query($conn, $delete);

        if ($resultDel) {
          $showMess = true;
          $success['success'] = 'Xóa hợp đồng thành công.';
          echo '<script>setTimeout("window.location=\'hopdonglaodong.php?p=contract&a=list-contract\'",1000);</script>';
        } else {
          $error['delete'] = 'Xóa hợp đồng không thành công: ' . mysqli_error($conn);
        }
      } else {
        $error['notfound'] = 'Không tìm thấy thông tin hợp đồng.';
      }
    } else {
      $error['empty'] = 'Không xác định được hợp đồng cần xóa.';
    }
  }

  
  $showData = "SELECT HD.MaHD, HD.MaNV, NV.HoTen, HD.TenHopDong, HD.FilePath, 
              HD.NgayTao, HD.NgayHetHan, HD.GhiChu, PB.TenPhongBan 
              FROM HopDongLaoDong HD 
              JOIN NhanVien NV ON HD.MaNV = NV.MaNV 
              LEFT JOIN PhongBan PB ON NV.MaPb = PB.MaPb 
              ORDER BY HD.NgayTao DESC";
  $result = mysqli_query($conn, $showData);
  $arrShow = array();
  while ($row = mysqli_fetch_array($result)) {
    $arrShow[] = $row;
  }
  ?>
  <!-- Modal Xóa - Sử dụng form riêng không liên quan đến nút -->
  <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <span style="font-size: 18px;">Thông báo</span>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="alert alert-warning">
            <p>Bạn có thực sự muốn xóa hợp đồng này?</p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy bỏ</button>
          <button type="button" class="btn btn-danger" onclick="submitDeleteForm()">Xóa</button>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Form xóa ẩn - sẽ được submit bởi JavaScript -->
  <form id="deleteForm" method="POST" style="display: none;">
    <input type="hidden" id="idContract_hidden" name="idContract" value="">
    <input type="hidden" name="delete" value="1">
  </form>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Hợp đồng lao động
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
        <li><a href="hopdonglaodong.php?p=contract&a=list-contract">Hợp đồng</a></li>
        <li class="active">Danh sách hợp đồng lao động</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- row -->
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Danh sách hợp đồng lao động</h3>
            </div>

            <!-- /.box-header -->
            <div class="box-body">

              <div class="d-flex" style="margin-bottom: 15px; display: flex; justify-content: end;">
                <?php if ($isAdminOrHR): ?>
                <a href="themhopdonglaodong.php?p=contract&a=add-contract" class="btn btn-primary">
                  <i class="fa fa-plus" aria-hidden="true" style="margin-right: 5px;"></i>Thêm hợp đồng</a>
                <?php endif; ?>
              </div>

              <?php
              
              if (!$isAdminOrHR) {
                echo "<div class='alert alert-warning alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Thông báo!</h4>";
                echo "Bạn <b> chỉ có thể xem </b> danh sách này.";
                echo "</div>";
              }
              ?>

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
              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>STT</th>
                      <th>Mã nhân viên</th>
                      <th>Tên nhân viên</th>
                      <th>Phòng ban</th>
                      <th>Tên hợp đồng</th>
                      <th>Ngày tạo</th>
                      <th>Ngày hết hạn</th>
                      <th>Ghi chú</th>
                      <th>Xem</th>
                      <?php if ($isAdminOrHR): ?>
                      <th>Xóa</th>
                      <?php endif; ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $count = 1;
                    foreach ($arrShow as $arrS) {
                    ?>
                      <tr>
                        <td><?php echo $count; ?></td>
                        <td><?php echo $arrS['MaNV']; ?></td>
                        <td><?php echo $arrS['HoTen']; ?></td>
                        <td><?php echo $arrS['TenPhongBan']; ?></td>
                        <td><?php echo $arrS['TenHopDong']; ?></td>
                        <td><?php echo date("d/m/Y", strtotime($arrS['NgayTao'])); ?></td>
                        <td><?php echo $arrS['NgayHetHan'] ? date("d/m/Y", strtotime($arrS['NgayHetHan'])) : 'Không có'; ?></td>
                        <td><?php echo $arrS['GhiChu'] ? $arrS['GhiChu'] : 'Không có'; ?></td>
                        <td>
                          <form method="POST">
                            <input type="hidden" value="<?php echo $arrS['FilePath']; ?>" name="filePath"/>
                            <button type="submit" class="btn btn-primary btn-flat" name="view"><i class="fa fa-eye"></i></button>
                          </form>
                        </td>
                        <?php if ($isAdminOrHR): ?>
                        <td>
                          <form method="POST" style="display: inline;">
                            <input type="hidden" name="idContract" value="<?php echo htmlspecialchars($arrS['MaHD']); ?>">
                            <button type="button" class="btn bg-maroon btn-flat" onclick="confirmDelete(<?php echo htmlspecialchars($arrS['MaHD']); ?>, '<?php echo htmlspecialchars($arrS['TenHopDong']); ?>')"><i class="fa fa-trash"></i></button>
                          </form>
                        </td>
                        <?php endif; ?>
                      </tr>
                    <?php
                      $count++;
                    }
                    ?>
                  </tbody>
                </table>
              </div>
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

  <!-- script để xử lý modal và form delete -->
  <script>
    
    var currentContractId = null;
    
    
    function confirmDelete(id, tenHopDong) {
      currentContractId = id;
      $('#maHD_display').text(id);
      $('#tenHD_display').text(tenHopDong);
      $('#deleteModal').modal('show');
      console.log("Đang xác nhận xóa hợp đồng ID: " + id);
    }
    
    
    function submitDeleteForm() {
      
      $('#idContract_hidden').val(currentContractId);
      console.log("Đang gửi form xóa với ID: " + currentContractId);
      
      $('#deleteForm').submit();
    }
    
    $(document).ready(function() {
      
      <?php if(isset($error) && !empty($error)): ?>
      console.log("Lỗi từ server: ", <?php echo json_encode($error); ?>);
      <?php endif; ?>
      
      <?php if(isset($success) && !empty($success)): ?>
      console.log("Thành công: ", <?php echo json_encode($success); ?>);
      <?php endif; ?>
    });
  </script>

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
}

?>