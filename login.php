<?php include 'db.php'; session_start(); ?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Login</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="submit" name="login" value="Login">
</form>
<?php
if (isset($_POST['login'])) {
    $uname = $_POST['username'];
    $pass = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE username='$uname' AND password='$pass'");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $_SESSION['username'] = $uname;
        $_SESSION['role'] = $row['role'];
        if ($row['role'] == 'admin') header("Location: admin/dashboard.php");
        elseif ($row['role'] == 'advocate') header("Location: advocate/dashboard.php");
        else header("Location: client/dashboard.php");
    } else echo "Invalid credentials";
}
?>
</body>
</html>