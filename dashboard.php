<?php
include 'db.php';
session_start();

// If not logged in, send them back to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; color: white; }
        .glass-box { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="p-8">
    <nav class="flex justify-between items-center mb-12">
        <h1 class="text-2xl font-bold">SKY<span class="text-blue-500">BANK</span></h1>
        <a href="logout.php" class="text-red-400 font-semibold">Logout</a>
    </nav>

    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl mb-6 font-light">Welcome back, <span class="font-bold"><?php echo $user['name']; ?></span>!</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="glass-box p-8 rounded-3xl">
                <p class="text-gray-400 text-sm mb-2">CURRENT BALANCE</p>
                <h3 class="text-5xl font-mono text-green-400">$<?php echo number_format($user['balance'], 2); ?></h3>
            </div>

            <div class="glass-box p-8 rounded-3xl">
                <p class="text-gray-400 text-sm mb-2">ACCOUNT STATUS</p>
                <h3 class="text-2xl font-semibold text-blue-400 italic">Active & Verified</h3>
            </div>
        </div>
    </div>
</body>
</html>