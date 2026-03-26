<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sky Bank - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
        }
    </style>
</head>
<body>
    <div class="glass-card p-10 shadow-2xl text-white w-96 text-center">
        <h1 class="text-4xl font-extrabold mb-2 tracking-tight">SKY<span class="text-blue-500">BANK</span></h1>
        <p class="text-gray-400 mb-8 text-sm uppercase tracking-widest">Secure Online Portal</p>
        
        <form action="login_process.php" method="POST">
            <div class="text-left mb-4">
                <label class="text-xs font-semibold text-gray-400 ml-1">EMAIL ADDRESS</label>
                <input type="email" name="email" required placeholder="name@email.com" 
                class="w-full p-3 mt-1 bg-gray-800 bg-opacity-50 border border-gray-700 rounded-lg focus:outline-none focus:border-blue-500 transition-all">
            </div>
            
            <div class="text-left mb-8">
                <label class="text-xs font-semibold text-gray-400 ml-1">PASSWORD</label>
                <input type="password" name="password" required placeholder="••••••••" 
                class="w-full p-3 mt-1 bg-gray-800 bg-opacity-50 border border-gray-700 rounded-lg focus:outline-none focus:border-blue-500 transition-all">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-lg font-bold shadow-lg transform hover:scale-105 transition-all">
                <p class="mt-4 text-sm text-gray-400">New to Sky Bank? <a href="signup.php" class="text-blue-400">Create Account</a></p>
                Sign In
            </button>
        </form>
    </div>
</body>
</html>