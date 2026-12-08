<?php
session_start(); // เรียกใช้งาน session

// 1. ล้างค่าทั้งหมดใน session
session_unset();

// 2. ทำลาย session ทิ้ง
session_destroy();

// 3. ดีดกลับไปที่หน้าแรกของร้านค้า
header("Location: index.php");
exit();
?>