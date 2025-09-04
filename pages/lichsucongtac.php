<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $userMaNV = $row_acc['MaNV'];
  $getUserDept = "SELECT NV.MaPb, PB.TenPhongBan FROM NhanVien NV 
                 JOIN PhongBan PB ON NV.MaPb = PB.MaPb 
                 WHERE NV.MaNV = '$userMaNV'";
  $resultUserDept = mysqli_query($conn, $getUserDept);
  $userDept = mysqli_fetch_assoc($resultUserDept);
  
  
  $isadOrHR = ($row_acc['MaChucVu'] == 'ad' || 
               ($userDept && $userDept['TenPhongBan'] == 'Nhân sự'));

  
  if(!$isadOrHR) {
    echo "<script>
      alert('Bạn không có quyền truy cập trang này!');
      window.location.href='danhsachnhanvien.php?p=staff&a=list-staff';
    </script>";
    exit;
  }

  
  if(isset($_GET['id'])) {
    $maNhanVien = $_GET['id'];
    
    
    $queryNhanVien = "SELECT NV.*, CV.TenChucVu, PB.TenPhongBan 
                     FROM NhanVien NV 
                     LEFT JOIN ChucVu CV ON NV.MaChucVu = CV.MaChucVu
                     LEFT JOIN PhongBan PB ON NV.MaPb = PB.MaPb
                     WHERE NV.MaNV = '$maNhanVien'";
    $resultNhanVien = mysqli_query($conn, $queryNhanVien);
    $nhanVien = mysqli_fetch_assoc($resultNhanVien);
    
    
    if(!$nhanVien) {
      echo "<script>
        alert('Nhân viên không tồn tại!');
        window.location.href='danhsachnhanvien.php?p=staff&a=list-staff';
      </script>";
      exit;
    }

    
    $queryLichSu = "SELECT LS.*, CV.TenChucVu, PB.TenPhongBan, NVU.Hoten as NguoiCapNhatTen
                   FROM LichSuCongTac LS
                   LEFT JOIN ChucVu CV ON LS.MaChucVu = CV.MaChucVu
                   LEFT JOIN PhongBan PB ON LS.MaPhongBan = PB.MaPb
                   LEFT JOIN NhanVien NVU ON LS.NguoiCapNhat = NVU.MaNV
                   WHERE LS.MaNV = '$maNhanVien'
                   ORDER BY LS.NgayBatDau DESC";
    $resultLichSu = mysqli_query($conn, $queryLichSu);
    $lichSuCongTac = array();
    if($resultLichSu) {
      while($row = mysqli_fetch_assoc($resultLichSu)) {
        $lichSuCongTac[] = $row;
      }
    }
    
    
    $hasCurrentPosition = false;
    foreach($lichSuCongTac as $ls) {
      if($ls['NgayKetThuc'] === NULL) {
        $hasCurrentPosition = true;
        break;
      }
    }
    
    
    if(!$hasCurrentPosition && count($lichSuCongTac) == 0) {
      
      $queryLuong = "SELECT LuongCoBan FROM Luong WHERE MaNV = '$maNhanVien' ORDER BY NgayCapNhat DESC LIMIT 1";
      $resultLuong = mysqli_query($conn, $queryLuong);
      $luongCoBan = 0;
      if($resultLuong && mysqli_num_rows($resultLuong) > 0) {
        $rowLuong = mysqli_fetch_assoc($resultLuong);
        $luongCoBan = $rowLuong['LuongCoBan'];
      }
      
      
      $ngayVaoLam = $nhanVien['NgayVaoLam'];
      $maChucVu = $nhanVien['MaChucVu'];
      $maPhongBan = $nhanVien['MaPb'];
      
      $insertCurrentPosition = "INSERT INTO LichSuCongTac (MaNV, NgayBatDau, NgayKetThuc, MaChucVu, MaPhongBan, Luong, LyDoThayDoi, NguoiCapNhat) 
                              VALUES ('$maNhanVien', '$ngayVaoLam', NULL, '$maChucVu', '$maPhongBan', '$luongCoBan', 'Vị trí hiện tại', '$userMaNV')";
      mysqli_query($conn, $insertCurrentPosition);
      
      
      $resultLichSu = mysqli_query($conn, $queryLichSu);
      $lichSuCongTac = array();
      if($resultLichSu) {
        while($row = mysqli_fetch_assoc($resultLichSu)) {
          $lichSuCongTac[] = $row;
        }
      }
    }
  } else {
    echo "<script>
      alert('Không có ID nhân viên!');
      window.location.href='danhsachnhanvien.php?p=staff&a=list-staff';
    </script>";
    exit;
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Lịch sử công tác nhân viên</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachnhanvien.php?p=staff&a=list-staff">Nhân viên</a></li>
      <li class="active">Lịch sử công tác</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Thông tin nhân viên</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <div class="row">
              <div class="col-md-3 text-center">
                <?php if(!empty($nhanVien['Avatar'])): ?>
                  <img src="../uploads/avatars/<?php echo $nhanVien['Avatar']; ?>" alt="<?php echo $nhanVien['Hoten']; ?>" class="img-circle" style="width: 150px; height: 150px; object-fit: cover;">
                <?php else: ?>
                  <img src="../uploads/avatars/default-avatar.png" alt="Default Avatar" class="img-circle" style="width: 150px; height: 150px; object-fit: cover;">
                <?php endif; ?>
              </div>
              <div class="col-md-9">
                <table class="table table-bordered">
                  <tr>
                    <th style="width: 150px;">Mã nhân viên:</th>
                    <td><?php echo $nhanVien['MaNV']; ?></td>
                  </tr>
                  <tr>
                    <th>Họ tên:</th>
                    <td><?php echo $nhanVien['Hoten']; ?></td>
                  </tr>
                  <tr>
                    <th>Chức vụ hiện tại:</th>
                    <td><?php echo $nhanVien['TenChucVu']; ?></td>
                  </tr>
                  <tr>
                    <th>Phòng ban hiện tại:</th>
                    <td><?php echo $nhanVien['TenPhongBan']; ?></td>
                  </tr>
                  <tr>
                    <th>Ngày vào làm:</th>
                    <td><?php echo date('d/m/Y', strtotime($nhanVien['NgayVaoLam'])); ?></td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Danh sách lịch sử công tác -->
        <div class="box box-success">
          <div class="box-header with-border">
            <h3 class="box-title">Lịch sử công tác</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php if(empty($lichSuCongTac)): ?>
              <div class="alert alert-info">
                <h4><i class="icon fa fa-info"></i> Thông báo!</h4>
                Chưa có lịch sử công tác nào được ghi nhận.
              </div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>STT</th>
                      <th>Thời gian</th>
                      <th>Chức vụ</th>
                      <th>Phòng ban</th>
                      <th>Lương</th>
                      <th>Lý do thay đổi</th>
                      <th>Người cập nhật</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $count = 1;
                      foreach($lichSuCongTac as $ls):
                        
                        $thoiGian = date('d/m/Y', strtotime($ls['NgayBatDau']));
                        if(!empty($ls['NgayKetThuc'])) {
                          $thoiGian .= ' - ' . date('d/m/Y', strtotime($ls['NgayKetThuc']));
                        } else {
                          $thoiGian .= ' - Hiện tại';
                        }
                    ?>
                    <tr>
                      <td><?php echo $count++; ?></td>
                      <td><?php echo $thoiGian; ?></td>
                      <td><?php echo $ls['TenChucVu']; ?></td>
                     <td><?php echo $ls['TenPhongBan']; ?></td>
                     <td><?php echo number_format($ls['Luong'], 0, ',', '.') . ' VNĐ'; ?></td>
                     <td><?php echo $ls['LyDoThayDoi']; ?></td>
                     <td><?php echo $ls['NguoiCapNhatTen'] . ' (' . date('d/m/Y H:i', strtotime($ls['NgayCapNhat'])) . ')'; ?></td>
                   </tr>
                   <?php endforeach; ?>
                 </tbody>
               </table>
             </div>
           <?php endif; ?>
         </div>
       </div>

       <!-- Nút quay lại và các nút chức năng -->
       <div class="row">
         <div class="col-md-12">
           <div class="form-group">
             <a href="danhsachnhanvien.php?p=staff&a=list-staff" class="btn btn-default"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
             <a href="chitietnhanvien.php?p=staff&a=list-staff&id=<?php echo $maNhanVien; ?>" class="btn btn-info"><i class="fa fa-eye"></i> Xem chi tiết nhân viên</a>
             <a href="suanhanvien.php?p=staff&a=list-staff&id=<?php echo $maNhanVien; ?>" class="btn btn-warning"><i class="fa fa-edit"></i> Sửa thông tin nhân viên</a>
             <a href="themlichsucongtac.php?p=staff&a=add-history&id=<?php echo $maNhanVien; ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm lịch sử công tác</a>
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>
</div>

<?php
 
 include('../layouts/footer.php');
} else {
 
 header('Location: login.php');
 exit;
}
?>