<?php
$host = "localhost";
$user = "root"; // replace with your DB username
$password = ""; // replace with your DB password
$dbname = "calculator_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
