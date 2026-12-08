<?php
// เชื่อมต่อฐานข้อมูล
require_once '../connect.php';
// ดึงจำนวนออเดอร์ใหม่ที่ยังไม่ได้จัดการ (สถานะ Pending)
$sql_pending = "SELECT COUNT(*) AS new_orders FROM orders WHERE status = 'Pending'";
$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();
$new_orders_count = $row_pending['new_orders'];

// ดึงข้อมูลหมวดหมู่ทั้งหมด
$sql = "SELECT * FROM categories ORDER BY category_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการหมวดหมู่ - แอดมิน</title>
    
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
                <a href="categories.php" class="bg-primary text-white"><i class="bi bi-tags"></i> จัดการหมวดหมู่</a>
                <a href="orders.php" class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cart-check"></i> รายการสั่งซื้อ</span>
                        <?php if($new_orders_count > 0): ?> 
                    <span class="badge bg-danger rounded-pill"><?php echo $new_orders_count; ?></span>
                        <?php endif; ?>
                </a>    
                <a href="customers.php"><i class="bi bi-people"></i> ข้อมูลลูกค้า</a>
                <hr class="text-secondary">
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> ดูหน้าร้าน</a>
                <a href="logout.php" class="text-danger mt-auto"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
            </div>

            <div class="col-md-10 p-0">
                <div class="admin-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">จัดการหมวดหมู่สินค้า</h5>
                    <a href="category_add.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> เพิ่มหมวดหมู่ใหม่</a>
                </div>

                <div class="p-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 10%;">รหัส</th>
                                            <th style="width: 30%;">ชื่อหมวดหมู่</th>
                                            <th style="width: 40%;">รายละเอียด</th>
                                            <th style="width: 20%;">จัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result->num_rows > 0) { ?>
                                            <?php while($row = $result->fetch_assoc()) { ?>
                                                <tr>
                                                    <td>#<?php echo $row['category_id']; ?></td>
                                                    <td class="fw-bold text-primary"><?php echo htmlspecialchars($row['category_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                                    <td>
                                                        <a href="category_edit.php?id=<?php echo $row['category_id']; ?>" class="btn btn-sm btn-warning me-1">
                                                            <i class="bi bi-pencil-square"></i> แก้ไข
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteCategory(<?php echo $row['category_id']; ?>, this)">
                                                            <i class="bi bi-trash"></i> ลบ
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <tr><td colspan="4" class="text-center">ไม่พบข้อมูลหมวดหมู่</td></tr>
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
    function deleteCategory(categoryId, buttonElement) {
        if (confirm('คุณแน่ใจหรือไม่ว่าต้องการลบหมวดหมู่รหัส #' + categoryId + '?\n(สินค้าในหมวดหมู่นี้จะไม่ถูกลบ แต่จะกลายเป็น "ไม่มีหมวดหมู่" แทน)')) {
            
            let formData = new FormData();
            formData.append('id', categoryId);

            fetch('delete_category_ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let row = buttonElement.closest('tr');
                    row.style.transition = "all 0.5s ease";
                    row.style.opacity = 0;
                    
                    setTimeout(() => {
                        row.remove();
                        let tbody = document.querySelector('tbody');
                        if (tbody.children.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="4" class="text-center">ไม่พบข้อมูลหมวดหมู่</td></tr>';
                        }
                    }, 500);
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('เกิดข้อผิดพลาดในการเชื่อมต่อระบบเครือข่าย');
            });
        }
    }
    </script>
</body>
</html>
