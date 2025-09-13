<?php
session_start();

// If cart is empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<h2>Your cart is empty!</h2>";
    echo "<a href='index.php'>Go back to shopping</a>";
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
</head>
<body>
    <h2>Shopping Cart</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>Price (₹)</th>
            <td>Actions</td>
        </tr>
        <?php foreach ($_SESSION['cart'] as $item) { ?>
        <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td><?php echo number_format($item['price'], 2); ?></td>
            <td><a href="remove.php?id=<?php echo $item['id']; ?>">Remove</a></td>
        </tr>
        <?php } ?>
        <tr>
            <td><b>Total</b></td>
            <td><b><?php echo number_format($total, 2); ?></b></td>
        </tr>
    </table>
    <br>
    <a href="index.php">Continue Shopping</a>
</body>
</html>