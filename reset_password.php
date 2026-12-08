<?php
session_start();
require_once 'connect.php';

// ป้องกันคนแอบเข้าหน้านี้โดยตรง (ต้องมาจากหน้า forgot_password ก่อน)
if (!isset($_SESSION['reset_customer_id'])) {
    header("Location: forgot_password.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password === $confirm_password) {
        $customer_id = $_SESSION['reset_customer_id'];
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // อัปเดตรหัสผ่านใหม่ลงฐานข้อมูล
        $stmt = $conn->prepare("UPDATE customers SET password = ? WHERE customer_id = ?");
        $stmt->bind_param("si", $hashed_password, $customer_id);
        
        if ($stmt->execute()) {
            unset($_SESSION['reset_customer_id']); // ล้างค่าทิ้งเพื่อความปลอดภัย
            echo "<script>
                alert('เปลี่ยนรหัสผ่านสำเร็จ! กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่'); 
                window.location='login.php';
            </script>";
            exit();
        }
    } else {
        $error = "รหัสผ่านทั้ง 2 ช่องไม่ตรงกัน กรุณาพิมพ์ใหม่ครับ";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <title>ตั้งรหัสผ่านใหม่</title>
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
        <div class="text-center mb-4">
            <i class="bi bi-key text-success" style="font-size: 3rem;"></i>
            <h4 class="fw-bold mt-2">ตั้งรหัสผ่านใหม่</h4>
        </div>

        <?php if(isset($error)) echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> $error</div>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">รหัสผ่านใหม่</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label class="form-label">ยืนยันรหัสผ่านใหม่อีกครั้ง</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-success w-100 fw-bold">บันทึกรหัสผ่าน</button>
        </form>
    </div>
</body>
</html>