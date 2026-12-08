<?php
require_once 'check_login.php';
require_once '../connect.php';

// ดึงรายชื่อตารางทั้งหมดในฐานข้อมูล
$tables = array();
$result = $conn->query("SHOW TABLES");
while($row = $result->fetch_row()){
    $tables[] = $row[0];
}

$sqlScript = "-- ระบบสำรองฐานข้อมูล ร้านสงพรค้าไม้\n";
$sqlScript .= "-- วันที่: " . date('Y-m-d H:i:s') . "\n\n";

// วนลูปเพื่อดึงโครงสร้างและข้อมูลของแต่ละตาราง
foreach ($tables as $table) {
    // ดึงโครงสร้างตาราง (CREATE TABLE)
    $result = $conn->query("SHOW CREATE TABLE $table");
    $row = $result->fetch_row();
    $sqlScript .= "\n\n" . $row[1] . ";\n\n";

    // ดึงข้อมูลในตาราง (INSERT INTO)
    $result = $conn->query("SELECT * FROM $table");
    $columnCount = $result->field_count;

    for ($i = 0; $i < $columnCount; $i ++) {
        while ($row = $result->fetch_row()) {
            $sqlScript .= "INSERT INTO $table VALUES(";
            for ($j = 0; $j < $columnCount; $j ++) {
                $row[$j] = $row[$j];
                if (isset($row[$j])) {
                    $sqlScript .= '"' . $conn->real_escape_string($row[$j]) . '"';
                } else {
                    $sqlScript .= 'NULL';
                }
                if ($j < ($columnCount - 1)) {
                    $sqlScript .= ',';
                }
            }
            $sqlScript .= ");\n";
        }
    }
    $sqlScript .= "\n";
}

// สั่งให้เบราว์เซอร์ดาวน์โหลดไฟล์ .sql
if(!empty($sqlScript)) {
    $backup_file_name = 'backup_shop_sp_' . date('Y-m-d_H-i-s') . '.sql';
    
    header('Content-Type: application/x-sql');
    header('Content-Disposition: attachment; filename=' . $backup_file_name);
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo $sqlScript;
    exit;
}
?>