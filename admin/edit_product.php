<?php
// เชื่อมต่อฐานข้อมูล
require_once '../connect.php';

// 1. ส่วนนี้ทำงานเมื่อกดปุ่ม "บันทึกการแก้ไข" (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['product_id'];
    $name = $conn->real_escape_string($_POST['product_name']);
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $desc = $conn->real_escape_string($_POST['description']);

    // ตัวแปรเก็บคำสั่งอัปเดตรูปภาพ (ถ้าไม่มีการเปลี่ยนรูป จะเป็นค่าว่าง)
    $update_image_sql = "";

    // ตรวจสอบว่ามีการอัปโหลดรูปภาพใหม่มาหรือไม่
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_extension = strtolower(pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION));
        $new_filename = time() . "_" . rand(1000, 9999) . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        $check = getimagesize($_FILES["product_image"]["tmp_name"]);
        if ($check !== false) {
            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                    $image_path = "uploads/" . $new_filename;
                    
                    // --- ระบบลบรูปภาพเก่าทิ้ง เพื่อประหยัดพื้นที่ ---
                    $sql_old_img = "SELECT product_image FROM products WHERE product_id = '$id'";
                    $res_old = $conn->query($sql_old_img);
                    if ($res_old->num_rows > 0) {
                        $row_old = $res_old->fetch_assoc();
                        if (!empty($row_old['product_image']) && file_exists("../" . $row_old['product_image'])) {
                            unlink("../" . $row_old['product_image']); // สั่งลบไฟล์เก่า
                        }
                    }
                    
                    // เตรียมคำสั่ง SQL เฉพาะส่วนรูปภาพเพิ่มเข้าไป
                    $update_image_sql = ", product_image = '$image_path'";
                }
            } else {
                echo "<script>alert('อนุญาตเฉพาะไฟล์ JPG, JPEG, PNG, GIF และ WEBP เท่านั้น');</script>";
            }
        } else {
            echo "<script>alert('ไฟล์ที่อัปโหลดไม่ใช่รูปภาพ');</script>";
        }
    }

    // คำสั่ง SQL สำหรับอัปเดตข้อมูลทั้งหมด (รวมถึงรูปภาพถ้ามีการอัปโหลดใหม่)
    $sql_update = "UPDATE products SET 
                    product_name = '$name', 
                    category_id = '$cat_id', 
                    price = '$price', 
                    stock_quantity = '$stock', 
                    description = '$desc' 
                    $update_image_sql 
                   WHERE product_id = '$id'";

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('อัปเดตข้อมูลสินค้าสำเร็จ!'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// 2. ดึงข้อมูลสินค้าเดิมมาแสดงในฟอร์ม (GET)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql_product = "SELECT * FROM products WHERE product_id = '$id'";
    $result_product = $conn->query($sql_product);
    
    if ($result_product->num_rows > 0) {
        $product = $result_product->fetch_assoc();
    } else {
        echo "<script>alert('ไม่พบสินค้านี้ในระบบ'); window.location.href='index.php';</script>";
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

// 3. ดึงหมวดหมู่ทั้งหมดสำหรับตัวเลือก
$sql_cat = "SELECT * FROM categories";
$result_cat = $conn->query($sql_cat);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสินค้า - แอดมิน</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-header { background-color: white; padding: 15px 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="admin-header">
            <h5 class="m-0"><i class="bi bi-pencil-square"></i> แก้ไขข้อมูลสินค้า (รหัส: #<?php echo $product['product_id']; ?>)</h5>
        </div>

        <div class="container mt-4 mb-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            
                            <form action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

                                <div class="mb-4 text-center p-3 border rounded bg-light">
                                    <?php 
                                    if (!empty($product['product_image']) && file_exists("../" . $product['product_image'])) {
                                        $current_img = "../" . $product['product_image'];
                                    } else {
                                        $current_img = "https://placehold.co/200x200?text=No+Image";
                                    }
                                    ?>
                                    <p class="fw-bold mb-2">รูปภาพปัจจุบัน</p>
                                    <img src="<?php echo $current_img; ?>" class="img-thumbnail mb-3 shadow-sm" style="height: 200px; object-fit: cover;" alt="รูปสินค้าปัจจุบัน">
                                    
                                    <div class="text-start">
                                        <label class="form-label fw-bold text-primary">เปลี่ยนรูปภาพใหม่ <span class="text-muted fw-normal">(เว้นว่างไว้ถ้าไม่ต้องการเปลี่ยน)</span></label>
                                        <input type="file" class="form-control" name="product_image" accept="image/*">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">ชื่อสินค้า</label>
                                    <input type="text" class="form-control" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">หมวดหมู่</label>
                                    <select class="form-select" name="category_id">
                                        <option value="NULL">-- ไม่มีหมวดหมู่ --</option>
                                        <?php
                                        if ($result_cat->num_rows > 0) {
                                            while($cat = $result_cat->fetch_assoc()) {
                                                $selected = ($cat['category_id'] == $product['category_id']) ? 'selected' : '';
                                                echo "<option value='{$cat['category_id']}' {$selected}>{$cat['category_name']}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">ราคา (บาท)</label>
                                        <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $product['price']; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">จำนวนในคลัง (ชิ้น)</label>
                                        <input type="number" class="form-control" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold">รายละเอียดสินค้า</label>
                                    <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> ยกเลิก / กลับ</a>
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> บันทึกการแก้ไข</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>