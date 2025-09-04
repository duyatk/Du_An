<!-- Minh -->

<?php
/**
 * Script khôi phục cơ sở dữ liệu từ bản sao lưu
 * Được gọi từ trang admin khi cần khôi phục
 */


session_start();
require_once __DIR__ . '/../config.php';


if(!isset($_SESSION['username']) || !isset($row_acc) || $row_acc['Chucvu'] != 'admin') {
    die("Bạn không có quyền thực hiện thao tác này!");
}


$backupDir = __DIR__ . '/../../backups/';


if(!isset($_GET['id']) || empty($_GET['id'])) {
    die("Không tìm thấy ID bản sao lưu!");
}

$backupId = $_GET['id'];


$sql = "SELECT * FROM backups WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $backupId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if($backupInfo = mysqli_fetch_assoc($result)) {
    $backupFile = $backupInfo['backup_path'];
    
    
    if(file_exists($backupFile)) {
        
        $currentBackupFile = $backupDir . 'pre_restore_' . date('Y-m-d_His') . '.sql';
        
        
        $dbHost = $conn->host_info;
        $dbUser = parse_url(mysqli_get_host_info($conn), PHP_URL_USER) ?: 'root';
        $dbPassword = ''; 
        $dbName = $conn->database ?: 'tenmysql';
        
        
        if (!$dbHost || !$dbUser || !$dbName) {
            $dbHost = 'localhost';
            $dbUser = 'root';
            $dbPassword = '';
            $dbName = 'tenmysql';
        }
        
        
        $backupCommand = "mysqldump --opt -h $dbHost -u $dbUser ";
        if ($dbPassword) {
            $backupCommand .= "-p$dbPassword ";
        }
        $backupCommand .= "$dbName > $currentBackupFile";
        
        exec($backupCommand, $backupOutput, $backupReturnVar);
        
        if($backupReturnVar !== 0) {
            die("Lỗi khi tạo bản sao lưu trước khi khôi phục: " . implode("<br>", $backupOutput));
        }
        
        
        $backupName = 'Tự động sao lưu trước khi khôi phục ' . date('Y-m-d H:i:s');
        $backupSize = filesize($currentBackupFile);
        $backupDate = date('Y-m-d H:i:s');
        
        $sql = "INSERT INTO backups (backup_name, backup_path, backup_size, backup_date) 
                VALUES (?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssis", $backupName, $currentBackupFile, $backupSize, $backupDate);
        mysqli_stmt_execute($stmt);
        
        
        $restoreCommand = "mysql -h $dbHost -u $dbUser ";
        if ($dbPassword) {
            $restoreCommand .= "-p$dbPassword ";
        }
        $restoreCommand .= "$dbName < $backupFile";
        
        exec($restoreCommand, $restoreOutput, $restoreReturnVar);
        
        if($restoreReturnVar === 0) {
            
            $logMessage = date('Y-m-d H:i:s') . " - Khôi phục thành công từ: " . $backupInfo['backup_name'] . "\n";
            file_put_contents($backupDir . 'backup_log.txt', $logMessage, FILE_APPEND);
            
            
            header("Location: backup_manager.php?success=1&message=" . urlencode("Khôi phục dữ liệu thành công từ bản sao lưu: " . $backupInfo['backup_name']));
            exit;
        } else {
            
            $logMessage = date('Y-m-d H:i:s') . " - Lỗi khi khôi phục: " . implode("\n", $restoreOutput) . "\n";
            file_put_contents($backupDir . 'backup_log.txt', $logMessage, FILE_APPEND);
            
            die("Lỗi khi khôi phục dữ liệu: " . implode("<br>", $restoreOutput));
        }
    } else {
        die("File sao lưu không tồn tại: " . $backupFile);
    }
} else {
    die("Không tìm thấy thông tin bản sao lưu!");
}