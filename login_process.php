<?php
include 'db.php'; // Connect to the database
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the data from the login form
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if user exists in the database
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Save user info in the session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        
        // Take them to the dashboard
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Login! Try again.'); window.location='index.php';</script>";
    }
}
?>