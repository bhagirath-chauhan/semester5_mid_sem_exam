<?php session_start();

// If already logged in, go directly to counter page
if (isset($_SESSION['username'])) {
    header("Location: counter.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);

    if (!empty($username)) {
        $_SESSION['username'] = $username;
        $_SESSION['counter'] = 0; // initialize counter
        header("Location: counter.php");
        exit();
    } else {
        $error = "Please enter your name.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>
    <h2>Login</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post" action="">
        <label>Enter your name:</label>
        <input type="text" name="username" required>
        <button type="submit">Login</button>
    </form>
</body>
</html>