<!-- Đạt -->

<?php 

session_start();

if(isset($_SESSION['username'])) {
  
  include('../layouts/header.php');
  include('../layouts/topbar.php');
  include('../layouts/sidebar.php');

  
  function formatDateForDB($date) {
    if(empty($date)) return null;
    $dateObj = DateTime::createFromFormat('Y-m-d', $date);
    if($dateObj) {
      return $dateObj->format('d-m-Y'); 
    }
    return $date;
  }

  function formatDateFromDB($date) {
    if(empty($date)) return null;
    $dateObj = DateTime::createFromFormat('d-m-Y', $date);
    if($dateObj) {
      return $dateObj->format('Y-m-d'); 
    }
    return $date;
  }

  
  $isAdmin = false;
  $isHR = false;
  
  
  if(isset($row_acc)) {
    $currentMaNV = $row_acc['MaNV'];
    
    
    $queryNhanVien = "SELECT Hoten, NgaySinh, GioiTinh FROM NhanVien WHERE MaNV = '$currentMaNV'";
    $resultNhanVien = mysqli_query($conn, $queryNhanVien);
    $currentUser = mysqli_fetch_assoc($resultNhanVien);
    $currentHoTen = $currentUser['Hoten'] ?? '';
    $currentNgaySinh = $currentUser['NgaySinh'] ?? '';
    $currentGioiTinh = $currentUser['GioiTinh'] ?? '';
    
    
    if($row_acc['Chucvu'] == 'admin') {
      $isAdmin = true;
    } else {
      
      $queryCurrentUser = "SELECT nv.MaPb FROM NhanVien nv WHERE nv.MaNV = '$currentMaNV'";
      $resultCurrentUser = mysqli_query($conn, $queryCurrentUser);
      if($rowCurrentUser = mysqli_fetch_array($resultCurrentUser)) {
        $currentUserMaPb = $rowCurrentUser['MaPb'];
        
        
        $queryCheckHR = "SELECT pb.MaPb FROM phongban pb WHERE pb.TenPhongBan LIKE '%Nhân sự%' AND pb.MaPb = '$currentUserMaPb'";
        $resultCheckHR = mysqli_query($conn, $queryCheckHR);
        
        if(mysqli_num_rows($resultCheckHR) > 0) {
          $isHR = true;
        }
      }
    }
  }
  
  
  $selectedMaNV = $currentMaNV;

  
  $userAge = 0;
  if(!empty($currentNgaySinh)) {
    $birthDate = DateTime::createFromFormat('d-m-Y', $currentNgaySinh);
    if($birthDate) {
      $today = new DateTime('today');
      $userAge = $birthDate->diff($today)->y;
    }
  }

  
  if(($isAdmin || $isHR) && isset($_GET['manv']) && !empty($_GET['manv'])) {
    $selectedMaNV = $_GET['manv'];
    
    
    $querySelectedUser = "SELECT Hoten, NgaySinh, GioiTinh FROM NhanVien WHERE MaNV = '$selectedMaNV'";
    $resultSelectedUser = mysqli_query($conn, $querySelectedUser);
    if($rowSelectedUser = mysqli_fetch_assoc($resultSelectedUser)) {
      $selectedHoTen = $rowSelectedUser['Hoten'];
      $selectedNgaySinh = $rowSelectedUser['NgaySinh'];
      $selectedGioiTinh = $rowSelectedUser['GioiTinh'];
      
      
      if(!empty($selectedNgaySinh)) {
        $birthDate = DateTime::createFromFormat('d-m-Y', $selectedNgaySinh);
        if($birthDate) {
          $today = new DateTime('today');
          $userAge = $birthDate->diff($today)->y;
        }
      }
    }
  }

  
  $prefix = "SK";
  $queryMaxID = "SELECT MAX(MaSK) as maxid FROM SucKhoe WHERE MaSK LIKE '$prefix%'";
  $resultMaxID = mysqli_query($conn, $queryMaxID);
  $rowMaxID = mysqli_fetch_assoc($resultMaxID);
  $maxID = $rowMaxID['maxid'];
  
  if ($maxID) {
    
    $number = intval(substr($maxID, strlen($prefix)));
    $number++;
    $maSucKhoe = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
  } else {
    
    $maSucKhoe = $prefix . "001";
  }

  
  $queryTienSuBenh = "SELECT * FROM TienSuBenh WHERE MaNV = '$selectedMaNV' ORDER BY NgayPhatHien DESC";
  $resultTienSuBenh = mysqli_query($conn, $queryTienSuBenh);
  $arrTienSuBenh = array();
  while($rowTienSuBenh = mysqli_fetch_array($resultTienSuBenh)) {
    $arrTienSuBenh[] = $rowTienSuBenh;
  }

  
  function calculateRiskScore($age, $gender, $bmi, $bloodPressure, $bloodSugar, $cholesterol, $triglyceride, $medicalHistory) {
    $score = 0;
    
    
    if($age > 65) $score += 3;
    else if($age > 50) $score += 2;
    else if($age > 40) $score += 1;
    
    
    if($bmi >= 30) $score += 3; 
    else if($bmi >= 25) $score += 2; 
    else if($bmi < 18.5) $score += 1; 
    
    
    if(!empty($bloodPressure)) {
      $bp = explode('/', $bloodPressure);
      if(count($bp) == 2) {
        $systolic = intval($bp[0]);
        $diastolic = intval($bp[1]);
        
        if($systolic >= 140 || $diastolic >= 90) $score += 3; 
        else if($systolic >= 130 || $diastolic >= 85) $score += 2; 
        else if($systolic <= 90 || $diastolic <= 60) $score += 1; 
      }
    }
    
    
    if($bloodSugar > 7.0) $score += 3; 
    else if($bloodSugar > 6.1) $score += 2; 
    
    
    if($cholesterol > 6.2) $score += 3;
    else if($cholesterol > 5.2) $score += 2;
    
    
    if($triglyceride > 2.3) $score += 3;
    else if($triglyceride > 1.7) $score += 2;
    
    
    $score += count($medicalHistory) * 2;
    
    
    if($gender == 'Nam') $score += 1;
    
    return $score;
  }

  
  function getRiskLevel($score) {
    if($score >= 12) return "Cao";
    else if($score >= 7) return "Trung bình";
    else return "Thấp";
  }

  
  function getBMIAdvice($bmi) {
    if($bmi < 18.5) {
      return array(
        'category' => 'thieu_can',
        'title' => 'Thiếu cân',
        'advice' => '<p>Bạn đang bị thiếu cân, cần tăng cường dinh dưỡng:</p>
                    <ul>
                      <li>Tăng lượng calo nạp vào mỗi ngày</li>
                      <li>Ăn nhiều bữa nhỏ trong ngày (5-6 bữa)</li>
                      <li>Bổ sung protein từ thịt, cá, trứng, sữa</li>
                      <li>Thêm carbohydrate phức hợp như gạo, khoai, ngũ cốc nguyên hạt</li>
                      <li>Tập luyện để tăng cơ, đặc biệt là các bài tập sức mạnh</li>
                      <li>Tham khảo ý kiến bác sĩ hoặc chuyên gia dinh dưỡng</li>
                    </ul>'
      );
    } else if($bmi < 25) {
      return array(
        'category' => 'binh_thuong',
        'title' => 'Bình thường',
        'advice' => '<p>Bạn có chỉ số BMI bình thường, cần duy trì chế độ lành mạnh:</p>
                    <ul>
                      <li>Duy trì chế độ ăn uống cân bằng với đủ rau, trái cây, protein và ngũ cốc nguyên hạt</li>
                      <li>Tập thể dục đều đặn, ít nhất 150 phút/tuần với cường độ vừa phải</li>
                      <li>Uống đủ nước (khoảng 2 lít/ngày)</li>
                      <li>Hạn chế thực phẩm chế biến sẵn, đồ ngọt và thức ăn nhanh</li>
                      <li>Duy trì kiểm tra sức khỏe định kỳ hàng năm</li>
                    </ul>'
      );
    } else if($bmi < 30) {
      return array(
        'category' => 'thua_can',
        'title' => 'Thừa cân',
        'advice' => '<p>Bạn đang bị thừa cân, cần điều chỉnh:</p>
                    <ul>
                      <li>Giảm lượng calo nạp vào mỗi ngày</li>
                      <li>Ăn nhiều rau củ quả, ưu tiên thực phẩm giàu chất xơ</li>
                      <li>Giảm tinh bột, đường và chất béo bão hòa</li>
                      <li>Tăng cường hoạt động thể chất, ít nhất 30 phút mỗi ngày</li>
                      <li>Kết hợp tập cardio và tập luyện sức mạnh</li>
                      <li>Uống nhiều nước và hạn chế đồ uống có cồn, có đường</li>
                    </ul>'
      );
    } else {
      return array(
        'category' => 'beo_phi',
        'title' => 'Béo phì',
        'advice' => '<p>Bạn đang bị béo phì, cần có kế hoạch giảm cân:</p>
                    <ul>
                      <li>Tham khảo ý kiến bác sĩ hoặc chuyên gia dinh dưỡng</li>
                      <li>Giảm calo một cách an toàn (không quá 500-1000 calo/ngày)</li>
                      <li>Tăng cường rau xanh, protein nạc, thực phẩm giàu chất xơ</li>
                      <li>Hạn chế tối đa đồ ngọt, thức ăn nhanh, thực phẩm chế biến sẵn</li>
                      <li>Tập thể dục đều đặn, bắt đầu với các bài tập nhẹ nhàng rồi tăng dần</li>
                      <li>Kiểm tra thường xuyên các chỉ số sức khỏe khác (huyết áp, đường huyết)</li>
                      <li>Thiết lập mục tiêu giảm cân thực tế (0.5-1kg/tuần)</li>
                    </ul>'
      );
    }
  }

  
  function getBloodPressureAdvice($bloodPressure) {
    if(empty($bloodPressure)) return null;
    
    $bp = explode('/', $bloodPressure);
    if(count($bp) != 2) return null;
    
    $systolic = intval($bp[0]);
    $diastolic = intval($bp[1]);
    
    if($systolic >= 140 || $diastolic >= 90) {
      return array(
        'category' => 'cao_huyet_ap',
        'title' => 'Cao huyết áp',
        'advice' => '<p>Bạn có chỉ số huyết áp cao, cần:</p>
                    <ul>
                      <li>Tham khảo ý kiến bác sĩ ngay</li>
                      <li>Giảm lượng muối trong khẩu phần ăn (dưới 5g/ngày)</li>
                      <li>Tăng cường rau xanh, trái cây, ngũ cốc nguyên hạt</li>
                      <li>Giảm đồ uống có cồn, caffeine</li>
                      <li>Duy trì cân nặng hợp lý</li>
                      <li>Tập thể dục đều đặn với cường độ vừa phải</li>
                      <li>Quản lý stress hiệu quả qua thư giãn, yoga, thiền</li>
                      <li>Theo dõi huyết áp thường xuyên</li>
                    </ul>'
      );
    } else if($systolic >= 130 || $diastolic >= 85) {
      return array(
        'category' => 'tien_cao_huyet_ap',
        'title' => 'Tiền cao huyết áp',
        'advice' => '<p>Bạn có dấu hiệu tiền cao huyết áp, cần chú ý:</p>
                    <ul>
                      <li>Giảm lượng muối trong chế độ ăn</li>
                      <li>Ăn nhiều rau xanh, trái cây</li>
                      <li>Hạn chế thực phẩm chế biến sẵn</li>
                      <li>Tập thể dục đều đặn 30 phút mỗi ngày</li>
                      <li>Duy trì cân nặng hợp lý</li>
                      <li>Giảm stress và lo âu</li>
                      <li>Kiểm tra huyết áp định kỳ</li>
                    </ul>'
      );
    } else if($systolic <= 90 || $diastolic <= 60) {
      return array(
        'category' => 'ha_thap',
        'title' => 'Huyết áp thấp',
        'advice' => '<p>Bạn có huyết áp thấp, cần lưu ý:</p>
                    <ul>
                      <li>Uống đủ nước (8-10 cốc mỗi ngày)</li>
                      <li>Tăng lượng muối vừa phải trong khẩu phần ăn</li>
                      <li>Ăn nhiều bữa nhỏ trong ngày</li>
                      <li>Tránh đứng lên đột ngột</li>
                      <li>Hạn chế đồ uống có cồn</li>
                      <li>Mang tất áp lực nếu cần thiết</li>
                      <li>Tham khảo ý kiến bác sĩ nếu có triệu chứng chóng mặt, ngất xỉu</li>
                    </ul>'
      );
    } else {
      return array(
        'category' => 'ha_binh_thuong',
        'title' => 'Huyết áp bình thường',
        'advice' => '<p>Huyết áp của bạn ở mức bình thường, hãy duy trì:</p>
                    <ul>
                      <li>Duy trì chế độ ăn ít muối, nhiều rau xanh</li>
                      <li>Tập thể dục đều đặn</li>
                      <li>Hạn chế đồ uống có cồn, caffeine</li>
                      <li>Kiểm tra huyết áp định kỳ</li>
                    </ul>'
      );
    }
  }

  
  function getBloodSugarAdvice($bloodSugar) {
    if(empty($bloodSugar)) return null;
    
    if($bloodSugar > 7.0) {
      return array(
        'category' => 'duong_huyet_cao',
        'title' => 'Đường huyết cao',
        'advice' => '<p>Bạn có chỉ số đường huyết cao, cần:</p>
                    <ul>
                      <li>Tham khảo ý kiến bác sĩ ngay</li>
                      <li>Giảm đáng kể lượng đường, carbohydrate tinh chế</li>
                      <li>Ưu tiên carbohydrate phức hợp (ngũ cốc nguyên hạt, rau)</li>
                      <li>Tăng cường protein nạc và chất béo lành mạnh</li>
                      <li>Tập thể dục đều đặn, ít nhất 150 phút/tuần</li>
                      <li>Duy trì cân nặng hợp lý</li>
                      <li>Theo dõi đường huyết thường xuyên</li>
                      <li>Cân nhắc kiểm tra HbA1c</li>
                    </ul>'
      );
    } else if($bloodSugar > 6.1) {
      return array(
        'category' => 'tien_tieu_duong',
        'title' => 'Tiền tiểu đường',
        'advice' => '<p>Bạn có dấu hiệu tiền tiểu đường, cần chú ý:</p>
                    <ul>
                      <li>Giảm đường và carbohydrate tinh chế</li>
                      <li>Ăn nhiều rau xanh, protein nạc</li>
                      <li>Chia nhỏ bữa ăn trong ngày</li>
                      <li>Tập thể dục đều đặn, 30 phút mỗi ngày</li>
                      <li>Giảm cân nếu thừa cân/béo phì</li>
                      <li>Kiểm tra đường huyết định kỳ</li>
                    </ul>'
      );
    } else {
      return array(
        'category' => 'duong_huyet_binh_thuong',
        'title' => 'Đường huyết bình thường',
        'advice' => '<p>Đường huyết của bạn ở mức bình thường, hãy duy trì:</p>
                    <ul>
                      <li>Duy trì chế độ ăn cân bằng, hạn chế đường tinh luyện</li>
                      <li>Ưu tiên carbohydrate phức hợp và thực phẩm giàu chất xơ</li>
                      <li>Tập thể dục đều đặn</li>
                      <li>Kiểm tra đường huyết định kỳ hàng năm</li>
                    </ul>'
      );
    }
  }

  
  if(isset($_POST['save_medical_history'])) {
    $error_medical = array();
    $success_medical = array();
    $showMess_medical = false;
    
    $maNhanVien = $_POST['maNhanVien_medical'];
    $tenBenh = $_POST['tenBenh'];
    $moTa = $_POST['moTa'];
    $ngayPhatHien = $_POST['ngayPhatHien'];
    $tinhTrang = $_POST['tinhTrang'];
    $ghiChu = $_POST['ghiChu_medical'];
    
    if(empty($tenBenh))
      $error_medical['tenBenh'] = 'error';
    if(empty($ngayPhatHien))
      $error_medical['ngayPhatHien'] = 'error';
    if($tinhTrang == 'chon')
      $error_medical['tinhTrang'] = 'error';
    
    
    if(!$isAdmin && !$isHR && $maNhanVien != $currentMaNV) {
      $error_medical['permission'] = 'error';
    }
    
    if(!$error_medical) {
      $showMess_medical = true;
      $ngayPhatHienDB = formatDateForDB($ngayPhatHien);
      $ngayTao = date('d-m-Y');
      
      
      $prefix_tsb = "TSB";
      $queryMaxIDTSB = "SELECT MAX(MaTSB) as maxid FROM TienSuBenh WHERE MaTSB LIKE '$prefix_tsb%'";
      $resultMaxIDTSB = mysqli_query($conn, $queryMaxIDTSB);
      $rowMaxIDTSB = mysqli_fetch_assoc($resultMaxIDTSB);
      $maxIDTSB = $rowMaxIDTSB['maxid'];
      
      if ($maxIDTSB) {
        $number = intval(substr($maxIDTSB, strlen($prefix_tsb)));
        $number++;
        $maTSB = $prefix_tsb . str_pad($number, 3, '0', STR_PAD_LEFT);
      } else {
        $maTSB = $prefix_tsb . "001";
      }
      
      
      $insert = "INSERT INTO TienSuBenh(MaTSB, MaNV, TenBenh, MoTa, NgayPhatHien, TinhTrang, GhiChu, NgayTao) 
                VALUES('$maTSB', '$maNhanVien', '$tenBenh', " . 
                (!empty($moTa) ? "'$moTa'" : "NULL") . ", '$ngayPhatHienDB', '$tinhTrang', " . 
                (!empty($ghiChu) ? "'$ghiChu'" : "NULL") . ", '$ngayTao')";
      
      $result = mysqli_query($conn, $insert);
      
      if($result) {
        $success_medical['success'] = 'Thêm tiền sử bệnh thành công';
        echo '<script>setTimeout("window.location=\'suckhoe.php?p=health&a=health-info\'",1000);</script>';
      } else {
        $error_medical['db'] = 'Lỗi khi thêm tiền sử bệnh: ' . mysqli_error($conn);
      }
    }
  }

  
  if(isset($_POST['save'])) {
    
    $error = array();
    $success = array();
    $showMess = false;

    
    $maNhanVien = $_POST['maNhanVien'];
    $ngayKham = $_POST['ngayKham'];
    $chieuCao = $_POST['chieuCao'];
    $canNang = $_POST['canNang'];
    $nhomMau = $_POST['nhomMau'];
    $huyetAp = $_POST['huyetAp'];
    $duongHuyet = $_POST['duongHuyet'];
    $cholesterol = $_POST['cholesterol'];
    $triglyceride = $_POST['triglyceride'];
    $hdl = $_POST['hdl'];
    $ldl = $_POST['ldl'];
    $ketLuanBS = $_POST['ketLuanBS'];
    $ghiChu = $_POST['ghiChu'];

    
    if(empty($ngayKham))
      $error['ngayKham'] = 'error';
    if(empty($chieuCao) || !is_numeric($chieuCao))
      $error['chieuCao'] = 'error';
    if(empty($canNang) || !is_numeric($canNang))
      $error['canNang'] = 'error';
    
    
    if(!$isAdmin && !$isHR && $maNhanVien != $currentMaNV) {
      $error['permission'] = 'error';
    }

    
    if(!$error) {
      $showMess = true;
      $ngayKhamDB = formatDateForDB($ngayKham);
      $ngayTao = date('d-m-Y');

      
      $chieuCaoM = $chieuCao / 100; 
      $bmi = round($canNang / ($chieuCaoM * $chieuCaoM), 2);
      
      
      $queryTienSu = "SELECT * FROM TienSuBenh WHERE MaNV = '$maNhanVien'";
      $resultTienSu = mysqli_query($conn, $queryTienSu);
      $tienSuBenh = array();
      while($rowTienSu = mysqli_fetch_array($resultTienSu)) {
        $tienSuBenh[] = $rowTienSu;
      }
      
      
      $diemRuiRo = calculateRiskScore(
        $userAge, 
        $currentGioiTinh, 
        $bmi, 
        $huyetAp, 
        $duongHuyet, 
        $cholesterol, 
        $triglyceride, 
        $tienSuBenh
      );
      
      
      $mucDoRuiRo = getRiskLevel($diemRuiRo);

      
      $insert = "INSERT INTO SucKhoe(MaSK, MaNV, NgayKham, ChieuCao, CanNang, NhomMau, HuyetAp, DuongHuyet, 
                                    Cholesterol, Triglyceride, HDL, LDL, DiemRuiRo, MucDoRuiRo, KetLuanBS, GhiChu, NgayTao) 
                VALUES('$maSucKhoe', '$maNhanVien', '$ngayKhamDB', '$chieuCao', '$canNang', " . 
                (!empty($nhomMau) ? "'$nhomMau'" : "NULL") . ", " . 
                (!empty($huyetAp) ? "'$huyetAp'" : "NULL") . ", " . 
                (!empty($duongHuyet) ? "'$duongHuyet'" : "NULL") . ", " . 
                (!empty($cholesterol) ? "'$cholesterol'" : "NULL") . ", " . 
                (!empty($triglyceride) ? "'$triglyceride'" : "NULL") . ", " . 
                (!empty($hdl) ? "'$hdl'" : "NULL") . ", " . 
                (!empty($ldl) ? "'$ldl'" : "NULL") . ", " . 
                "'$diemRuiRo', '$mucDoRuiRo', " . 
                (!empty($ketLuanBS) ? "'$ketLuanBS'" : "NULL") . ", " . 
                (!empty($ghiChu) ? "'$ghiChu'" : "NULL") . ", '$ngayTao')";
      
      $result = mysqli_query($conn, $insert);
      
      if($result) {
        $success['success'] = 'Thêm thông tin sức khỏe thành công';
        
        
        if($mucDoRuiRo == "Cao") {
          
          $prefix_tb = "TB";
          $queryMaxIDTB = "SELECT MAX(MaTB) as maxid FROM ThongBaoSucKhoe WHERE MaTB LIKE '$prefix_tb%'";
          $resultMaxIDTB = mysqli_query($conn, $queryMaxIDTB);
          $rowMaxIDTB = mysqli_fetch_assoc($resultMaxIDTB);
          $maxIDTB = $rowMaxIDTB['maxid'];
          
          if ($maxIDTB) {
            $number = intval(substr($maxIDTB, strlen($prefix_tb)));
            $number++;
            $maTB = $prefix_tb . str_pad($number, 3, '0', STR_PAD_LEFT);
          } else {
            $maTB = $prefix_tb . "001";
          }
          
          
          $noiDungCanhBao = "Kết quả khám sức khỏe của bạn ngày " . date('d/m/Y', strtotime($ngayKham)) . " cho thấy bạn có chỉ số rủi ro cao. Vui lòng tham khảo ý kiến bác sĩ.";
          
          
          $insertTB = "INSERT INTO ThongBaoSucKhoe(MaTB, MaNV, MaSK, LoaiTB, NoiDung, DaDoc, NgayTao) 
                       VALUES('$maTB', '$maNhanVien', '$maSucKhoe', 'Cảnh báo', '$noiDungCanhBao', 0, '$ngayTao')";
          mysqli_query($conn, $insertTB);
        }
        
        
        $queryMaxID = "SELECT MAX(MaSK) as maxid FROM SucKhoe WHERE MaSK LIKE '$prefix%'";
        $resultMaxID = mysqli_query($conn, $queryMaxID);
        $rowMaxID = mysqli_fetch_assoc($resultMaxID);
        $maxID = $rowMaxID['maxid'];
        $number = intval(substr($maxID, strlen($prefix)));
        $number++;
        $maSucKhoe = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
        
        echo '<script>setTimeout("window.location=\'suckhoe.php?p=health&a=health-info\'",1000);</script>';
      } else {
        $error['db'] = 'Lỗi khi thêm thông tin sức khỏe: ' . mysqli_error($conn);
      }
    }
  }

  
  $arrNhanVien = array();
  if($isAdmin || $isHR) {
    $queryNhanVien = "SELECT MaNV, Hoten FROM NhanVien ORDER BY Hoten ASC";
    $resultNhanVien = mysqli_query($conn, $queryNhanVien);
    while($rowNhanVien = mysqli_fetch_array($resultNhanVien)) {
      $arrNhanVien[] = $rowNhanVien;
    }
  }

  
  $queryLichSu = "SELECT * FROM SucKhoe WHERE MaNV = '$selectedMaNV' ORDER BY NgayKham DESC";
  $resultLichSu = mysqli_query($conn, $queryLichSu);
  $arrLichSu = array();
  while($rowLichSu = mysqli_fetch_array($resultLichSu)) {
    $arrLichSu[] = $rowLichSu;
  }
  
  
  $queryThongBao = "SELECT * FROM ThongBaoSucKhoe WHERE MaNV = '$selectedMaNV' AND DaDoc = 0 ORDER BY NgayTao DESC";
  $resultThongBao = mysqli_query($conn, $queryThongBao);
  $arrThongBao = array();
  while($rowThongBao = mysqli_fetch_array($resultThongBao)) {
    $arrThongBao[] = $rowThongBao;
  }
  
  
  if(isset($_GET['read']) && !empty($_GET['read'])) {
    $maTB = $_GET['read'];
    $updateTB = "UPDATE ThongBaoSucKhoe SET DaDoc = 1, NgayDoc = '".date('d-m-Y')."' WHERE MaTB = '$maTB'";
    mysqli_query($conn, $updateTB);
    echo '<script>window.location=\'suckhoe.php?p=health&a=health-info\'</script>';
  }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Thông tin sức khỏe</h1>
    <ol class="breadcrumb">
      <li><a href="index.php?p=index&a=statistic"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
      <li><a href="danhsachnhanvien.php?p=staff&a=list-staff">Nhân viên</a></li>
      <li class="active">Thông tin sức khỏe</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Thông báo sức khỏe -->
    <?php if(count($arrThongBao) > 0): ?>
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-bell"></i> Thông báo sức khỏe</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <div class="box-body">
            <?php foreach($arrThongBao as $thongBao): ?>
              <div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true" onclick="window.location='suckhoe.php?p=health&a=health-info&read=<?php echo $thongBao['MaTB']; ?>'">×</button>
                <h4><i class="icon fa fa-warning"></i> <?php echo $thongBao['LoaiTB']; ?>!</h4>
                <?php echo $thongBao['NoiDung']; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="row">
      <!-- Thông tin sức khỏe -->
      <div class="col-md-8">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Thêm thông tin sức khỏe</h3> &emsp;
            <small>Những ô nhập có dấu <span style="color: red;">*</span> là bắt buộc</small>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <?php 
              
              if(isset($error['permission'])) {
                echo "<div class='alert alert-warning alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Thông báo!</h4>";
                echo "Bạn <b> không có quyền </b> thêm thông tin sức khỏe cho nhân viên khác.";
                echo "</div>";
              }
            ?>

            <?php 
              
              if(isset($success) && $showMess == true) {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
                foreach ($success as $suc) {
                  echo $suc . "<br/>";
                }
                echo "</div>";
              }
            ?>

            <?php 
              
              if(isset($error['db'])) {
                echo "<div class='alert alert-danger alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                echo $error['db'];
                echo "</div>";
              }
            ?>

            <form action="" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Mã sức khỏe: </label>
                    <input type="text" class="form-control" name="maSucKhoe" value="<?php echo $maSucKhoe; ?>" readonly>
                  </div>

                  <div class="form-group">
                    <?php if($isAdmin || $isHR): ?>
                      <label>Nhân viên: </label>
                      <select class="form-control" name="maNhanVien">
                        <?php 
                          foreach ($arrNhanVien as $nv) {
                            $selected = ($nv['MaNV'] == $selectedMaNV) ? 'selected' : '';
                            echo "<option value='".$nv['MaNV']."' ".$selected.">".$nv['Hoten']." (".$nv['MaNV'].")</option>";
                          }
                        ?>
                      </select>
                    <?php else: ?>
                      <label>Nhân viên: </label>
                      <input type="text" class="form-control" value="<?php echo $currentHoTen; ?>" readonly>
                      <input type="hidden" name="maNhanVien" value="<?php echo $currentMaNV; ?>">
                    <?php endif; ?>
                  </div>

                  <div class="form-group">
                    <label>Ngày khám <span style="color: red;">*</span>: </label>
                    <input type="date" class="form-control" name="ngayKham" value="<?php echo isset($_POST['ngayKham']) ? $_POST['ngayKham'] : date('Y-m-d'); ?>">
                    <small style="color: red;"><?php if(isset($error['ngayKham'])) echo "Vui lòng chọn ngày khám"; ?></small>
                  </div>

                  <div class="form-group">
                    <label>Chiều cao (cm) <span style="color: red;">*</span>: </label>
                    <input type="number" class="form-control" placeholder="Nhập chiều cao (cm)" name="chieuCao" value="<?php echo isset($_POST['chieuCao']) ? $_POST['chieuCao'] : ''; ?>" step="0.1" min="0">
                    <small style="color: red;"><?php if(isset($error['chieuCao'])) echo "Chiều cao không hợp lệ"; ?></small>
                  </div>

                  <div class="form-group">
                    <label>Cân nặng (kg) <span style="color: red;">*</span>: </label>
                    <input type="number" class="form-control" placeholder="Nhập cân nặng (kg)" name="canNang" value="<?php echo isset($_POST['canNang']) ? $_POST['canNang'] : ''; ?>" step="0.1" min="0">
                    <small style="color: red;"><?php if(isset($error['canNang'])) echo "Cân nặng không hợp lệ"; ?></small>
                  </div>

                  <div class="form-group">
                    <label>Nhóm máu: </label>
                    <select class="form-control" name="nhomMau">
                      <option value="">--- Chọn nhóm máu ---</option>
                      <option value="A" <?php echo (isset($_POST['nhomMau']) && $_POST['nhomMau'] == 'A') ? 'selected' : ''; ?>>A</option>
                      <option value="B" <?php echo (isset($_POST['nhomMau']) && $_POST['nhomMau'] == 'B') ? 'selected' : ''; ?>>B</option>
                      <option value="AB" <?php echo (isset($_POST['nhomMau']) && $_POST['nhomMau'] == 'AB') ? 'selected' : ''; ?>>AB</option>
                      <option value="O" <?php echo (isset($_POST['nhomMau']) && $_POST['nhomMau'] == 'O') ? 'selected' : ''; ?>>O</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Huyết áp (mmHg): </label>
                    <input type="text" class="form-control" placeholder="Nhập huyết áp (ví dụ: 120/80)" name="huyetAp" value="<?php echo isset($_POST['huyetAp']) ? $_POST['huyetAp'] : ''; ?>">
                  </div>

                  <div class="form-group">
                    <label>Đường huyết (mmol/L): </label>
                    <input type="number" class="form-control" placeholder="Nhập chỉ số đường huyết" name="duongHuyet" value="<?php echo isset($_POST['duongHuyet']) ? $_POST['duongHuyet'] : ''; ?>" step="0.1" min="0">
                  </div>
                  
                  <div class="form-group">
                    <label>Cholesterol tổng (mmol/L): </label>
                    <input type="number" class="form-control" placeholder="Nhập chỉ số Cholesterol" name="cholesterol" value="<?php echo isset($_POST['cholesterol']) ? $_POST['cholesterol'] : ''; ?>" step="0.1" min="0">
                  </div>
                  
                  <div class="form-group">
                    <label>Triglyceride (mmol/L): </label>
                    <input type="number" class="form-control" placeholder="Nhập chỉ số Triglyceride" name="triglyceride" value="<?php echo isset($_POST['triglyceride']) ? $_POST['triglyceride'] : ''; ?>" step="0.1" min="0">
                  </div>
                  
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>HDL (mmol/L): </label>
                        <input type="number" class="form-control" placeholder="HDL" name="hdl" value="<?php echo isset($_POST['hdl']) ? $_POST['hdl'] : ''; ?>" step="0.1" min="0">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>LDL (mmol/L): </label>
                        <input type="number" class="form-control" placeholder="LDL" name="ldl" value="<?php echo isset($_POST['ldl']) ? $_POST['ldl'] : ''; ?>" step="0.1" min="0">
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Kết luận của bác sĩ: </label>
                    <textarea class="form-control" name="ketLuanBS" rows="2" placeholder="Nhập kết luận của bác sĩ"><?php echo isset($_POST['ketLuanBS']) ? $_POST['ketLuanBS'] : ''; ?></textarea>
                  </div>

                  <div class="form-group">
                    <label>Ghi chú: </label>
                    <textarea class="form-control" name="ghiChu" rows="2" placeholder="Nhập ghi chú"><?php echo isset($_POST['ghiChu']) ? $_POST['ghiChu'] : ''; ?></textarea>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary" name="save"><i class="fa fa-plus"></i> Thêm thông tin</button>
            </form>
          </div>
        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->
      
      <!-- Tiền sử bệnh -->
      <div class="col-md-4">
        <div class="box box-warning">
          <div class="box-header with-border">
            <h3 class="box-title">Tiền sử bệnh</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <div class="box-body">
            <?php 
              
              if(isset($error_medical['permission'])) {
                echo "<div class='alert alert-warning alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Thông báo!</h4>";
                echo "Bạn <b> không có quyền </b> thêm tiền sử bệnh cho nhân viên khác.";
                echo "</div>";
              }
            ?>

            <?php 
              
              if(isset($success_medical) && $showMess_medical == true) {
                echo "<div class='alert alert-success alert-dismissible'>";
                echo "<h4><i class='icon fa fa-check'></i> Thành công!</h4>";
                foreach ($success_medical as $suc) {
                  echo $suc . "<br/>";
                }
                echo "</div>";
              }
            ?>

            <?php 
              
              if(isset($error_medical['db'])) {
                echo "<div class='alert alert-danger alert-dismissible'>";
                echo "<h4><i class='icon fa fa-ban'></i> Lỗi!</h4>";
                echo $error_medical['db'];
                echo "</div>";
              }
            ?>
            
            <form action="" method="POST">
              <?php if($isAdmin || $isHR): ?>
                <input type="hidden" name="maNhanVien_medical" value="<?php echo $selectedMaNV; ?>">
              <?php else: ?>
                <input type="hidden" name="maNhanVien_medical" value="<?php echo $currentMaNV; ?>">
              <?php endif; ?>
              
              <div class="form-group">
                <label>Tên bệnh <span style="color: red;">*</span>: </label>
                <input type="text" class="form-control" placeholder="Nhập tên bệnh" name="tenBenh">
                <small style="color: red;"><?php if(isset($error_medical['tenBenh'])) echo "Tên bệnh không được để trống"; ?></small>
              </div>
              
              <div class="form-group">
                <label>Mô tả: </label>
                <textarea class="form-control" name="moTa" rows="2" placeholder="Mô tả chi tiết"></textarea>
              </div>
              
              <div class="form-group">
                <label>Ngày phát hiện <span style="color: red;">*</span>: </label>
                <input type="date" class="form-control" name="ngayPhatHien" value="<?php echo date('Y-m-d'); ?>">
                <small style="color: red;"><?php if(isset($error_medical['ngayPhatHien'])) echo "Vui lòng chọn ngày phát hiện"; ?></small>
              </div>
              
              <div class="form-group">
                <label>Tình trạng <span style="color: red;">*</span>: </label>
                <select class="form-control" name="tinhTrang">
                  <option value="chon">--- Chọn tình trạng ---</option>
                  <option value="Đang điều trị">Đang điều trị</option>
                  <option value="Đã khỏi">Đã khỏi</option>
                </select>
                <small style="color: red;"><?php if(isset($error_medical['tinhTrang'])) echo "Vui lòng chọn tình trạng"; ?></small>
              </div>
              
              <div class="form-group">
                <label>Ghi chú: </label>
                <textarea class="form-control" name="ghiChu_medical" rows="2" placeholder="Nhập ghi chú"></textarea>
              </div>
              
              <button type="submit" class="btn btn-warning" name="save_medical_history"><i class="fa fa-plus"></i> Thêm tiền sử bệnh</button>
            </form>
            
            <hr>
            
            <h4>Danh sách tiền sử bệnh</h4>
            <?php if(count($arrTienSuBenh) > 0): ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Tên bệnh</th>
                      <th>Ngày phát hiện</th>
                      <th>Tình trạng</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($arrTienSuBenh as $tienSuBenh): ?>
                      <tr>
                        <td><?php echo $tienSuBenh['TenBenh']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime(formatDateFromDB($tienSuBenh['NgayPhatHien']))); ?></td>
                        <td>
                          <?php if($tienSuBenh['TinhTrang'] == 'Đang điều trị'): ?>
                            <span class="label label-warning">Đang điều trị</span>
                          <?php else: ?>
                            <span class="label label-success">Đã khỏi</span>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p>Chưa có thông tin tiền sử bệnh.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <!-- /.row -->

    <!-- Lịch sử thông tin sức khỏe -->
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Lịch sử thông tin sức khỏe</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
            </div>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped dataTable">
                <thead>
                  <tr>
                    <th>STT</th>
                    <th>Ngày khám</th>
                    <th>Chiều cao (cm)</th>
                    <th>Cân nặng (kg)</th>
                    <th>BMI</th>
                    <th>Nhóm máu</th>
                    <th>Huyết áp</th>
                    <th>Đường huyết</th>
                    <th>Cholesterol</th>
                    <th>Mức độ rủi ro</th>
                    <th>Chi tiết</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    $count = 1;
                    foreach($arrLichSu as $lichSu) {
                      echo "<tr>";
                      echo "<td>".$count++."</td>";
                      echo "<td>".date('d/m/Y', strtotime(formatDateFromDB($lichSu['NgayKham'])))."</td>";
                      echo "<td>".$lichSu['ChieuCao']."</td>";
                      echo "<td>".$lichSu['CanNang']."</td>";
                      
                      
                      $chieuCaoM = $lichSu['ChieuCao'] / 100; 
                      $bmi = round($lichSu['CanNang'] / ($chieuCaoM * $chieuCaoM), 2);
                      
                      
                      $bmiStatus = "";
                      $bmiClass = "";
                      if($bmi < 18.5) {
                        $bmiStatus = "Thiếu cân";
                        $bmiClass = "text-warning";
                      } else if($bmi < 25) {
                        $bmiStatus = "Bình thường";
                        $bmiClass = "text-success";
                      } else if($bmi < 30) {
                        $bmiStatus = "Thừa cân";
                        $bmiClass = "text-warning";
                      } else {
                        $bmiStatus = "Béo phì";
                        $bmiClass = "text-danger";
                      }
                      
                      echo "<td><span class='".$bmiClass."'>".$bmi." (".$bmiStatus.")</span></td>";
                      echo "<td>".$lichSu['NhomMau']."</td>";
                      
                      
                      $bpClass = "";
                      if(!empty($lichSu['HuyetAp'])) {
                        $bp = explode('/', $lichSu['HuyetAp']);
                        if(count($bp) == 2) {
                          $systolic = intval($bp[0]);
                          $diastolic = intval($bp[1]);
                          
                          if($systolic >= 140 || $diastolic >= 90) {
                            $bpClass = "text-danger"; 
                          } else if($systolic >= 130 || $diastolic >= 85) {
                            $bpClass = "text-warning"; 
                          } else if($systolic <= 90 || $diastolic <= 60) {
                            $bpClass = "text-info"; 
                          } else {
                            $bpClass = "text-success"; 
                          }
                        }
                      }
                      echo "<td><span class='".$bpClass."'>".$lichSu['HuyetAp']."</span></td>";
                      
                      
                      $bsClass = "";
                      if(!empty($lichSu['DuongHuyet'])) {
                        if($lichSu['DuongHuyet'] > 7.0) {
                          $bsClass = "text-danger"; 
                        } else if($lichSu['DuongHuyet'] > 6.1) {
                          $bsClass = "text-warning"; 
                        } else {
                          $bsClass = "text-success"; 
                        }
                      }
                      echo "<td><span class='".$bsClass."'>".$lichSu['DuongHuyet']."</span></td>";
                      
                      
                      $cholClass = "";
                      if(!empty($lichSu['Cholesterol'])) {
                        if($lichSu['Cholesterol'] > 6.2) {
                          $cholClass = "text-danger"; 
                        } else if($lichSu['Cholesterol'] > 5.2) {
                          $cholClass = "text-warning"; 
                        } else {
                          $cholClass = "text-success"; 
                        }
                      }
                      echo "<td><span class='".$cholClass."'>".$lichSu['Cholesterol']."</span></td>";
                      
                      
                      $riskClass = "";
                      if($lichSu['MucDoRuiRo'] == "Cao") {
                        $riskClass = "label-danger";
                      } else if($lichSu['MucDoRuiRo'] == "Trung bình") {
                        $riskClass = "label-warning";
                      } else {
                        $riskClass = "label-success";
                      }
                      echo "<td><span class='label ".$riskClass."'>".$lichSu['MucDoRuiRo']."</span></td>";
                      
                      echo "<td>
                              <button type='button' class='btn btn-info btn-sm' data-toggle='modal' data-target='#modal-".$lichSu['MaSK']."'>
                                <i class='fa fa-eye'></i> Xem
                              </button>
                            </td>";
                      echo "</tr>";
                      
                      
                      echo "<div class='modal fade' id='modal-".$lichSu['MaSK']."'>
                              <div class='modal-dialog modal-lg'>
                                <div class='modal-content'>
                                  <div class='modal-header'>
                                    <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                                      <span aria-hidden='true'>&times;</span></button>
                                    <h4 class='modal-title'>Chi tiết kết quả sức khỏe ngày ".date('d/m/Y', strtotime(formatDateFromDB($lichSu['NgayKham'])))."</h4>
                                  </div>
                                  <div class='modal-body'>
                                    <div class='row'>
                                      <div class='col-md-6'>
                                        <h4>Thông tin cơ bản</h4>
                                        <table class='table table-bordered'>
                                          <tr>
                                            <th style='width: 150px;'>Chiều cao</th>
                                            <td>".$lichSu['ChieuCao']." cm</td>
                                          </tr>
                                          <tr>
                                            <th>Cân nặng</th>
                                            <td>".$lichSu['CanNang']." kg</td>
                                          </tr>
                                          <tr>
                                            <th>BMI</th>
                                            <td><span class='".$bmiClass."'>".$bmi." (".$bmiStatus.")</span></td>
                                          </tr>
                                          <tr>
                                            <th>Nhóm máu</th>
                                            <td>".$lichSu['NhomMau']."</td>
                                          </tr>
                                        </table>
                                        
                                        <h4>Thông số máu</h4>
                                        <table class='table table-bordered'>
                                          <tr>
                                            <th style='width: 150px;'>Huyết áp</th>
                                            <td><span class='".$bpClass."'>".$lichSu['HuyetAp']." mmHg</span></td>
                                          </tr>
                                          <tr>
                                            <th>Đường huyết</th>
                                            <td><span class='".$bsClass."'>".$lichSu['DuongHuyet']." mmol/L</span></td>
                                          </tr>
                                          <tr>
                                            <th>Cholesterol</th>
                                            <td><span class='".$cholClass."'>".$lichSu['Cholesterol']." mmol/L</span></td>
                                          </tr>
                                          <tr>
                                            <th>Triglyceride</th>
                                            <td>".$lichSu['Triglyceride']." mmol/L</td>
                                          </tr>
                                          <tr>
                                            <th>HDL</th>
                                            <td>".$lichSu['HDL']." mmol/L</td>
                                          </tr>
                                          <tr>
                                            <th>LDL</th>
                                            <td>".$lichSu['LDL']." mmol/L</td>
                                          </tr>
                                        </table>
                                        
                                        <h4>Đánh giá rủi ro</h4>
                                        <table class='table table-bordered'>
                                          <tr>
                                            <th style='width: 150px;'>Điểm rủi ro</th>
                                            <td>".$lichSu['DiemRuiRo']." điểm</td>
                                          </tr>
                                          <tr>
                                            <th>Mức độ rủi ro</th>
                                            <td><span class='label ".$riskClass."'>".$lichSu['MucDoRuiRo']."</span></td>
                                          </tr>
                                        </table>
                                      </div>
                                      
                                      <div class='col-md-6'>";
                                      
                                      
                                      $bmiAdvice = getBMIAdvice($bmi);
                                      echo "<div class='box box-solid box-primary'>
                                              <div class='box-header with-border'>
                                                <h3 class='box-title'>Gợi ý dựa trên chỉ số BMI: ".$bmiAdvice['title']."</h3>
                                              </div>
                                              <div class='box-body'>
                                                ".$bmiAdvice['advice']."
                                              </div>
                                            </div>";
                                      
                                      
                                      if(!empty($lichSu['HuyetAp'])) {
                                        $bpAdvice = getBloodPressureAdvice($lichSu['HuyetAp']);
                                        if($bpAdvice) {
                                          echo "<div class='box box-solid box-info'>
                                                  <div class='box-header with-border'>
                                                    <h3 class='box-title'>Gợi ý về huyết áp: ".$bpAdvice['title']."</h3>
                                                  </div>
                                                  <div class='box-body'>
                                                    ".$bpAdvice['advice']."
                                                  </div>
                                                </div>";
                                        }
                                      }
                                      
                                      
                                      if(!empty($lichSu['DuongHuyet'])) {
                                        $bsAdvice = getBloodSugarAdvice($lichSu['DuongHuyet']);
                                        if($bsAdvice) {
                                          echo "<div class='box box-solid box-warning'>
                                                  <div class='box-header with-border'>
                                                    <h3 class='box-title'>Gợi ý về đường huyết: ".$bsAdvice['title']."</h3>
                                                  </div>
                                                  <div class='box-body'>
                                                    ".$bsAdvice['advice']."
                                                  </div>
                                                </div>";
                                        }
                                      }
                                      
                      echo           "</div>
                                    </div>
                                    
                                    <div class='row'>
                                      <div class='col-md-12'>
                                        <h4>Kết luận và ghi chú</h4>
                                        <table class='table table-bordered'>
                                          <tr>
                                            <th style='width: 150px;'>Kết luận bác sĩ</th>
                                            <td>".$lichSu['KetLuanBS']."</td>
                                          </tr>
                                          <tr>
                                            <th>Ghi chú</th>
                                            <td>".$lichSu['GhiChu']."</td>
                                          </tr>
                                        </table>
                                      </div>
                                    </div>
                                  </div>
                                  <div class='modal-footer'>
                                    <button type='button' class='btn btn-default pull-left' data-dismiss='modal'>Đóng</button>
                                    <button type='button' class='btn btn-primary' onclick='window.print();'>In kết quả</button>
                                  </div>
                                </div>
                              </div>
                            </div>";
                    }
                  ?>
                </tbody>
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

<?php
  
  include('../layouts/footer.php');
} else {
  
  header('Location: login.php');
  exit;
}
?>