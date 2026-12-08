<?php
require_once '../connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // ลบหมวดหมู่ (สินค้าที่ใช้หมวดหมู่นี้อยู่จะถูกปรับ category_id ให้เป็น NULL อัตโนมัติ)
    $sql_delete = "DELETE FROM categories WHERE category_id = $id";
    
    if ($conn->query($sql_delete) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'ลบหมวดหมู่สำเร็จ']);
    } else {
        echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการลบข้อมูล: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'คำขอไม่ถูกต้อง']);
}

$conn->close();
?>