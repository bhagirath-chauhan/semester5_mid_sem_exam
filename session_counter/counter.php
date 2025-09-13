<?php
session_start();

// If user not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Handle Reset and Logout actions
if (isset($_POST['reset'])) {
    $_SESSION['counter'] = 0;
}
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Increase visit counter
if (!isset($_SESSION['counter'])) {
    $_SESSION['counter'] = 0;
}
$_SESSION['counter']++;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Counter Page</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>You have visited this page <b><?php echo $_SESSION['counter']; ?></b> times in this session.</p>

    <form method="post">
        <button type="submit" name="reset">Reset Counter</button>
        <button type="submit" name="logout">Logout</button>
    </form>
</body>
</html>
