<?php
require_once 'check_login.php';
require_once '../connect.php';
// ดึงจำนวนออเดอร์ใหม่ที่ยังไม่ได้จัดการ (สถานะ Pending)
$sql_pending = "SELECT COUNT(*) AS new_orders FROM orders WHERE status = 'Pending'";
$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();
$new_orders_count = $row_pending['new_orders'];

// 1. รับค่าคำค้นหา
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// 2. สร้างเงื่อนไข WHERE (ค้นหาจากชื่อ นามสกุล หรือเบอร์โทร)
$where_clause = "";
if ($search != '') {
    $where_clause = " WHERE first_name LIKE '%$search%' 
                      OR last_name LIKE '%$search%' 
                      OR phone LIKE '%$search%' ";
}

// 3. ดึงข้อมูล
$sql = "SELECT * FROM customers $where_clause ORDER BY customer_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลลูกค้า - แอดมิน</title>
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
                <a href="orders.php" class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cart-check"></i> รายการสั่งซื้อ</span>
                        <?php if($new_orders_count > 0): ?> 
                    <span class="badge bg-danger rounded-pill"><?php echo $new_orders_count; ?></span>
                        <?php endif; ?>
                </a>
                <a href="customers.php" class="bg-primary text-white"><i class="bi bi-people"></i> ข้อมูลลูกค้า</a>
                <hr class="text-secondary">
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> ดูหน้าร้าน</a>
                <a href="logout.php" class="text-danger mt-auto"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
            </div>

            <div class="col-md-10 p-0">
                <div class="admin-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="m-0 mb-2 mb-md-0">รายชื่อลูกค้าในระบบ <span class="badge bg-secondary fs-6 ms-2"><?php echo $result->num_rows; ?></span></h5>
                    
                    <form action="" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-sm me-1" placeholder="ค้นหาชื่อ, นามสกุล, เบอร์โทร..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
                        <?php if($search != '') { ?>
                            <a href="customers.php" class="btn btn-sm btn-outline-danger ms-1" title="ล้างการค้นหา"><i class="bi bi-x-lg"></i></a>
                        <?php } ?>
                    </form>
                </div>

                <div class="p-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>รหัส</th>
                                            <th>ชื่อ - นามสกุล</th>
                                            <th>เบอร์โทรศัพท์</th>
                                            <th style="width: 30%;">ที่อยู่จัดส่ง</th>
                                            <th>วันที่สมัคร</th>
                                            <th>จัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result->num_rows > 0) { ?>
                                            <?php while($row = $result->fetch_assoc()) { 
                                                $formatted_date = date_format(date_create($row['created_at']), "d/m/Y H:i");
                                            ?>
                                                <tr>
                                                    <td>#<?php echo $row['customer_id']; ?></td>
                                                    <td class="fw-bold"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                                    <td><small class="text-muted"><?php echo htmlspecialchars($row['address']); ?></small></td>
                                                    <td><?php echo $formatted_date; ?></td>
                                                    <td>
                                                        <a href="customer_detail.php?id=<?php echo $row['customer_id']; ?>" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-eye"></i> ดูข้อมูล</a>
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteCustomer(<?php echo $row['customer_id']; ?>, this)"><i class="bi bi-trash"></i> ลบ</button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <tr><td colspan="6" class="text-center text-danger fw-bold py-3">ไม่พบข้อมูลลูกค้าที่คุณค้นหา</td></tr>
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
    <script>
    function deleteCustomer(customerId, buttonElement) {
        if (confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลลูกค้ารหัส #' + customerId + '?')) {
            let formData = new FormData();
            formData.append('id', customerId);
            fetch('delete_customer_ajax.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let row = buttonElement.closest('tr');
                    row.style.transition = "all 0.5s ease";
                    row.style.opacity = 0;
                    setTimeout(() => { row.remove(); }, 500);
                } else { alert(data.message); }
            })
            .catch(error => console.error('Error:', error));
        }
    }
    </script>
</body>
</html>