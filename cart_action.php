<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // 1. เพิ่มสินค้าลงตะกร้า
    if ($action == 'add' && $product_id > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        header("Location: index.php");
        exit();
    }
    
    // 2. ลบสินค้า 1 รายการออกจากตะกร้า
    if ($action == 'remove' && $product_id > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        header("Location: cart.php");
        exit();
    }

    // 3. อัปเดตจำนวนสินค้า
    if ($action == 'update' && isset($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $id => $qty) {
            if ($qty == 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = intval($qty);
            }
        }
        header("Location: cart.php");
        exit();
    }

    // 4. (เพิ่มใหม่) ล้างตะกร้าสินค้าทั้งหมด
    if ($action == 'clear') {
        unset($_SESSION['cart']); // ลบข้อมูลตะกร้าทิ้งทั้งหมด
        header("Location: cart.php");
        exit();
    }
}

header("Location: index.php");
exit();
?>