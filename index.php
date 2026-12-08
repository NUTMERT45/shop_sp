<?php
session_start();
require_once 'connect.php';

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

$sql = "SELECT p.*, c.category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.category_id 
        ORDER BY p.product_id DESC LIMIT 8";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สงพรค้าไม้ - สไตล์มินิมอลอบอุ่น</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Prompt', sans-serif; 
            background-color: #F2EFE9; /* พื้นหลังสีครีมอ่อน สบายตา */
            color: #333333; 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
        }
        /* Navbar สีเทาเข้มอมน้ำตาล */
        .navbar { 
            background-color: #2F2B28 !important; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 12px 0;
        }
        .nav-link, .navbar-brand { color: #F5F5F5 !important; font-weight: 400; }
        .nav-link:hover { color: #D4C4B7 !important; }
        .navbar-brand { font-weight: 500; font-size: 1.4rem; letter-spacing: 0.5px; }
        
        /* แบนเนอร์หลัก */
        .hero-banner { 
            background: linear-gradient(rgba(47,43,40,0.6), rgba(47,43,40,0.8)), url('https://images.unsplash.com/photo-1611486212557-88be5ff6f941?q=80&w=1200&auto=format&fit=crop') center/cover; 
            border-radius: 16px; 
            padding: 90px 40px; 
            color: #F9F8F6; 
            text-align: center; 
            margin-top: 30px; 
            margin-bottom: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .hero-banner h1 { font-weight: 500; letter-spacing: -0.5px; }
        
        /* การ์ดสินค้า */
        .product-card { 
            border: none; 
            border-radius: 12px; 
            background: #FFFFFF; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
            height: 100%;
            overflow: hidden;
        }
        .product-card:hover { 
            transform: translateY(-6px); 
            box-shadow: 0 12px 25px rgba(0,0,0,0.08); 
        }
        .product-img { 
            height: 220px; 
            object-fit: cover; 
            transition: transform 0.5s ease;
        }
        .product-card:hover .product-img { transform: scale(1.08); }
        .img-wrapper { overflow: hidden; border-radius: 12px 12px 0 0; }
        
        /* ป้ายและปุ่ม */
        .badge-category { background-color: #E6E2DB; color: #5B554F; font-weight: 500; font-size: 0.75rem; padding: 5px 12px; border-radius: 20px; }
        .price { color: #8C6A53; font-weight: 600; font-size: 1.25rem; }
        .btn-custom { background-color: #8C6A53; color: #FFF; border-radius: 8px; padding: 10px 24px; transition: 0.3s; font-weight: 500; border: none; }
        .btn-custom:hover { background-color: #6E5240; color: #FFF; transform: translateY(-2px); }
        .btn-outline-custom { border: 1.5px solid #8C6A53; color: #8C6A53; border-radius: 8px; padding: 10px 30px; transition: 0.3s; font-weight: 500; background: transparent; }
        .btn-outline-custom:hover { background: #8C6A53; color: #FFF; }
        
        /* ปุ่มตะกร้าวงกลม */
        .btn-icon { background-color: #F2EFE9; color: #2F2B28; border-radius: 50%; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; transition: 0.3s; border: none; text-decoration: none; }
        .btn-icon:hover { background-color: #8C6A53; color: #FFF; }
        
        .main-content { flex: 1; }
    </style>
</head>
<body>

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
                    <li class="nav-item"><a class="nav-link" href="#contact">ติดต่อเรา</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_orders.php">ประวัติการสั่งซื้อ</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <?php if(isset($_SESSION['customer_id'])): ?>
                        <a href="profile.php" class="text-decoration-none text-light fw-medium"><i class="bi bi-person-circle text-warning"></i> <?php echo $_SESSION['customer_name']; ?></a>
                        <a href="logout.php" class="text-decoration-none text-danger small ms-2">ออกจากระบบ</a>
                    <?php else: ?>
                        <a href="login.php" class="text-decoration-none text-light fw-medium">เข้าสู่ระบบ</a>
                        <a href="register.php" class="btn btn-outline-light btn-sm rounded-pill px-3">สมัครสมาชิก</a>
                    <?php endif; ?>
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

    <div class="container main-content">
        <div class="hero-banner">
            <h1 class="display-5">คราฟต์ทุกงานไม้ ด้วยหัวใจ</h1>
            <p class="fs-5 fw-light mt-3 mb-4 opacity-75">ศูนย์รวมไม้แปรรูปและเฟอร์นิเจอร์ ดีไซน์เรียบง่าย</p>
            <a href="products.php" class="btn btn-custom shadow-sm">สำรวจสินค้าของเรา</a>
        </div>

        <div class="d-flex justify-content-between align-items-end mb-4 mt-5">
            <div>
                <h4 class="m-0 fw-bold text-dark">สินค้ามาใหม่</h4>
                <p class="text-muted small mb-0 mt-1">อัปเดตไอเทมล่าสุดจากเวิร์กชอปของเรา</p>
            </div>
            <a href="products.php" class="text-decoration-none" style="color: #8C6A53; font-weight: 500;">ดูทั้งหมด <i class="bi bi-arrow-right"></i></a>
        </div>
        
        <div class="row g-4 mb-5">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $img_src = (!empty($row['product_image']) && file_exists($row['product_image'])) ? $row['product_image'] : "https://images.unsplash.com/photo-1581428982868-e410dd047a90?q=80&w=400&auto=format&fit=crop"; 
                    ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card product-card">
                            <div class="img-wrapper">
                                <img src="<?php echo $img_src; ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <span class="badge-category mb-3" style="width: fit-content;"><?php echo htmlspecialchars($row['category_name'] ?? 'ไม่มีหมวดหมู่'); ?></span>
                                <h6 class="card-title fw-bold text-dark text-truncate mb-3" title="<?php echo htmlspecialchars($row['product_name']); ?>"><?php echo htmlspecialchars($row['product_name']); ?></h6>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <div class="price">฿<?php echo number_format($row['price'], 0); ?></div>
                                    <a href="cart_action.php?action=add&id=<?php echo $row['product_id']; ?>" class="btn-icon shadow-sm" title="หยิบใส่ตะกร้า">
                                        <i class="bi bi-bag-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='col-12'><div class='alert alert-light border text-center py-5 rounded-4 text-muted'>ยังไม่มีสินค้าในระบบ</div></div>";
            }
            ?>
        </div>
        
        <div class="text-center mt-5 mb-5 pb-4">
            <a href="products.php" class="btn btn-outline-custom">ดูรายการสินค้าทั้งหมด</a>
        </div>
    </div>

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
                    <a href="admin/index.php" class="text-muted text-decoration-none small"><i class="bi bi-person-lock me-1"></i> เข้าสู่ระบบหลังบ้าน</a>
                </div>
            </div>
            <hr class="my-4 text-muted opacity-25">
            <div class="text-center">
                <p class="mb-0 small text-muted">&copy; 2026 ทรงพรค้าไม้. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
    window.addEventListener('beforeunload', function() { localStorage.setItem('scrollPosition', window.scrollY); });
    window.addEventListener('load', function() { if(localStorage.getItem('scrollPosition') !== null) { window.scrollTo(0, localStorage.getItem('scrollPosition')); localStorage.removeItem('scrollPosition'); } });
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // หาปุ่ม "หยิบใส่ตะกร้า" ทั้งหมด
    const addButtons = document.querySelectorAll('a[href^="cart_action.php?action=add"]');
    
    addButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // ระงับการรีเฟรชหน้าเว็บแบบเก่า
            
            const url = this.getAttribute('href');
            const originalHtml = this.innerHTML;
            
            // 1. เปลี่ยนปุ่มเป็นไอคอนโหลด
            this.innerHTML = '<div class="spinner-border spinner-border-sm text-secondary" role="status"></div>';
            this.style.pointerEvents = 'none'; // ป้องกันลูกค้ากดเบิ้ลรัวๆ
            
            // 2. แอบส่งข้อมูลไปที่ cart_action.php หลังบ้าน
            fetch(url)
            .then(response => {
                // 3. เปลี่ยนปุ่มเป็นเครื่องหมายถูกสีเขียว (เพิ่มสำเร็จ)
                this.innerHTML = '<i class="bi bi-check-lg" style="color: #4B633D; font-size: 1.2rem;"></i>';
                
                // 4. อัปเดตตัวเลขสีแดงบนไอคอนตะกร้าด้านบน
                let cartNavBtn = document.querySelector('.bi-bag').parentElement;
                let badge = cartNavBtn.querySelector('.badge');
                
                if (badge) {
                    // ถ้ามีป้ายแดงอยู่แล้ว ให้บวกเลขเพิ่ม
                    badge.innerText = parseInt(badge.innerText) + 1;
                } else {
                    // ถ้าตะกร้าว่าง (ยังไม่มีป้ายแดง) ให้สร้างป้ายแดงขึ้นมาใหม่
                    cartNavBtn.insertAdjacentHTML('beforeend', '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">1</span>');
                }
                
                // 5. คืนค่าปุ่มกลับเป็นรูปถุงช้อปปิ้งเหมือนเดิมหลังผ่านไป 1 วินาที
                setTimeout(() => {
                    this.innerHTML = originalHtml;
                    this.style.pointerEvents = 'auto';
                }, 1000);
            })
            .catch(error => {
                // ถ้ามี error ค่อยให้มันรีเฟรชหน้าตามปกติ
                window.location.href = url;
            });
        });
    });
});
</script>
</body> 
</html>