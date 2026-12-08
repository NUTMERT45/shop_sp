<?php
session_start();
require_once 'connect.php';

// นับจำนวนสินค้าในตะกร้า
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตะกร้าสินค้า - สงพรค้าไม้</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; display: flex; flex-direction: column; min-height: 100vh; }
        .main-content { flex: 1; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-shop"></i> สงพรค้าไม้</a>
            <div class="d-flex ms-auto">
                <a href="cart.php" class="btn btn-outline-light active">
                    <i class="bi bi-cart3"></i> ตะกร้าสินค้า (<span id="cart-count"><?php echo $cart_count; ?></span>)
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5 main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0"><i class="bi bi-cart-check"></i> ตะกร้าสินค้าของคุณ</h2>
            
            <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) { ?>
                <a href="cart_action.php?action=clear" class="btn btn-outline-danger" onclick="return confirm('ยืนยันการล้างตะกร้าสินค้าทั้งหมด ใช่หรือไม่?');">
                    <i class="bi bi-trash3"></i> ล้างตะกร้าทั้งหมด
                </a>
            <?php } ?>
        </div>

        <?php
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            $product_ids = implode(',', array_keys($_SESSION['cart']));
            $sql = "SELECT * FROM products WHERE product_id IN ($product_ids)";
            $result = $conn->query($sql);
            
            $total_price = 0;
        ?>
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <form action="cart_action.php?action=update" method="POST">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 100px; padding-left: 20px;">รูปภาพ</th>
                                        <th>ชื่อสินค้า</th>
                                        <th style="width: 150px;">ราคาต่อชิ้น</th>
                                        <th style="width: 120px;">จำนวน</th>
                                        <th style="width: 150px;">ยอดรวม</th>
                                        <th style="width: 100px;" class="text-center">ลบ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    while($row = $result->fetch_assoc()) { 
                                        $id = $row['product_id'];
                                        $qty = $_SESSION['cart'][$id];
                                        $subtotal = $row['price'] * $qty;
                                        $total_price += $subtotal;

                                        $img_src = (!empty($row['product_image']) && file_exists($row['product_image'])) 
                                                   ? $row['product_image'] 
                                                   : "https://placehold.co/100x100?text=No+Img";
                                    ?>
                                        <tr>
                                            <td style="padding-left: 20px;">
                                                <img src="<?php echo $img_src; ?>" alt="รูปสินค้า" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                            </td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($row['product_name']); ?></td>
                                            <td>฿<?php echo number_format($row['price'], 2); ?></td>
                                            <td>
                                                <input type="number" name="quantity[<?php echo $id; ?>]" value="<?php echo $qty; ?>" min="1" max="<?php echo $row['stock_quantity']; ?>" class="form-control form-control-sm text-center">
                                            </td>
                                            <td class="fw-bold text-danger">฿<?php echo number_format($subtotal, 2); ?></td>
                                            <td class="text-center">
                                                <a href="cart_action.php?action=remove&id=<?php echo $id; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('ลบสินค้านี้ออกจากตะกร้า?');">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center p-4">
                            <button type="submit" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> อัปเดตตะกร้า</button>
                            <div class="text-end">
                                <span class="text-muted me-3">ยอดรวมสุทธิ:</span>
                                <span class="fs-4 fw-bold text-danger">฿<?php echo number_format($total_price, 2); ?></span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-outline-secondary btn-lg"><i class="bi bi-arrow-left"></i> เลือกซื้อสินค้าต่อ</a>
                <a href="checkout.php" class="btn btn-success btn-lg fw-bold">ดำเนินการสั่งซื้อ <i class="bi bi-arrow-right"></i></a>
            </div>

        <?php } else { ?>
            <div class="alert alert-warning text-center p-5 shadow-sm">
                <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3">ตะกร้าสินค้าของคุณว่างเปล่า</h4>
                <p class="text-muted mb-4">ลองดูสินค้าเพิ่มเติมในร้านของเราสิครับ!</p>
                <a href="index.php" class="btn btn-primary"><i class="bi bi-shop"></i> กลับไปเลือกซื้อสินค้า</a>
            </div>
        <?php } ?>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>