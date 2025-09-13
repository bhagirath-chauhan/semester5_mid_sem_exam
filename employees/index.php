<?php session_start(); 
require 'db.php';
$result = $conn->query("SELECT * FROM employees");
?>
<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees</title>
</head>
<body>
    <h1>Employees List</h1>
    <a href="create.php">Create</a><br />
    <?php
    require 'db.php';
    $result = $conn->query("SELECT * FROM employees");
    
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
            <th>Department</th>
            <th>Salary</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td><?php echo $row['salary']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    No employees found.
<?php } $conn->close(); ?>

</body>
</html>