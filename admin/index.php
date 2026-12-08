<?php
require_once 'check_login.php';
require_once '../connect.php';

// ดึงจำนวนออเดอร์ใหม่ที่ยังไม่ได้จัดการ (สถานะ Pending)
$sql_pending = "SELECT COUNT(*) AS new_orders FROM orders WHERE status = 'Pending'";
$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();
$new_orders_count = $row_pending['new_orders'];

// ดึงจำนวนออเดอร์ใหม่ที่ยังไม่ได้จัดการ (สถานะ Pending)
$sql_pending = "SELECT COUNT(*) AS new_orders FROM orders WHERE status = 'Pending'";
$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();
$new_orders_count = $row_pending['new_orders'];

// 1. รับค่าคำค้นหาจากช่อง Search (ถ้ามี)
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// 2. สร้างเงื่อนไข WHERE ถ้ามีการพิมพ์ค้นหา
$where_clause = "";
if ($search != '') {
    $where_clause = " WHERE p.product_name LIKE '%$search%' 
                      OR c.category_name LIKE '%$search%' 
                      OR p.product_id = '$search' ";
}

// 3. ดึงข้อมูลสินค้าโดยเอาเงื่อนไขค้นหามาต่อท้าย
$sql = "SELECT p.product_id, p.product_name, p.product_image, p.price, p.stock_quantity, c.category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.category_id 
        $where_clause
        ORDER BY p.product_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการหลังบ้าน - แอดมิน</title>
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
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* เมนูด้านซ้ายติดหนึบ */
        .sidebar { 
            height: 100vh; 
            position: sticky; 
            top: 0; 
            overflow-y: auto; 
            background-color: #343a40; 
            color: white; 
            padding-top: 20px; 
            display: flex; 
            flex-direction: column; 
        }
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

        .sidebar a { color: #cfd8dc; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background-color: #495057; color: white; }
        .admin-header { background-color: white; padding: 15px 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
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
                <a href="index.php" class="bg-primary text-white"><i class="bi bi-box-seam"></i> จัดการสินค้า</a>
                <a href="categories.php"><i class="bi bi-tags"></i> จัดการหมวดหมู่</a>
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
                <div class="admin-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="m-0 mb-2 mb-md-0">รายการสินค้าในระบบ</h5>
                    
                    <div class="d-flex align-items-center">
                        <form action="" method="GET" class="d-flex me-3">
                            <input type="text" name="search" class="form-control form-control-sm me-1" placeholder="พิมพ์ชื่อ, หมวดหมู่, รหัส..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
                            <?php if($search != '') { ?>
                                <a href="index.php" class="btn btn-sm btn-outline-danger ms-1" title="ล้างการค้นหา"><i class="bi bi-x-lg"></i></a>
                            <?php } ?>
                        </form>
                        <a href="http://"></a>
                        <a href="add_product.php" class="btn btn-sm btn-success"><i class="bi bi-plus-circle"></i> เพิ่มสินค้าใหม่</a>
                    </div>
                </div>

                <div class="p-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>รหัส</th>
                                            <th style="width: 80px;">รูปสินค้า</th>
                                            <th>ชื่อสินค้า</th>
                                            <th>หมวดหมู่</th>
                                            <th>ราคา</th>
                                            <th>คลังสินค้า</th>
                                            <th>จัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result->num_rows > 0) { ?>
                                            <?php while($row = $result->fetch_assoc()) { 
                                                $stockClass = ($row['stock_quantity'] <= 5) ? 'text-danger fw-bold' : '';
                                                $admin_img_src = (!empty($row['product_image']) && file_exists("../" . $row['product_image'])) ? "../" . $row['product_image'] : "https://placehold.co/100x100?text=No+Img";
                                            ?>
                                                <tr>
                                                    <td>#<?php echo $row['product_id']; ?></td>
                                                    <td><img src="<?php echo $admin_img_src; ?>" alt="รูปสินค้า" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;"></td>
                                                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['category_name'] ?? '-'); ?></td>
                                                    <td>฿<?php echo number_format($row['price'], 2); ?></td>
                                                    <td class="<?php echo $stockClass; ?>"><?php echo $row['stock_quantity']; ?> ชิ้น</td>
                                                    <td>
                                                        <a href="edit_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-warning me-1"><i class="bi bi-pencil-square"></i> แก้ไข</a>
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteProduct(<?php echo $row['product_id']; ?>, this)"><i class="bi bi-trash"></i> ลบ</button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <tr><td colspan="7" class="text-center text-danger fw-bold py-3">ไม่พบข้อมูลสินค้าที่คุณค้นหา</td></tr>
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
    function deleteProduct(productId, buttonElement) {
        if (confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้ารหัส #' + productId + '?')) {
            let formData = new FormData();
            formData.append('id', productId);
            fetch('delete_product_ajax.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let row = buttonElement.closest('tr');
                    row.style.transition = "all 0.5s ease";
                    row.style.opacity = 0;
                    setTimeout(() => {
                        row.remove();
                        if (document.querySelector('tbody').children.length === 0) {
                            document.querySelector('tbody').innerHTML = '<tr><td colspan="7" class="text-center">ไม่พบข้อมูลสินค้า</td></tr>';
                        }
                    }, 500);
                } else { alert(data.message); }
            })
            .catch(error => { console.error('Error:', error); alert('เกิดข้อผิดพลาดในการเชื่อมต่อ'); });
        }
    }
    </script>
</body>
</html>