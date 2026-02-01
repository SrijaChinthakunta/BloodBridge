<?php
include 'db.php';

$result = $conn->query("SELECT * FROM donors");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Donors</title>
    <style>
        body { font-family: Arial; background:#f2f2f2; }
        table { border-collapse: collapse; width: 90%; margin: 30px auto; background:white; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: darkred; color: white; }
        h2 { text-align:center; color:darkred; }
    </style>
</head>
<body>

<h2>Registered Blood Donors</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Blood Group</th>
        <th>City</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Last Donation</th>
        <th>Status</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['donor_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['gender']; ?></td>
        <td><?php echo $row['blood_group']; ?></td>
        <td><?php echo $row['city']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['last_donation_date']; ?></td>
        <td><?php echo $row['availability_status']; ?></td>
    </tr>
    <?php } ?>

</table>

<p style="text-align:center;"><a href="index.php">⬅ Back to Home</a></p>


</body>
</html>
