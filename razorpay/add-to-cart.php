<?php
session_start();
require 'include/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$product_id = (int)($_POST['product_id'] ?? 0);
$quantity   = (int)($_POST['quantity'] ?? 1);

/* ================= FETCH PRODUCT ================= */
$stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

/* ========= ADD THIS VALIDATION BLOCK HERE ========= */
if (
    !$product ||
    $product['price'] <= 0 ||
    empty($product['name']) ||
    empty($product['image'])
) {
    header("Location: shop.php");
    exit;
}
/* ================================================= */

/* ================= INIT CART ================= */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$found = false;

/* ================= UPDATE CART ================= */
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] === $product['id']) {
        $item['qty'] += max(1, $quantity);
        $found = true;
        break;
    }
}

/* ================= ADD NEW ITEM ================= */
if (!$found) {
    $_SESSION['cart'][] = [
        'id'    => $product['id'],
        'name'  => $product['name'],
        'price' => (float) $product['price'],
        'qty'   => max(1, $quantity),
        'image' => $product['image']
    ];
}

header("Location: cart.php");
exit;
