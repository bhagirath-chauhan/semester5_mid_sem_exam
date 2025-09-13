<?php session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
// Destroy the session to log out the user
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit(); 