<?php
$database_url = getenv("MYSQL_URL");

if ($database_url) {
    $db = parse_url($database_url);

    $host = $db["host"];
    $user = $db["user"];
    $pass = $db["pass"];
    $name = ltrim($db["path"], "/");
    $port = $db["port"] ?? 3306;

    $conn = new mysqli($host, $user, $pass, $name, $port);
} else {
    // fallback for local XAMPP
    $conn = new mysqli("localhost", "root", "", "blood_donation");
}

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}
?>
