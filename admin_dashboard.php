<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM donors WHERE donor_id=$id");
}

// Mark request as served
if (isset($_GET['serve'])) {
    $req_id = $_GET['serve'];
    $conn->query("UPDATE requests SET status='Served' WHERE request_id=$req_id");
}

// Delete request
if (isset($_GET['delreq'])) {
    $req_id = $_GET['delreq'];
    $conn->query("DELETE FROM requests WHERE request_id=$req_id");
}


$result = $conn->query("SELECT * FROM donors");
$requests = $conn->query("SELECT * FROM requests ORDER BY request_id DESC");
$stats = $conn->query("SELECT blood_group, COUNT(*) as total FROM donors GROUP BY blood_group");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">🩸 BloodBridge</div>

<div class="container">
    <h2 style="text-align:center;">Admin Dashboard - Donor Management</h2>

    <!-- Blood Group Stats -->
    <h3 style="text-align:center;color:darkred;">Blood Group Statistics</h3>
    <table border="1" width="60%" align="center" cellpadding="10" style="background:white; border-radius:8px;">
        <tr>
            <th>Blood Group</th>
            <th>Total Donors</th>
        </tr>
        <?php while($row = $stats->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['total']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br><br>

    <!-- Emergency Requests -->
    <h3 style="text-align:center;color:red;">Emergency & Blood Requests</h3>
    <table border="1" width="95%" align="center" cellpadding="10" style="background:white; border-radius:8px;">
        <tr style="background:darkred;color:white;">
            <th>Patient Name</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Contact</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while($row = $requests->fetch_assoc()) { ?>
        <tr <?php if($row['urgency'] == 'Emergency') echo "style='background:#ffcccc;'"; ?>>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['city']; ?></td>
            <td><?php echo $row['contact_phone']; ?></td>
            <td><?php echo $row['urgency']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php if ($row['status'] == 'Pending') { ?>
                <a href="?serve=<?php echo $row['request_id']; ?>" style="color:green;font-weight:bold;">Serve</a>
             <?php } ?>
    |
    <a href="?delreq=<?php echo $row['request_id']; ?>" style="color:red;font-weight:bold;">Delete</a>
</td>

        </tr>
        <?php } ?>
    </table>

    <br><br>

    <!-- Donor List -->
    <h3 style="text-align:center;color:darkred;">Registered Donors</h3>
    <table border="1" width="100%" align="center" cellpadding="10" style="background:white; border-radius:8px;">
        <tr style="background:darkred;color:white;">
            <th>ID</th>
            <th>Name</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['donor_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['city']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['availability_status']; ?></td>
            <td><a class="delete" href="?delete=<?php echo $row['donor_id']; ?>">Delete</a></td>
        </tr>
        <?php } ?>
    </table>

    <br>

    <div class="logout" style="text-align:center;">
        <a href="index.php">🏠 Home</a> |
        <a href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>
