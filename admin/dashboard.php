<?php
require_once 'check_login.php';
require_once '../connect.php';

// ดึงจำนวนออเดอร์ใหม่ที่ยังไม่ได้จัดการ (สถานะ Pending)
$sql_pending = "SELECT COUNT(*) AS new_orders FROM orders WHERE status = 'Pending'";
$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();
$new_orders_count = $row_pending['new_orders'] ?? 0;

// ====== ดึงข้อมูลสรุปผล Dashboard ======
// 1. ดึงยอดขายรวม (เฉพาะออเดอร์สถานะ Completed)
$sql_revenue = "SELECT SUM(total_amount) AS total_revenue FROM orders WHERE status = 'Completed'";
$revenue_res = $conn->query($sql_revenue)->fetch_assoc();
$total_revenue = $revenue_res['total_revenue'] ?? 0;

// 2. ดึงจำนวนคำสั่งซื้อทั้งหมด
$sql_all_orders = "SELECT COUNT(*) AS total_orders FROM orders";
$orders_res = $conn->query($sql_all_orders)->fetch_assoc();
$total_orders = $orders_res['total_orders'] ?? 0;

// 3. ดึงจำนวนสินค้าทั้งหมด
$sql_all_products = "SELECT COUNT(*) AS total_products FROM products";
$products_res = $conn->query($sql_all_products)->fetch_assoc();
$total_products = $products_res['total_products'] ?? 0;

// 4. ดึงจำนวนลูกค้าทั้งหมด
$sql_customers = "SELECT COUNT(*) AS total_customers FROM customers";
$customers_res = $conn->query($sql_customers)->fetch_assoc();
$total_customers = $customers_res['total_customers'] ?? 0;

// 5. ดึงคำสั่งซื้อล่าสุด 5 รายการ
$sql_recent_orders = "SELECT o.order_id, o.total_amount, o.status, o.order_date, c.first_name, c.last_name 
                      FROM orders o 
                      LEFT JOIN customers c ON o.customer_id = c.customer_id 
                      ORDER BY o.order_id DESC LIMIT 5";
