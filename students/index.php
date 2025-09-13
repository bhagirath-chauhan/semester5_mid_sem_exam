<?php   session_start();
require 'db.php';
$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
</head>
<body>
    <h1>Students List</h1>
    <a href="create.php">Create</a><br />
    <?php
    if (isset($_SESSION['message'])) {
        echo "<p>" . $_SESSION['message'] . "</p>";
        unset($_SESSION['message']);
    }
    ?>
<?php if ($result->num_rows > 0) { ?>
    <table border='1'>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Roll Number</th>
            <th>Mobile</th>
            <th>Actions</th>
        </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row["id"]; ?></td>
            <td><?php echo $row["name"]; ?></td>
            <td><?php echo $row["email"]; ?></td>
            <td><?php echo $row["roll_number"]; ?></td>
            <td><?php echo $row["mobile"]; ?></td>
            <td> 
                <a href="delete.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Are you sure?')">Delete</a>  
            </td>
        </tr>
    <?php } ?>
    </table>
<?php } else { ?>
    No students found.
<?php }  $conn->close(); ?>
</body>
</html>