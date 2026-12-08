<?php
session_start();
require_once 'connect.php';

// ป้องกันคนไม่ได้ล็อกอิน
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$success_msg = "";
$error_msg = "";

// เมื่อกดปุ่ม "บันทึกข้อมูล"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = $conn->real_escape_string($_POST['first_name']);
    $lname = $conn->real_escape_string($_POST['last_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $new_password = $_POST['new_password']; // รหัสผ่านใหม่ (ถ้ามีการกรอก)

    try {
        // เช็คว่ามีการเปลี่ยนรหัสผ่านด้วยไหม
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql_update = "UPDATE customers SET first_name='$fname', last_name='$lname', phone='$phone', address='$address', password='$hashed_password' WHERE customer_id=$customer_id";
        } else {
            // ไม่อัปเดตรหัสผ่าน
            $sql_update = "UPDATE customers SET first_name='$fname', last_name='$lname', phone='$phone', address='$address' WHERE customer_id=$customer_id";
        }

        if ($conn->query($sql_update)) {
            $success_msg = "อัปเดตข้อมูลส่วนตัวเรียบร้อยแล้ว!";
            $_SESSION['customer_name'] = $fname; // อัปเดตชื่อใน Session เผื่อมีการเปลี่ยนชื่อ
        } else {
            $error_msg = "เกิดข้อผิดพลาด: " . $conn->error;
        }
    } catch (Exception $e) {
        $error_msg = "เกิดข้อผิดพลาดของระบบ: " . $e->getMessage();
    }
}

// ดึงข้อมูลปัจจุบันมาแสดงในฟอร์ม
$sql = "SELECT * FROM customers WHERE customer_id = $customer_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ของฉัน - สงพรค้าไม้</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style> body { background-color: #f8f9fa; } </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-shop"></i> ทรงพรค้าไม้</a>
            <div class="d-flex ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">กลับหน้าร้าน</a>
                <a href="logout.php" class="btn btn-danger btn-sm">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white pt-3 pb-2">
                <h4 class="fw-bold"><i class="bi bi-person-gear text-primary"></i> จัดการโปรไฟล์ส่วนตัว</h4>
            </div>
            <div class="card-body p-4">
                
                <?php if($success_msg): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?php echo $success_msg; ?></div>
                <?php endif; ?>
                
                <?php if($error_msg): ?>
                    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?php echo $error_msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted">อีเมล (ใช้สำหรับเข้าสู่ระบบ)</label>
                        <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">ชื่อจริง <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">นามสกุล <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">เบอร์โทรศัพท์ <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">ที่อยู่จัดส่ง <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>

                    <hr class="text-muted">
                    
                    <div class="mb-4">
                        <label class="form-label text-danger fw-bold"><i class="bi bi-key"></i> เปลี่ยนรหัสผ่านใหม่</label>
                        <input type="password" class="form-control" name="new_password" placeholder="หากไม่ต้องการเปลี่ยน ให้เว้นว่างไว้">
                        <small class="text-muted">กรอกเฉพาะเมื่อคุณต้องการเปลี่ยนรหัสผ่านในการล็อกอินครั้งต่อไป</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                        <i class="bi bi-save"></i> บันทึกข้อมูล
                    </button>
                </form>

            </div>
        </div>
    </div>

</body>
</html>