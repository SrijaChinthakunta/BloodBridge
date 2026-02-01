<?php
include 'db.php';

$results = null;

if (isset($_GET['blood_group']) && isset($_GET['city'])) {
    $blood_group = $_GET['blood_group'];
    $city = $_GET['city'];

    $sql = "SELECT * FROM donors 
            WHERE blood_group='$blood_group' 
            AND city='$city' 
            AND availability_status='Available'
            AND last_donation_date <= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)";

    $results = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Find Blood Donor</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">🩸 BloodBridge</div>


<div class="container">
    <h2>Search Blood Donor</h2>

    <form method="GET" action="">
        <select name="blood_group" required>
            <option value="">Select Blood Group</option>
            <option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option>
            <option>AB+</option><option>AB-</option>
        </select>

        <input type="text" name="city" placeholder="Enter City" required>

        <button type="submit">Search Donor</button>
    </form>
</div>

<?php if ($results && $results->num_rows > 0) { ?>
    <h2 style="text-align:center;color:darkred;">Matching Donors</h2>
    <table border="1" width="80%" align="center" cellpadding="10" style="background:white;">
        <tr>
            <th>Name</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Last Donation</th>
        </tr>

        <?php while($row = $results->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['city']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['last_donation_date']; ?></td>
        </tr>
        <?php } ?>
    </table>
<?php } elseif ($results) { ?>
    <h3 style="text-align:center;color:red;">No donors found.</h3>
<?php } ?>

<p style="text-align:center;"><a href="index.php">⬅ Back to Home</a></p>


</body>
</html>
