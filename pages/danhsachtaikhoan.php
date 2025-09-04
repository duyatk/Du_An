<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  if(isset($row_acc) && $row_acc['MaChucVu'] != 'ad') {
    echo "<script>
      alert('Bạn không có quyền truy cập trang này!');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }

  
  if(isset($_GET['del'])) {
    $taiKhoanXoa = $_GET['del'];
    
    
    if($taiKhoanXoa == $_SESSION['username']) {
      echo "<script>
        alert('Không thể xóa tài khoản đang đăng nhập!');
        window.location.href='danhsachtaikhoan.php?p=account&a=list-account';
      </script>";
      exit;
    }
    
    // SỬA: Sử dụng tên bảng đúng
    $query = "DELETE FROM taikhoan WHERE Taikhoan = '$taiKhoanXoa'";
    $result = mysqli_query($conn, $query);
    
    if($result) {
      echo "<script>
        alert('Xóa tài khoản thành công!');
        window.location.href='danhsachtaikhoan.php?p=account&a=list-account';
      </script>";
      exit;
    } else {
      echo "<script>
        alert('Xóa tài khoản thất bại! Lỗi: " . mysqli_error($conn) . "');
        window.location.href='danhsachtaikhoan.php?p=account&a=list-account';
      </script>";
      exit;
    }
  }

  // SỬA: Thêm JOIN với ChucVu để lấy tên chức vụ và sử dụng tên bảng đúng
  $query = "SELECT tk.*, nv.Hoten, cv.TenChucVu as TenChucVuNV, cv2.TenChucVu as TenQuyenTK
            FROM taikhoan tk 
            LEFT JOIN nhanvien nv ON tk.MaNV = nv.MaNV 
            LEFT JOIN chucvu cv ON nv.MaChucVu = cv.MaChucVu
            LEFT JOIN chucvu cv2 ON tk.MaChucVu = cv2.MaChucVu
            ORDER BY tk.MaChucVu DESC, nv.Hoten ASC";
  $result = mysqli_query($conn, $query);
  $danhSachTaiKhoan = array();
  while ($row = mysqli_fetch_array($result)) {
    $danhSachTaiKhoan[] = $row;
  }
  
  // SỬA: Sử dụng tên bảng đúng
  $queryCountad = "SELECT COUNT(*) as total FROM taikhoan WHERE MaChucVu = 'ad'";
  $resultCountad = mysqli_query($conn, $queryCountad);
  $rowCountad = mysqli_fetch_assoc($resultCountad);
  $tongad = $rowCountad['total'];
  
  $queryCountNV = "SELECT COUNT(*) as total FROM taikhoan WHERE MaChucVu != 'ad'";
  $resultCountNV = mysqli_query($conn, $queryCountNV);
  $rowCountNV = mysqli_fetch_assoc($resultCountNV);
  $tongNV = $rowCountNV['total'];
  
  $queryCountTotal = "SELECT COUNT(*) as total FROM taikhoan";
  $resultCountTotal = mysqli_query($conn, $queryCountTotal);
  $rowCountTotal = mysqli_fetch_assoc($resultCountTotal);
  $tongTaiKhoan = $rowCountTotal['total'];
  
  $queryNoAccount = "SELECT COUNT(*) as total FROM nhanvien nv WHERE nv.MaNV NOT IN (SELECT MaNV FROM taikhoan WHERE MaNV IS NOT NULL)";
  $resultNoAccount = mysqli_query($conn, $queryNoAccount);
  $rowNoAccount = mysqli_fetch_assoc($resultNoAccount);
  $tongNoAccount = $rowNoAccount['total'];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Danh sách tài khoản
      <small>Quản lý tài khoản hệ thống</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li class="active">Danh sách tài khoản</li>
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
            <h3><?php echo $tongTaiKhoan; ?></h3>
            <p>Tổng số tài khoản</p>
          </div>
          <div class="icon">
            <i class="fa fa-users"></i>
          </div>
          <a href="#" class="small-box-footer">
            Chi tiết <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-red">
          <div class="inner">
            <h3><?php echo $tongad; ?></h3>
            <p>Tài khoản admin</p>
          </div>
          <div class="icon">
            <i class="fa fa-user-secret"></i>
          </div>
          <a href="#" class="small-box-footer">
            Quản trị viên <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-green">
          <div class="inner">
            <h3><?php echo $tongNV; ?></h3>
            <p>Tài khoản nhân viên</p>
          </div>
          <div class="icon">
            <i class="fa fa-user"></i>
          </div>
          <a href="#" class="small-box-footer">
            Người dùng <i class="fa fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-yellow">
          <div class="inner">
            <h3><?php echo $tongNoAccount; ?></h3>
            <p>Nhân viên chưa có tài khoản</p>
          </div>
          <div class="icon">
            <i class="fa fa-user-plus"></i>
          </div>
          <a href="dangky.php?p=account&a=add-account" class="small-box-footer">
            Thêm tài khoản <i class="fa fa-arrow-circle-right"></i>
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
              <i class="fa fa-users"></i> Danh sách tài khoản người dùng 
              <small>(<?php echo count($danhSachTaiKhoan); ?> tài khoản)</small>
            </h3>
            <div class="box-tools pull-right">
              <a href="dangky.php?p=account&a=add-account" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> Thêm tài khoản mới
              </a>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <div class="table-responsive">
              <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                  <tr style="background-color: #f4f4f4;">
                    <th class="text-center" width="50">STT</th>
                    <th width="120">Tài khoản</th>
                    <th>Tên nhân viên</th>
                    <th width="100">Mã nhân viên</th>
                    <th width="120">Chức vụ nhân viên</th>
                    <th class="text-center" width="120">Quyền tài khoản</th>
                    <th class="text-center" width="100">Trạng thái</th>
                    <th class="text-center" width="120">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(count($danhSachTaiKhoan) > 0) {
                      $count = 1;
                      foreach ($danhSachTaiKhoan as $tk) {
                        echo "<tr>";
                        echo "<td class='text-center'>".$count++."</td>";
                        
                        // Tài khoản
                        $isCurrentUser = ($tk['Taikhoan'] == $_SESSION['username']);
                        if($isCurrentUser) {
                          echo "<td><strong>".$tk['Taikhoan']."</strong> <span class='label label-success label-xs'>Bạn</span></td>";
                        } else {
                          echo "<td>".$tk['Taikhoan']."</td>";
                        }
                        
                        // Tên nhân viên
                        echo "<td>".($tk['Hoten'] ?? '<span class="text-muted">Không có</span>')."</td>";
                        
                        // Mã nhân viên
                        if($tk['MaNV']) {
                          echo "<td><span class='label label-info'>".$tk['MaNV']."</span></td>";
                        } else {
                          echo "<td><span class='text-muted'>Không có</span></td>";
                        }
                        
                        // SỬA: Hiển thị tên chức vụ thay vì mã chức vụ
                        $tenChucVu = !empty($tk['TenChucVuNV']) ? $tk['TenChucVuNV'] : 'Không có';
                        echo "<td>".$tenChucVu."</td>";
                        
                        // SỬA: Cải thiện hiển thị quyền tài khoản
                        $quyenClass = '';
                        $quyenText = '';
                        switch($tk['MaChucVu']) {
                          case 'ad':
                            $quyenClass = 'label-danger';
                            $quyenText = !empty($tk['TenQuyenTK']) ? $tk['TenQuyenTK'] : 'Administrator';
                            break;
                          case 'manager':
                            $quyenClass = 'label-warning';
                            $quyenText = 'Quản lý';
                            break;
                          default:
                            $quyenClass = 'label-primary';
                            $quyenText = !empty($tk['TenQuyenTK']) ? $tk['TenQuyenTK'] : 'Nhân viên';
                        }
                        echo "<td class='text-center'><span class='label ".$quyenClass."'>".$quyenText."</span></td>";
                        
                        // Trạng thái
                        echo "<td class='text-center'>";
                        if($isCurrentUser) {
                          echo "<span class='label label-success'>Đang hoạt động</span>";
                        } else {
                          echo "<span class='label label-default'>Bình thường</span>";
                        }
                        echo "</td>";
                        
                        // Thao tác
                        echo "<td class='text-center'>";
                        
                        // Nút đổi mật khẩu
                        if($isCurrentUser) {
                          echo "<a href='doimatkhau.php?p=account&a=change-password' class='btn btn-primary btn-xs' title='Đổi mật khẩu của bạn'>";
                          echo "<i class='fa fa-key'></i>";
                          echo "</a> ";
                        } else {
                          echo "<a href='doimatkhau.php?p=account&a=change-password&id=".$tk['Taikhoan']."' class='btn btn-primary btn-xs' title='Đổi mật khẩu cho ".$tk['Taikhoan']."'>";
                          echo "<i class='fa fa-key'></i>";
                          echo "</a> ";
                        }
                        
                        // Nút xóa (chỉ hiển thị nếu không phải tài khoản hiện tại)
                        if(!$isCurrentUser) {
                          // Kiểm tra nếu là admin cuối cùng
                          if($tk['MaChucVu'] == 'ad' && $tongad <= 1) {
                            echo "<button class='btn btn-danger btn-xs' disabled title='Không thể xóa admin cuối cùng'>";
                            echo "<i class='fa fa-ban'></i>";
                            echo "</button>";
                          } else {
                            echo "<a href='danhsachtaikhoan.php?p=account&a=list-account&del=".$tk['Taikhoan']."' ";
                            echo "class='btn btn-danger btn-xs' title='Xóa tài khoản ".$tk['Taikhoan']."' ";
                            echo "onclick='return confirm(\"Bạn có chắc chắn muốn xóa tài khoản \\\"". $tk['Taikhoan'] ."\\\"?\\n\\nThao tác này không thể hoàn tác!\")'>";
                            echo "<i class='fa fa-trash'></i>";
                            echo "</a>";
                          }
                        } else {
                          echo "<button class='btn btn-default btn-xs' disabled title='Không thể xóa tài khoản đang đăng nhập'>";
                          echo "<i class='fa fa-shield'></i>";
                          echo "</button>";
                        }
                        
                        echo "</td>";
                        echo "</tr>";
                      }
                    } else {
                      echo "<tr>";
                      echo "<td colspan='8' class='text-center text-muted' style='padding: 50px;'>";
                      echo "<i class='fa fa-users fa-2x'></i><br><br>";
                      echo "<strong>Không có dữ liệu tài khoản</strong><br>";
                      echo "<small>Hiện tại chưa có tài khoản nào trong hệ thống.</small>";
                      echo "<br><br><a href='dangky.php?p=account&a=add-account' class='btn btn-primary btn-sm'>";
                      echo "<i class='fa fa-plus'></i> Tạo tài khoản đầu tiên";
                      echo "</a>";
                      echo "</td>";
                      echo "</tr>";
                    }
                  ?>
                </tbody>
                <tfoot>
                  <tr style="background-color: #f9f9f9;">
                    <th colspan="8" class="text-center">
                      <small class="text-muted">
                        Tổng: <?php echo count($danhSachTaiKhoan); ?> tài khoản 
                        | Admin: <?php echo $tongad; ?> 
                        | Nhân viên: <?php echo $tongNV; ?> 
                        | Chưa có TK: <?php echo $tongNoAccount; ?>
                      </small>
                    </th>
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
      'order': [[ 5, 'desc' ], [ 2, 'asc' ]], // Sắp xếp theo quyền giảm dần, tên tăng dần
      'columnDefs': [
        { 'orderable': false, 'targets': [7] } // Cột thao tác không sắp xếp được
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