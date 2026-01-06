<?php
$order = $_GET['order'] ?? '';
?>

<h1>🎉 Order Placed Successfully</h1>
<p>Your order number is <strong><?= htmlspecialchars($order) ?></strong></p>
<a href="index.php">Continue Shopping</a>
