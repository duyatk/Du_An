<!-- Đạt -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  if(isset($row_acc) && $row_acc['MaChucVu'] == 'ad') {
    $isAdmin = true;
  } else {
    $isAdmin = false;
  }
  
  $isHRStaff = false;
  if(isset($row_acc) && $row_acc['MaNV']) {
    // SỬA: Sử dụng tên bảng đúng
    $maNV = $row_acc['MaNV'];
    $queryPhongBan = "SELECT nv.MaPb, pb.TenPhongBan 
                      FROM nhanvien nv 
                      JOIN phongban pb ON nv.MaPb = pb.MaPb 
                      WHERE nv.MaNV = '$maNV'";
    $resultPhongBan = mysqli_query($conn, $queryPhongBan);
    
    if($resultPhongBan && mysqli_num_rows($resultPhongBan) > 0) {
      $rowPhongBan = mysqli_fetch_assoc($resultPhongBan);
      
      if($rowPhongBan['TenPhongBan'] == 'Nhân sự' || $rowPhongBan['TenPhongBan'] == 'Phòng Nhân sự') {
        $isHRStaff = true;
      }
    }
  }
  
  
  $canDelete = ($isAdmin || $isHRStaff);

  
  if(isset($_GET['del']) && $canDelete) {
    $maKTKL = $_GET['del'];
    
    // SỬA: Sử dụng tên bảng đúng
    $queryKT = "SELECT * FROM ktkl WHERE MaKTKL = '$maKTKL' AND LoaiSuKien = 'Khen thưởng'";
    $resultKT = mysqli_query($conn, $queryKT);
    if(mysqli_num_rows($resultKT) > 0) {
      $khenThuong = mysqli_fetch_assoc($resultKT);
      
      
      if(!empty($khenThuong['HinhAnh'])) {
        $filePath = '../uploads/khenthuong/' . $khenThuong['HinhAnh'];
        if(file_exists($filePath)) {
          unlink($filePath);
        }
      }
      
      
      $query = "DELETE FROM ktkl WHERE MaKTKL = '$maKTKL'";
      $result = mysqli_query($conn, $query);
      
      if($result) {
        echo "<script>
          alert('Xóa khen thưởng thành công!');
          window.location.href='danhsachkhenthuong.php?p=bonus-discipline&a=bonus';
        </script>";
        exit;
      } else {
        echo "<script>
          alert('Xóa khen thưởng thất bại! Lỗi: " . mysqli_error($conn) . "');
          window.location.href='danhsachkhenthuong.php?p=bonus-discipline&a=bonus';
        </script>";
        exit;
      }
    } else {
      echo "<script>
        alert('Không tìm thấy thông tin khen thưởng!');
        window.location.href='danhsachkhenthuong.php?p=bonus-discipline&a=bonus';
      </script>";
      exit;
    }
  }

  // SỬA: Thêm JOIN với bảng ChucVu và sử dụng tên bảng đúng
  $queryKhenThuong = "SELECT kt.*, nv.Hoten, cv.TenChucVu, pb.TenPhongBan 
                      FROM ktkl kt 
                      JOIN nhanvien nv ON kt.MaNV = nv.MaNV
                      JOIN phongban pb ON nv.MaPb = pb.MaPb
                      LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
                      WHERE kt.LoaiSuKien = 'Khen thưởng'
                      ORDER BY kt.NgayApDung DESC";
  $resultKhenThuong = mysqli_query($conn, $queryKhenThuong);
  $arrKhenThuong = array();
  while ($row = mysqli_fetch_array($resultKhenThuong)) {
    $arrKhenThuong[] = $row;
  }
  
  // SỬA: Sử dụng tên bảng đúng
  $queryTongTien = "SELECT SUM(SoTien) as TongTien FROM ktkl WHERE LoaiSuKien = 'Khen thưởng'";
  $resultTongTien = mysqli_query($conn, $queryTongTien);
  $rowTongTien = mysqli_fetch_assoc($resultTongTien);
  $tongTien = $rowTongTien['TongTien'] ?: 0;
  
  $queryTongNhanVien = "SELECT COUNT(DISTINCT MaNV) as TongNhanVien FROM ktkl WHERE LoaiSuKien = 'Khen thưởng'";
  $resultTongNhanVien = mysqli_query($conn, $queryTongNhanVien);
  $rowTongNhanVien = mysqli_fetch_assoc($resultTongNhanVien);
  $tongNhanVien = $rowTongNhanVien['TongNhanVien'];
  
  $queryThangNay = "SELECT SUM(SoTien) as TongTienThangNay FROM ktkl 
                    WHERE LoaiSuKien = 'Khen thưởng' 
                    AND MONTH(NgayApDung) = MONTH(CURRENT_DATE()) 
                    AND YEAR(NgayApDung) = YEAR(CURRENT_DATE())";
  $resultThangNay = mysqli_query($conn, $queryThangNay);
  $rowThangNay = mysqli_fetch_assoc($resultThangNay);
  $tongTienThangNay = $rowThangNay['TongTienThangNay'] ?: 0;
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Danh sách khen thưởng
      <small>Quản lý thông tin khen thưởng nhân viên</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li class="active">Danh sách khen thưởng</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Thống kê tổng quan -->
    <div class="row">
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-aqua">
          <div class="inner">
            <h3><?php echo count($arrKhenThuong); ?></h3>
            <p>Tổng khen thưởng</p>
          </div>
          <div class="icon">
            <i class="fa fa-trophy"></i>
          </div>
          <a href="#" class="small-box-footer">
            Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-green">
          <div class="inner">
            <h3><?php echo number_format($tongTien); ?></h3>
            <p>Tổng tiền (VNĐ)</p>
          </div>
          <div class="icon">
            <i class="fa fa-money"></i>
          </div>
          <a href="#" class="small-box-footer">
            Chi tiết <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-yellow">
          <div class="inner">
            <h3><?php echo $tongNhanVien; ?></h3>
            <p>Nhân viên được khen</p>
          </div>
          <div class="icon">
            <i class="fa fa-users"></i>
          </div>
          <a href="#" class="small-box-footer">
            Xem danh sách <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-red">
          <div class="inner">
            <h3><?php echo number_format($tongTienThangNay); ?></h3>
            <p>Tiền thưởng tháng này</p>
          </div>
          <div class="icon">
            <i class="fa fa-calendar"></i>
          </div>
          <a href="#" class="small-box-footer">
            Chi tiết tháng <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
    </div>
    <!-- /.row -->

    <!-- Bảng danh sách -->
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-header">
            <h3 class="box-title">
              <i class="fa fa-trophy"></i> Danh sách khen thưởng 
              <small>(<?php echo count($arrKhenThuong); ?> bản ghi)</small>
            </h3>
            <?php if($canDelete): ?>
              <div class="box-tools pull-right">
                <a href="themkhenthuong.php?p=bonus-discipline&a=add-bonus" class="btn btn-success btn-sm">
                  <i class="fa fa-plus"></i> Thêm khen thưởng mới
                </a>
              </div>
            <?php endif; ?>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php if(!$canDelete): ?>
            <div class="alert alert-info">
              <i class="fa fa-info-circle"></i> 
              <strong>Thông báo:</strong> Bạn chỉ có quyền xem danh sách. Liên hệ admin hoặc nhân sự để thêm/xóa khen thưởng.
            </div>
            <?php endif; ?>
            
            <div class="table-responsive">
              <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                  <tr style="background-color: #f4f4f4;">
                    <th class="text-center" width="50">STT</th>
                    <th width="100">Mã KT</th>
                    <th>Họ tên nhân viên</th>
                    <th width="120">Chức vụ</th>
                    <th width="120">Phòng ban</th>
                    <th>Mô tả khen thưởng</th>
                    <th class="text-right" width="120">Số tiền</th>
                    <th class="text-center" width="100">Ngày áp dụng</th>
                    <?php if($canDelete): ?>
                    <th class="text-center" width="80">Thao tác</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(count($arrKhenThuong) > 0) {
                      $count = 1;
                      foreach ($arrKhenThuong as $kt) {
                        echo "<tr>";
                        echo "<td class='text-center'>".$count++."</td>";
                        echo "<td><span class='label label-primary'>".$kt['MaKTKL']."</span></td>";
                        echo "<td><strong>".$kt['Hoten']."</strong></td>";
                        
                        // SỬA: Hiển thị tên chức vụ thay vì mã chức vụ
                        $tenChucVu = !empty($kt['TenChucVu']) ? $kt['TenChucVu'] : 'Chưa cập nhật';
                        echo "<td><span class='label label-info'>".$tenChucVu."</span></td>";
                        
                        echo "<td>".$kt['TenPhongBan']."</td>";
                        
                        // Cải thiện hiển thị mô tả
                        $moTa = $kt['MoTa'];
                        if(strlen($moTa) > 100) {
                          $moTa = substr($moTa, 0, 100) . '...';
                        }
                        echo "<td title=\"".htmlspecialchars($kt['MoTa'])."\">".$moTa."</td>";
                        
                        // Cải thiện hiển thị số tiền
                        echo "<td class='text-right'>";
                        echo "<span class='text-success'><strong>".number_format($kt['SoTien'])."</strong></span>";
                        echo "<br><small class='text-muted'>VNĐ</small>";
                        echo "</td>";
                        
                        // Cải thiện hiển thị ngày
                        $ngayApDung = date('d/m/Y', strtotime($kt['NgayApDung']));
                        $isRecent = (strtotime($kt['NgayApDung']) > strtotime('-30 days'));
                        echo "<td class='text-center'>";
                        if($isRecent) {
                          echo "<span class='label label-success'>$ngayApDung</span>";
                        } else {
                          echo "<span class='text-muted'>$ngayApDung</span>";
                        }
                        echo "</td>";
                        
                        
                        if($canDelete) {
                          echo "<td class='text-center'>";
                          echo "<a href='danhsachkhenthuong.php?p=bonus-discipline&a=bonus&del=".$kt['MaKTKL']."' ";
                          echo "class='btn btn-danger btn-xs' title='Xóa khen thưởng' ";
                          echo "onclick='return confirm(\"Bạn có chắc chắn muốn xóa khen thưởng của ".$kt['Hoten']."?\\n\\nThao tác này không thể hoàn tác!\")'>";
                          echo "<i class='fa fa-trash'></i>";
                          echo "</a>";
                          echo "</td>";
                        }
                        
                        echo "</tr>";
                      }
                    } else {
                      $colSpan = $canDelete ? 9 : 8;
                      echo "<tr>";
                      echo "<td colspan='" . $colSpan . "' class='text-center text-muted' style='padding: 50px;'>";
                      echo "<i class='fa fa-info-circle fa-2x'></i><br><br>";
                      echo "<strong>Không có dữ liệu khen thưởng</strong><br>";
                      echo "<small>Hiện tại chưa có bản ghi khen thưởng nào trong hệ thống.</small>";
                      if($canDelete) {
                        echo "<br><br><a href='themkhenthuong.php?p=bonus-discipline&a=add-bonus' class='btn btn-success btn-sm'>";
                        echo "<i class='fa fa-plus'></i> Thêm khen thưởng đầu tiên";
                        echo "</a>";
                      }
                      echo "</td>";
                      echo "</tr>";
                    }
                  ?>
                </tbody>
                <tfoot>
                  <tr style="background-color: #f9f9f9; font-weight: bold;">
                    <th colspan="<?php echo $canDelete ? '6' : '5'; ?>" class="text-right">Tổng cộng:</th>
                    <th class="text-right text-success"><?php echo number_format($tongTien); ?> VNĐ</th>
                    <th class="text-center"><?php echo count($arrKhenThuong); ?> lượt</th>
                    <?php if($canDelete): ?>
                    <th></th>
                    <?php endif; ?>
                  </tr>
                </tfoot>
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
    
    <?php if(count($arrKhenThuong) > 0): ?>
    <!-- Thống kê bổ sung -->
    <div class="row">
      <div class="col-md-12">
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-bar-chart"></i> Thống kê khen thưởng</h3>
          </div>
          <div class="box-body">
            <div class="row">
              <div class="col-md-3">
                <div class="description-block border-right">
                  <span class="description-percentage text-yellow">
                    <i class="fa fa-caret-up"></i> <?php echo $tongNhanVien; ?>
                  </span>
                  <h5 class="description-header"><?php echo number_format($tongTien / $tongNhanVien); ?></h5>
                  <span class="description-text">Trung bình/người (VNĐ)</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="description-block border-right">
                  <span class="description-percentage text-green">
                    <i class="fa fa-caret-up"></i> <?php echo date('m/Y'); ?>
                  </span>
                  <h5 class="description-header"><?php echo number_format($tongTienThangNay); ?></h5>
                  <span class="description-text">Tháng này (VNĐ)</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="description-block border-right">
                  <span class="description-percentage text-red">
                    <i class="fa fa-calendar"></i> <?php echo date('Y'); ?>
                  </span>
                  <h5 class="description-header"><?php echo count($arrKhenThuong); ?></h5>
                  <span class="description-text">Tổng lượt khen năm nay</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="description-block">
                  <span class="description-percentage text-blue">
                    <i class="fa fa-trophy"></i>
                  </span>
                  <h5 class="description-header"><?php echo number_format(count($arrKhenThuong) / 12, 1); ?></h5>
                  <span class="description-text">Trung bình/tháng</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
  $(function () {
    $('#example1').DataTable({
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
      'pageLength'  : 25,
      'language': {
        'search': 'Tìm kiếm:',
        'lengthMenu': 'Hiển thị _MENU_ bản ghi',
        'info': 'Hiển thị _START_ đến _END_ trong _TOTAL_ bản ghi',
        'infoEmpty': 'Hiển thị 0 đến 0 trong 0 bản ghi',
        'infoFiltered': '(lọc từ _MAX_ tổng số bản ghi)',
        'paginate': {
          'first': 'Đầu',
          'last': 'Cuối',
          'next': 'Tiếp',
          'previous': 'Trước'
        }
      },
      'order': [[ 7, 'desc' ]], // Sắp xếp theo ngày áp dụng giảm dần
      'columnDefs': [
        { 'orderable': false, 'targets': <?php echo $canDelete ? '[8]' : '[]'; ?> } // Cột thao tác không sắp xếp được
      ]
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