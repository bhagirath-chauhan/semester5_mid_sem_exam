<?php session_start(); 
require 'db.php';
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['message'] = "Employee not found.";
    header("Location: index.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $department = trim($_POST['department']);
    $salary = floatval($_POST['salary']);

    if (!empty($name) && !empty($department) && $salary > 0) {
        $stmt = $conn->prepare("UPDATE employees SET name = ?, department = ?, salary = ? WHERE id = ?");
        $stmt->bind_param("ssdi", $name, $department, $salary, $id);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Employee updated successfully.";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['message'] = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $_SESSION['message'] = "Please fill in all fields correctly.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
</head>
<body>
    <h1>Edit Employee</h1>
    <form action="" method="POST">
        <table>
            <tr>
                <td><label for="name">Name:</label></td>
                <td><input type="text" id="name" name="name" value="<?php echo $row['name']; ?>" required></td>
            </tr>
            <tr>
                <td><label for="department">Department:</label></td>
                <td>
                    <select id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Admin" <?php if ($row['department'] == "Admin") echo "selected"; ?>>Admin</option>
                        <option value="HR" <?php if ($row['department'] == "HR") echo "selected"; ?>>HR</option>
                        <option value="IT" <?php if ($row['department'] == "IT") echo "selected"; ?>>IT</option>
                        <option value="Finance" <?php if ($row['department'] == "Finance") echo "selected"; ?>>Finance</option>
                        <option value="Marketing" <?php if ($row['department'] == "Marketing") echo "selected"; ?>>Marketing</option>
                        <option value="Sales" <?php if ($row['department'] == "Sales") echo "selected"; ?>>Sales</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="salary">Salary:</label></td>
                <td><input type="number" id="salary" name="salary" step="0.01" min="0" required value="<?php echo $row['salary']; ?>"></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td><input type="submit" value="Update Employee"></td>
            </tr>
        </table>
    </form>
</body>
</html>