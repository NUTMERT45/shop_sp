<?php
require_once '../connect.php';

// เมื่อมีการกดปุ่ม Submit ฟอร์ม
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['product_name']);
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $desc = $conn->real_escape_string($_POST['description']);
    
    // ตั้งค่าเริ่มต้นของพาทรูปภาพเป็นค่าว่าง
    $image_path = NULL;

    // ตรวจสอบว่ามีการอัปโหลดไฟล์มาหรือไม่ และไม่มี Error
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "../uploads/"; // โฟลเดอร์ปลายทาง
        
        // ดึงนามสกุลไฟล์ (เช่น .jpg, .png)
        $file_extension = strtolower(pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION));
        
        // สุ่มชื่อไฟล์ใหม่ด้วยเวลาปัจจุบัน เพื่อป้องกันชื่อไฟล์ซ้ำกัน
        $new_filename = time() . "_" . rand(1000, 9999) . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // ตรวจสอบว่าเป็นไฟล์รูปภาพจริงๆ ใช่ไหม
        $check = getimagesize($_FILES["product_image"]["tmp_name"]);
        if ($check !== false) {
            // อนุญาตเฉพาะไฟล์ภาพบางประเภท
            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                // ย้ายไฟล์จากจุดพักชั่วคราว ไปยังโฟลเดอร์ uploads ของเรา
                if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                    // เก็บเฉพาะคำว่า uploads/ชื่อไฟล์.jpg ลงในฐานข้อมูล
                    $image_path = "uploads/" . $new_filename;
                }
            } else {
                echo "<script>alert('อนุญาตเฉพาะไฟล์ JPG, JPEG, PNG, GIF และ WEBP เท่านั้น');</script>";
            }
        } else {
            echo "<script>alert('ไฟล์ที่อัปโหลดไม่ใช่รูปภาพ');</script>";
        }
    }

    // นำข้อมูลทั้งหมดบันทึกลงฐานข้อมูล
    $sql_insert = "INSERT INTO products (category_id, product_name, description, price, stock_quantity, product_image) 
                   VALUES ('$cat_id', '$name', '$desc', '$price', '$stock', " . ($image_path ? "'$image_path'" : "NULL") . ")";

    if ($conn->query($sql_insert) === TRUE) {
        echo "<script>alert('เพิ่มสินค้าใหม่เรียบร้อยแล้ว!'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . $conn->error . "');</script>";
    }
}

// ดึงข้อมูลหมวดหมู่มาแสดงใน Dropdown
$sql_cat = "SELECT * FROM categories";
$result_cat = $conn->query($sql_cat);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้าใหม่ - แอดมิน</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="m-0 py-2"><i class="bi bi-plus-circle"></i> เพิ่มสินค้าใหม่</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">รูปภาพสินค้า</label>
                                <input type="file" class="form-control" name="product_image" accept="image/*">
                                <div class="form-text">รองรับไฟล์ .jpg, .png, .webp (ขนาดไม่ควรเกิน 2MB)</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">ชื่อสินค้า</label>
                                <input type="text" class="form-control" name="product_name" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">หมวดหมู่</label>
                                <select class="form-select" name="category_id" required>
                                    <option value="">-- เลือกหมวดหมู่ --</option>
                                    <?php
                                    if ($result_cat->num_rows > 0) {
                                        while($cat = $result_cat->fetch_assoc()) {
                                            echo "<option value='{$cat['category_id']}'>{$cat['category_name']}</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">ราคา (บาท)</label>
                                    <input type="number" step="0.01" class="form-control" name="price" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">จำนวนในคลัง (ชิ้น)</label>
                                    <input type="number" class="form-control" name="stock_quantity" value="0" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">รายละเอียดสินค้า</label>
                                <textarea class="form-control" name="description" rows="4"></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> ยกเลิก</a>
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> บันทึกข้อมูล</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>