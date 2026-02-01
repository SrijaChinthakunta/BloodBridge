<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $last_donation_date = $_POST['last_donation_date'];
    $availability_status = $_POST['availability_status'];

    $sql = "INSERT INTO donors (name, gender, blood_group, city, phone, last_donation_date, availability_status, email)
            VALUES ('$name', '$gender', '$blood_group', '$city', '$phone', '$last_donation_date', '$availability_status', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Donor Registered Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
<div class="navbar">🩸 BloodBridge</div>

<div class="container">
    <h2>Blood Donor Registration</h2>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <select name="blood_group" required>
            <option value="">Blood Group</option>
            <option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option>
            <option>AB+</option><option>AB-</option>
        </select>

        <input type="text" name="city" placeholder="City" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="date" name="last_donation_date" required>

        <select name="availability_status" required>
            <option value="">Availability</option>
            <option value="Available">Available</option>
            <option value="Not Available">Not Available</option>
        </select>

        <button type="submit">Register Donor</button>
    </form>
</div>

<p style="text-align:center;"><a href="index.php">⬅ Back to Home</a></p>


</body>
</html>
