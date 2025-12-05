<?php use App\Helpers\Csrf; use App\Helpers\Session; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TechTonicML</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .auth-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
    </style>
</head>
<body class="auth-bg min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-emerald-500 p-6 text-center">
            <a href="/">
                <img src="/assets/images/logo.png" alt="TechTonicML" class="h-16 w-auto mx-auto mb-3">
            </a>
            <h2 class="text-2xl font-bold text-white">Join TechTonicML</h2>
            <p class="text-green-100 text-sm">Start your AI learning journey today</p>
        </div>
        
        <div class="p-8">
            <?php if ($error = Session::getFlash('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="/register" method="POST">
                <?= Csrf::field() ?>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="name">Full Name</label>
                    <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" 
                           id="name" type="text" name="name" placeholder="John Doe" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="email">Email Address</label>
                    <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" 
                           id="email" type="email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="password">Password</label>
                    <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" 
                           id="password" type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="password_confirm">Confirm Password</label>
                    <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" 
                           id="password_confirm" type="password" name="password_confirm" placeholder="••••••••" required>
                </div>
                <button class="w-full bg-gradient-to-r from-green-600 to-emerald-500 hover:from-green-700 hover:to-emerald-600 text-white font-bold py-3 px-4 rounded-lg transition-all hover:shadow-lg" type="submit">
                    Create Account
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600">Already have an account? 
                    <a href="/login" class="text-green-600 hover:underline font-semibold">Sign In</a>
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
