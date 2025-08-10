<?php
include 'db.php';

if (isset($_POST['register'])) {
    $uname = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];
    $sql = "INSERT INTO users(username, password, role) VALUES('$uname', '$pass', '$role')";
    if ($conn->query($sql)) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - E-Court</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* same CSS as before */
    </style>
</head>
<body>
<div class="top-right">
    <a href="login.php">Already have an account? Login</a>
</div>

<div class="form-container">
    <h2>Register to E-Court</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label>
        <input type="password" name="password" required><br><br>
        
        <label>Role:</label>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="advocate">Advocate</option>
            <option value="client">Client</option>
        </select>
        <br><br>
        <input type="submit" name="register" value="Register">
    </form>
</div>
</body>
</html>
