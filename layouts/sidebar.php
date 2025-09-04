<?php     
    // get active sidebar
    if(isset($_GET['p']) && isset($_GET['a']))
    {
        $p = $_GET['p'];
        $a = $_GET['a'];
    }
    
    // Lấy thông tin chức vụ từ bảng taikhoan
    $MaChucVu = isset($row_acc['MaChucVu']) ? $row_acc['MaChucVu'] : '';
    $is_ad = ($MaChucVu == 'ad');
    
    // Lấy thông tin phòng ban từ CSDL
    $phongban = '';
    if(isset($row_acc['MaNV'])) {
        // Giả sử có một bảng 'nhanvien' liên kết MaNV với MaPb
        $maNV = $row_acc['MaNV'];
        $sql_phongban = "SELECT pb.TenPhongBan 
                         FROM phongban pb 
                         INNER JOIN nhanvien nv ON pb.MaPb = nv.MaPb 
                         WHERE nv.MaNV = '$maNV'";
        $query_phongban = mysqli_query($conn, $sql_phongban);
        
        if($query_phongban && mysqli_num_rows($query_phongban) > 0) {
            $row_phongban = mysqli_fetch_assoc($query_phongban);
            $phongban = $row_phongban['TenPhongBan'];
        }
    }
?>

<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">
    <!-- Sidebar user panel -->
    <form action="#" method="get" class="sidebar-form">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Tìm kiếm...">
        <span class="input-group-btn">
              <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
              </button>
            </span>
      </div>
    </form>


    <!-- // chưa sửa tổng quan -->
    <ul class="sidebar-menu" data-widget="tree">
      <li>
        <a href="index.php">
          <i class="fa fa-home"></i> <span>Trang chủ</span>
        </a>
      </li>
      <li class="<?php if($p == 'index') echo 'active'; ?> treeview">
        <a href="#">
          <i class="fa fa-dashboard"></i> <span>Tổng quan</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php if($a == 'statistic') echo 'active'; ?>"><a href="thongketongquan.php?p=index&a=statistic"><i class="fa fa-circle-o"></i> Thống kê tổng quan</a></li>
          <?php if($is_ad || $phongban == 'Nhân sự' || $phongban == 'HR' || $phongban == 'Kế toán' || $phongban == 'Tài chính'): ?>
          <li class="<?php if($a == 'nhanvien') echo 'active'; ?>"><a a href="thongkechamcong.php"><i class="fa fa-circle-o"></i> Thống kê chấm công</a></li>
          <?php endif; ?>
          <?php if($is_ad || $phongban == 'Kế toán' || $phongban == 'Tài chính'): ?>
          <li class="<?php if(($p == 'index') && ($a == 'taikhoan')) echo 'active'; ?>"><a href="thongkeluong.php"><i class="fa fa-circle-o"></i> Thống kê lương</a></li>
          <?php endif; ?>
        </ul>
      </li>
      
      
      <li class="<?php if($p == 'staff') echo 'active'; ?> treeview">
        <a href="#">
          <i class="fa fa-users"></i>
          <span>Quản lý Nhân viên</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php if(($p == 'staff') && ($a == 'position')) echo 'active'; ?>"><a href="chucvu.php?p=staff&a=position"><i class="fa fa-circle-o"></i> Chức vụ</a></li>
          <?php if($is_ad || $phongban == 'Nhân sự' || $phongban == 'HR'): ?>
            <li class="<?php if(($p == 'staff') && ($a == 'add-staff')) echo 'active'; ?>"><a href="themnhanvien.php?p=staff&a=add-staff"><i class="fa fa-circle-o"></i> Thêm mới nhân viên</a></li>
            <li class="<?php if($p == 'contract') { echo 'active'; } ?>">
              <a href="hopdonglaodong.php?p=contract&a=list-contract">
                <i class="fa fa-file-pdf-o"></i> <span>Hợp đồng lao động</span>
              </a>
            </li>
          <?php endif; ?>
          <li class="<?php if(($p == 'staff') && ($a =='list-staff')) echo 'active'; ?>"><a href="danhsachnhanvien.php?p=staff&a=list-staff"><i class="fa fa-circle-o"></i> Danh sách nhân viên</a></li>
        </ul>
      </li>
      
      <li class="<?php if($p == 'collaborate') echo 'active'; ?> treeview">
        <a href="#">
          <i class="fa fa-files-o"></i>
          <span>Quản lý phòng ban</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
        <?php if($is_ad): ?>
          <li class="<?php if(($p == 'collaborate') && ($a =='add-collaborate')) echo 'active'; ?>"><a href="themphongban.php?p=collaborate&a=add-collaborate"><i class="fa fa-circle-o"></i> Tạo phòng ban</a></li>
        <?php endif; ?>
          <li class="<?php if(($p == 'collaborate') && ($a =='list-collaborate')) echo 'active'; ?>"><a href="danhsachphongban.php?p=collaborate&a=list-collaborate"><i class="fa fa-circle-o"></i> Danh sách phòng ban</a></li>
        </ul>
      </li>
      
      <li class="<?php if($p == 'salary') echo 'active'; ?> treeview">
        <a href="#">
          <i class="fa fa-money"></i>
          <span>Quản lý lương</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
        <?php if($is_ad || $phongban == 'Kế toán' ): ?>
          <li class="<?php if(($p == 'salary') && ($a =='salary')) echo 'active'; ?>">
            <a href="thembangluong.php?p=salary&a=salary"><i class="fa fa-circle-o"></i> Thêm bảng lương</a>
          </li>
          <li class="<?php if(($p == 'salary') && ($a =='calculator')) echo 'active'; ?>">
            <a href="tinhluongtatca.php?p=salary&a=calculator"><i class="fa fa-circle-o"></i> Tính lương</a>
          </li>
          <?php endif; ?>
          <li class="<?php if(($p == 'salary') && ($a =='list-group')) echo 'active'; ?>">
            <a href="danhsachbangluong.php?p=salary&a=list-group"><i class="fa fa-circle-o"></i> Xem bảng lương</a>
          </li>
          <?php if(!$is_ad): // Hiển thị chi tiết lương cho mọi người trừ ad ?>
          <li class="<?php if(($p == 'salary') && ($a =='detail')) echo 'active'; ?>">
            <a href="chitietluong.php?p=salary&a=detail"><i class="fa fa-circle-o"></i> Chi tiết lương</a>
          </li>
          <?php endif; ?>
        </ul>
      </li>
      
      
      <?php // Chức năng chấm công hiển thị cho tất cả người dùng ?>
      <li class="<?php if($p == 'group') echo 'active'; ?> treeview">
        <a href="#">
          <i class="fa fa-users"></i> <span>Chấm công</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">  
          <li class="<?php if(($p == 'chamcong') && ($a =='add-group')) echo 'active'; ?>"><a href="chamcong.php?p=chamcong&a=add-group"><i class="fa fa-circle-o"></i> Chấm công</a></li>
        <?php if($is_ad || $phongban == 'Nhân sự' || $phongban == 'HR'): ?>
          <li class="<?php if(($p == 'chamcong') && ($a =='list-group')) echo 'active'; ?>"><a href="dulieuchamcong.php?p=chamcong&a=list-group"><i class="fa fa-circle-o"></i> Dữ liệu chấm công</a></li>
        <?php endif; ?>
      </ul>
      </li>
      
      <li class="<?php if($p == 'bonus-discipline') echo 'active'; ?> treeview">
        <a href="#">
          <i class="fa fa-star"></i> <span>Khen thưởng - Kỷ luật</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <?php if($is_ad || $phongban == 'Nhân sự' || $phongban == 'HR'): ?>
            <li class="<?php if(($p == 'bonus-discipline') && ($a =='bonus')) echo 'active'; ?>"><a href="themkhenthuong.php?p=bonus-discipline&a=bonus"><i class="fa fa-circle-o"></i>Thêm khen thưởng</a></li>
            <li class="<?php if(($p == 'bonus-discipline') && ($a =='discipline')) echo 'active'; ?>"><a href="themkyluat.php?p=bonus-discipline&a=discipline"><i class="fa fa-circle-o"></i> Thêm kỷ luật</a></li>
          <?php endif; ?>
          <li class="<?php if(($p == 'group') && ($a =='list-group')) echo 'active'; ?>"><a href="danhsachkhenthuong.php?p=bonus-discipline&a=discipline"><i class="fa fa-circle-o"></i> Danh sách khen thưởng</a></li>
          <li class="<?php if(($p == 'group') && ($a =='list-group')) echo 'active'; ?>"><a href="danhsachkyluat.php?p=bonus-discipline&a=discipline"><i class="fa fa-circle-o"></i> Danh sách kỷ luật</a></li>
        </ul>
      </li>
      
      
      <?php if($is_ad): ?>
      <li class="<?php if($p == 'account') echo 'active'; ?> treeview">
        <a href="#">
          <i class="fa fa-user-plus"></i> <span>Tài khoản</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php if($a == 'add-account') echo 'active'; ?>"><a href="dangky.php?p=account&a=add-account"><i class="fa fa-circle-o"></i> Tạo tài khoản</a></li>
          <li class="<?php if(($p == 'account') && ($a == 'list-account')) echo 'active'; ?>"><a href="danhsachtaikhoan.php?p=account&a=list-account"><i class="fa fa-circle-o"></i> Danh sách tài khoản</a></li>
        </ul>
      </li>

      <li class="<?php if($p == 'resign') echo 'active'; ?>">
        <a href="quanlynghiviec.php?p=resign&a=list">
          <i class="fa fa-sign-out"></i> <span>Quản lý nghỉ việc</span>
        </a>
      </li>
      
      <li>
        <a href="khoiphuc.php">
          <i class="fa fa-database"></i> <span>Sao lưu & Khôi phục</span>
        </a>
      </li>
      <?php endif; ?>
      
      <li class="<?php if($p == 'health') echo 'active'; ?>">
        <a href="suckhoe.php?p=health&a=update">
          <i class="fa fa-heartbeat"></i> <span>Cập nhật sức khỏe</span>
        </a>
      </li>

      <li>
        <a href="doimatkhau.php">
          <i class="fa fa-key"></i> <span>Đổi mật khẩu</span>
        </a>
      </li>
      <li>
        <a href="logout.php">
          <i class="fa fa-sign-out"></i> <span>Đăng xuất</span>
        </a>
      </li>
    </ul>
  </section>
</aside>