<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $initial_balance = 1000.00; // Give every new user $1000 to start!

    // Insert into database
    $sql = "INSERT INTO users (name, email, password, balance) VALUES ('$name', '$email', '$password', '$initial_balance')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Account Created Successfully! Please Login.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>