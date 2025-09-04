<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  
  $hasFullPermission = false;
  $canViewDetail = false;
  
  if(isset($row_acc)) {
    
    if($row_acc['MaChucVu'] == 'ad') {
      $hasFullPermission = true;
      $canViewDetail = true;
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
            
            $canViewDetail = true;
          }
        }
      }
    }
  }

  
  $leaderPositions = array('Giám đốc', 'Trưởng phòng');
  $deputyPositions = array('Phó giám đốc', 'Phó phòng');
  $otherSpecialPositions = array('Thực tập sinh', 'Trợ lý');

  
  $queryChucVu = "SELECT MaChucVu, TenChucVu FROM chucvu ORDER BY TenChucVu ASC";
  $resultChucVu = mysqli_query($conn, $queryChucVu);
  $arrChucVu = array();
  while ($rowChucVu = mysqli_fetch_array($resultChucVu)) {
    $arrChucVu[$rowChucVu['MaChucVu']] = $rowChucVu['TenChucVu'];
  }

  
  $filterChucVu = isset($_GET['chucvu']) ? $_GET['chucvu'] : '';
  
  
  $query = "SELECT nv.MaNV, nv.Hoten, cv.TenChucVu, nv.MaChucVu 
            FROM nhanvien nv 
            JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu";
  
  
  if(!empty($filterChucVu)) {
    $query .= " WHERE nv.MaChucVu = '$filterChucVu'";
  }
  
  
  $query .= " ORDER BY cv.TenChucVu ASC, nv.Hoten ASC";
  
  $result = mysqli_query($conn, $query);
  $arrNhanVien = array();
  while ($row = mysqli_fetch_array($result)) {
    $arrNhanVien[] = $row;
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Danh sách nhân viên theo chức vụ</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li class="active">Danh sách chức vụ</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Danh sách nhân viên và chức vụ</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php 
              
              if(!$canViewDetail) {
                echo "<div class='alert alert-info alert-dismissible'>";
                echo "<h4><i class='icon fa fa-info'></i> Thông báo!</h4>";
                echo "Bạn chỉ có quyền xem danh sách nhân viên theo chức vụ.";
                echo "</div>";
              } elseif($canViewDetail && !$hasFullPermission) {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<h4><i class='icon fa fa-info'></i> Thông báo!</h4>";
                echo "Bạn là nhân viên phòng nhân sự và có quyền xem chi tiết nhân viên.";
                echo "</div>";
              }
            ?>

            <!-- Form lọc -->
            <div class="row">
              <div class="col-md-12">
                <form method="GET" action="" class="form-inline" style="margin-bottom: 20px;">
                  <input type="hidden" name="p" value="<?php echo isset($_GET['p']) ? $_GET['p'] : ''; ?>">
                  <input type="hidden" name="a" value="<?php echo isset($_GET['a']) ? $_GET['a'] : ''; ?>">
                  
                  <div class="form-group">
                    <label for="chucvu">Lọc theo chức vụ:</label>
                    <select name="chucvu" id="chucvu" class="form-control">
                      <option value="">-- Tất cả chức vụ --</option>
                      <?php foreach($arrChucVu as $maChucVu => $tenChucVu): ?>
                        <option value="<?php echo $maChucVu; ?>" <?php echo ($filterChucVu == $maChucVu) ? 'selected' : ''; ?>>
                          <?php echo $tenChucVu; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  
                  <button type="submit" class="btn btn-primary" style="margin-left: 15px;">
                    <i class="fa fa-filter"></i> Lọc
                  </button>
                  
                  <?php if(!empty($filterChucVu)): ?>
                    <a href="?p=<?php echo isset($_GET['p']) ? $_GET['p'] : ''; ?>&a=<?php echo isset($_GET['a']) ? $_GET['a'] : ''; ?>" class="btn btn-default" style="margin-left: 10px;">
                      <i class="fa fa-refresh"></i> Đặt lại
                    </a>
                  <?php endif; ?>
                </form>
              </div>
            </div>
            
            <!-- Bảng hiển thị dữ liệu -->
            <div class="table-responsive">
              <table class="table table-hover table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">STT</th>
                    <th class="text-center">Mã NV</th>
                    <th>Họ tên</th>
                    <th>Chức vụ</th>
                    <th class="text-center">Chi tiết</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $count = 1;
                    foreach ($arrNhanVien as $nhanVien) {
                      
                      $positionType = '';
                      $rowStyle = '';
                      
                      
                      foreach ($leaderPositions as $position) {
                        if (strpos($nhanVien['TenChucVu'], $position) !== false) {
                          $positionType = 'leader';
                          break;
                        }
                      }
                      
                      
                      if (empty($positionType)) {
                        foreach ($deputyPositions as $position) {
                          if (strpos($nhanVien['TenChucVu'], $position) !== false || $nhanVien['TenChucVu'] == 'Phó phòng') {
                            $positionType = 'deputy';
                            break;
                          }
                        }
                      }
                      
                      
                      if (empty($positionType)) {
                        foreach ($otherSpecialPositions as $position) {
                          if (strpos($nhanVien['TenChucVu'], $position) !== false) {
                            $positionType = 'special';
                            break;
                          }
                        }
                      }
                      
                      
                      switch ($positionType) {
                        case 'leader':
                          $rowStyle = 'background-color: #d9edf7; font-weight: bold;'; 
                          break;
                        case 'deputy':
                          $rowStyle = 'background-color: #fcf8e3; font-style: italic;'; 
                          break;
                        case 'special':
                          $rowStyle = 'background-color: #f2dede;'; 
                          break;
                        default:
                          $rowStyle = '';
                      }
                      
                      echo "<tr style='".$rowStyle."'>";
                      echo "<td class='text-center'>".$count++."</td>";
                      echo "<td class='text-center'>".$nhanVien['MaNV']."</td>";
                      echo "<td>".$nhanVien['Hoten']."</td>";
                      
                      
                      if ($positionType == 'leader') {
                        echo "<td><strong>".$nhanVien['TenChucVu']."</strong></td>";
                      } elseif ($positionType == 'deputy') {
                        echo "<td><em>".$nhanVien['TenChucVu']."</em></td>";
                      } else {
                        echo "<td>".$nhanVien['TenChucVu']."</td>";
                      }
                      
                      echo "<td class='text-center'>";
                      
                      if($canViewDetail) {
                        
                        echo "<a href='chitietnhanvien.php?p=staff&a=detail-staff&id=".$nhanVien['MaNV']."' class='btn btn-info btn-sm'>";
                        echo "<i class='fa fa-info-circle'></i> Chi tiết";
                        echo "</a>";
                      } else {
                        
                        echo "<button class='btn btn-info btn-sm' disabled>";
                        echo "<i class='fa fa-info-circle'></i> Chi tiết";
                        echo "</button>";
                      }
                      
                      echo "</td>";
                      echo "</tr>";
                    }
                  ?>
                </tbody>
              </table>
            </div>
            
            <?php if(count($arrNhanVien) == 0): ?>
              <div class="alert alert-info alert-dismissible">
                <h4><i class="icon fa fa-info-circle"></i> Thông báo!</h4>
                <?php if(!empty($filterChucVu)): ?>
                  Không tìm thấy nhân viên nào với chức vụ "<?php echo isset($arrChucVu[$filterChucVu]) ? $arrChucVu[$filterChucVu] : $filterChucVu; ?>".
                <?php else: ?>
                  Hiện không có nhân viên nào trong hệ thống.
                <?php endif; ?>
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
<!-- /.content-wrapper -->

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
  exit;
}
?>