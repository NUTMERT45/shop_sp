<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // เข้ารหัสรหัสผ่าน
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO customers (first_name, last_name, email, password, address, phone) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $first_name, $last_name, $email, $password, $address, $phone);
    
    if ($stmt->execute()) {
        echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('อีเมลนี้ถูกใช้งานไปแล้ว');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- นำเข้าฟอนต์ Prompt จาก Google Fonts ให้เข้ากับธีมเว็บ -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <title>สมัครสมาชิก - ทรงพรค้าไม้</title>
    <style>
        body {
            /* สีพื้นหลังโทนครีมอ่อนให้เข้ากับหน้าร้าน */
            background-color: #f8f6f4;
            font-family: 'Prompt', sans-serif;
            color: #333;
        }
        .register-container {
            max-width: 500px;
            margin-top: 8vh;
            margin-bottom: 5vh;
        }
        .card-theme {
            background-color: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
            padding: 40px 30px;
        }
        .card-title {
            font-weight: 600;
            color: #3a332d; /* สีน้ำตาลเข้ม */
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e2ddd8;
            background-color: #faf9f8;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #a38771;
            box-shadow: 0 0 0 0.25rem rgba(163, 135, 113, 0.25);
        }
        .btn-theme {
            /* สีปุ่มน้ำตาลเอิร์ธโทนแบบหน้าร้าน */
            background-color: #8c7362;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 500;
            font-size: 1.1rem;
            transition: background-color 0.3s;
        }
        .btn-theme:hover {
            background-color: #735e4f;
            color: #ffffff;
        }
        .login-link {
            color: #8c7362;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link:hover {
            text-decoration: underline;
            color: #5c4b3f;
        }
    </style>
</head>
<body>
    <div class="container register-container">
        <div class="card card-theme">
            <h3 class="text-center card-title">สมัครสมาชิก</h3>
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="first_name" class="form-control" placeholder="ชื่อ" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" name="last_name" class="form-control" placeholder="นามสกุล" required>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="อีเมล" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="รหัสผ่าน" required>
                </div>
                <div class="mb-3">
                    <textarea name="address" class="form-control" rows="3" placeholder="ที่อยู่"></textarea>
                </div>
                <div class="mb-4">
                    <input type="text" name="phone" class="form-control" placeholder="เบอร์โทรศัพท์" required>
                </div>
                <button type="submit" class="btn btn-theme w-100 mb-3">สร้างบัญชีผู้ใช้</button>
                
                <div class="text-center mt-3">
                    <span style="color: #666;">มีบัญชีอยู่แล้ว? </span>
                    <a href="login.php" class="login-link">เข้าสู่ระบบ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>