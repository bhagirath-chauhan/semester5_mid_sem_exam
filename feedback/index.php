<?php session_start(); ?>
<?php
include 'db.php';

$sql = "SELECT * FROM feedback";
$result = $conn->query($sql);

$conn->close();

?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Feedback</title>
</head>
<body>
    <h1>Feedback Page</h1>
    <a href="feedback.php">Submit Feedback</a>
    <h2>All Feedback</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Feedback</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars(substr($row['feedback'], 0, 50)) . (strlen($row['feedback']) > 50 ? "..." : ""); ?></td>
                    <td>
                        <a href="view.php?id=<?php echo $row['id']; ?>">View</a> 
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No feedback available.</td>
            </tr>
        <?php endif; ?>    
    </table>
</body>
</html>