<!-- Minh -->

<?php 

session_start();


if(isset($_SESSION['username']))
{
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');
  include('../config.php');
  include('../functions.php');

  
  $username = $_SESSION['username'];
  
  
  $maNV = '';
  $MaChucVu = '';
  $maPb = '';
  
  
  $query_user = "SELECT nv.MaNV, nv.MaChucVu, nv.MaPb, nv.Hoten 
                FROM nhanvien nv 
                INNER JOIN taikhoan tk ON nv.MaNV = tk.MaNV 
                WHERE tk.Taikhoan = ?";
                
  
  $stmt_user = mysqli_prepare($conn, $query_user);
  mysqli_stmt_bind_param($stmt_user, "s", $username);
  mysqli_stmt_execute($stmt_user);
  $result_user = mysqli_stmt_get_result($stmt_user);
  
  if(mysqli_num_rows($result_user) > 0) {
    $user_data = mysqli_fetch_assoc($result_user);
    $maNV = $user_data['MaNV'];
    $MaChucVu = $user_data['MaChucVu'];
    $maPb = $user_data['MaPb'];
    $hoTen = $user_data['Hoten'];
    
    
    $_SESSION['manv'] = $maNV;
    $_SESSION['MaChucVu'] = $MaChucVu;
    $_SESSION['mapb'] = $maPb;
    $_SESSION['hoten'] = $hoTen;
  } else {
    
    echo "<script>
      alert('Không tìm thấy thông tin người dùng! Vui lòng đăng nhập lại.');
      window.location.href='logout.php';
    </script>";
    exit();
  }
  
  
  $error = array();
  $success = array();
  $showMess = false;
  
  
  if(isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $maNP = mysqli_real_escape_string($conn, $_GET['id']);
    
    
    if($MaChucVu != 'ad' && $MaChucVu != 'TP') {
      echo "<script>
        alert('Bạn không có quyền phê duyệt đơn nghỉ phép!');
        window.location.href='xemdonnghiphep.php?p=leave&a=list-leave';
      </script>";
      exit();
    }
    
    
    if($action != 'approve' && $action != 'reject') {
      echo "<script>
        alert('Hành động không hợp lệ!');
        window.location.href='xemdonnghiphep.php?p=leave&a=list-leave';
      </script>";
      exit();
    }
    
    
    $query_leave = "SELECT np.*, nv.MaPb, nv.Hoten, lnp.TenLoai, lnp.CoLuong, lnp.TinhVaoPhepNam
              FROM NghiPhep np 
              INNER JOIN NhanVien nv ON np.MaNV = nv.MaNV 
              INNER JOIN LoaiNghiPhep lnp ON np.MaLoai = lnp.MaLoai
              WHERE np.MaNP = ?";
              
    $stmt_leave = mysqli_prepare($conn, $query_leave);
    mysqli_stmt_bind_param($stmt_leave, "s", $maNP);
    mysqli_stmt_execute($stmt_leave);
    $result_leave = mysqli_stmt_get_result($stmt_leave);
    
    if(mysqli_num_rows($result_leave) == 0) {
      echo "<script>
        alert('Không tìm thấy đơn nghỉ phép!');
        window.location.href='xemdonnghiphep.php?p=leave&a=list-leave';
      </script>";
      exit();
    }
    
    $leave = mysqli_fetch_assoc($result_leave);
    
    
    $canApprove = false;
    
    
    if($MaChucVu == 'ad') {
      $canApprove = true;
    }
    
    else if($MaChucVu == 'TP' && $leave['MaPb'] == $maPb && $leave['MaNV'] != $maNV) {
      $canApprove = true;
    }
    
    if(!$canApprove) {
      echo "<script>
        alert('Bạn không có quyền phê duyệt đơn này!');
        window.location.href='xemdonnghiphep.php?p=leave&a=list-leave';
      </script>";
      exit();
    }
    
    
    if($leave['TrangThai'] != 'Chờ duyệt') {
      echo "<script>
        alert('Đơn này đã được xử lý!');
        window.location.href='xemdonnghiphep.php?p=leave&a=list-leave';
      </script>";
      exit();
    }
    
    
    if($action == 'approve') {
      $trangThai = 'Đã duyệt';
      $nguoiPheDuyet = $hoTen . ' (' . $MaChucVu . ')';
      $ghiChu = "Đã được phê duyệt bởi $nguoiPheDuyet vào ngày " . date('d/m/Y');
      
      
      $startDate = new DateTime($leave['NgayBatDau']);
      $endDate = new DateTime($leave['NgayKetThuc']);
      $interval = new DateInterval('P1D');
      $dateRange = new DatePeriod($startDate, $interval, $endDate->modify('+1 day'));
      
      $successCount = 0;
      $failCount = 0;
      
      
      if($leave['TinhVaoPhepNam'] == 1) {
        
        $soNgayNghi = 0;
        foreach ($dateRange as $date) {
          if($date->format('N') < 7) { 
            $soNgayNghi++;
          }
        }
        
        
        $nam = date('Y', strtotime($leave['NgayBatDau']));
        $maNVNghi = $leave['MaNV'];
        
        
        $queryCheckSoDuPhep = "SELECT SoNgayConLai FROM SoDuPhep 
                              WHERE MaNV = ? AND MaLoai = 'PN' AND Nam = ?";
        $stmtCheckSoDuPhep = mysqli_prepare($conn, $queryCheckSoDuPhep);
        mysqli_stmt_bind_param($stmtCheckSoDuPhep, "si", $maNVNghi, $nam);
        mysqli_stmt_execute($stmtCheckSoDuPhep);
        $resultCheckSoDuPhep = mysqli_stmt_get_result($stmtCheckSoDuPhep);
        
        if(mysqli_num_rows($resultCheckSoDuPhep) > 0) {
          $rowSoDuPhep = mysqli_fetch_assoc($resultCheckSoDuPhep);
          $soDuPhep = $rowSoDuPhep['SoNgayConLai'];
          
          
          $soDuPhepMoi = $soDuPhep - $soNgayNghi;
          if($soDuPhepMoi < 0) $soDuPhepMoi = 0; 
          
          $queryUpdateSoDuPhep = "UPDATE SoDuPhep 
                                 SET SoNgayConLai = ? 
                                 WHERE MaNV = ? AND MaLoai = 'PN' AND Nam = ?";
          $stmtUpdateSoDuPhep = mysqli_prepare($conn, $queryUpdateSoDuPhep);
          mysqli_stmt_bind_param($stmtUpdateSoDuPhep, "isi", $soDuPhepMoi, $maNVNghi, $nam);
          
          if(mysqli_stmt_execute($stmtUpdateSoDuPhep)) {
            $ghiChu .= " | Đã trừ $soNgayNghi ngày phép năm.";
          } else {
            $ghiChu .= " | Không thể trừ ngày phép (lỗi DB).";
          }
        } else {
          
          $soDuPhepMoi = 12 - $soNgayNghi;
          if($soDuPhepMoi < 0) $soDuPhepMoi = 0; 
          
          $queryInsertSoDuPhep = "INSERT INTO SoDuPhep (MaNV, MaLoai, Nam, SoNgayConLai) 
                                 VALUES (?, 'PN', ?, ?)";
          $stmtInsertSoDuPhep = mysqli_prepare($conn, $queryInsertSoDuPhep);
          mysqli_stmt_bind_param($stmtInsertSoDuPhep, "sii", $maNVNghi, $nam, $soDuPhepMoi);
          
          if(mysqli_stmt_execute($stmtInsertSoDuPhep)) {
            $ghiChu .= " | Đã tạo mới và trừ $soNgayNghi ngày phép năm.";
          } else {
            $ghiChu .= " | Không thể tạo mới ngày phép (lỗi DB).";
          }
        }
      }
      
      
      if($leave['CoLuong'] == 1) {
        
        foreach($dateRange as $date) {
          
          if($date->format('N') == 7) {
            continue;
          }
          
          $ngay = $date->format('Y-m-d');
          $gioVao = '09:00:00';
          $gioRa = '17:00:00';
          $soGioLam = 8.00;
          $trangThaiCC = 'Nghỉ phép - Đã hoàn thành';
          $ghiChuCC = 'Tự động tạo từ đơn nghỉ phép ' . $maNP;
          
          
          $queryCheckCC = "SELECT MaCC FROM ChamCong 
                           WHERE MaNV = ? AND Ngay = ?";
          $stmtCheckCC = mysqli_prepare($conn, $queryCheckCC);
          mysqli_stmt_bind_param($stmtCheckCC, "ss", $leave['MaNV'], $ngay);
          mysqli_stmt_execute($stmtCheckCC);
          $resultCheckCC = mysqli_stmt_get_result($stmtCheckCC);
          
          
          if(mysqli_num_rows($resultCheckCC) > 0) {
            $rowCC = mysqli_fetch_assoc($resultCheckCC);
            $maCCExist = $rowCC['MaCC'];
            
            $queryUpdateCC = "UPDATE ChamCong 
                             SET GioVao = ?, GioRa = ?, SoGioLam = ?, 
                                 TrangThai = ?, GhiChu = ? 
                             WHERE MaCC = ?";
            $stmtUpdateCC = mysqli_prepare($conn, $queryUpdateCC);
            mysqli_stmt_bind_param($stmtUpdateCC, "ssdsss", $gioVao, $gioRa, $soGioLam, $trangThaiCC, $ghiChuCC, $maCCExist);
            
            if(mysqli_stmt_execute($stmtUpdateCC)) {
              $successCount++;
            } else {
              $failCount++;
            }
          }
          
          else {
            
            $baseTime = time();
            $uniqueStr = $leave['MaNV'] . $ngay . $baseTime . rand(10000, 99999);
            $maCC = 'CC' . substr(md5($uniqueStr), 0, 8); 
            
            
            $duplicate = true;
            $maxAttempts = 10; 
            $attempts = 0;
            
            while($duplicate && $attempts < $maxAttempts) {
              $attempts++;
              
              
              $queryCheckDupCC = "SELECT COUNT(*) as count FROM ChamCong WHERE MaCC = ?";
              $stmtCheckDupCC = mysqli_prepare($conn, $queryCheckDupCC);
              mysqli_stmt_bind_param($stmtCheckDupCC, "s", $maCC);
              mysqli_stmt_execute($stmtCheckDupCC);
              $resultCheckDupCC = mysqli_stmt_get_result($stmtCheckDupCC);
              $rowCheckDupCC = mysqli_fetch_assoc($resultCheckDupCC);
              
              if($rowCheckDupCC['count'] == 0) {
                $duplicate = false; 
              } else {
                
                $uniqueStr = $leave['MaNV'] . $ngay . $baseTime . rand(10000, 99999) . $attempts;
                $maCC = 'CC' . substr(md5($uniqueStr), 0, 8);
              }
            }
            
            
            if($duplicate) {
              $failCount++;
              continue;
            }
            
            
            $queryInsertCC = "INSERT INTO ChamCong 
                             (MaCC, MaNV, Ngay, GioVao, GioRa, SoGioLam, TrangThai, GhiChu) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtInsertCC = mysqli_prepare($conn, $queryInsertCC);
            mysqli_stmt_bind_param($stmtInsertCC, "sssssdss", $maCC, $leave['MaNV'], $ngay, $gioVao, $gioRa, $soGioLam, $trangThaiCC, $ghiChuCC);
            
            if(mysqli_stmt_execute($stmtInsertCC)) {
              $successCount++;
            } else {
              $failCount++;
            }
          }
        }
        
        if($successCount > 0) {
          $ghiChu .= " | Đã tạo $successCount bản ghi chấm công tự động.";
        }
        
        if($failCount > 0) {
          $ghiChu .= " | Không thể tạo $failCount bản ghi chấm công.";
        }
      }
    } else {
      $trangThai = 'Từ chối';
      $nguoiPheDuyet = $hoTen . ' (' . $MaChucVu . ')';
      $ghiChu = "Đã bị từ chối bởi $nguoiPheDuyet vào ngày " . date('d/m/Y');
    }
    
    
    $query_update = "UPDATE NghiPhep 
                    SET TrangThai = ?, GhiChu = ? 
                    WHERE MaNP = ?";
    
    $stmt_update = mysqli_prepare($conn, $query_update);
    mysqli_stmt_bind_param($stmt_update, "sss", $trangThai, $ghiChu, $maNP);
    $result_update = mysqli_stmt_execute($stmt_update);
    
    if($result_update) {
      $showMess = true;
      $success['success'] = 'Đã ' . ($action == 'approve' ? 'phê duyệt' : 'từ chối') . ' đơn nghỉ phép thành công!';
      
      
      echo "<script>
        setTimeout(function() {
          window.location.href='xemdonnghiphep.php?p=leave&a=list-leave';
        }, 2000);
      </script>";
    } else {
      $error['db'] = 'Có lỗi xảy ra: ' . mysqli_error($conn);
    }
  }

  
  $query_leaves = "SELECT np.*, nv.Hoten, nv.MaPb, lnp.TenLoai, lnp.CoLuong, lnp.TinhVaoPhepNam 
                  FROM NghiPhep np
                  INNER JOIN NhanVien nv ON np.MaNV = nv.MaNV
                  INNER JOIN LoaiNghiPhep lnp ON np.MaLoai = lnp.MaLoai
                  WHERE 1=1";

  
  $params = array();
  $types = "";
  
  
  if($MaChucVu != 'ad') {
    if($MaChucVu == 'Trưởng phòng') {
      
      $query_leaves .= " AND (np.MaNV = ? OR nv.MaPb = ?)";
      $params[] = $maNV;
      $params[] = $maPb;
      $types .= "ss";
    } else {
      
      $query_leaves .= " AND np.MaNV = ?";
      $params[] = $maNV;
      $types .= "s";
    }
  }

  
  $query_leaves .= " ORDER BY np.TrangThai = 'Chờ duyệt' DESC, np.NgayBatDau DESC";

  
  $stmt_leaves = mysqli_prepare($conn, $query_leaves);
  
  if(!empty($params)) {
    mysqli_stmt_bind_param($stmt_leaves, $types, ...$params);
  }
  
  mysqli_stmt_execute($stmt_leaves);
  $result_leaves = mysqli_stmt_get_result($stmt_leaves);
  
  $leaves = [];
  if($result_leaves) {
    while($row = mysqli_fetch_assoc($result_leaves)) {
      $leaves[] = $row;
    }
  } else {
    $error['db'] = 'Có lỗi xảy ra khi lấy danh sách đơn nghỉ phép: ' . mysqli_error($conn);
  }
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Quản lý đơn nghỉ phép
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
        <li class="active">Quản lý đơn nghỉ phép</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <?php 
        
        if(isset($error) && !empty($error))
        {
          if(isset($error['db'])) 
          {
            echo "<div class='alert alert-danger alert-dismissible'>";
            echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
            echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
            echo $error['db'];
            echo "</div>";
          }
        }
      ?>

      <?php 
        
        if(isset($success) && !empty($success)) 
        {
          if($showMess == true)
          {
            echo "<div class='alert alert-success alert-dismissible'>";
            echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
            echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
            foreach ($success as $suc) 
            {
              echo $suc . "<br/>";
            }
            echo "</div>";
          }
        }
      ?>
      
      <div class="row">
        <div class="col-xs-12">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Danh sách đơn nghỉ phép</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-12">
                  <a href="xinnghiphep.php?p=leave&a=add-leave" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Tạo đơn mới
                  </a>
                </div>
              </div>
              
              <?php if (empty($leaves)): ?>
                <div class="alert alert-info alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h4><i class="icon fa fa-info"></i> Thông báo!</h4>
                  Chưa có đơn nghỉ phép nào.
                </div>
              <?php else: ?>
                <div class="table-responsive">
                  <table class="table table-bordered table-hover" style="width: 100%;">
                    <thead>
                      <tr>
                        <th>Mã NP</th>
                        <th>Nhân viên</th>
                        <th>Loại nghỉ phép</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Lý do</th>
                        <th>Trạng thái</th>
                        <th>Ghi chú</th>
                        <?php if ($MaChucVu == 'ad' || $MaChucVu == 'Trưởng phòng'): ?>
                          <th>Thao tác</th>
                        <?php endif; ?>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($leaves as $leave): ?>
                        <tr>
                          <td><?php echo htmlspecialchars($leave['MaNP']); ?></td>
                          <td><?php echo htmlspecialchars($leave['Hoten']); ?></td>
                          <td>
                            <?php echo htmlspecialchars($leave['TenLoai']); ?>
                            <?php if ($leave['CoLuong'] == 1): ?>
                              <span class="label label-success">Có lương</span>
                            <?php else: ?>
                              <span class="label label-default">Không lương</span>
                            <?php endif; ?>
                          </td>
                          <td><?php echo date('d/m/Y', strtotime($leave['NgayBatDau'])); ?></td>
                          <td><?php echo date('d/m/Y', strtotime($leave['NgayKetThuc'])); ?></td>
                          <td><?php echo htmlspecialchars($leave['LyDoChiTiet']); ?></td>
                          <td>
                            <?php if ($leave['TrangThai'] == 'Chờ duyệt'): ?>
                              <span class="label label-warning"><?php echo $leave['TrangThai']; ?></span>
                            <?php elseif ($leave['TrangThai'] == 'Đã duyệt'): ?>
                              <span class="label label-success"><?php echo $leave['TrangThai']; ?></span>
                            <?php elseif ($leave['TrangThai'] == 'Từ chối'): ?>
                              <span class="label label-danger"><?php echo $leave['TrangThai']; ?></span>
                            <?php else: ?>
                              <span class="label label-default"><?php echo $leave['TrangThai']; ?></span>
                            <?php endif; ?>
                          </td>
                          <td><?php echo htmlspecialchars($leave['GhiChu'] ?? ''); ?></td>
                          
                          <?php if ($MaChucVu == 'ad' || $MaChucVu == 'Trưởng phòng'): ?>
                            <td>
                              <?php
                              
                              if ($leave['TrangThai'] == 'Chờ duyệt'):
                                
                                $canApprove = ($MaChucVu == 'ad');
                                
                                
                                if ($MaChucVu == 'TP' && $leave['MaPb'] == $maPb && $leave['MaNV'] != $maNV) {
                                  $canApprove = true;
                                }
                                
                                if ($canApprove):
                              ?>
                                <div class="btn-group">
                                  <a href="xemdonnghiphep.php?id=<?php echo $leave['MaNP']; ?>&action=approve&p=leave&a=approve-leave" 
                                    class="btn btn-success btn-sm" 
                                    onclick="return confirm('Bạn có chắc muốn duyệt đơn này?')">
                                    <i class="fa fa-check"></i> Duyệt
                                  </a>
                                  <a href="xemdonnghiphep.php?id=<?php echo $leave['MaNP']; ?>&action=reject&p=leave&a=reject-leave" 
                                    class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Bạn có chắc muốn từ chối đơn này?')">
                                    <i class="fa fa-times"></i> Từ chối
                                  </a>
                                </div>
                              <?php endif; ?>
                              <?php endif; ?>
                            </td>
                          <?php endif; ?>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>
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
  
  
  mysqli_close($conn);
}
else
{
  
  header('Location: login.php');
}
?>