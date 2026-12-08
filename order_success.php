<?php
if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}
$order_id = intval($_GET['order_id']);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สั่งซื้อสำเร็จ - สงพรค้าไม้</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow-sm text-center p-5" style="max-width: 500px;">
        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
        <h2 class="mt-3 fw-bold text-success">สั่งซื้อสำเร็จ!</h2>
        <p class="text-muted fs-5">ขอบคุณที่ใช้บริการร้านสงพรค้าไม้</p>
        
        <div class="bg-light border rounded p-3 mb-4">
            <h5 class="m-0 text-secondary">หมายเลขคำสั่งซื้อของคุณคือ</h5>
            <h1 class="fw-bold text-dark m-0">#<?php echo $order_id; ?></h1>
        </div>

        <p class="text-danger fw-bold mb-2">เพื่อความรวดเร็วในการตรวจสอบและชำระเงิน</p>
        <p class="text-muted small">กรุณาแคปหน้าจอนี้ หรือส่งหมายเลขคำสั่งซื้อไปที่ LINE ของทางร้าน เพื่อให้แอดมินยืนยันรายการสินค้าและแจ้งยอดโอนครับ</p>
        
        <a href="https://line.me/ti/p/vMtUjCjBCS" target="_blank" class="btn btn-success w-100 py-2 mb-3 fw-bold" style="background-color: #00B900; border-color: #00B900;">
            <i class="bi bi-line"></i> ติดต่อแอดมินผ่าน LINE
        </a>

        <a href="index.php" class="btn btn-outline-secondary w-100"><i class="bi bi-shop"></i> กลับไปหน้าแรก</a>
    </div>

</body>
</html> 