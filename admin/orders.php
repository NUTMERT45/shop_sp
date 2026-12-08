<?php
session_start();
// ถ้ามีระบบเช็คล็อกอินแอดมิน ให้ใส่ require_once 'check_login.php'; ตรงนี้ด้วยครับ
require_once '../connect.php';

// 1. ระบบจัดการเมื่อแอดมินกดเปลี่ยนสถานะ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $conn->real_escape_string($_POST['status']);
    
    $update_sql = "UPDATE orders SET status = '$new_status' WHERE order_id = $order_id";
    if($conn->query($update_sql)) {
        echo "<script>alert('อัปเดตสถานะออเดอร์ #$order_id สำเร็จ!'); window.location='orders.php';</script>";
    }
}

// ระบบค้นหา (รับค่าจาก GET)
$search_condition = "";
$search_text = "";
if (isset($_GET['search']) && trim($_GET['search']) !== '') {
    $search_text = $conn->real_escape_string(trim($_GET['search']));
    // ค้นหาจาก เลขที่ออเดอร์, ชื่อ, นามสกุล หรือ สถานะ
    $search_condition = " WHERE o.order_id LIKE '%$search_text%' 
                          OR c.first_name LIKE '%$search_text%' 
                          OR c.last_name LIKE '%$search_text%' 
                          OR o.status LIKE '%$search_text%' ";
}

// 2. ดึงข้อมูลบิลสั่งซื้อ พร้อมเชื่อมข้อมูลชื่อลูกค้า (เพิ่มเงื่อนไขค้นหาถ้ามี)
$sql = "SELECT o.*, c.first_name, c.last_name 
        FROM orders o 
        LEFT JOIN customers c ON o.customer_id = c.customer_id 
        $search_condition
        ORDER BY o.order_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการสั่งซื้อ - Admin</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; padding-top: 20px; }
        .sidebar a { color: #cfd8dc; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background-color: #495057; color: white; }
        .admin-header { background-color: white; padding: 15px 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar d-none d-md-block">
                <h4 class="text-center mb-4"><i class="bi bi-shield-lock"></i> Admin Panel</h4>
                <a href="dashboard.php" ><i class="bi bi-speedometer2"></i> ภาพรวมระบบ</a>
                <a href="index.php"><i class="bi bi-box-seam"></i> จัดการสินค้า</a>
                <a href="categories.php"><i class="bi bi-tags"></i> จัดการหมวดหมู่</a>
                <a href="orders.php" class="bg-primary text-white"><i class="bi bi-cart-check"></i> รายการสั่งซื้อ</a>
                <a href="customers.php"><i class="bi bi-people"></i> ข้อมูลลูกค้า</a>
                <hr class="text-secondary">
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> ดูหน้าร้าน</a>
                <a href="logout.php" class="text-danger mt-auto"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
            </div>

            <div class="col-md-10 p-0">
                <div class="admin-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-primary"><i class="bi bi-receipt"></i> จัดการรายการสั่งซื้อ</h5>
                    
                    <!-- ส่วนที่เพิ่มใหม่: ฟอร์มค้นหา -->
                    <form action="" method="GET" class="d-flex align-items-center">
                        <input type="text" name="search" class="form-control form-control-sm me-2" 
                               placeholder="ค้นหาเลขที่บิล, ชื่อลูกค้า..." 
                               value="<?php echo htmlspecialchars(isset($_GET['search']) ? $_GET['search'] : ''); ?>">
                        <button type="submit" class="btn btn-sm btn-primary text-nowrap"><i class="bi bi-search"></i> ค้นหา</button>
                        <?php if(!empty($_GET['search'])): ?>
                            <a href="orders.php" class="btn btn-sm btn-outline-secondary ms-2 text-nowrap">ล้าง</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="p-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>เลขที่บิล</th>
                                            <th>วันที่สั่งซื้อ</th>
                                            <th>ชื่อลูกค้า</th>
                                            <th>ยอดรวม</th>
                                            <th>สถานะปัจจุบัน</th>
                                            <th class="text-center">จัดการ (อัปเดตสถานะ)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result->num_rows > 0): ?>
                                            <?php while($row = $result->fetch_assoc()): ?>
                                                <tr>
                                                    <td class="fw-bold">#<?php echo $row['order_id']; ?></td>
                                                    <td><small><?php echo date('d/m/Y H:i', strtotime($row['order_date'])); ?></small></td>
                                                    <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                                    <td class="fw-bold text-danger">฿<?php echo number_format($row['total_amount'], 2); ?></td>
                                                    
                                                    <td>
                                                        <?php 
                                                            $status = $row['status'];
                                                            $badge = 'bg-secondary';
                                                            if($status == 'Pending') $badge = 'bg-warning text-dark';
                                                            if($status == 'Paid') $badge = 'bg-info text-dark';
                                                            if($status == 'Shipped') $badge = 'bg-primary';
                                                            if($status == 'Completed') $badge = 'bg-success';
                                                            if($status == 'Cancelled') $badge = 'bg-danger';
                                                        ?>
                                                        <span class="badge <?php echo $badge; ?> fs-6"><?php echo $status; ?></span>
                                                    </td>

                                                    <td class="text-center">
                                                        <form action="" method="POST" class="d-inline-block me-2">
                                                            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                                            <input type="hidden" name="update_status" value="1">
                                                            <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                                                <option value="Pending" <?php if($status == 'Pending') echo 'selected'; ?>>รอดำเนินการ</option>
                                                                <option value="Paid" <?php if($status == 'Paid') echo 'selected'; ?>>ชำระเงินแล้ว</option>
                                                                <option value="Shipped" <?php if($status == 'Shipped') echo 'selected'; ?>>จัดส่งแล้ว</option>
                                                                <option value="Completed" <?php if($status == 'Completed') echo 'selected'; ?>>ส่งมอบสำเร็จ</option>
                                                                <option value="Cancelled" <?php if($status == 'Cancelled') echo 'selected'; ?>>ยกเลิกออเดอร์</option>
                                                            </select>
                                                        </form>
                                                        
                                                        <a href="order_detail.php?id=<?php echo $row['order_id']; ?>" class="btn btn-sm btn-info text-white" title="ดูรายละเอียดสินค้า">
                                                            <i class="bi bi-eye"></i> ดูบิล
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr><td colspan="6" class="text-center text-muted py-5">
                                                <i class="bi bi-inbox fs-1 d-block mb-3"></i> 
                                                <?php echo !empty($_GET['search']) ? 'ไม่พบรายการสั่งซื้อที่ค้นหา' : 'ยังไม่มีรายการสั่งซื้อเข้ามา'; ?>
                                            </td></tr>
                                        <?php endif; ?>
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