<?php
session_start();
include 'db.php';

if (!isset($_SESSION['donor_id'])) {
    header("Location: donor_login.php");
    exit();
}

$donor_id = $_SESSION['donor_id'];

if (isset($_POST['update'])) {
    $availability = $_POST['availability_status'];
    $last_donation_date = $_POST['last_donation_date'];

    $sql = "UPDATE donors SET availability_status='$availability', last_donation_date='$last_donation_date' WHERE donor_id=$donor_id";
    $conn->query($sql);
    echo "<script>alert('Details Updated Successfully');</script>";
}

$result = $conn->query("SELECT * FROM donors WHERE donor_id=$donor_id");
$donor = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="navbar">🩸 BloodBridge</div>

<div class="container">
    <h2>Welcome, <?php echo $donor['name']; ?></h2>

    <form method="POST">
        <label>Availability</label>
        <select name="availability_status">
            <option value="Available" <?php if($donor['availability_status']=='Available') echo 'selected'; ?>>Available</option>
            <option value="Not Available" <?php if($donor['availability_status']=='Not Available') echo 'selected'; ?>>Not Available</option>
        </select>

        <label>Last Donation Date</label>
        <input type="date" name="last_donation_date" value="<?php echo $donor['last_donation_date']; ?>">

        <button type="submit" name="update">Update Details</button>
    </form>

    <div class="logout">
    <a href="index.php">🏠 Home</a> |
    <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>
