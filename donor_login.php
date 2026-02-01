<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "SELECT * FROM donors WHERE email='$email' AND phone='$phone'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $donor = $result->fetch_assoc();
        $_SESSION['donor_id'] = $donor['donor_id'];
        header("Location: donor_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid login details');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Login</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="navbar">🩸 BloodBridge</div>


<div class="container">
    <h2>Donor Login</h2>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="text" name="phone" placeholder="Enter Phone Number" required>
        <button type="submit">Login</button>
    </form>
</div>

<p style="text-align:center;"><a href="index.php">⬅ Back to Home</a></p>

</body>
</html>
