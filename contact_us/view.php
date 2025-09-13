<?php session_start(); 
include 'db.php';
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "Invalid contact ID.";
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT name, email, subject, message FROM contacts WHERE id = ?");
$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    $_SESSION['message'] = "Error retrieving contact: " . $stmt->error;
    header("Location: index.php");
    exit();
}

$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $_SESSION['message'] = "Contact not found.";
    header("Location: index.php");
    exit();
}
$contact = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View contact details</title>
</head>
<body>
    <h1>Contact Details</h1>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($contact['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($contact['email']); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($contact['subject']); ?></p>
        <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($contact['message'])); ?></p>
        <a href="index.php">Back to list</a>
    </body>
</html>