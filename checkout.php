<?php
session_start();
require_once 'connect.php'; 

// 1. ป้องกันคนไม่ได้ล็อกอิน
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

// 2. ดึงข้อมูลลูกค้าจากฐานข้อมูลมารอไว้
$customer_id = $_SESSION['customer_id'];
$sql_user = "SELECT * FROM customers WHERE customer_id = $customer_id";
$result_user = $conn->query($sql_user);
$user = $result_user->fetch_assoc();

// 3. ถ้าไม่มีของในตะกร้า ให้เด้งกลับไปหน้าร้าน
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// 4. ถ้ามีการกดปุ่ม "ยืนยันการสั่งซื้อ"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับรหัสลูกค้าที่ซ่อนมากับฟอร์ม
    $customer_id_from_form = $_POST['customer_id'];

    $conn->begin_transaction();

    try {
        // *** ไม่ต้อง INSERT ลูกค้าใหม่แล้ว ใช้ ID ที่มีได้เลย ***

        // 1. คำนวณยอดรวมทั้งหมดเพื่อสร้างบิล
        $total_amount = 0;
        $product_ids = implode(',', array_keys($_SESSION['cart']));
        $sql_products = "SELECT product_id, price FROM products WHERE product_id IN ($product_ids)";
        $result_products = $conn->query($sql_products);
        
        $products_data = [];
        $sql_order = "INSERT INTO orders (customer_id, total_amount, status) 
              VALUES ('$customer_id_from_form', '$total_amount', 'Pending')";
        while($row = $result_products->fetch_assoc()) {
            $qty = $_SESSION['cart'][$row['product_id']];
            $total_amount += ($row['price'] * $qty);
            $products_data[$row['product_id']] = $row['price'];
        }

        // 2. บันทึกบิลลงตาราง orders
        $sql_order = "INSERT INTO orders (customer_id, total_amount, status) 
                      VALUES ('$customer_id_from_form', '$total_amount', 'Pending')";
        $conn->query($sql_order);
        $order_id = $conn->insert_id;

        // 3. บันทึกรายการสินค้าลงตาราง order_items
        foreach ($_SESSION['cart'] as $p_id => $qty) {
            $unit_price = $products_data[$p_id];
            $subtotal = $unit_price * $qty;
            
            $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) 
                         VALUES ('$order_id', '$p_id', '$qty', '$unit_price', '$subtotal')";
            $conn->query($sql_item);

            // ตัดสต็อกสินค้า
            $conn->query("UPDATE products SET stock_quantity = stock_quantity - $qty WHERE product_id = '$p_id'");
        }

        $conn->commit();
        unset($_SESSION['cart']); // ล้างตะกร้า
        header("Location: order_success.php?order_id=" . $order_id);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        $error_msg = "เกิดข้อผิดพลาดในการสั่งซื้อ: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ดำเนินการสั่งซื้อ - สงพรค้าไม้</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style> body { background-color: #f8f9fa; } </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-shop"></i> สงพรค้าไม้ - ดำเนินการสั่งซื้อ</a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <?php if(isset($error_msg)) { echo "<div class='alert alert-danger'>$error_msg</div>"; } ?>
        
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-7 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom-0 pt-3"><h5 class="m-0 fw-bold text-primary"><i class="bi bi-geo-alt-fill"></i> ข้อมูลการจัดส่ง</h5></div>
                        <div class="card-body">
                            
                            <div class="alert alert-secondary mb-0">
                                <h6 class="mb-3 border-bottom pb-2">ผู้รับ: <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h6>
                                <p class="mb-1"><i class="bi bi-telephone"></i> <strong>เบอร์โทรศัพท์:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                                <?php if(!empty($user['email'])): ?>
                                    <p class="mb-1"><i class="bi bi-envelope"></i> <strong>อีเมล:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                <?php endif; ?>
                                <p class="mb-0"><i class="bi bi-house-door"></i> <strong>ที่อยู่จัดส่ง:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                            </div>
                            
                            <input type="hidden" name="customer_id" value="<?php echo $user['customer_id']; ?>">
                            
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white"><h5 class="m-0 fw-bold">สรุปคำสั่งซื้อ</h5></div>
                        <div class="card-body">
                            <?php
                            $total = 0;
                            $product_ids = implode(',', array_keys($_SESSION['cart']));
                            $result = $conn->query("SELECT product_id, product_name, price FROM products WHERE product_id IN ($product_ids)");
                            
                            while($row = $result->fetch_assoc()) {
                                $id = $row['product_id'];
                                $qty = $_SESSION['cart'][$id];
                                $subtotal = $row['price'] * $qty;
                                $total += $subtotal;
                            ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php echo htmlspecialchars($row['product_name']); ?> (x<?php echo $qty; ?>)</span>
                                    <span>฿<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                            <?php } ?>
                            
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5 text-danger">
                                <span>ยอดรวมสุทธิ</span>
                                <span>฿<?php echo number_format($total, 2); ?></span>
                            </div>
                            <p class="text-muted small mt-2">* ระบบจะบันทึกออเดอร์เข้าสู่ระบบ กรุณากดยืนยันคำสั่งซื้อ</p>
                            
                            <button type="submit" class="btn btn-success w-100 py-2 mt-3 fw-bold">
                                <i class="bi bi-check-circle"></i> ยืนยันการสั่งซื้อ
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">กลับไปเลือกสินค้าเพิ่ม</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>