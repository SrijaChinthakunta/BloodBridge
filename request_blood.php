<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name = $_POST['patient_name'];
    $blood_group = $_POST['blood_group'];
    $city = $_POST['city'];
    $contact_phone = $_POST['contact_phone'];
    $urgency = $_POST['urgency'];

    $sql = "INSERT INTO requests (patient_name, blood_group, city, contact_phone, urgency, status)
        VALUES ('$patient_name', '$blood_group', '$city', '$contact_phone', '$urgency', 'Pending')";


    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Blood Request Submitted Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Request</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="navbar">🩸 BloodBridge</div>


<div class="container">
    <h2>Request Blood</h2>

    <form method="POST" action="">
        <input type="text" name="patient_name" placeholder="Patient Name" required>

        <select name="blood_group" required>
            <option value="">Blood Group Needed</option>
            <option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option>
            <option>AB+</option><option>AB-</option>
        </select>

        <input type="text" name="city" placeholder="City" required>
        <input type="text" name="contact_phone" placeholder="Contact Number" required>

        <select name="urgency" required>
            <option value="">Urgency Level</option>
            <option value="Normal">Normal</option>
            <option value="Emergency">Emergency</option>
        </select>

        <button type="submit">Submit Request</button>
    </form>
</div>

<p style="text-align:center;"><a href="index.php">⬅ Back to Home</a></p>


</body>
</html>
