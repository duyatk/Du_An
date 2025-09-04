<!-- Đạt -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $isAdmin = isset($row_acc) && $row_acc['MaChucVu'] == 'ad';
  $currentUserID = $row_acc['MaNV'];
  
  
  $isAccountant = false;
  if(!$isAdmin && isset($currentUserID)) {
    $queryCheckAccountant = "SELECT pb.TenPhongBan 
                            FROM nhanvien nv 
                            JOIN phongban pb ON nv.MaPb = pb.MaPb 
                            WHERE nv.MaNV = '$currentUserID'";
    $resultCheckAccountant = mysqli_query($conn, $queryCheckAccountant);
    
    if($resultCheckAccountant && mysqli_num_rows($resultCheckAccountant) > 0) {
      $accountantData = mysqli_fetch_assoc($resultCheckAccountant);
      if($accountantData['TenPhongBan'] == 'Kế toán') {
        $isAccountant = true;
      }
    }
  }
  
  
  $canViewAll = $isAdmin || $isAccountant;

  
  $filterPhongBan = $canViewAll && isset($_GET['phongban']) ? $_GET['phongban'] : '';
  
  
  $arrPhongBan = array();
  if($canViewAll) {
    $queryPhongBan = "SELECT * FROM phongban ORDER BY TenPhongBan ASC";
    $resultPhongBan = mysqli_query($conn, $queryPhongBan);
    while ($rowPhongBan = mysqli_fetch_array($resultPhongBan)) {
      $arrPhongBan[] = $rowPhongBan;
    }
  }
  
  // SỬA: Thêm JOIN với bảng ChucVu để lấy tên chức vụ
  $query = "SELECT l.*, nv.Hoten, cv.TenChucVu, pb.TenPhongBan 
            FROM Luong l
            JOIN nhanvien nv ON l.MaNV = nv.MaNV
            JOIN phongban pb ON nv.MaPb = pb.MaPb
            LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu";
  
  
  if(!$canViewAll) {
    $query .= " WHERE l.MaNV = '$currentUserID'";
  }
  
  elseif(!empty($filterPhongBan)) {
    $query .= " WHERE pb.MaPb = '$filterPhongBan'";
  }
  
  
  $query .= " ORDER BY nv.Hoten ASC";
  
  $result = mysqli_query($conn, $query);
  $arrLuong = array();
  while ($row = mysqli_fetch_array($result)) {
    $arrLuong[] = $row;
  }
  
  
  $countNoSalary = 0;
  if($canViewAll) {
    $queryCountNoSalary = "SELECT COUNT(*) as total 
                           FROM nhanvien nv 
                           WHERE nv.MaNV NOT IN (
                             SELECT MaNV FROM Luong
                           )";
    $resultCountNoSalary = mysqli_query($conn, $queryCountNoSalary);
    $rowCountNoSalary = mysqli_fetch_assoc($resultCountNoSalary);
    $countNoSalary = $rowCountNoSalary['total'];
  }

  
  if($isAdmin && isset($_GET['delete']) && !empty($_GET['delete'])) {
    $maLuong = $_GET['delete'];
    $queryDelete = "DELETE FROM Luong WHERE MaLuong = '$maLuong'";
    $resultDelete = mysqli_query($conn, $queryDelete);
    
    if($resultDelete) {
      echo "<script>
        alert('Xóa bảng lương thành công!');
        window.location.href='danhsachbangluong.php?p=salary&a=list";
      if(!empty($filterPhongBan)) {
        echo "&phongban=$filterPhongBan";
      }
      echo "';
      </script>";
      exit;
    } else {
      echo "<script>
        alert('Lỗi khi xóa bảng lương: " . mysqli_error($conn) . "');
      </script>";
    }
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <?php 
        if($isAdmin) {
          echo "Danh sách bảng lương";
        } elseif($isAccountant) {
          echo "Quản lý bảng lương (Kế toán)";
        } else {
          echo "Bảng lương của tôi";
        }
      ?>
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li class="active"><?php 
        if($isAdmin) {
          echo "Danh sách bảng lương";
        } elseif($isAccountant) {
          echo "Quản lý bảng lương";
        } else {
          echo "Bảng lương của tôi";
        }
      ?></li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-header">
            <h3 class="box-title"><?php 
              if($isAdmin) {
                echo "Danh sách bảng lương nhân viên";
              } elseif($isAccountant) {
                echo "Quản lý bảng lương nhân viên";
              } else {
                echo "Thông tin bảng lương của tôi";
              }
            ?></h3>
            <?php if($canViewAll): ?>
            <div class="box-tools pull-right">
              <?php if($isAdmin): ?>
              <a href="thembangluong.php?p=salary&a=add" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> Thêm bảng lương mới
              </a>
              <?php endif; ?>
              <?php if($isAdmin && $countNoSalary > 0): ?>
              <span class="badge bg-yellow"><?php echo $countNoSalary; ?> nhân viên chưa có bảng lương</span>
              <?php endif; ?>
            </div>
            <?php endif; ?>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php if($canViewAll): ?>
            <!-- Form lọc chỉ hiển thị cho admin và kế toán -->
            <div class="row">
              <div class="col-md-12">
                <form method="GET" action="" class="form-inline" style="margin-bottom: 20px;">
                  <input type="hidden" name="p" value="<?php echo isset($_GET['p']) ? $_GET['p'] : ''; ?>">
                  <input type="hidden" name="a" value="<?php echo isset($_GET['a']) ? $_GET['a'] : ''; ?>">
                  
                  <div class="form-group">
                    <label for="phongban">Phòng ban:</label>
                    <select name="phongban" id="phongban" class="form-control">
                      <option value="">-- Tất cả phòng ban --</option>
                      <?php foreach($arrPhongBan as $pb): ?>
                        <option value="<?php echo $pb['MaPb']; ?>" <?php echo ($filterPhongBan == $pb['MaPb']) ? 'selected' : ''; ?>>
                          <?php echo $pb['TenPhongBan']; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  
                  <button type="submit" class="btn btn-primary" style="margin-left: 15px;">
                    <i class="fa fa-filter"></i> Lọc
                  </button>
                  
                  <?php if(!empty($filterPhongBan)): ?>
                    <a href="?p=<?php echo isset($_GET['p']) ? $_GET['p'] : ''; ?>&a=<?php echo isset($_GET['a']) ? $_GET['a'] : ''; ?>" class="btn btn-default" style="margin-left: 10px;">
                      <i class="fa fa-refresh"></i> Đặt lại
                    </a>
                  <?php endif; ?>
                </form>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Bảng hiển thị dữ liệu -->
            <div class="table-responsive">
              <table class="table table-hover table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">STT</th>
                    <?php if($canViewAll): ?>
                    <th>Họ tên</th>
                    <th>Chức vụ</th>
                    <th>Phòng ban</th>
                    <?php endif; ?>
                    <th class="text-right">Lương cơ bản</th>
                    <th class="text-right">Phụ cấp ăn trưa</th>
                    <th class="text-right">Phụ cấp đi lại</th>
                    <th class="text-right">BHXH</th>
                    <th class="text-right">BHYT</th>
                    <th class="text-right">Thuế TNCN</th>
                    <th class="text-center">Ngày cập nhật</th>
                    <th>Ghi chú</th>
                    <?php if($canViewAll): ?>
                    <th class="text-center">Thao tác</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(count($arrLuong) > 0) {
                      $count = 1;
                      foreach ($arrLuong as $luong) {
                        echo "<tr>";
                        echo "<td class='text-center'>".$count++."</td>";
                        
                        
                        if($canViewAll) {
                          echo "<td>".$luong['Hoten']."</td>";
                          // SỬA: Hiển thị tên chức vụ thay vì mã chức vụ
                          $tenChucVu = !empty($luong['TenChucVu']) ? $luong['TenChucVu'] : 'Chưa cập nhật';
                          echo "<td>".$tenChucVu."</td>";
                          echo "<td>".$luong['TenPhongBan']."</td>";
                        }
                        
                        
                        echo "<td class='text-right'>".number_format($luong['LuongCoBan'])." VND</td>";
                        echo "<td class='text-right'>".number_format($luong['PhuCapAnTrua'])." VND</td>";
                        echo "<td class='text-right'>".number_format($luong['PhuCapDiLai'])." VND</td>";
                        echo "<td class='text-right'>".number_format($luong['BHXH'], 1)."%</td>";
                        echo "<td class='text-right'>".number_format($luong['BHYT'], 1)."%</td>";
                        echo "<td class='text-right'>".number_format($luong['ThueTNCN'], 1)."%</td>";
                        echo "<td class='text-center'>".date('d/m/Y', strtotime($luong['NgayCapNhat']))."</td>";
                        
                        // Cải thiện hiển thị ghi chú
                        $ghiChu = $luong['GhiChu'];
                        if(!empty($ghiChu)) {
                          // Rút gọn ghi chú nếu quá dài
                          if(strlen($ghiChu) > 50) {
                            $ghiChu = substr($ghiChu, 0, 50) . '...';
                          }
                          echo "<td title=\"".htmlspecialchars($luong['GhiChu'])."\">".$ghiChu."</td>";
                        } else {
                          echo "<td class='text-center text-muted'>-</td>";
                        }
                        
                        
                        if($canViewAll) {
                          echo "<td class='text-center'>";
                          echo "<a href='suabangluong.php?p=salary&a=edit&id=".$luong['MaLuong']."' class='btn btn-warning btn-sm' title='Sửa bảng lương'>";
                          echo "<i class='fa fa-edit'></i>";
                          echo "</a> ";
                          
                          
                          if($isAdmin) {
                            echo "<a href='?p=salary&a=list&delete=".$luong['MaLuong'].($filterPhongBan ? "&phongban=".$filterPhongBan : "")."' class='btn btn-danger btn-sm' title='Xóa bảng lương' onclick=\"return confirm('Bạn có chắc chắn muốn xóa bảng lương của ".$luong['Hoten']."?');\">";
                            echo "<i class='fa fa-trash'></i>";
                            echo "</a>";
                          }
                          echo "</td>";
                        }
                        
                        echo "</tr>";
                      }
                    } else {
                      $colspan = $canViewAll ? 13 : 9; // Điều chỉnh số cột
                      echo "<tr><td colspan='$colspan' class='text-center text-muted'>Không có dữ liệu bảng lương</td></tr>";
                    }
                  ?>
                </tbody>
              </table>
            </div>
            
            <?php if($isAccountant): ?>
            <!-- Thông báo cho nhân viên kế toán -->
            <div class="alert alert-info" style="margin-top: 20px;">
              <strong>Lưu ý:</strong> Bạn có quyền xem và sửa thông tin bảng lương của tất cả nhân viên, nhưng chỉ admin mới có quyền xóa.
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