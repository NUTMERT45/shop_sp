<?php
// เชื่อมต่อฐานข้อมูล
require_once '../connect.php';

// ตั้งค่า Username และ Password ที่เราต้องการใช้เข้าระบบ
$username = "admin";
$password_plaintext = "123456";

// ⭐️ พระเอกของเรา: ฟังก์ชันเข้ารหัสให้เป็น "ตัวยึกยือ"
$hashed_password = password_hash($password_plaintext, PASSWORD_DEFAULT);

// แสดงผลให้ดูบนหน้าเว็บว่าหน้าตามันเป็นยังไง
echo "<h2>ระบบสร้างแอดมิน</h2>";
echo "<b>Username:</b> " . $username . "<br>";
echo "<b>รหัสผ่านปกติ:</b> " . $password_plaintext . "<br>";
echo "<b>รหัสผ่านที่ถูกเข้ารหัสแล้ว (ตัวยึกยือ):</b> <span style='color:red; word-break: break-all;'>" . $hashed_password . "</span><br><br>";

// ตรวจสอบว่ามีชื่อ admin นี้ในระบบหรือยัง ป้องกันการสร้างซ้ำ
$check_sql = "SELECT * FROM admins WHERE username = '$username'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows == 0) {
    // ถ้ายืนยันว่ายังไม่มี ให้ทำการบันทึกชื่อและ "รหัสผ่านตัวยึกยือ" ลงฐานข้อมูล
    $insert_sql = "INSERT INTO admins (username, password) VALUES ('$username', '$hashed_password')";
    
    if ($conn->query($insert_sql) === TRUE) {
        echo "<div style='color: green; font-weight: bold;'>✅ บันทึกบัญชีแอดมินลงฐานข้อมูลเรียบร้อยแล้ว!</div>";
        echo "<br><a href='login.php'>คลิกที่นี่เพื่อไปหน้าเข้าสู่ระบบ</a>";
    } else {
        echo "<div style='color: red;'>❌ เกิดข้อผิดพลาดในการบันทึก: " . $conn->error . "</div>";
    }
} else {
    echo "<div style='color: orange; font-weight: bold;'>⚠️ มีบัญชี Username: '$username' ในฐานข้อมูลอยู่แล้ว ไม่จำเป็นต้องสร้างใหม่ครับ!</div>";
    echo "<br><a href='login.php'>คลิกที่นี่เพื่อไปหน้าเข้าสู่ระบบ</a>";
}
?>