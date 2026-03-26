<?php
$host = "localhost:3307"; // Added :3307 here to match your XAMPP config
$user = "root";
$pass = "";               // Keep this empty
$dbname = "banking_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>