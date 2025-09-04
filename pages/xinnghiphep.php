<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');
  include('../config.php');
  include('../functions.php');

  
  $username = $_SESSION['username'];
  $query = "SELECT nv.Hoten, nv.MaNV 
            FROM taikhoan tk 
            LEFT JOIN nhanvien nv ON tk.MaNV = nv.MaNV 
            WHERE tk.Taikhoan = '$username'";
  $result = mysqli_query($conn, $query);
  $nhanvien = mysqli_fetch_assoc($result);

  $tenNhanVien = !empty($nhanvien['Hoten']) ? $nhanvien['Hoten'] : $username;
  $maNV = !empty($nhanvien['MaNV']) ? $nhanvien['MaNV'] : '';
  
  
  $queryLoaiPhep = "SELECT MaLoai, TenLoai, CoLuong, TinhVaoPhepNam 
                    FROM LoaiNghiPhep 
                    ORDER BY TenLoai";
  $resultLoaiPhep = mysqli_query($conn, $queryLoaiPhep);
  
  
  $nam_hien_tai = date('Y');
  
  
  if(!empty($maNV)) {
    $querySoDuPhep = "SELECT SoNgayConLai FROM SoDuPhep 
                      WHERE MaNV = '$maNV' AND MaLoai = 'PN' AND Nam = $nam_hien_tai";
    $resultSoDuPhep = mysqli_query($conn, $querySoDuPhep);
    
    
    if(mysqli_num_rows($resultSoDuPhep) == 0) {
      $insertSoDuPhep = "INSERT INTO SoDuPhep (MaNV, MaLoai, Nam, SoNgayConLai) 
                        VALUES ('$maNV', 'PN', $nam_hien_tai, 12)";
      mysqli_query($conn, $insertSoDuPhep);
      
      
      $logMessage = "Tự động khởi tạo 12 ngày phép năm cho nhân viên $maNV trong năm $nam_hien_tai";
      
    }
    
    
    $resultSoDuPhep = mysqli_query($conn, $querySoDuPhep);
    $soDuPhep = 0;
    
    if(mysqli_num_rows($resultSoDuPhep) > 0) {
      $rowSoDuPhep = mysqli_fetch_assoc($resultSoDuPhep);
      $soDuPhep = $rowSoDuPhep['SoNgayConLai'];
    } else {
      $soDuPhep = 12; 
    }
  } else {
    $soDuPhep = 0; 
  }
  
  
  
  if(!empty($maNV)) {
    $ngay_hien_tai = date('Y-m-d');
    $ngay_dau_nam = date('Y-01-01');
    $thang_hien_tai = date('m');
    
    
    if($thang_hien_tai == '01' && $ngay_hien_tai >= $ngay_dau_nam) {
      $nam_moi = date('Y');
      $querySoDuPhepMoi = "SELECT SoNgayConLai FROM SoDuPhep 
                          WHERE MaNV = '$maNV' AND MaLoai = 'PN' AND Nam = $nam_moi";
      $resultSoDuPhepMoi = mysqli_query($conn, $querySoDuPhepMoi);
      
      
      if(mysqli_num_rows($resultSoDuPhepMoi) == 0) {
        $insertSoDuPhepMoi = "INSERT INTO SoDuPhep (MaNV, MaLoai, Nam, SoNgayConLai) 
                            VALUES ('$maNV', 'PN', $nam_moi, 12)";
        mysqli_query($conn, $insertSoDuPhepMoi);
        
        
        $logMessage = "Tự động làm mới 12 ngày phép năm cho nhân viên $maNV trong năm mới $nam_moi";
        
      }
    }
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Đơn xin nghỉ phép</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="manage_leaves.php?p=leave&a=list-leave">Nghỉ phép</a></li>
      <li class="active">Tạo đơn xin nghỉ phép</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Tạo đơn xin nghỉ phép</h3> &emsp;
            <small>Những ô nhập có dấu <span style="color: red;">*</span> là bắt buộc</small>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <form action="luudonnghiphep.php" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Họ tên nhân viên:</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($tenNhanVien); ?>" readonly>
                    <input type="hidden" name="manv" value="<?php echo htmlspecialchars($maNV); ?>">
                  </div>
                  <div class="form-group">
                    <label>Loại nghỉ phép <span style="color: red;">*</span>:</label>
                    <select class="form-control" name="maloai" id="maloai" required>
                      <option value="">-- Chọn loại nghỉ phép --</option>
                      <?php 
                      mysqli_data_seek($resultLoaiPhep, 0); 
                      while($row = mysqli_fetch_assoc($resultLoaiPhep)) {
                        $infoText = '';
                        if($row['CoLuong'] == 1) {
                          $infoText .= ' (Có lương)';
                        } else {
                          $infoText .= ' (Không lương)';
                        }
                        
                        if($row['MaLoai'] == 'PN') {
                          $infoText .= ' - Còn ' . $soDuPhep . ' ngày';
                        }
                        
                        echo '<option value="' . $row['MaLoai'] . '">' . $row['TenLoai'] . $infoText . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Số ngày phép năm còn lại:</label>
                    <input type="text" class="form-control" id="so_du_phep" value="<?php echo $soDuPhep; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Ngày bắt đầu nghỉ <span style="color: red;">*</span>:</label>
                    <input type="date" class="form-control" id="ngay_bat_dau" name="ngay_bat_dau" required>
                  </div>
                  <div class="form-group">
                    <label>Ngày kết thúc nghỉ <span style="color: red;">*</span>:</label>
                    <input type="date" class="form-control" id="ngay_ket_thuc" name="ngay_ket_thuc" required>
                  </div>
                  <div class="form-group">
                    <label>Số ngày nghỉ:</label>
                    <input type="text" class="form-control" id="so_ngay_nghi" name="so_ngay_nghi" readonly>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>Lý do chi tiết <span style="color: red;">*</span>:</label>
                <textarea class="form-control" id="ly_do" name="ly_do" rows="3" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary" name="save"><i class="fa fa-paper-plane"></i> Gửi đơn</button>
              <a href="manage_leaves.php?p=leave&a=list-leave" class="btn btn-default"><i class="fa fa-reply"></i> Quay lại</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  $(document).ready(function() {
    
    function tinhSoNgayNghi() {
      var startDate = new Date($('#ngay_bat_dau').val());
      var endDate = new Date($('#ngay_ket_thuc').val());
      
      if(startDate && endDate && startDate <= endDate) {
        
        var timeDiff = Math.abs(endDate.getTime() - startDate.getTime());
        var diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
        $('#so_ngay_nghi').val(diffDays);
      } else {
        $('#so_ngay_nghi').val('');
      }
    }
    
    $('#ngay_bat_dau, #ngay_ket_thuc').change(function() {
      tinhSoNgayNghi();
    });
    
    
    $('#maloai, #so_ngay_nghi').change(function() {
      var maLoai = $('#maloai').val();
      var soNgayNghi = parseInt($('#so_ngay_nghi').val() || 0);
      var soDuPhep = parseInt($('#so_du_phep').val() || 0);
      
      if(maLoai == 'PN' && soNgayNghi > soDuPhep && soNgayNghi > 0) {
        alert("Cảnh báo: Số ngày nghỉ (" + soNgayNghi + ") vượt quá số ngày phép năm còn lại (" + soDuPhep + ")!");
      }
    });
    
    
    $('form').submit(function(e) {
      var startDate = new Date($('#ngay_bat_dau').val());
      var endDate = new Date($('#ngay_ket_thuc').val());
      var today = new Date();
      today.setHours(0, 0, 0, 0);
      var maLoai = $('#maloai').val();
      
      
      if(!maLoai) {
        alert("Vui lòng chọn loại nghỉ phép!");
        e.preventDefault();
        return false;
      }

      
      if(startDate < today) {
        alert("Ngày bắt đầu nghỉ phép không thể là ngày trong quá khứ!");
        e.preventDefault();
        return false;
      }

      
      if(endDate < startDate) {
        alert("Ngày kết thúc không thể sớm hơn ngày bắt đầu!");
        e.preventDefault();
        return false;
      }
      
      
      if(maLoai == 'PN') {
        var soNgayNghi = parseInt($('#so_ngay_nghi').val() || 0);
        var soDuPhep = parseInt($('#so_du_phep').val() || 0);
        
        if(soNgayNghi > soDuPhep) {
          if(!confirm("Số ngày nghỉ (" + soNgayNghi + ") vượt quá số ngày phép năm còn lại (" + soDuPhep + ")! Bạn vẫn muốn tiếp tục?")) {
            e.preventDefault();
            return false;
          }
        }
      }

      return true;
    });
  });
</script>

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
}
?>