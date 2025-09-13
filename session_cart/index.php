<?php
session_start();
include "db.php";

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);

    // Fetch product from DB
    $result = $conn->query("SELECT * FROM products WHERE id = $product_id");
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $_SESSION['cart'][] = $product; // store product in session array
    }
    header("Location: index.php");
    exit();
}

// Fetch all products
$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>
    <h2>Available Products</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>Price (₹)</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $products->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo number_format($row['price'], 2); ?></td>
        <!-- don't show button if item is already in cart -->
            <td>
                <?php if (!in_array($row['id'], array_column($_SESSION['cart'], 'id'))) { ?>
                    <a href="index.php?add=<?php echo $row['id']; ?>">Add to Cart</a>
                <?php } else { ?>
                    <span>In Cart</span>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="cart.php"><button>View Cart</button></a>
</body>
</html>
