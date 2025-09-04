<!-- Minh -->
<?php


$backupDir = __DIR__ . '/../backups/';

// Đường dẫn tuyệt đối cho xampp
// $backupDir = 'C:/xampp/htdocs/tên_dự_án_của_bạn/backups/';



if (!file_exists($backupDir)) {
    mkdir($backupDir, 0755, true);
}


$dbHost = 'localhost';
$dbUser = 'root';
$dbPassword = ''; 
$dbName = 'quanlynhanvien'; 


require_once __DIR__ . '/../config.php';

$backupFile = $backupDir . 'backup_' . date('Y-m-d_His') . '.sql';

$mysqldumpPath = 'C:/xampp/mysql/bin/mysqldump';

$command = "\"$mysqldumpPath\" --opt -h $dbHost -u $dbUser";
if ($dbPassword) {
    $command .= " -p$dbPassword";
}
$command .= " $dbName > \"$backupFile\"";

$logMessage = date('Y-m-d H:i:s') . " - Thực hiện lệnh sao lưu: $command\n";
file_put_contents($backupDir . 'backup_log.txt', $logMessage, FILE_APPEND);

system($command, $returnVar);

if ($returnVar === 0 && file_exists($backupFile) && filesize($backupFile) > 0) {

    $createTableQuery = "CREATE TABLE IF NOT EXISTS backups (
        id INT(11) NOT NULL AUTO_INCREMENT,
        backup_name VARCHAR(255) NOT NULL,
        backup_path VARCHAR(255) NOT NULL,
        backup_size INT(11) NOT NULL,
        backup_date DATETIME NOT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    
    mysqli_query($conn, $createTableQuery);
    
    $backupName = 'Tự động sao lưu ' . date('Y-m-d H:i:s');
    $backupPath = $backupFile;
    $backupSize = filesize($backupFile);
    $backupDate = date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO backups (backup_name, backup_path, backup_size, backup_date) 
            VALUES (?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssis", $backupName, $backupPath, $backupSize, $backupDate);
    mysqli_stmt_execute($stmt);
    

    $logMessage = date('Y-m-d H:i:s') . " - Sao lưu thành công: $backupFile - Kích thước: " . round($backupSize/1024/1024, 2) . " MB\n";
    file_put_contents($backupDir . 'backup_log.txt', $logMessage, FILE_APPEND);
    
    
    $backupFiles = glob($backupDir . 'backup_*.sql');
    if (count($backupFiles) > 30) {
        
        usort($backupFiles, function($a, $b) {
            return filemtime($a) - filemtime($b);
        });
        
        
        $filesToDelete = array_slice($backupFiles, 0, count($backupFiles) - 30);
        foreach ($filesToDelete as $file) {
            unlink($file);
            
            
            $sql = "DELETE FROM backups WHERE backup_path = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $file);
            mysqli_stmt_execute($stmt);
        }
    }
    
    echo "Sao lưu thành công: $backupFile\n";
    echo "Kích thước file: " . round($backupSize/1024/1024, 2) . " MB\n";
    exit(0);
} else {
    
    $errorMessage = "File backup không tồn tại hoặc kích thước bằng 0.";
    if (!file_exists($backupFile)) {
        $errorMessage = "File backup không được tạo.";
    } elseif (filesize($backupFile) == 0) {
        $errorMessage = "File backup có kích thước 0 byte.";
    }
    
    $logMessage = date('Y-m-d H:i:s') . " - Lỗi khi sao lưu: $errorMessage\n";
    file_put_contents($backupDir . 'backup_log.txt', $logMessage, FILE_APPEND);
    
    echo "Lỗi khi sao lưu: $errorMessage\n";
    echo "Mã lỗi: $returnVar\n";
    exit(1);
}