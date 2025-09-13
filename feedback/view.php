<?php 
// get id from query string
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// connect to database
include 'db.php';

// get feedback from database
$sql = "SELECT * FROM feedback WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$feedback = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$feedback) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback</title>
</head>
<body>
    <h1>View Feedback</h1>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($feedback['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($feedback['email']); ?></p>
    <p><strong>Feedback:</strong> <?php echo nl2br(htmlspecialchars($feedback['feedback'])); ?></p>
    <a href="index.php">Back to Feedback List</a>
</body>
</html>