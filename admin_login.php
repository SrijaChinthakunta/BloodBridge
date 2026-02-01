<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Admin Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">🩸 BloodBridge</div>

<div class="container">
    <h2>Admin Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>

        <div style="position:relative;">
    <input type="password" id="password" name="password" placeholder="Enter Password" required style="padding-right:40px; box-sizing:border-box;">
    <span onclick="togglePassword()" 
          style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer;">👁️</span>
</div>


        <button type="submit">Login</button>
    </form>
</div>

<script>
function togglePassword() {
    var passField = document.getElementById("password");
    passField.type = passField.type === "password" ? "text" : "password";
}
</script>

<p style="text-align:center;"><a href="index.php">⬅ Back to Home</a></p>


</body>
</html>
