<?php
$host = "maglev.proxy.rlwy.net";
$user = "root";
$password = "LGsbzKaThUKsJweyqwoZCVYBIRtZQits";
$database = "railway";
$port = 33158;

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
