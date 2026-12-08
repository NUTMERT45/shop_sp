<?php
// admin/delete_product_ajax.php
require_once '../connect.php';

// ตั้งค่าให้ส่งกลับข้อมูลเป็น JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // 1. (แนะนำเพิ่มเติม) ลบไฟล์รูปภาพในโฟลเดอร์ uploads ออกด้วยเพื่อไม่ให้รกดิสก์
    $sql_img = "SELECT product_image FROM products WHERE product_id = $id";
    $res_img = $conn->query($sql_img);
    if ($res_img && $res_img->num_rows > 0) {
        $row_img = $res_img->fetch_assoc();
        if (!empty($row_img['product_image']) && file_exists("../" . $row_img['product_image'])) {
            unlink("../" . $row_img['product_image']);
        }
    }

    // 2. ลบข้อมูลจากฐานข้อมูล
    $sql_delete = "DELETE FROM products WHERE product_id = $id";
    
    if ($conn->query($sql_delete) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'ลบสินค้าสำเร็จ']);
    } else {
        echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการลบข้อมูล']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'คำขอไม่ถูกต้อง']);
}
$conn->close();
?>