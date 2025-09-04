<!-- Minh -->

<?php 

session_start();

if(isset($_SESSION['username']))
{
  
  include('../config.php');
  include('../functions.php');

  
  if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save']))
  {
    
    $error = array();
    $success = array();
    $showMess = false;

    
    $maNV = $_POST['manv'];
    $maLoai = $_POST['maloai'];
    $ngayBatDau = $_POST['ngay_bat_dau'];
    $ngayKetThuc = $_POST['ngay_ket_thuc'];
    $lyDoChiTiet = $_POST['ly_do'];
    $ghiChu = isset($_POST['ghi_chu']) ? $_POST['ghi_chu'] : '';
    
    
    if(empty($maNV))
      $error['maNV'] = 'error';
    if(empty($maLoai))
      $error['maLoai'] = 'error';
    if(empty($ngayBatDau))
      $error['ngayBatDau'] = 'error';
    if(empty($ngayKetThuc))
      $error['ngayKetThuc'] = 'error';
    if(empty($lyDoChiTiet))
      $error['lyDoChiTiet'] = 'error';
    
    
    $today = date('Y-m-d');
    if($ngayBatDau < $today)
      $error['ngayBatDau_invalid'] = 'error';
    
    if($ngayKetThuc < $ngayBatDau)
      $error['ngayKetThuc_invalid'] = 'error';
    
    
    if($maLoai == 'PN')
    {
      
      $startDate = new DateTime($ngayBatDau);
      $endDate = new DateTime($ngayKetThuc);
      $interval = new DateInterval('P1D');
      $dateRange = new DatePeriod($startDate, $interval, $endDate->modify('+1 day'));
      
      $soNgayNghi = 0;
      foreach ($dateRange as $date) {
        if($date->format('N') < 7) { 
          $soNgayNghi++;
        }
      }
      
      
      $nam_hien_tai = date('Y');
      $querySoDuPhep = "SELECT SoNgayConLai FROM SoDuPhep 
                        WHERE MaNV = ? AND MaLoai = 'PN' AND Nam = ?";
      $stmtSoDuPhep = mysqli_prepare($conn, $querySoDuPhep);
      mysqli_stmt_bind_param($stmtSoDuPhep, "si", $maNV, $nam_hien_tai);
      mysqli_stmt_execute($stmtSoDuPhep);
      $resultSoDuPhep = mysqli_stmt_get_result($stmtSoDuPhep);
      
      
      if(mysqli_num_rows($resultSoDuPhep) == 0) {
        $insertSoDuPhep = "INSERT INTO SoDuPhep (MaNV, MaLoai, Nam, SoNgayConLai) 
                           VALUES (?, 'PN', ?, 12)";
        $stmtInsertSoDuPhep = mysqli_prepare($conn, $insertSoDuPhep);
        mysqli_stmt_bind_param($stmtInsertSoDuPhep, "si", $maNV, $nam_hien_tai);
        mysqli_stmt_execute($stmtInsertSoDuPhep);
        
        $soDuPhep = 12;
      } else {
        $rowSoDuPhep = mysqli_fetch_assoc($resultSoDuPhep);
        $soDuPhep = $rowSoDuPhep['SoNgayConLai'];
      }
      
      
      if($soNgayNghi > $soDuPhep) {
        
        $ghiChu .= " | Lưu ý: Số ngày nghỉ ($soNgayNghi) vượt quá số ngày phép còn lại ($soDuPhep).";
      }
    }
    
    
    if(!$error)
    {
      $showMess = true;
      
      
      $maNP = 'NP' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
      
      
      $trangThai = "Chờ duyệt";
      $ngayTao = date('Y-m-d');
      
      
      $query = "INSERT INTO NghiPhep (MaNP, MaNV, MaLoai, NgayBatDau, NgayKetThuc, LyDoChiTiet, TrangThai, NgayTao, GhiChu) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
      
      $stmt = mysqli_prepare($conn, $query);
      mysqli_stmt_bind_param($stmt, "sssssssss", $maNP, $maNV, $maLoai, $ngayBatDau, $ngayKetThuc, $lyDoChiTiet, $trangThai, $ngayTao, $ghiChu);
      $result = mysqli_stmt_execute($stmt);
      
      if($result)
      {
        
        if(!isset($soNgayNghi)) {
          $startDate = new DateTime($ngayBatDau);
          $endDate = new DateTime($ngayKetThuc);
          $interval = new DateInterval('P1D');
          $dateRange = new DatePeriod($startDate, $interval, $endDate->modify('+1 day'));
          
          $soNgayNghi = 0;
          foreach ($dateRange as $date) {
            if($date->format('N') < 7) { 
              $soNgayNghi++;
            }
          }
        }
        
        
        $queryLoaiPhep = "SELECT TenLoai, CoLuong, TinhVaoPhepNam FROM LoaiNghiPhep WHERE MaLoai = ?";
        $stmtLoaiPhep = mysqli_prepare($conn, $queryLoaiPhep);
        mysqli_stmt_bind_param($stmtLoaiPhep, "s", $maLoai);
        mysqli_stmt_execute($stmtLoaiPhep);
        $resultLoaiPhep = mysqli_stmt_get_result($stmtLoaiPhep);
        $loaiPhep = mysqli_fetch_assoc($resultLoaiPhep);
        
        $thongTinPhep = "";
        if($loaiPhep) {
          $thongTinPhep = " (" . $loaiPhep['TenLoai'] . ", " . 
            ($loaiPhep['CoLuong'] ? "Có lương" : "Không lương") . ", " . 
            ($loaiPhep['TinhVaoPhepNam'] ? "Tính vào phép năm" : "Không tính vào phép năm") . ")";
        }
        
        $success['success'] = 'Đơn xin nghỉ phép đã được gửi thành công!';
        $success['detail'] = 'Từ ngày ' . date('d/m/Y', strtotime($ngayBatDau)) . 
                            ' đến ngày ' . date('d/m/Y', strtotime($ngayKetThuc)) . 
                            ' (' . $soNgayNghi . ' ngày làm việc)' . $thongTinPhep;
        
        echo '<script>setTimeout("window.location=\'xemdonnghiphep.php?p=leave&a=list-leave\'",2000);</script>';
      }
      else
      {
        $error['db'] = 'Lỗi khi gửi đơn: ' . mysqli_error($conn);
      }
    }
  }
  else
  {
    
    header("Location: xinnghiphep.php?p=leave&a=add-leave");
    exit();
  }

  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Xử lý đơn xin nghỉ phép
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
        <li><a href="xemdonnghiphep.php?p=leave&a=list-leave">Nghỉ phép</a></li>
        <li class="active">Xử lý đơn xin nghỉ phép</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Thông báo</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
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
                  
                  if(isset($error['maNV'])) 
                  {
                    echo "<div class='alert alert-danger alert-dismissible'>";
                    echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
                    echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                    echo "Thông tin nhân viên không hợp lệ!";
                    echo "</div>";
                  }
                  
                  if(isset($error['maLoai'])) 
                  {
                    echo "<div class='alert alert-danger alert-dismissible'>";
                    echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
                    echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                    echo "Vui lòng chọn loại nghỉ phép!";
                    echo "</div>";
                  }
                  
                  if(isset($error['ngayBatDau'])) 
                  {
                    echo "<div class='alert alert-danger alert-dismissible'>";
                    echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
                    echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                    echo "Vui lòng chọn ngày bắt đầu nghỉ!";
                    echo "</div>";
                  }
                  
                  if(isset($error['ngayKetThuc'])) 
                  {
                    echo "<div class='alert alert-danger alert-dismissible'>";
                    echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
                    echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                    echo "Vui lòng chọn ngày kết thúc nghỉ!";
                    echo "</div>";
                  }
                  
                  if(isset($error['lyDoChiTiet'])) 
                  {
                    echo "<div class='alert alert-danger alert-dismissible'>";
                    echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
                    echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                    echo "Vui lòng nhập lý do nghỉ phép!";
                    echo "</div>";
                  }
                  
                  if(isset($error['ngayBatDau_invalid'])) 
                  {
                    echo "<div class='alert alert-danger alert-dismissible'>";
                    echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
                    echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                    echo "Ngày bắt đầu nghỉ phép không thể là ngày trong quá khứ!";
                    echo "</div>";
                  }
                  
                  if(isset($error['ngayKetThuc_invalid'])) 
                  {
                    echo "<div class='alert alert-danger alert-dismissible'>";
                    echo "<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>";
                    echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                    echo "Ngày kết thúc không thể sớm hơn ngày bắt đầu!";
                    echo "</div>";
                  }
                }
              ?>

              <?php 
                
                if(isset($success) && !empty($success) && $showMess) 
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
              ?>
              
              <a href="xemdonnghiphep.php?p=leave&a=list-leave" class="btn btn-primary">
                <i class="fa fa-list"></i> Xem danh sách đơn nghỉ phép
              </a>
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