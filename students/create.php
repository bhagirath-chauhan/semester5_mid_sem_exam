<?php
// students/create.php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $roll_number = trim($_POST['roll_number']);
    $mobile = trim($_POST['mobile']);

    // Basic validation
    if (empty($name) || empty($email) || empty($roll_number) || empty($mobile)) {
        $_SESSION['message'] = "All fields are required.";
        header("Location: create.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Invalid email format.";
        header("Location: create.php");
        exit();
    }

    require 'db.php';

    $stmt = $conn->prepare("SELECT * FROM students WHERE roll_number = ?");
    $stmt->bind_param("s", $roll_number);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $_SESSION['message'] = "Roll number already exists.";
        $stmt->close();
        $conn->close();
        header("Location: create.php");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO students (name, email, roll_number, mobile) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $roll_number, $mobile);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Student created successfully.";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        header("Location: create.php");
        exit();
    }

    $stmt->close();
    $conn->close(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    <h1>New Student</h1>
    <?php if (isset($_SESSION['message'])): ?>
        <p><?php echo htmlspecialchars($_SESSION['message']); ?></p>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <a href="index.php">Back to List</a>
    <form action="" method="POST">
        <table>
            <tr>
                <td><label for="name">Name:</label></td>
                <td><input type="text" id="name" name="name" required></td>
            </tr>
            <tr>
                <td><label for="email">Email:</label></td>
                <td><input type="email" id="email" name="email" required></td>
            </tr>
            <tr>
                <td><label for="roll_number">Roll Number:</label></td>
                <td><input type="text" id="roll_number" name="roll_number" required></td>
            </tr>
            <tr>
                <td><label for="mobile">Mobile:</label></td>
                <td><input type="text" id="mobile" name="mobile" required></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td><button type="submit">Submit</button></td>   
            </tr>
        </table>
    </form>
</body>
</html>