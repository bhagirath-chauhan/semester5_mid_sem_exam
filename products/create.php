<?php session_start();

// save submitted product data to the database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Simple validation
    if (empty($name) || empty($description) || empty($price)) {
        $_SESSION['message'] = "All fields are required.";
    } elseif (!is_numeric($price) || $price < 0) {
        $_SESSION['message'] = "Price must be a positive number.";
    } else {
        // save product in database
        include 'db.php';
        $stmt = $conn->prepare("INSERT INTO products (name, description, price) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $name, $description, $price);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Product created successfully!";
        } else {
            $_SESSION['message'] = "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>
</head>
<body>
    <h1>Create Product</h1>
    <?php if (isset($_SESSION['message'])): ?>
        <p><?php echo htmlspecialchars($_SESSION['message']); ?></p>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <form action="" method="POST">
        <!-- Form fields for product creation within html table -->
        <table>
            <tr>
                <td><label for="name">Name:</label></td>
                <td><input type="text" id="name" name="name" required></td>
            </tr>
            <tr>
                <td><label for="description">Description:</label></td>
                <td><textarea id="description" name="description" required></textarea></td>
            </tr>
            <tr>
                <td><label for="price">Price:</label></td>
                <td><input type="number" id="price" name="price" step="0.01" required></td>
            </tr>
            <td>&nbsp;</td>
            <td><input type="submit" value="Create Product"></td>
        </table>    
    </form>
</body>
</html>

