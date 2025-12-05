<?php use App\Helpers\Csrf; use App\Helpers\Session; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechTonicML</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .auth-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
    </style>
</head>
<body class="auth-bg min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 p-6 text-center">
            <a href="/">
                <img src="/assets/images/logo.png" alt="TechTonicML" class="h-16 w-auto mx-auto mb-3">
            </a>
            <h2 class="text-2xl font-bold text-white">Welcome Back!</h2>
            <p class="text-blue-100 text-sm">Sign in to continue learning</p>
        </div>
        
        <div class="p-8">
            <?php if ($error = Session::getFlash('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <?php if ($success = Session::getFlash('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <?= Csrf::field() ?>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="email">Email Address</label>
                    <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                           id="email" type="email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="password">Password</label>
                    <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                           id="password" type="password" name="password" placeholder="••••••••" required>
                </div>
                <button class="w-full bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 text-white font-bold py-3 px-4 rounded-lg transition-all hover:shadow-lg" type="submit">
                    Sign In
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600">Don't have an account? 
                    <a href="/register" class="text-blue-600 hover:underline font-semibold">Register</a>
                </p>
            </div>
            <div class="mt-4 text-center text-sm">
                <a href="/about" class="text-gray-600 hover:underline mx-2">About Us</a>
                <span class="text-gray-400">|</span>
                <a href="/" class="text-gray-600 hover:underline mx-2">Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
