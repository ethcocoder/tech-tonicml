<?php use App\Helpers\Session; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'TechTonicML - AI/ML Platform' ?></title>
    <meta name="description" content="Master Artificial Intelligence and Machine Learning with TechTonicML's expert-led courses.">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a',
                        secondary: '#334155',
                        accent: '#3b82f6',
                    }
                }
            }
        }
    </script>
    <style>
        .logo-glow {
            filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.5));
        }
        /* Mobile menu styles */
        .mobile-menu { display: none; }
        .mobile-menu.active { display: block; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">
    <nav class="bg-primary text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <img src="/assets/images/logo.png" alt="TechTonicML" class="h-8 sm:h-10 w-auto logo-glow mr-2 sm:mr-3">
                        <span class="text-lg sm:text-xl font-bold hidden sm:inline">TechTonicML</span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="/dashboard" class="hover:bg-secondary px-3 py-2 rounded-md text-sm font-medium transition-colors">Dashboard</a>
                    <a href="/courses" class="hover:bg-secondary px-3 py-2 rounded-md text-sm font-medium transition-colors">Courses</a>
                    
                    <?php if (Session::get('user_id')): ?>
                        <span class="text-sm text-gray-300 px-2">|</span>
                        <span class="text-sm text-gray-300"><?= htmlspecialchars(Session::get('user_name')) ?></span>
                        <?php if (Session::get('user_role') === 'admin'): ?>
                            <a href="/admin" class="bg-purple-600 hover:bg-purple-700 px-3 py-2 rounded-md text-sm font-medium transition-colors">Admin</a>
                        <?php endif; ?>
                        <a href="/logout" class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded-md text-sm font-medium transition-colors">Logout</a>
                    <?php else: ?>
                        <a href="/login" class="hover:bg-secondary px-3 py-2 rounded-md text-sm font-medium transition-colors">Login</a>
                        <a href="/register" class="bg-accent hover:bg-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">Register</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-300 hover:text-white p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobileMenu" class="mobile-menu md:hidden pb-4">
                <div class="flex flex-col space-y-2">
                    <a href="/dashboard" class="hover:bg-secondary px-3 py-2 rounded-md text-sm font-medium transition-colors">Dashboard</a>
                    <a href="/courses" class="hover:bg-secondary px-3 py-2 rounded-md text-sm font-medium transition-colors">Courses</a>
                    
                    <?php if (Session::get('user_id')): ?>
                        <div class="border-t border-gray-700 my-2 pt-2">
                            <span class="text-sm text-gray-400 px-3">Signed in as <?= htmlspecialchars(Session::get('user_name')) ?></span>
                        </div>
                        <?php if (Session::get('user_role') === 'admin'): ?>
                            <a href="/admin" class="bg-purple-600 hover:bg-purple-700 px-3 py-2 rounded-md text-sm font-medium transition-colors mx-1">Admin Panel</a>
                        <?php endif; ?>
                        <a href="/logout" class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded-md text-sm font-medium transition-colors mx-1">Logout</a>
                    <?php else: ?>
                        <div class="border-t border-gray-700 my-2 pt-2"></div>
                        <a href="/login" class="hover:bg-secondary px-3 py-2 rounded-md text-sm font-medium transition-colors">Login</a>
                        <a href="/register" class="bg-accent hover:bg-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors mx-1">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

<script>
function toggleMobileMenu() {
    document.getElementById('mobileMenu').classList.toggle('active');
}
</script>
