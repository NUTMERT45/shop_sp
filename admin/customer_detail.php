<?php
require_once 'check_login.php';
require_once '../connect.php';

if (!isset($_GET['id'])) {
    header("Location: customers.php");
    exit();
}
$customer_id = intval($_GET['id']);

// 1. ดึงข้อมูลลูกค้า
$sql_customer = "SELECT * FROM customers WHERE customer_id = $customer_id";
$res_customer = $conn->query($sql_customer);

if ($res_customer->num_rows == 0) {
    echo "<script>alert('ไม่พบข้อมูลลูกค้ารายนี้ในระบบ'); window.location.href='customers.php';</script>";
    exit();
}
$customer = $res_customer->fetch_assoc();

// 2. ดึงประวัติคำสั่งซื้อของลูกค้ารายนี้ทั้งหมด
$sql_orders = "SELECT * FROM orders WHERE customer_id = $customer_id ORDER BY order_id DESC";
$res_orders = $conn->query($sql_orders);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลลูกค้า #<?php echo $customer_id; ?> - แอดมิน</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-header { background-color: white; padding: 15px 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h5 class="m-0"><i class="bi bi-person-vcard"></i> ประวัติและข้อมูลลูกค้ารหัส #<?php echo $customer_id; ?></h5>
            <a href="customers.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> กลับไปหน้ารายชื่อลูกค้า</a>
        </div>

        <div class="container mt-4 mb-5">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white fw-bold"><i class="bi bi-person-circle"></i> ข้อมูลติดต่อ / จัดส่ง</div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-3 text-primary"><?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?></h5>
                            <p class="mb-2"><i class="bi bi-telephone text-muted"></i> <strong>เบอร์โทร:</strong> <?php echo htmlspecialchars($customer['phone']); ?></p>
                            <p class="mb-2"><i class="bi bi-envelope text-muted"></i> <strong>อีเมล:</strong> <?php echo htmlspecialchars($customer['email'] ?? '-'); ?></p>
                            <hr>
                            <p class="mb-1 fw-bold"><i class="bi bi-geo-alt text-muted"></i> ที่อยู่จัดส่งประจำ:</p>
                            <p class="text-muted bg-light p-2 rounded"><?php echo htmlspecialchars($customer['address']); ?></p>
                            <p class="text-muted small mt-3 mb-0"><i class="bi bi-calendar-check"></i> เป็นลูกค้าเมื่อ: <?php echo date_format(date_create($customer['created_at']), "d/m/Y H:i"); ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-bag-check"></i> ประวัติการสั่งซื้อ (<?php echo $res_orders->num_rows; ?> ออเดอร์)</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="padding-left: 20px;">หมายเลขบิล</th>
                                            <th>วันที่สั่งซื้อ</th>
                                            <th>ยอดรวม</th>
                                            <th>สถานะ</th>
                                            <th class="text-center">ดูรายละเอียดสินค้า</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($res_orders->num_rows > 0) { ?>
                                            <?php while($order = $res_orders->fetch_assoc()) { 
                                                // แปลงสีของสถานะ
                                                $badge_class = 'bg-secondary';
                                                $status_text = $order['status'];
                                                if ($status_text == 'Pending') { $badge_class = 'bg-warning text-dark'; $status_text = 'รอชำระเงิน'; }
                                                if ($status_text == 'Paid') { $badge_class = 'bg-primary'; $status_text = 'ชำระเงินแล้ว'; }
                                                if ($status_text == 'Shipped') { $badge_class = 'bg-info text-dark'; $status_text = 'จัดส่งแล้ว'; }
                                                if ($status_text == 'Completed') { $badge_class = 'bg-success'; $status_text = 'สำเร็จ'; }
                                                if ($status_text == 'Cancelled') { $badge_class = 'bg-danger'; $status_text = 'ยกเลิก'; }
                                            ?>
                                                <tr>
                                                    <td style="padding-left: 20px;" class="fw-bold text-primary">#<?php echo $order['order_id']; ?></td>
                                                    <td><?php echo date_format(date_create($order['order_date']), "d/m/Y H:i"); ?></td>
                                                    <td class="text-danger fw-bold">฿<?php echo number_format($order['total_amount'], 2); ?></td>
                                                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo $status_text; ?></span></td>
                                                    <td class="text-center">
                                                        <a href="order_detail.php?id=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-search"></i> ดูบิลนี้
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">
                                                    <i class="bi bi-basket" style="font-size: 2rem;"></i><br>
                                                    ลูกค้ารายนี้ยังไม่มีประวัติการสั่งซื้อ
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>