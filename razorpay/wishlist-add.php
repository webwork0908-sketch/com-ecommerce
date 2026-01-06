<?php
session_start();

if (!isset($_POST['product_id'])) {
    die("Invalid request");
}

$item = [
    'id'    => $_POST['product_id'],
    'name'  => $_POST['product_name'],
    'price' => $_POST['price'],
    'image' => $_POST['image']
];

// Create wishlist session if not exists
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Prevent duplicate items
foreach ($_SESSION['wishlist'] as $wish) {
    if ($wish['id'] == $item['id']) {
        header("Location: wishlist.php");
        exit;
    }
}

// Add item
$_SESSION['wishlist'][] = $item;

// Redirect to wishlist page
header("Location: wishlist.php");
exit;
