<?php
session_start();
require_once '../connect.php';

// นับออเดอร์ใหม่สำหรับป้ายแจ้งเตือนเมนู
$sql_pending = "SELECT COUNT(*) AS new_orders FROM orders WHERE status = 'Pending'";
$result_pending = $conn->query($sql_pending);
$new_orders_count = $result_pending->fetch_assoc()['new_orders'];

$error_msg = "";

// 1. ตรวจสอบว่ามี ID ส่งมาหรือไม่
if (!isset($_GET['id'])) {
    header("Location: categories.php");
    exit();
}
$category_id = intval($_GET['id']);

// 2. ดึงข้อมูลหมวดหมู่เดิมมาแสดง
$sql_get = "SELECT * FROM categories WHERE category_id = $category_id";
$result_get = $conn->query($sql_get);
if ($result_get->num_rows == 0) {
    header("Location: categories.php"); // ถ้าไม่เจอหมวดหมู่นี้ให้เด้งกลับ
    exit();
}
$category = $result_get->fetch_assoc();

// 3. เมื่อมีการกดปุ่ม "บันทึกการเปลี่ยนแปลง"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = trim($conn->real_escape_string($_POST['category_name']));
    $description = trim($conn->real_escape_string($_POST['description']));
    
    if (!empty($category_name)) {
        // เช็คว่าชื่อหมวดหมู่นี้ซ้ำกับ "หมวดหมู่อื่น" หรือไม่ (ยกเว้นตัวเอง)
        $check = $conn->query("SELECT * FROM categories WHERE category_name = '$category_name' AND category_id != $category_id");
        if ($check->num_rows > 0) {
            $error_msg = "มีหมวดหมู่นี้ในระบบแล้ว กรุณาใช้ชื่ออื่นครับ";
        } else {
            // อัปเดตข้อมูลลงฐานข้อมูล
            $sql_update = "UPDATE categories SET category_name = '$category_name', description = '$description' WHERE category_id = $category_id";
            if ($conn->query($sql_update)) {
                echo "<script>alert('อัปเดตข้อมูลหมวดหมู่สำเร็จ!'); window.location='categories.php';</script>";
                exit();
            } else {
                $error_msg = "เกิดข้อผิดพลาด: " . $conn->error;
            }
        }
    } else {
        $error_msg = "กรุณากรอกชื่อหมวดหมู่ครับ";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขหมวดหมู่ - Admin</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Prompt', sans-serif; overflow-x: hidden; }
        
        /* สไตล์เมนู */
        .sidebar { min-height: 100vh; background-color: #2b3035; color: white; padding-top: 20px; }
        .menu-link { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; border-radius: 8px; margin: 0 10px 8px; transition: 0.3s; }
        .menu-link:hover { background-color: #343a40; color: #fff; }
        .menu-link.active { background-color: #0d6efd; color: #fff; box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2); }
        
        .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15); }
    </style>
</head>
<body>

    <div class="d-md-none bg-dark text-white p-3 d-flex justify-content-between align-items-center shadow-sm">
        <h5 class="m-0 fw-bold"><i class="bi bi-shield-lock text-warning"></i> Admin Panel</h5>
        <button class="btn btn-outline-light border-0 px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="bi bi-list fs-1"></i>
        </button>
    </div>

    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileMenu" style="width: 280px;">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold"><i class="bi bi-shield-lock text-warning"></i> Admin Panel</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0 pt-3">
            <a href="index.php" class="menu-link"><i class="bi bi-box-seam me-2"></i> จัดการสินค้า</a>
            <a href="categories.php" class="menu-link active"><i class="bi bi-tags me-2"></i> จัดการหมวดหมู่</a>
            <a href="orders.php" class="menu-link d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart-check me-2"></i> รายการสั่งซื้อ</span>
                <?php if($new_orders_count > 0): ?><span class="badge bg-danger rounded-pill"><?php echo $new_orders_count; ?></span><?php endif; ?>
            </a>
            <a href="customers.php" class="menu-link"><i class="bi bi-people me-2"></i> ข้อมูลลูกค้า</a>
            <hr class="border-secondary mx-3">
            <a href="../index.php" target="_blank" class="menu-link text-info"><i class="bi bi-shop me-2"></i> ดูหน้าร้าน</a>
            <a href="logout.php" class="menu-link text-danger mt-auto"><i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ</a>
        </div>
    </div>

    <div class="container-fluid p-0">
        <div class="d-flex">
            
            <div class="sidebar d-none d-md-block" style="width: 260px; flex-shrink: 0;">
                <h4 class="text-center mb-4 fw-bold mt-2"><i class="bi bi-shield-lock text-light"></i> Admin Panel</h4>
                <a href="index.php" class="menu-link"><i class="bi bi-box-seam me-2"></i> จัดการสินค้า</a>
                <a href="categories.php" class="menu-link active"><i class="bi bi-tags me-2"></i> จัดการหมวดหมู่</a>
                <a href="orders.php" class="menu-link d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cart-check me-2"></i> รายการสั่งซื้อ</span>
                    <?php if($new_orders_count > 0): ?><span class="badge bg-danger rounded-pill"><?php echo $new_orders_count; ?></span><?php endif; ?>
                </a>
                <a href="customers.php" class="menu-link"><i class="bi bi-people me-2"></i> ข้อมูลลูกค้า</a>
                <hr class="border-secondary mx-3">
                <a href="../index.php" target="_blank" class="menu-link text-info"><i class="bi bi-shop me-2"></i> ดูหน้าร้าน</a>
                <a href="logout.php" class="menu-link text-danger mt-auto"><i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ</a>
            </div>

            <div class="flex-grow-1 p-4 p-md-5">
                
                <div class="d-flex align-items-center mb-4">
                    <h4 class="m-0 fw-bold text-dark">แก้ไขหมวดหมู่สินค้า</h4>
                </div>

                <div class="card shadow-sm border-0 rounded-4" style="max-width: 600px;">
                    <div class="card-body p-4 p-md-5">
                        
                        <?php if($error_msg != ""): ?>
                            <div class="alert alert-danger rounded-3"><i class="bi bi-exclamation-triangle"></i> <?php echo $error_msg; ?></div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold">ชื่อหมวดหมู่สินค้า <span class="text-danger">*</span></label>
                                <input type="text" name="category_name" class="form-control form-control-lg bg-light" value="<?php echo htmlspecialchars($category['category_name']); ?>" required autofocus>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">รายละเอียด (ตัวเลือก)</label>
                                <textarea name="description" class="form-control bg-light" rows="3"><?php echo htmlspecialchars($category['description']); ?></textarea>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                                <button type="submit" class="btn btn-warning fw-bold px-4 py-2 w-100 rounded-3 shadow-sm text-dark">
                                    <i class="bi bi-save me-1"></i> บันทึกการเปลี่ยนแปลง
                                </button>
                                <a href="categories.php" class="btn btn-light border fw-bold px-4 py-2 w-100 rounded-3 text-secondary">
                                    ยกเลิก
                                </a>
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