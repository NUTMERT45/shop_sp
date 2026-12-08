<?php
$servername = "localhost";
$username = "root";  // ค่าเริ่มต้นของ XAMPP คือ root
$password = "";      // ค่าเริ่มต้นของ XAMPP จะไม่มีพาสเวิร์ด
$dbname = "shop_sp"; // ชื่อฐานข้อมูลที่เราสร้างไว้

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่าให้รองรับภาษาไทย (ป้องกันภาษาไทยเป็นภาษาต่างดาว)
$conn->set_charset("utf8mb4");

// หากต้องการทดสอบว่าเชื่อมต่อได้ไหม ให้เอาเครื่องหมาย // ข้างหน้าบรรทัดล่างออก
// echo "เชื่อมต่อฐานข้อมูล shop_sp สำเร็จ!"; 
?>