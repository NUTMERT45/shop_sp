<?php
require_once 'check_login.php'; // บังคับล็อกอินแอดมิน
require_once '../connect.php';

// 1. ตรวจสอบว่าส่งรหัสออเดอร์ (order_id) มาหรือไม่
if (!isset($_GET['id'])) {
    header("Location: index.php"); // ถ้าไม่มีให้เด้งกลับหน้าแรกสินค้าก่อน
    exit();
}
$order_id = intval($_GET['id']);

// 2. ระบบอัปเดตสถานะออเดอร์เมื่อแอดมินกดบันทึก
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = $conn->real_escape_string($_POST['status']);
    
    $sql_update = "UPDATE orders SET status = '$new_status' WHERE order_id = $order_id";
    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('อัปเดตสถานะคำสั่งซื้อเรียบร้อยแล้ว!'); window.location.href='order_detail.php?id=$order_id';</script>";
        exit();
    } else {
        $error_msg = "ไม่สามารถอัปเดตสถานะได้: " . $conn->error;
    }
}

// 3. ดึงข้อมูลออเดอร์หลัก + ข้อมูลลูกค้า (JOIN ตาราง orders และ customers)
$sql_order = "SELECT o.*, c.first_name, c.last_name, c.phone, c.email, c.address 
              FROM orders o 
              LEFT JOIN customers c ON o.customer_id = c.customer_id 
              WHERE o.order_id = $order_id";
$result_order = $conn->query($sql_order);

if ($result_order->num_rows > 0) {
    $order = $result_order->fetch_assoc();
} else {
    echo "<script>alert('ไม่พบข้อมูลคำสั่งซื้อนี้ในระบบ'); window.location.href='index.php';</script>";
    exit();
}

// 4. ดึงรายการสินค้าในออเดอร์นี้ (JOIN ตาราง order_items และ products)
$sql_items = "SELECT oi.*, p.product_name, p.product_image 
              FROM order_items oi 
              LEFT JOIN products p ON oi.product_id = p.product_id 
              WHERE oi.order_id = $order_id";
$result_items = $conn->query($sql_items);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดคำสั่งซื้อ #<?php echo $order_id; ?> - แอดมิน</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-header { background-color: white; padding: 15px 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .status-badge { font-size: 1rem; padding: 6px 12px; }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h5 class="m-0"><i class="bi bi-receipt"></i> รายละเอียดคำสั่งซื้อ หมายเลข #<?php echo $order_id; ?></h5>
            <a href="index.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> กลับไปหน้าจัดการ</a>
        </div>

        <div class="container mt-4 mb-5">
            <?php if(isset($error_msg)) { echo "<div class='alert alert-danger'>$error_msg</div>"; } ?>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white fw-bold"><i class="bi bi-box-seam"></i> รายการสินค้าที่สั่งซื้อ</div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="padding-left: 20px;">รูปสินค้า</th>
                                            <th>ชื่อสินค้า</th>
                                            <th>ราคา/หน่วย</th>
                                            <th>จำนวน</th>
                                            <th style="padding-right: 20px;" class="text-end">ยอดรวม</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        while($item = $result_items->fetch_assoc()) { 
                                            // ตรวจสอบรูปภาพสินค้า
                                            if (!empty($item['product_image']) && file_exists("../" . $item['product_image'])) {
                                                $img_src = "../" . $item['product_image'];
                                            } else {
                                                $img_src = "https://placehold.co/100x100?text=No+Img";
                                            }
                                        ?>
                                            <tr>
                                                <td style="padding-left: 20px;">
                                                    <img src="<?php echo $img_src; ?>" alt="รูปสินค้า" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                                </td>
                                                <td class="fw-bold"><?php echo htmlspecialchars($item['product_name'] ?? 'สินค้าถูกลบออกจากระบบ'); ?></td>
                                                <td>฿<?php echo number_format($item['unit_price'], 2); ?></td>
                                                <td><?php echo $item['quantity']; ?> ชิ้น</td>
                                                <td style="padding-right: 20px;" class="text-end fw-bold text-danger">฿<?php echo number_format($item['subtotal'], 2); ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-white p-3 text-end">
                            <span class="fs-5 me-2">ยอดรวมสุทธิทั้งหมด:</span>
                            <span class="fs-3 fw-bold text-danger">฿<?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white fw-bold"><i class="bi bi-person"></i> ข้อมูลผู้สั่งซื้อ / จัดส่ง</div>
                        <div class="card-body">
                            <p class="mb-2"><strong>ชื่อ-นามสกุล:</strong> <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></p>
                            <p class="mb-2"><strong>เบอร์โทรศัพท์:</strong> <span class="text-primary fw-bold"><?php echo htmlspecialchars($order['phone']); ?></span></p>
                            <p class="mb-2"><strong>อีเมล:</strong> <?php echo htmlspecialchars($order['email'] ?? '-'); ?></p>
                            <p class="mb-0"><strong>ที่อยู่จัดส่ง:</strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($order['address']); ?></small>
                            </p>
                            <hr>
                            <p class="mb-0 text-muted small"><i class="bi bi-clock"></i> วันที่สั่งซื้อ: <?php echo date_format(date_create($order['order_date']), "d/m/Y H:i"); ?></p>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-bold"><i class="bi bi-gear"></i> จัดการสถานะคำสั่งซื้อ</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label d-block">สถานะปัจจุบัน:</label>
                                <?php
                                // แสดงสีตามสถานะออเดอร์
                                switch($order['status']) {
                                    case 'Pending':   echo '<span class="badge bg-warning text-dark status-badge"><i class="bi bi-hourglass-split"></i> รอการยืนยัน / รอโอนเงิน</span>'; break;
                                    case 'Paid':      echo '<span class="badge bg-primary status-badge"><i class="bi bi-cash-coin"></i> ชำระเงินแล้ว</span>'; break;
                                    case 'Shipped':   echo '<span class="badge bg-info text-dark status-badge"><i class="bi bi-truck"></i> จัดส่งเรียบร้อย</span>'; break;
                                    case 'Completed': echo '<span class="badge bg-success status-badge"><i class="bi bi-check-all"></i> สำเร็จเสร็จสิ้น</span>'; break;
                                    case 'Cancelled': echo '<span class="badge bg-danger status-badge"><i class="bi bi-x-circle"></i> ยกเลิกออเดอร์</span>'; break;
                                }
                                ?>
                            </div>

                            <form action="" method="POST" class="border-top pt-3">
                                <label class="form-label fw-bold">เปลี่ยนสถานะเป็น:</label>
                                <select class="form-select mb-3" name="status">
                                    <option value="Pending" <?php if($order['status'] == 'Pending') echo 'selected'; ?>>รอการยืนยัน / รอโอนเงิน</option>
                                    <option value="Paid" <?php if($order['status'] == 'Paid') echo 'selected'; ?>>ชำระเงินแล้ว (เตรียมจัดส่ง)</option>
                                    <option value="Shipped" <?php if($order['status'] == 'Shipped') echo 'selected'; ?>>จัดส่งเรียบร้อย</option>
                                    <option value="Completed" <?php if($order['status'] == 'Completed') echo 'selected'; ?>>สำเร็จเสร็จสิ้น</option>
                                    <option value="Cancelled" <?php if($order['status'] == 'Cancelled') echo 'selected'; ?>>ยกเลิกออเดอร์</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary w-100 fw-bold">
                                    <i class="bi bi-save"></i> บันทึกการเปลี่ยนสถานะ
                                </button>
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