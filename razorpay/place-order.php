<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'include/db.php';

/* ================= CART CHECK ================= */
if (empty($_SESSION['cart'])) {
    die("Cart is empty");
}

/* ================= ALLOW ONLY POST ================= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid access");
}

/* ================= PAYMENT METHOD ================= */
$payment_method = $_POST['payment_method'] ?? 'COD';

/* ================= CALCULATE TOTAL ================= */
$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['qty'];
}

/* ================= ORDER NUMBER ================= */
$order_number = 'ORD' . time();

/* ================= INSERT ORDER ================= */
$stmt = $pdo->prepare("
    INSERT INTO orders 
    (user_id, order_number, total_amount, payment_method, payment_status, order_status)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $_SESSION['user_id'] ?? NULL,
    $order_number,
    $total_amount,
    $payment_method,
    'pending',
    'placed'
]);

$order_id = $pdo->lastInsertId();

/* ================= INSERT ORDERED PRODUCTS ================= */
$stmtItem = $pdo->prepare("
    INSERT INTO ordered_products
    (order_id, product_id, product_name, price, quantity, total)
    VALUES (?, ?, ?, ?, ?, ?)
");

foreach ($_SESSION['cart'] as $item) {
    $stmtItem->execute([
        $order_id,
        $item['id'],
        $item['name'],
        $item['price'],
        $item['qty'],
        $item['price'] * $item['qty']
    ]);
}

/* ================= CLEAR CART ================= */
unset($_SESSION['cart']);

/* ================= REDIRECT ================= */
header("Location: thankyou.php?order_id=$order_id");
exit;
