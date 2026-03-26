<!DOCTYPE html>
<html>
<head>
    <title>Sky Bank - Join Us</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #1e293b, #0f172a); height: 100vh; display: flex; justify-content: center; align-items: center; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; }
    </style>
</head>
<body>
    <div class="glass p-10 text-white w-96 text-center">
        <h2 class="text-3xl font-bold mb-6 text-blue-400">Create Account</h2>
        <form action="signup_process.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required class="w-full p-3 mb-4 bg-gray-800 border border-gray-700 rounded-lg">
            <input type="email" name="email" placeholder="Email Address" required class="w-full p-3 mb-4 bg-gray-800 border border-gray-700 rounded-lg">
            <input type="password" name="password" placeholder="Create Password" required class="w-full p-3 mb-6 bg-gray-800 border border-gray-700 rounded-lg">
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 py-3 rounded-lg font-bold transition-all">Register Now</button>
        </form>
        <p class="mt-4 text-sm text-gray-400">Already have an account? <a href="index.php" class="text-blue-400">Login</a></p>
    </div>
</body>
</html>