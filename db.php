<?php
$host = 'localhost';
$db = 'login_system';
$user = 'root';
$pass = ''; // change if you have a MySQL password

$conn = new mysqli(hostname: $host, username: $user, password: $pass, database: $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>