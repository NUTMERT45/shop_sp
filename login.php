<?php
session_start();
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['customer_id'] = $user['customer_id'];
        $_SESSION['customer_name'] = $user['first_name'];
        header("Location: index.php"); // ไปที่หน้าร้าน
        exit();
    } else {
        $error = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ร้านค้าของเรา</title>
    <!-- นำเข้า Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- นำเข้า Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- นำเข้า Google Fonts (Prompt) -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            /* สีพื้นหลังแบบไล่ระดับ */
            background: linear-gradient(135deg, #8C6A53 0%, #d9e2ec 100%);
            font-family: 'Prompt', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 400px;
            border: none;
            padding: 40px 30px;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            color: #6c757d;
        }
        .form-control {
            background-color: #f8f9fa;
            border-left: none;
            padding: 12px 15px;
        }
        .form-control:focus {
            background-color: #fff;
            box-shadow: none;
            border-color: #ced4da;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-radius: 0.375rem;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            background-color: #fff;
            border-color: #86b7fe;
        }
        .btn-primary {
            padding: 12px;
            border-radius: 10px;
            font-weight: 500;
            background-color: #8C6A53;
            border: none;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #8C6A53;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }
    </style>
</head>
<body>

    <div class="container px-3">
        <div class="card login-card mx-auto">
            
            <!-- ส่วนหัวโลโก้และข้อความ -->
            <div class="text-center mb-4">
                <i class="bi bi-person-circle text-primary" style="font-size: 3.5rem;"></i>
                <h3 class="fw-bold mt-2 text-dark">เข้าสู่ระบบ</h3>
                <p class="text-muted small">ยินดีต้อนรับกลับสู่ร้านค้าของเรา</p>
            </div>

            <!-- แจ้งเตือนเมื่อผิดพลาด -->
            <?php if(isset($error)): ?>
                <div class="alert alert-danger rounded-3 py-2 small text-center fw-medium shadow-sm">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- ฟอร์มเข้าสู่ระบบ -->
            <form method="POST">
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text rounded-start-3"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control rounded-end-3" placeholder="อีเมลของคุณ" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text rounded-start-3"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control rounded-end-3" placeholder="รหัสผ่าน" required>
                    </div>
                </div>
                
               

                <button type="submit" class="btn btn-primary w-100">
                    เข้าสู่ระบบ <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>
            </form>
                <div class="text-center mb-4">
                    <a href="forgot_password.php" class="text-decoration-none text-danger small btn p-0">
                        <i class="bi bi-key me-1"></i>ลืมรหัสผ่านใช่หรือไม่?
                    </a>
                </div>
            <!-- ส่วนสมัครสมาชิก -->
            <div class="text-center mt-4 pt-3 border-top">
                <span class="text-muted small">ยังไม่มีบัญชีใช่ไหม?</span> 
                <a href="register.php" class="text-decoration-none fw-bold small text-primary ms-1">
                    สมัครสมาชิกที่นี่
                </a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>