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
    $queryKL = "SELECT * FROM ktkl WHERE MaKTKL = '$maKTKL' AND LoaiSuKien = 'Kỷ luật'";
    $resultKL = mysqli_query($conn, $queryKL);
    if(mysqli_num_rows($resultKL) > 0) {
      $kyLuat = mysqli_fetch_assoc($resultKL);
      
      
      if(!empty($kyLuat['HinhAnh'])) {
        $filePath = '../uploads/kyluat/' . $kyLuat['HinhAnh'];
        if(file_exists($filePath)) {
          unlink($filePath);
        }
      }
      
      
      $query = "DELETE FROM ktkl WHERE MaKTKL = '$maKTKL'";
      $result = mysqli_query($conn, $query);
      
      if($result) {
        echo "<script>
          alert('Xóa kỷ luật thành công!');
          window.location.href='danhsachkyluat.php?p=bonus-discipline&a=discipline';
        </script>";
        exit;
      } else {
        echo "<script>
          alert('Xóa kỷ luật thất bại! Lỗi: " . mysqli_error($conn) . "');
          window.location.href='danhsachkyluat.php?p=bonus-discipline&a=discipline';
        </script>";
        exit;
      }
    } else {
      echo "<script>
        alert('Không tìm thấy thông tin kỷ luật!');
        window.location.href='danhsachkyluat.php?p=bonus-discipline&a=discipline';
      </script>";
      exit;
    }
  }

  // SỬA: Thêm JOIN với bảng ChucVu và sử dụng tên bảng đúng
  $queryKyluat = "SELECT kl.*, nv.Hoten, cv.TenChucVu, pb.TenPhongBan 
                  FROM ktkl kl 
                  JOIN nhanvien nv ON kl.MaNV = nv.MaNV
                  JOIN phongban pb ON nv.MaPb = pb.MaPb
                  LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
                  WHERE kl.LoaiSuKien = 'Kỷ luật'
                  ORDER BY kl.NgayApDung DESC";
  $resultKyluat = mysqli_query($conn, $queryKyluat);
  $arrKyluat = array();
  while ($row = mysqli_fetch_array($resultKyluat)) {
    $arrKyluat[] = $row;
  }
  
  // SỬA: Sử dụng tên bảng đúng
  $queryTongTien = "SELECT SUM(SoTien) as TongTien FROM ktkl WHERE LoaiSuKien = 'Kỷ luật'";
  $resultTongTien = mysqli_query($conn, $queryTongTien);
  $rowTongTien = mysqli_fetch_assoc($resultTongTien);
  $tongTien = $rowTongTien['TongTien'] ?: 0;
  
  $queryTongNhanVien = "SELECT COUNT(DISTINCT MaNV) as TongNhanVien FROM ktkl WHERE LoaiSuKien = 'Kỷ luật'";
  $resultTongNhanVien = mysqli_query($conn, $queryTongNhanVien);
  $rowTongNhanVien = mysqli_fetch_assoc($resultTongNhanVien);
  $tongNhanVien = $rowTongNhanVien['TongNhanVien'];
  
  $queryThangNay = "SELECT SUM(SoTien) as TongTienThangNay FROM ktkl 
                    WHERE LoaiSuKien = 'Kỷ luật' 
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
      Danh sách kỷ luật
      <small>Quản lý thông tin kỷ luật nhân viên</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li class="active">Danh sách kỷ luật</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Thống kê tổng quan -->
    <div class="row">
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-red">
          <div class="inner">
            <h3><?php echo count($arrKyluat); ?></h3>
            <p>Tổng kỷ luật</p>
          </div>
          <div class="icon">
            <i class="fa fa-exclamation-triangle"></i>
          </div>
          <a href="#" class="small-box-footer">
            Xem chi tiết <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-orange">
          <div class="inner">
            <h3><?php echo number_format($tongTien); ?></h3>
            <p>Tổng tiền phạt (VNĐ)</p>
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
            <p>Nhân viên bị kỷ luật</p>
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
        <div class="small-box bg-maroon">
          <div class="inner">
            <h3><?php echo number_format($tongTienThangNay); ?></h3>
            <p>Tiền phạt tháng này</p>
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
              <i class="fa fa-exclamation-triangle"></i> Danh sách kỷ luật 
              <small>(<?php echo count($arrKyluat); ?> bản ghi)</small>
            </h3>
            <?php if($canDelete): ?>
              <div class="box-tools pull-right">
                <a href="themkyluat.php?p=bonus-discipline&a=add-discipline" class="btn btn-danger btn-sm">
                  <i class="fa fa-plus"></i> Thêm kỷ luật mới
                </a>
              </div>
            <?php endif; ?>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php if(!$canDelete): ?>
            <div class="alert alert-warning">
              <i class="fa fa-warning"></i> 
              <strong>Thông báo:</strong> Bạn chỉ có quyền xem danh sách. Liên hệ admin hoặc nhân sự để thêm/xóa kỷ luật.
            </div>
            <?php endif; ?>
            
            <div class="table-responsive">
              <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                  <tr style="background-color: #f4f4f4;">
                    <th class="text-center" width="50">STT</th>
                    <th width="100">Mã KL</th>
                    <th>Họ tên nhân viên</th>
                    <th width="120">Chức vụ</th>
                    <th width="120">Phòng ban</th>
                    <th>Mô tả kỷ luật</th>
                    <th class="text-right" width="120">Số tiền phạt</th>
                    <th class="text-center" width="100">Ngày áp dụng</th>
                    <?php if($canDelete): ?>
                    <th class="text-center" width="80">Thao tác</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(count($arrKyluat) > 0) {
                      $count = 1;
                      foreach ($arrKyluat as $kl) {
                        echo "<tr>";
                        echo "<td class='text-center'>".$count++."</td>";
                        echo "<td><span class='label label-danger'>".$kl['MaKTKL']."</span></td>";
                        echo "<td><strong>".$kl['Hoten']."</strong></td>";
                        
                        // SỬA: Hiển thị tên chức vụ thay vì mã chức vụ
                        $tenChucVu = !empty($kl['TenChucVu']) ? $kl['TenChucVu'] : 'Chưa cập nhật';
                        echo "<td><span class='label label-info'>".$tenChucVu."</span></td>";
                        
                        echo "<td>".$kl['TenPhongBan']."</td>";
                        
                        // Cải thiện hiển thị mô tả
                        $moTa = $kl['MoTa'];
                        if(strlen($moTa) > 100) {
                          $moTa = substr($moTa, 0, 100) . '...';
                        }
                        echo "<td title=\"".htmlspecialchars($kl['MoTa'])."\">".$moTa."</td>";
                        
                        // Cải thiện hiển thị số tiền phạt
                        echo "<td class='text-right'>";
                        echo "<span class='text-danger'><strong>".number_format($kl['SoTien'])."</strong></span>";
                        echo "<br><small class='text-muted'>VNĐ</small>";
                        echo "</td>";
                        
                        // Cải thiện hiển thị ngày
                        $ngayApDung = date('d/m/Y', strtotime($kl['NgayApDung']));
                        $isRecent = (strtotime($kl['NgayApDung']) > strtotime('-30 days'));
                        echo "<td class='text-center'>";
                        if($isRecent) {
                          echo "<span class='label label-warning'>$ngayApDung</span>";
                          echo "<br><small class='text-danger'>Gần đây</small>";
                        } else {
                          echo "<span class='text-muted'>$ngayApDung</span>";
                        }
                        echo "</td>";
                        
                        
                        if($canDelete) {
                          echo "<td class='text-center'>";
                          echo "<a href='danhsachkyluat.php?p=bonus-discipline&a=discipline&del=".$kl['MaKTKL']."' ";
                          echo "class='btn btn-danger btn-xs' title='Xóa kỷ luật' ";
                          echo "onclick='return confirm(\"Bạn có chắc chắn muốn xóa kỷ luật của ".$kl['Hoten']."?\\n\\nLý do: ".addslashes(substr($kl['MoTa'], 0, 50))."...\\n\\nThao tác này không thể hoàn tác!\")'>";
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
                      echo "<i class='fa fa-check-circle fa-2x text-success'></i><br><br>";
                      echo "<strong>Không có dữ liệu kỷ luật</strong><br>";
                      echo "<small>Hiện tại chưa có bản ghi kỷ luật nào trong hệ thống. Điều này thật tuyệt vời!</small>";
                      if($canDelete) {
                        echo "<br><br><a href='themkyluat.php?p=bonus-discipline&a=add-discipline' class='btn btn-danger btn-sm'>";
                        echo "<i class='fa fa-plus'></i> Thêm kỷ luật (nếu cần)";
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
                    <th class="text-right text-danger"><?php echo number_format($tongTien); ?> VNĐ</th>
                    <th class="text-center"><?php echo count($arrKyluat); ?> lượt</th>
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
    
    <?php if(count($arrKyluat) > 0): ?>
    <!-- Thống kê bổ sung -->
    <div class="row">
      <div class="col-md-12">
        <div class="box box-warning">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-bar-chart"></i> Thống kê kỷ luật</h3>
          </div>
          <div class="box-body">
            <div class="row">
              <div class="col-md-3">
                <div class="description-block border-right">
                  <span class="description-percentage text-red">
                    <i class="fa fa-caret-down"></i> <?php echo $tongNhanVien; ?>
                  </span>
                  <h5 class="description-header"><?php echo number_format($tongTien / $tongNhanVien); ?></h5>
                  <span class="description-text">Trung bình/người (VNĐ)</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="description-block border-right">
                  <span class="description-percentage text-orange">
                    <i class="fa fa-calendar"></i> <?php echo date('m/Y'); ?>
                  </span>
                  <h5 class="description-header"><?php echo number_format($tongTienThangNay); ?></h5>
                  <span class="description-text">Tháng này (VNĐ)</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="description-block border-right">
                  <span class="description-percentage text-yellow">
                    <i class="fa fa-calendar"></i> <?php echo date('Y'); ?>
                  </span>
                  <h5 class="description-header"><?php echo count($arrKyluat); ?></h5>
                  <span class="description-text">Tổng lượt kỷ luật năm nay</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="description-block">
                  <span class="description-percentage text-maroon">
                    <i class="fa fa-exclamation-triangle"></i>
                  </span>
                  <h5 class="description-header"><?php echo number_format(count($arrKyluat) / 12, 1); ?></h5>
                  <span class="description-text">Trung bình/tháng</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Cảnh báo và gợi ý -->
    <div class="row">
      <div class="col-md-12">
        <div class="alert alert-info">
          <h4><i class="icon fa fa-info"></i> Lưu ý quan trọng!</h4>
          <ul style="margin-bottom: 0;">
            <li><strong>Mục đích:</strong> Kỷ luật nhằm giúp nhân viên cải thiện, không phải để trừng phạt.</li>
            <li><strong>Quy trình:</strong> Mọi kỷ luật cần có căn cứ rõ ràng và tuân thủ quy định nội bộ.</li>
            <li><strong>Theo dõi:</strong> Cần có kế hoạch hỗ trợ nhân viên cải thiện sau khi bị kỷ luật.</li>
            <li><strong>Bảo mật:</strong> Thông tin kỷ luật cần được bảo mật và chỉ chia sẻ khi cần thiết.</li>
          </ul>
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