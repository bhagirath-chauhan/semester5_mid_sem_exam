<?php session_start(); 
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'db.php';

    $name = trim($_POST['name']);
    $department = trim($_POST['department']);
    $salary = floatval($_POST['salary']);

    if (!empty($name) && !empty($department) && $salary > 0) {
        $stmt = $conn->prepare("INSERT INTO employees (name, department, salary) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $name, $department, $salary);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Employee created successfully.";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['message'] = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $_SESSION['message'] = "Please fill in all fields correctly.";
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
</head>
<body>
    <h1>Create Employee</h1>
    <form action="" method="POST">
        <table>
            <tr>
                <td><label for="name">Name:</label></td>
                <td><input type="text" id="name" name="name" required></td>
            </tr>
            <tr>
                <td><label for="department">Department:</label></td>
                <td>
                    <select id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Admin">Admin</option>
                        <option value="HR">HR</option>
                        <option value="IT">IT</option>
                        <option value="Finance">Finance</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Sales">Sales</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="salary">Salary:</label></td>
                <td><input type="number" id="salary" name="salary" step="0.01" min="0" required></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td><input type="submit" value="Create"></td>
            </tr>
        </table>
    </form>
</body>
</html>