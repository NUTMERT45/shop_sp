<?php
session_start();
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // ค้นหาว่ามีอีเมลและเบอร์โทรนี้คู่กันในระบบหรือไม่
    $stmt = $conn->prepare("SELECT customer_id, first_name FROM customers WHERE email = ? AND phone = ?");
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // ถ้าข้อมูลตรง ให้จำ ID ไว้ใน Session แล้วพาไปหน้าตั้งรหัสผ่านใหม่
        $_SESSION['reset_customer_id'] = $user['customer_id'];
        header("Location: reset_password.php");
        exit();
    } else {
        $error = "ไม่พบข้อมูล หรือ อีเมล/เบอร์โทรศัพท์ไม่ตรงกันครับ";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <title>กู้คืนรหัสผ่าน</title>
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock text-warning" style="font-size: 3rem;"></i>
            <h4 class="fw-bold mt-2">ลืมรหัสผ่านใช่ไหม?</h4>
            <p class="text-muted small">กรุณายืนยันตัวตนด้วยอีเมลและเบอร์โทรศัพท์ของคุณ</p>
        </div>

        <?php if(isset($error)) echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> $error</div>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">อีเมลที่ใช้สมัคร</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">เบอร์โทรศัพท์ที่ใช้สมัคร</label>
                <input type="tel" name="phone" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-warning w-100 fw-bold">ยืนยันตัวตน</button>
        </form>
        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none text-secondary"><i class="bi bi-arrow-left"></i> กลับไปหน้าเข้าสู่ระบบ</a>
        </div>
    </div>
</body>
</html>