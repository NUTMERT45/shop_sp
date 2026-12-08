<?php
session_start();
// ถ้าไม่มี Session ตัวนี้ แสดงว่ายังไม่ได้ล็อกอิน ให้เด้งกลับไปหน้าล็อกอินทันที
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>