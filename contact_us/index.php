<?php session_start(); 
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact us - List</title>
</head>
<body>
<a href="contact-us.php">Contact Us</a>
<h1>Contact Us Entries</h1>
<?php if (isset($_SESSION['message'])) { ?>
    <p><?php echo $_SESSION['message']; ?></p>
    <?php unset($_SESSION['message']); ?>
<?php } ?>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Actions</th>
    </tr>
    <?php

    // Fetch all contact entries
    $sql = "SELECT id, name, email, subject, message FROM contacts";
    $result = $conn->query($sql);
?>
<?php if ($result->num_rows > 0) { ?>
    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['subject']); ?></td>
            <td><?php echo htmlspecialchars(substr($row['message'], 0, 50)); ?><?php if (strlen($row['message']) > 50) echo '...'; ?></td>
            <td><a href="view.php?id=<?php echo $row['id']; ?>" >View</a></td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr><td colspan='6'>No entries found</td></tr>
<?php } ?>
</table>
<?php $conn->close(); ?>
</body>
</html>