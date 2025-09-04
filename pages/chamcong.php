<!-- Minh -->
<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  $nhanVien = array();
  $chamCong = array();
  $arrLichSu = array();
  $daCheckinVao = false;
  $daCheckinRa = false;

  
  if(!empty($_POST)) {
    error_log('DEBUG - POST data: ' . print_r($_POST, true));
  }

  
  if(isset($row_acc) && $row_acc['MaChucVu'] == 'ad') {
    echo "<script>
      alert('Trang này chỉ dành cho nhân viên thực hiện chấm công!');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }

  
  if(isset($row_acc) && isset($row_acc['MaNV'])) {
    $maNhanVien = $row_acc['MaNV'];
    
    
    $queryNhanVien = "SELECT nv.*, pb.TenPhongBan FROM NhanVien nv 
                      JOIN PhongBan pb ON nv.MaPb = pb.MaPb
                      WHERE nv.MaNV = '$maNhanVien'";
    $resultNhanVien = mysqli_query($conn, $queryNhanVien);
    
    if(mysqli_num_rows($resultNhanVien) > 0) {
      $nhanVien = mysqli_fetch_assoc($resultNhanVien);
    } else {
      echo "<script>
        alert('Không tìm thấy thông tin nhân viên!');
        window.location.href='index.php?p=index&a=statistic';
      </script>";
      exit;
    }
    
    
    $ngayHienTai = date('Y-m-d');
    
    
    $queryCheckVao = "SELECT * FROM ChamCong WHERE MaNV = '$maNhanVien' AND Ngay = '$ngayHienTai' AND GioVao IS NOT NULL";
    $resultCheckVao = mysqli_query($conn, $queryCheckVao);
    $daCheckinVao = mysqli_num_rows($resultCheckVao) > 0;
    
    
    $queryCheckRa = "SELECT * FROM ChamCong WHERE MaNV = '$maNhanVien' AND Ngay = '$ngayHienTai' AND GioRa IS NOT NULL";
    $resultCheckRa = mysqli_query($conn, $queryCheckRa);
    $daCheckinRa = mysqli_num_rows($resultCheckRa) > 0;
    
    
    $queryChamCong = "SELECT * FROM ChamCong WHERE MaNV = '$maNhanVien' AND Ngay = '$ngayHienTai'";
    $resultChamCong = mysqli_query($conn, $queryChamCong);
    if(mysqli_num_rows($resultChamCong) > 0) {
      $chamCong = mysqli_fetch_assoc($resultChamCong);
    }
    
    
    $queryLichSu = "SELECT * FROM ChamCong WHERE MaNV = '$maNhanVien' ORDER BY Ngay DESC, GioVao DESC LIMIT 5";
    $resultLichSu = mysqli_query($conn, $queryLichSu);
    $arrLichSu = array();
    while ($row = mysqli_fetch_array($resultLichSu)) {
      $arrLichSu[] = $row;
    }
    
    
    $error = array();
    $success = array();
    $showMess = false;
    
    
    if(isset($_POST['chamcong_vao']) && $_POST['chamcong_vao'] == '1') {
      
      if(!$daCheckinVao) {
        
        $gioVao = isset($_POST['timestamp']) ? date('H:i:s', strtotime($_POST['timestamp'])) : date('H:i:s');
        $maCC = "CC" . time();
        $ghiChu = isset($_POST['ghichu']) ? $_POST['ghichu'] : '';
        
        
        $hinhAnh = '';
        if(isset($_POST['image_data']) && !empty($_POST['image_data'])) {
          $imageData = $_POST['image_data'];
          $imageData = str_replace('data:image/png;base64,', '', $imageData);
          $imageData = str_replace(' ', '+', $imageData);
          $imgData = base64_decode($imageData);
          
          
          $uploadDir = '../uploads/chamcong/';
          if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
          }
          
          $fileName = $maNhanVien . '_' . date('Ymd_His') . '_vao.png';
          $filePath = $uploadDir . $fileName;
          
          
          if(file_put_contents($filePath, $imgData)) {
            $hinhAnh = $fileName;
          }
        }
        
        
        $gioMuon = "09:10:00";
        $trangThai = "Đang làm việc";
        
        if(strtotime($gioVao) > strtotime($gioMuon)) {
            $trangThai = "Đi muộn";
        }
        
        if(!isset($chamCong['MaCC'])) {
          
          $insert = "INSERT INTO ChamCong(MaCC, MaNV, Ngay, GioVao, TrangThai, GhiChu, HinhAnhVao) 
                     VALUES('$maCC', '$maNhanVien', '$ngayHienTai', '$gioVao', '$trangThai', '$ghiChu', '$hinhAnh')";
          $result = mysqli_query($conn, $insert);
        } else {
          
          $update = "UPDATE ChamCong SET GioVao = '$gioVao', TrangThai = '$trangThai', GhiChu = '$ghiChu', HinhAnhVao = '$hinhAnh' 
                     WHERE MaNV = '$maNhanVien' AND Ngay = '$ngayHienTai'";
          $result = mysqli_query($conn, $update);
        }
        
        if($result) {
          $showMess = true;
          $success['success'] = 'Chấm công vào thành công lúc ' . $gioVao . ($trangThai == "Đi muộn" ? ' (Đi muộn)' : '');
          $daCheckinVao = true;
          
          
          $resultChamCong = mysqli_query($conn, $queryChamCong);
          if(mysqli_num_rows($resultChamCong) > 0) {
            $chamCong = mysqli_fetch_assoc($resultChamCong);
          }
        } else {
          $error['db'] = 'Lỗi khi chấm công: ' . mysqli_error($conn);
        }
      } else {
        $error['dacheckin'] = 'Bạn đã chấm công vào cho ngày hôm nay!';
      }
    }
    
    
    if(isset($_POST['chamcong_ra']) && $_POST['chamcong_ra'] == '1' && (!isset($_POST['chamcong_vao']) || $_POST['chamcong_vao'] != '1')) {
      
      if($daCheckinVao) {
        if(!$daCheckinRa) {
          
          $gioRa = isset($_POST['timestamp']) ? date('H:i:s', strtotime($_POST['timestamp'])) : date('H:i:s');
          $ghiChu = isset($_POST['ghichu']) ? $_POST['ghichu'] : '';
          
          
          $hinhAnh = '';
          if(isset($_POST['image_data']) && !empty($_POST['image_data'])) {
            $imageData = $_POST['image_data'];
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imgData = base64_decode($imageData);
            
            
            $uploadDir = '../uploads/chamcong/';
            if (!file_exists($uploadDir)) {
              mkdir($uploadDir, 0777, true);
            }
            
            $fileName = $maNhanVien . '_' . date('Ymd_His') . '_ra.png';
            $filePath = $uploadDir . $fileName;
            
            
            if(file_put_contents($filePath, $imgData)) {
              $hinhAnh = $fileName;
            }
          }
          
          
          $gioVao = $chamCong['GioVao'];
          
          
          
          if(strtotime($gioVao) < strtotime('09:00:00') && strtotime($gioRa) < strtotime('09:00:00')) {
            
            $gioTinhObj = new DateTime($gioVao);
            $gioRaObj = new DateTime($gioRa);
            $interval = $gioTinhObj->diff($gioRaObj);
            $soGioLam = $interval->h + ($interval->i / 60);
            
            
            if($soGioLam < 0.25) { 
              $error['giolam'] = 'Thời gian làm việc quá ngắn (dưới 15 phút). Vui lòng kiểm tra lại!';
              $showMess = true;
              
            }
          }
          
          else if(strtotime($gioVao) < strtotime('09:00:00') && strtotime($gioRa) >= strtotime('09:00:00')) {
            
            $gioTinhObj = new DateTime('09:00:00');
            $gioRaObj = new DateTime($gioRa);
            $interval = $gioTinhObj->diff($gioRaObj);
            $soGioLam = $interval->h + ($interval->i / 60);
          }
          
          else {
            
            $gioTinhObj = new DateTime($gioVao);
            $gioRaObj = new DateTime($gioRa);
            $interval = $gioTinhObj->diff($gioRaObj);
            $soGioLam = $interval->h + ($interval->i / 60);
          }
          
          
          $soGioLamTieuChuan = 8;
          $gioTangCa = 0;
          
          
          if($soGioLam > $soGioLamTieuChuan) {
            $gioTangCa = $soGioLam - $soGioLamTieuChuan;
            
            if($gioTangCa < 0.75) {
              $gioTangCa = 0;
            }
            $soGioLam = $soGioLamTieuChuan;
          }
          
          
          $trangThaiCu = $chamCong['TrangThai'];
          $trangThaiMoi = $trangThaiCu == "Đi muộn" ? "Đi muộn - Đã hoàn thành" : "Đã hoàn thành";
          
          $update = "UPDATE ChamCong SET GioRa = '$gioRa', SoGioLam = '$soGioLam', 
                     GioTangCa = '$gioTangCa', TrangThai = '$trangThaiMoi', 
                     GhiChu = CONCAT(IFNULL(GhiChu,''), ' | $ghiChu'), HinhAnhRa = '$hinhAnh'
                     WHERE MaNV = '$maNhanVien' AND Ngay = '$ngayHienTai'";
          $result = mysqli_query($conn, $update);
          
          if($result) {
            $showMess = true;
            $success['success'] = 'Chấm công ra thành công lúc ' . $gioRa;
            if(isset($error['giolam'])) {
              $success['giolam'] = 'Thời gian làm việc được ghi nhận: ' . number_format($soGioLam, 2) . ' giờ';
            }
            $daCheckinRa = true;
            
            
            if($trangThaiMoi == "Đi muộn - Đã hoàn thành") {
              
              $maKTKL = "KL" . time();
              $loaiSuKien = "Kỷ luật";
              $moTa = "Đi muộn ngày " . date('d/m/Y', strtotime($ngayHienTai)) . " - Chấm công vào lúc " . date('H:i:s', strtotime($gioVao));
              $soTien = 100000; 
              $ngayApDung = $ngayHienTai;
              $ghiChuKL = "Tự động tạo từ hệ thống chấm công";
              
              
              $insertKL = "INSERT INTO KTKL(MaKTKL, MaNV, LoaiSuKien, MoTa, SoTien, NgayApDung, GhiChu) 
                           VALUES('$maKTKL', '$maNhanVien', '$loaiSuKien', '$moTa', '$soTien', '$ngayApDung', '$ghiChuKL')";
              $resultKL = mysqli_query($conn, $insertKL);
              
              if($resultKL) {
                $success['kyluat'] = 'Đã tự động tạo kỷ luật đi muộn với tiền phạt 100.000 VNĐ';
              } else {
                $error['kyluat'] = 'Lỗi khi tạo kỷ luật tự động: ' . mysqli_error($conn);
              }
            }
            
            
            $resultChamCong = mysqli_query($conn, $queryChamCong);
            if(mysqli_num_rows($resultChamCong) > 0) {
              $chamCong = mysqli_fetch_assoc($resultChamCong);
            }
          } else {
            $error['db'] = 'Lỗi khi chấm công: ' . mysqli_error($conn);
          }
        } else {
          $error['dacheckin'] = 'Bạn đã chấm công ra cho ngày hôm nay!';
        }
      } else {
        $error['chuacheckin'] = 'Bạn cần chấm công vào trước khi chấm công ra!';
      }
    }
    
    
    $gioCuoiNgay = "22:30:00";
    $gioHienTai = date('H:i:s');
    
    if(strtotime($gioHienTai) >= strtotime($gioCuoiNgay)) {
        
        $queryVangMat = "INSERT IGNORE INTO ChamCong(MaCC, MaNV, Ngay, TrangThai, GhiChu)
                          SELECT CONCAT('CC', UNIX_TIMESTAMP()), nv.MaNV, '$ngayHienTai', 'Vắng mặt', 'Tự động cập nhật'
                          FROM NhanVien nv
                          LEFT JOIN ChamCong cc ON nv.MaNV = cc.MaNV AND cc.Ngay = '$ngayHienTai'
                          WHERE cc.MaCC IS NULL ";
        mysqli_query($conn, $queryVangMat);
    }
    
  } else {
    echo "<script>
      alert('Không tìm thấy thông tin tài khoản!');
      window.location.href='index.php?p=index&a=statistic';
    </script>";
    exit;
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Chấm công hàng ngày</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li class="active">Chấm công</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <!-- Thông tin nhân viên và chấm công -->
      <div class="col-md-6">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Thông tin nhân viên</h3>
          </div>
          <div class="box-body">
            <?php if(isset($nhanVien['MaNV'])): ?>
            <div class="row">
              <div class="col-md-6">
                <strong>Mã nhân viên:</strong> <?php echo $nhanVien['MaNV']; ?><br>
                <strong>Họ tên:</strong> <?php echo $nhanVien['Hoten']; ?><br>
                <strong>Chức vụ:</strong> <?php echo $nhanVien['MaChucVu']; ?><br>
              </div>
              <div class="col-md-6">
                <strong>Phòng ban:</strong> <?php echo $nhanVien['TenPhongBan']; ?><br>
                <strong>Ngày hiện tại:</strong> <?php echo date('d/m/Y'); ?><br>
                <strong>Giờ hiện tại:</strong> <span id="current-time"></span>
              </div>
            </div>
            <?php else: ?>
            <div class="alert alert-danger">
              <p>Không tìm thấy thông tin nhân viên.</p>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="box box-success">
          <div class="box-header with-border">
            <h3 class="box-title">Chấm công ngày <?php echo date('d/m/Y'); ?></h3>
          </div>
          <div class="box-body">
            <?php 
              
              if(isset($error) && !empty($error)) {
                echo "<div class='alert alert-danger alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                foreach ($error as $err) {
                  echo $err . "<br/>";
                }
                echo "</div>";
              }
              
              
              if(isset($success) && !empty($success) && isset($showMess) && $showMess == true) {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
                foreach ($success as $suc) {
                  echo $suc . "<br/>";
                }
                echo "</div>";
              }
            ?>
            
            <div class="table-responsive">
              <table class="table table-bordered">
                <tr>
                  <th>Trạng thái</th>
                  <th>Giờ vào</th>
                  <th>Giờ ra</th>
                  <th>Số giờ làm</th>
                  <th>Tăng ca</th>
                </tr>
                <tr>
                  <td>
                    <?php 
                      if(isset($chamCong['TrangThai'])) {
                        
                        $trangThaiClass = '';
                        switch($chamCong['TrangThai']) {
                          case 'Đi muộn':
                          case 'Đi muộn - Đã hoàn thành':
                            $trangThaiClass = 'text-warning';
                            break;
                          case 'Vắng mặt':
                            $trangThaiClass = 'text-danger';
                            break;
                          case 'Đang làm việc':
                            $trangThaiClass = 'text-info';
                            break;
                          case 'Đã hoàn thành':
                            $trangThaiClass = 'text-success';
                            break;
                          default:
                            $trangThaiClass = '';
                        }
                        echo '<span class="'.$trangThaiClass.'">'.$chamCong['TrangThai'].'</span>';
                      } else {
                        echo "Chưa chấm công";
                      }
                    ?>
                  </td>
                  <td>
                    <?php 
                      if(isset($chamCong['GioVao'])) {
                        
                        $gioVaoClass = strtotime($chamCong['GioVao']) > strtotime('09:10:00') ? 'text-danger' : 'text-success';
                        echo '<span class="'.$gioVaoClass.'">'.date('H:i:s', strtotime($chamCong['GioVao'])).'</span>';
                      } else {
                        echo "--:--:--";
                      }
                    ?>
                  </td>
                  <td>
                    <?php 
                      if(isset($chamCong['GioRa'])) {
                        echo date('H:i:s', strtotime($chamCong['GioRa']));
                      } else {
                        echo "--:--:--";
                      }
                    ?>
                  </td>
                  <td>
                    <?php 
                      if(isset($chamCong['SoGioLam'])) {
                        echo number_format($chamCong['SoGioLam'], 2) . " giờ";
                      } else {
                        echo "0.00 giờ";
                      }
                    ?>
                  </td>
                  <td>
                    <?php 
                      if(isset($chamCong['GioTangCa']) && $chamCong['GioTangCa'] > 0) {
                        echo number_format($chamCong['GioTangCa'], 2) . " giờ";
                      } else {
                        echo "0.00 giờ";
                      }
                    ?>
                  </td>
                </tr>
              </table>
            </div>
            
            <div class="row" style="margin-top: 15px;">
              <div class="col-md-12">
                <form method="POST" action="" id="chamcongForm">
                  <div class="form-group">
                    <label for="ghichu">Ghi chú:</label>
                    <textarea class="form-control" id="ghichu" name="ghichu" rows="2" placeholder="Nhập ghi chú (nếu có)"></textarea>
                  </div>
                  
                  <!-- Hidden fields for camera data -->
                  <input type="hidden" name="image_data" id="image_data">
                  <input type="hidden" name="timestamp" id="timestamp">
                  <input type="hidden" name="chamcong_vao" id="chamcong_vao_input" value="">
                  <input type="hidden" name="chamcong_ra" id="chamcong_ra_input" value="">
                  
                  <div class="text-center">
                    <button type="button" id="btn_chamcong_vao" class="btn btn-primary" <?php echo $daCheckinVao ? 'disabled' : ''; ?> onclick="openCamera('vao')">
                      <i class="fa fa-sign-in"></i> Chấm công vào
                    </button>
                    <button type="button" id="btn_chamcong_ra" class="btn btn-danger" <?php echo $daCheckinRa || !$daCheckinVao ? 'disabled' : ''; ?> onclick="openCamera('ra')">
                      <i class="fa fa-sign-out"></i> Chấm công ra
                    </button>
                  </div>
                </form>
              </div>
            </div>
            
            <!-- Camera modal -->
            <div class="modal fade" id="cameraModal" tabindex="-1" role="dialog" aria-labelledby="cameraModalLabel">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="cameraModalLabel">Chụp ảnh chấm công</h4>
                  </div>
                  <div class="modal-body">
                    <div class="row">
                      <div class="col-md-12 text-center">
                        <div id="camera_container">
                          <video id="camera_stream" width="100%" autoplay></video>
                          <canvas id="camera_canvas" style="display:none;"></canvas>
                          <img id="captured_image" style="display:none; width:100%;">
                        </div>
                        <div id="camera_status" class="alert alert-info">
                          Đang khởi tạo camera...
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-primary" id="btn_capture">Chụp ảnh</button>
                    <button type="button" class="btn btn-success" id="btn_submit" style="display:none;">Xác nhận</button>
                    <button type="button" class="btn btn-warning" id="btn_retake" style="display:none;">Chụp lại</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Lịch sử chấm công -->
      <div class="col-md-6">
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title">Lịch sử chấm công của bạn</h3>
          </div>
          <div class="box-body">
            <div class="table-responsive">
              <table class="table table-hover table-bordered">
                <thead>
                  <tr>
                    <th>Ngày</th>
                    <th>Giờ vào</th>
                    <th>Giờ ra</th>
                    <th>Số giờ làm</th>
                    <th>Tăng ca</th>
                    <th>Trạng thái</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    if(count($arrLichSu) > 0) {
                      foreach ($arrLichSu as $lichSu) {
                        
                        $statusClass = '';
                        if(strpos($lichSu['TrangThai'], 'Đi muộn') !== false) {
                          $statusClass = 'text-warning';
                        } elseif($lichSu['TrangThai'] == 'Vắng mặt') {
                          $statusClass = 'text-danger';
                        } elseif($lichSu['TrangThai'] == 'Đã hoàn thành') {
                          $statusClass = 'text-success';
                        } elseif($lichSu['TrangThai'] == 'Đang làm việc') {
                          $statusClass = 'text-info';
                        }
                        
                        
                        $gioVaoClass = '';
                        if(isset($lichSu['GioVao']) && strtotime($lichSu['GioVao']) > strtotime('09:10:00')) {
                          $gioVaoClass = 'text-danger';
                        }
                        
                        echo "<tr>";
                        echo "<td>" . date('d/m/Y', strtotime($lichSu['Ngay'])) . "</td>";
                        echo "<td class='$gioVaoClass'>" . (isset($lichSu['GioVao']) ? date('H:i:s', strtotime($lichSu['GioVao'])) : "--:--:--") . "</td>";
                        echo "<td>" . (isset($lichSu['GioRa']) ? date('H:i:s', strtotime($lichSu['GioRa'])) : "--:--:--") . "</td>";
                        echo "<td>" . number_format($lichSu['SoGioLam'], 2) . " giờ</td>";
                        echo "<td>" . number_format($lichSu['GioTangCa'], 2) . " giờ</td>";
                        echo "<td class='$statusClass'>" . $lichSu['TrangThai'] . "</td>";
                        echo "</tr>";
                      }
                    } else {
                      echo "<tr><td colspan='6' class='text-center'>Không có dữ liệu</td></tr>";
                    }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        
        <div class="box box-danger">
          <div class="box-header with-border">
            <h3 class="box-title">Hướng dẫn và Quy định chấm công</h3>
          </div>
          <div class="box-body">
            <ol>
              <li>Khi bắt đầu làm việc, nhấn nút <strong>"Chấm công vào"</strong> để mở camera chụp ảnh và ghi nhận thời gian vào làm.</li>
              <li>Khi kết thúc ngày làm việc, nhấn nút <strong>"Chấm công ra"</strong> để mở camera chụp ảnh và ghi nhận thời gian ra về.</li>
              <li>Nếu có ghi chú đặc biệt (đi muộn, về sớm, công tác...), hãy điền vào ô ghi chú.</li>
              <li>Hệ thống tính giờ làm việc như sau:
                <ul>
                  <li>Nếu cả check-in và check-out <strong>đều trước 9:00</strong>: Giờ làm sẽ tính từ giờ check-in đến giờ check-out</li>
                  <li>Nếu check-in <strong>trước 9:00</strong> và check-out <strong>sau 9:00</strong>: Giờ làm sẽ tính từ 9:00 đến giờ check-out</li>
                  <li>Nếu check-in <strong>sau 9:00</strong>: Giờ làm sẽ tính từ giờ check-in đến giờ check-out</li>
                  <li>Nếu check-in <strong>sau 9:10</strong>: Nhân viên sẽ bị ghi nhận là <strong>đi muộn</strong></li>
                </ul>
              </li>
              <li>Tăng ca được ghi nhận nếu làm việc quá 8 giờ tiêu chuẩn <strong>và thời gian tăng ca lớn hơn 45 phút</strong>.</li>
              <li>Kiểm tra lịch sử chấm công của bạn ở bảng "Lịch sử chấm công của bạn".</li>
            </ol>
            <div class="alert alert-warning">
              <strong>Quy định về trạng thái chấm công:</strong>
              <ul>
                <li><span class="text-warning"><strong>Đi muộn:</strong></span> Khi chấm công vào sau 9:10 sáng.</li>
                <li><span class="text-danger"><strong>Vắng mặt:</strong></span> Khi nhân viên không chấm công trong ngày.</li>
                <li><span class="text-info"><strong>Đang làm việc:</strong></span> Khi nhân viên đã chấm công vào nhưng chưa chấm công ra.</li>
                <li><span class="text-success"><strong>Đã hoàn thành:</strong></span> Khi nhân viên đã chấm công vào và ra trong ngày.</li>
              </ul>
            </div>
            <p><strong>Lưu ý:</strong> Bạn chỉ có thể chấm công vào và ra một lần trong ngày. Mỗi lần chấm công đều cần chụp ảnh để xác nhận.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  
  function updateClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    document.getElementById('current-time').textContent = `${hours}:${minutes}:${seconds}`;
    
    
    <?php if(!$daCheckinVao && date('H') >= 9 && date('H') < 18 && date('N') <= 5): ?>
    const warningElement = document.getElementById('checkin-warning');
    if(!warningElement) {
      const warningDiv = document.createElement('div');
      warningDiv.id = 'checkin-warning';
      warningDiv.className = 'alert alert-warning mt-3';
      warningDiv.innerHTML = '<strong>Lưu ý:</strong> Bạn chưa chấm công vào cho ngày hôm nay!';
      document.querySelector('.box-success .box-body').appendChild(warningDiv);
    }
    <?php endif; ?>
  }
  
  
  setInterval(updateClock, 1000);
  
  
  document.addEventListener('DOMContentLoaded', function() {
    updateClock();
    
    
    document.getElementById('chamcong_vao_input').value = '';
    document.getElementById('chamcong_ra_input').value = '';
  });
  
  
  let currentCheckinType = null;
  let cameraStream = null;
  
  
  function openCamera(type) {
    
    currentCheckinType = type;
    console.log("Đang mở camera cho chấm công: " + type); 
    
    
    document.getElementById('chamcong_vao_input').value = '';
    document.getElementById('chamcong_ra_input').value = '';
    
    
    document.getElementById('camera_stream').style.display = 'block';
    document.getElementById('captured_image').style.display = 'none';
    document.getElementById('btn_capture').style.display = 'inline-block';
    document.getElementById('btn_submit').style.display = 'none';
    document.getElementById('btn_retake').style.display = 'none';
    
    
    $('#cameraModal').modal('show');
    
    
    navigator.mediaDevices.getUserMedia({ video: true, audio: false })
      .then(function(stream) {
        cameraStream = stream;
        const videoElement = document.getElementById('camera_stream');
        videoElement.srcObject = stream;
        document.getElementById('camera_status').innerHTML = 'Camera đã sẵn sàng. Vui lòng nhìn vào camera và chụp ảnh.';
      })
      .catch(function(error) {
        console.error('Không thể truy cập camera: ', error);
        document.getElementById('camera_status').innerHTML = '<div class="alert alert-danger">Không thể truy cập camera. Lỗi: ' + error.message + '</div>';
      });
  }
  
  
  document.getElementById('btn_capture').addEventListener('click', function() {
    
    const videoElement = document.getElementById('camera_stream');
    const canvasElement = document.getElementById('camera_canvas');
    const capturedImage = document.getElementById('captured_image');
    
    
    canvasElement.width = videoElement.videoWidth;
    canvasElement.height = videoElement.videoHeight;
    
    
    const ctx = canvasElement.getContext('2d');
    ctx.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
    
    
    const imageDataURL = canvasElement.toDataURL('image/png');
    
    
    capturedImage.src = imageDataURL;
    videoElement.style.display = 'none';
    capturedImage.style.display = 'block';
    
    
    document.getElementById('image_data').value = imageDataURL;
    
    
    document.getElementById('timestamp').value = new Date().toISOString();
    
    
    document.getElementById('btn_capture').style.display = 'none';
    document.getElementById('btn_submit').style.display = 'inline-block';
    document.getElementById('btn_retake').style.display = 'inline-block';
    
    document.getElementById('camera_status').innerHTML = 'Đã chụp ảnh! Vui lòng xác nhận hoặc chụp lại.';
  });
  
  
  document.getElementById('btn_retake').addEventListener('click', function() {
    
    document.getElementById('camera_stream').style.display = 'block';
    document.getElementById('captured_image').style.display = 'none';
    
    
    document.getElementById('btn_capture').style.display = 'inline-block';
    document.getElementById('btn_submit').style.display = 'none';
    document.getElementById('btn_retake').style.display = 'none';
    
    document.getElementById('camera_status').innerHTML = 'Camera đã sẵn sàng. Vui lòng nhìn vào camera và chụp ảnh.';
  });
  
  
  document.getElementById('btn_submit').addEventListener('click', function() {
    
    $('#cameraModal').modal('hide');
    
    
    if (cameraStream) {
      cameraStream.getTracks().forEach(track => track.stop());
    }
    
    console.log("Đang xác nhận chấm công loại: " + currentCheckinType); 
    
    
    document.getElementById('chamcong_vao_input').value = '';
    document.getElementById('chamcong_ra_input').value = '';
    
    
    if (currentCheckinType === 'vao') {
      document.getElementById('chamcong_vao_input').value = '1';
      console.log("Form gửi đi với giá trị chamcong_vao = 1");
    } 
    else if (currentCheckinType === 'ra') {
      document.getElementById('chamcong_ra_input').value = '1';
      console.log("Form gửi đi với giá trị chamcong_ra = 1");
    }
    
    
    document.getElementById('chamcongForm').submit();
  });
  
  
  $('#cameraModal').on('hidden.bs.modal', function () {
    
    if (cameraStream) {
      cameraStream.getTracks().forEach(track => track.stop());
    }
  });
</script>

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
  exit;
}
?>