$recent_orders = $conn->query($sql_recent_orders);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ภาพรวมระบบ - แอดมิน</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* ----- ส่วนที่แก้ไข: ทำให้ Sidebar ติดหนึบอยู่กับที่ ----- */
        .sidebar { 
            height: 100vh;           /* บังคับให้ความสูงเท่ากับหน้าจอพอดี */
            position: sticky;        /* สั่งให้เมนูติดหนึบเวลาเลื่อนจอ */
            top: 0;                  /* ให้ติดหนึบชิดขอบบนสุด */
            overflow-y: auto;        /* ถ้าเมนูยาวเกินหน้าจอ ให้โชว์แถบเลื่อนเฉพาะเมนูได้ */
            background-color: #343a40; 
            color: white; 
            padding-top: 20px; 
            display: flex; 
            flex-direction: column;  /* เพื่อให้ปุ่ม "ออกจากระบบ" โดนดันไปอยู่ล่างสุด */
        }
        /* ------------------------------------------------ */
        .sidebar a { color: #cfd8dc; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background-color: #495057; color: white; }

        /* ----- ส่วนที่แก้ไข: ทำให้แถบหัวข้อด้านบนติดหนึบ ----- */
        .admin-header { 
            background-color: white; 
            padding: 15px 20px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
            position: sticky; /* สั่งให้ติดหนึบเวลาเลื่อนจอ */
            top: 0;           /* ให้ติดที่ระยะ 0px จากขอบบน */
            z-index: 1000;    /* บังคับให้ลอยอยู่ชั้นบนสุด (ไม่ให้ตารางเลื่อนมาทับ) */
        }
        /* --------------------------------------------------- */
    </style>
</head>
<body>

    <div class="container-fluid">
        
        <div class="row">
            <!-- ส่วนด้านซ้ายคงไว้ตามเดิม เพิ่มแค่ปุ่ม Dashboard -->
            <div class="col-md-2 sidebar d-none d-md-block">
                <h4 class="text-center mb-4"><i class="bi bi-shield-lock"></i> Admin Panel</h4>
                
                <!-- ปุ่มที่เพิ่มเข้ามาใหม่ -->
                <a href="dashboard.php" class="bg-primary text-white"><i class="bi bi-speedometer2"></i> ภาพรวมระบบ</a>
                
                <a href="index.php"><i class="bi bi-box-seam"></i> จัดการสินค้า</a>
                <a href="categories.php"><i class="bi bi-tags"></i> จัดการหมวดหมู่</a>
                <a href="orders.php" class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cart-check"></i> รายการสั่งซื้อ</span>
                    <?php if($new_orders_count > 0): ?>
                       <span class="badge bg-danger rounded-pill"><?php echo $new_orders_count; ?></span>
                    <?php endif; ?>
                </a>
                <a href="customers.php"><i class="bi bi-people"></i> ข้อมูลลูกค้า</a>
                <div class="mt-auto">
                    <hr class="text-secondary mx-3">
                    <a href="../index.php" target="_blank" ><i class="bi bi-shop me-2"></i> ดูหน้าร้าน</a>
                    <a href="logout.php" class="text-danger mb-3"><i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ</a>
                </div>
            </div>

            <!-- ส่วนพื้นที่ด้านขวา (Dashboard) -->
            <div class="col-md-10 p-0">
                <div class="admin-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="m-0 mb-2 mb-md-0 fw-bold"><i class="bi bi-speedometer2 text-primary me-2"></i> ภาพรวมระบบ (Dashboard)</h5>
                    <div class="text-muted small">
                        ข้อมูลอัปเดตล่าสุด: <?php echo date('d/m/Y H:i'); ?>
                    </div>
                </div>

                <div class="p-4 p-md-5">
                    
                    <!-- ====== การ์ดสรุปผล 4 กล่อง ====== -->
                    <div class="row g-4 mb-5">
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="card text-white bg-success shadow-sm h-100 p-2" style="border-radius: 15px; border: none;">
                                <div class="card-body d-flex align-items-center">
                                    <div class="me-3"><i class="bi bi-cash-stack" style="font-size: 2.5rem; opacity: 0.8;"></i></div>
                                    <div>
                                        <h6 class="card-title mb-1 opacity-75">รายได้รวม (ส่งสำเร็จ)</h6>
                                        <h4 class="mb-0 fw-bold">฿<?php echo number_format($total_revenue, 0); ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="card text-white bg-info shadow-sm h-100 p-2" style="border-radius: 15px; border: none;">
                                <div class="card-body d-flex align-items-center">
                                    <div class="me-3"><i class="bi bi-cart-check" style="font-size: 2.5rem; opacity: 0.8;"></i></div>
                                    <div>
                                        <h6 class="card-title mb-1 opacity-75">คำสั่งซื้อทั้งหมด</h6>
                                        <h4 class="mb-0 fw-bold"><?php echo number_format($total_orders); ?> <span class="fs-6 fw-normal">รายการ</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="card text-white bg-primary shadow-sm h-100 p-2" style="border-radius: 15px; border: none;">
                                <div class="card-body d-flex align-items-center">
                                    <div class="me-3"><i class="bi bi-box-seam" style="font-size: 2.5rem; opacity: 0.8;"></i></div>
                                    <div>
                                        <h6 class="card-title mb-1 opacity-75">สินค้าในระบบ</h6>
                                        <h4 class="mb-0 fw-bold"><?php echo number_format($total_products); ?> <span class="fs-6 fw-normal">ชิ้น</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="card text-dark bg-warning shadow-sm h-100 p-2" style="border-radius: 15px; border: none;">
                                <div class="card-body d-flex align-items-center">
                                    <div class="me-3"><i class="bi bi-people" style="font-size: 2.5rem; opacity: 0.8;"></i></div>
                                    <div>
                                        <h6 class="card-title mb-1 opacity-75">ลูกค้าทั้งหมด</h6>
                                        <h4 class="mb-0 fw-bold"><?php echo number_format($total_customers); ?> <span class="fs-6 fw-normal">คน</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ====== ตารางออเดอร์ล่าสุด 5 รายการ ====== -->
                    <div class="card shadow-sm border-0" style="border-radius: 15px;">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                            <h6 class="m-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i> คำสั่งซื้อ 5 รายการล่าสุด</h6>
                            <a href="orders.php" class="btn btn-sm btn-outline-primary">ดูทั้งหมด</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0 text-center">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="py-3">รหัสสั่งซื้อ</th>
                                            <th class="text-start">ชื่อลูกค้า</th>
                                            <th>วันที่สั่งซื้อ</th>
                                            <th class="text-end">ยอดรวม</th>
                                            <th>สถานะ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($recent_orders->num_rows > 0) { ?>
                                            <?php while($order = $recent_orders->fetch_assoc()) { 
                                                // กำหนดสีของ Badge ให้ตรงกับสถานะ
                                                $badge_color = 'bg-secondary';
                                                switch($order['status']) {
                                                    case 'Pending': $badge_color = 'bg-warning text-dark'; break;
                                                    case 'Paid': $badge_color = 'bg-info text-dark'; break;
                                                    case 'Shipped': $badge_color = 'bg-primary'; break;
                                                    case 'Completed': $badge_color = 'bg-success'; break;
                                                    case 'Cancelled': $badge_color = 'bg-danger'; break;
                                                }
                                            ?>
                                                <tr>
                                                    <td class="fw-bold text-muted">#<?php echo $order['order_id']; ?></td>
                                                    <td class="text-start"><?php echo htmlspecialchars(($order['first_name'] ?? 'ไม่ระบุ') . ' ' . ($order['last_name'] ?? '')); ?></td>
                                                    <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                                                    <td class="text-end fw-bold text-success">฿<?php echo number_format($order['total_amount'], 2); ?></td>
                                                    <td><span class="badge <?php echo $badge_color; ?> px-3 py-2 rounded-pill"><?php echo $order['status']; ?></span></td>
                                                </tr>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <tr><td colspan="5" class="text-center text-muted py-4">ยังไม่มีรายการสั่งซื้อในขณะนี้</td></tr>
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