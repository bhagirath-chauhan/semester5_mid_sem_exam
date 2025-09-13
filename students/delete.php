<?php // delete the student with the given id and redirect to index.php ?>
<?php
session_start();
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "Invalid student ID.";
    header("Location: index.php");
    exit();
}   
require 'db.php';
$id = intval($_GET['id']);  
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $_SESSION['message'] = "Student deleted successfully.";
} else {
    $_SESSION['message'] = "Error deleting student: " . $stmt->error;
}   
$stmt->close();
$conn->close();
header("Location: index.php");
exit();
?>