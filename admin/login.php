<?php
session_start(); // สำคัญมาก! สำหรับหน้า login ต้องใช้คำสั่งนี้แทน check_login.php
require_once '../connect.php';


// ตรวจสอบว่ามีแอดมินในระบบหรือยัง ถ้ายังให้สร้างแอดมินเริ่มต้น
$check_admin = $conn->query("SELECT * FROM admins");
if($check_admin->num_rows == 0) {
    // รหัสผ่านตั้งต้นคือ 123456 (ระบบจะทำการเข้ารหัสเพื่อความปลอดภัย)
    $hash = password_hash("123456", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password) VALUES ('admin', '$hash')");
}

// ตรวจสอบการกดปุ่มเข้าสู่ระบบ
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // ตรวจสอบรหัสผ่านว่าตรงกับที่เข้ารหัสไว้หรือไม่
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true; // สร้างกุญแจยืนยันตัวตน
            $_SESSION['admin_username'] = $row['username'];
            
            // ล็อกอินผ่าน ให้พาไปหน้าแรกของแอดมิน
            header("Location: index.php");
            exit();
        } else {
            $error = "รหัสผ่านไม่ถูกต้อง!";
        }
    } else {
        $error = "ไม่พบบัญชีผู้ใช้นี้!";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - แอดมิน</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background-color: white; }
    </style>
</head>
<body><?php
// // รันไฟล์นี้เพื่อดูโค้ดแฮชสำหรับนำไปใส่ในฐานข้อมูล
// echo password_hash('123456', PASSWORD_DEFAULT); 
// // สมมติว่าตั้งรหัสผ่านเป็น 123456
?>
    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="text-primary"><i class="bi bi-shield-lock"></i> Admin Panel</h3>
            <p class="text-muted">ระบบจัดการร้านสงพรค้าไม้</p>
        </div>

        <?php if(isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-bold">ชื่อผู้ใช้ (Username)</label>
                <input type="text" name="username" class="form-control" required placeholder="พิมพ์ admin">
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">รหัสผ่าน (Password)</label>
                <input type="password" name="password" class="form-control" required placeholder="พิมพ์ ">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">เข้าสู่ระบบ</button>
        </form>
    </div>
</body>
</html>