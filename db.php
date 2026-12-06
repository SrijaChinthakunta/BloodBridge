<?php
$databaseUrl = getenv("MYSQL_URL");

if (!$databaseUrl) {
    die("MYSQL_URL environment variable is missing.");
}

$db = parse_url($databaseUrl);

$host = $db["host"];
$user = $db["user"];
$password = urldecode($db["pass"]);
$database = ltrim($db["path"], "/");
$port = $db["port"] ?? 3306;

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
