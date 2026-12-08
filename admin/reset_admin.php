<?php
require_once '../connect.php';

// เข้ารหัสคำว่า 123456 ใหม่ด้วย PHP ของเครื่องคุณเอง
$username = 'admin';
$password = '123456';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// ลบข้อมูลแอดมินเก่าทิ้ง แล้วเพิ่มแอดมินใหม่เข้าไป
$conn->query("TRUNCATE TABLE admins");
$sql = "INSERT INTO admins (username, password) VALUES ('$username', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='color: green;'>✅ รีเซ็ตรหัสผ่านสำเร็จ!</h2>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>123456</strong></p>";
    echo "<a href='login.php'>คลิกที่นี่เพื่อกลับไปหน้าเข้าสู่ระบบ</a>";
} else {
    echo "เกิดข้อผิดพลาด: " . $conn->error;
}
?>