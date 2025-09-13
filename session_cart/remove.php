<?php session_start();
// remove item from cart
if (isset($_GET['id']) && isset($_SESSION['cart'])) {
    $product_id = intval($_GET['id']);
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            // Reindex the array
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            break;
        }
    }
}
header("Location: cart.php");
exit();