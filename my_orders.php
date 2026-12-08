<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; // สำหรับแสดงตัวเลขตะกร้าบน Navbar

$sql = "SELECT * FROM orders WHERE customer_id = $customer_id ORDER BY order_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการสั่งซื้อ - สงพรค้าไม้</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* สไตล์หลักคุมโทนเดียวกับหน้า Index */
        body { font-family: 'Prompt', sans-serif; background-color: #F2EFE9; color: #333333; display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { background-color: #2F2B28 !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 12px 0; }
        .nav-link, .navbar-brand { color: #F5F5F5 !important; font-weight: 400; }
        .nav-link:hover { color: #D4C4B7 !important; }
        .navbar-brand { font-weight: 500; font-size: 1.4rem; letter-spacing: 0.5px; }
        
        /* สไตล์การ์ดออเดอร์ */
        .order-card { 
            border: none; 
            border-left: 6px solid #8C6A53; /* แถบสีน้ำตาลไม้ */
            border-radius: 12px; 
            background: #FFFFFF; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
        }
        .order-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        
        /* ปุ่มสไตล์มินิมอล */
        .btn-custom { background-color: #8C6A53; color: #FFF; border-radius: 8px; padding: 6px 16px; transition: 0.3s; font-weight: 500; border: none; }
        .btn-custom:hover { background-color: #6E5240; color: #FFF; }
        .btn-outline-custom { border: 1.5px solid #8C6A53; color: #8C6A53; border-radius: 8px; padding: 6px 16px; transition: 0.3s; font-weight: 500; background: transparent; }
        .btn-outline-custom:hover { background: #8C6A53; color: #FFF; }
        
        /* สีป้ายสถานะ (โทนพาสเทล/เอิร์ธโทน) */
        .badge-status { padding: 6px 14px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; }
        .status-pending { background-color: #FDF3C6; color: #9A6F00; }
        .status-paid { background-color: #D1E7DD; color: #0F5132; }
        .status-shipped { background-color: #E2E8F0; color: #334155; }
        .status-completed { background-color: #D2DECA; color: #4B633D; } /* สีเขียวใบไม้ */
        .status-cancelled { background-color: #F8D7DA; color: #842029; }
        
        .main-content { flex: 1; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-box-seam"></i> ทรงพรค้าไม้</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-2 text-light"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">หน้าแรก</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">สินค้าทั้งหมด</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact">ติดต่อเรา</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold text-white" href="my_orders.php">ประวัติการสั่งซื้อ</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <a href="profile.php" class="text-decoration-none text-light fw-medium"><i class="bi bi-person-circle text-warning"></i> <?php echo $_SESSION['customer_name']; ?></a>
                    <a href="logout.php" class="text-decoration-none text-danger small ms-2">ออกจากระบบ</a>
                    <a href="cart.php" class="btn btn-outline-light rounded-circle position-relative p-2 ms-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-bag"></i>
                        <?php if($cart_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                <?php echo $cart_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5 main-content" style="max-width: 900px;">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary border-opacity-25">
            <h3 class="m-0 fw-bold text-dark"><i class="bi bi-clock-history"></i> ประวัติการสั่งซื้อของฉัน</h3>
            <a href="products.php" class="btn btn-outline-custom"><i class="bi bi-arrow-left"></i> เลือกซื้อสินค้าต่อ</a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card order-card mb-3 p-2">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">ออเดอร์ #<?php echo $row['order_id']; ?></h5>
                            <small class="text-muted"><i class="bi bi-calendar-event"></i> วันที่: <?php echo date('d/m/Y H:i', strtotime($row['order_date'])); ?></small>
                        </div>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            
                            <!-- ปุ่มดูรายละเอียด -->
                            <button type="button" class="btn btn-outline-custom btn-sm" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $row['order_id']; ?>">
                                <i class="bi bi-list-ul"></i> ดูรายละเอียด
                            </button>
                            
                            <!-- ตั้งค่าสีและข้อความป้ายสถานะ -->
                            <?php
                                $status = $row['status'];
                                switch ($status) {
                                    case 'Pending':   $bg = 'status-pending'; $icon = 'bi-clock'; $text = 'รอดำเนินการ'; break;
                                    case 'Paid':      $bg = 'status-paid';    $icon = 'bi-credit-card'; $text = 'ชำระเงินแล้ว'; break;
                                    case 'Shipped':   $bg = 'status-shipped'; $icon = 'bi-truck'; $text = 'จัดส่งแล้ว'; break;
                                    case 'Completed': $bg = 'status-completed'; $icon = 'bi-check2-circle'; $text = 'สำเร็จ'; break;
                                    case 'Cancelled': $bg = 'status-cancelled'; $icon = 'bi-x-circle'; $text = 'ยกเลิก'; break;
                                    default:          $bg = 'bg-secondary text-white'; $icon = 'bi-question-circle'; $text = $status;
                                }
                            ?>
                            <span class="badge badge-status <?php echo $bg; ?>">
                                <i class="bi <?php echo $icon; ?>"></i> <?php echo $text; ?>
                            </span>
                            
                            <a href="https://line.me/R/ti/p/@your_line_id" target="_blank" class="btn btn-custom btn-sm">
                                <i class="bi bi-chat-dots"></i> สอบถาม
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Modal รายละเอียดออเดอร์ -->
                <div class="modal fade" id="orderModal<?php echo $row['order_id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius: 16px; border: none;">
                            <div class="modal-header bg-light border-0" style="border-radius: 16px 16px 0 0;">
                                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-receipt"></i> รายการสินค้า #<?php echo $row['order_id']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle">
                                        <thead class="border-bottom">
                                            <tr class="text-muted small">
                                                <th>รายการสินค้า</th>
                                                <th class="text-center">จำนวน</th>
                                                <th class="text-end">ราคา</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $o_id = $row['order_id'];
                                            $items = $conn->query("SELECT oi.*, p.product_name FROM order_items oi JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = $o_id");
                                            while($item = $items->fetch_assoc()) {
                                                echo "<tr>
                                                        <td class='fw-medium'>{$item['product_name']}</td>
                                                        <td class='text-center'>{$item['quantity']}</td>
                                                        <td class='text-end'>฿".number_format($item['subtotal'], 2)."</td>
                                                      </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3 mt-3 rounded" style="background-color: #F2EFE9;">
                                    <h6 class="text-end fw-bold m-0" style="color: #8C6A53;">ยอดรวมสุทธิ: ฿<?php echo number_format($row['total_amount'], 2); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert text-center py-5 rounded-4" style="background-color: #FFFFFF; border: 1px dashed #D4C4B7;">
                <i class="bi bi-bag-x" style="font-size: 3rem; color: #D4C4B7;"></i>
                <h5 class="text-dark mt-3">ยังไม่มีประวัติการสั่งซื้อ</h5>
                <p class="text-muted mb-4">ลองดูสินค้าสวยๆ ในร้านของเราก่อนสิครับ</p>
                <a href="products.php" class="btn btn-custom px-4">ไปช้อปปิ้งกันเลย</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer id="contact" class="bg-white border-top pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-5">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-box-seam"></i> สงพรค้าไม้</h5>
                    <p class="text-muted small pe-md-5">สตูดิโองานไม้และเฟอร์นิเจอร์ คัดสรรวัสดุคุณภาพเยี่ยม เพื่อเติมเต็มพื้นที่ในบ้านของคุณให้สมบูรณ์แบบ</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3 text-dark">ติดต่อเรา</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> 123 ม.1 ถ.สุขุมวิท กทม. 10110</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> 081-234-5678</li>
                        <li class="mb-2"><i class="bi bi-line me-2"></i> @songporn_wood</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3 text-dark">สำหรับผู้ดูแลระบบ</h6>
                    <a href="admin/index.php" class="text-muted text-decoration-none small hover-dark"><i class="bi bi-person-lock me-1"></i> เข้าสู่ระบบหลังบ้าน</a>
                </div>
            </div>
            <hr class="my-4 text-muted opacity-25">
            <div class="text-center">
                <p class="mb-0 small text-muted">&copy; 2026 สงพรค้าไม้. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>