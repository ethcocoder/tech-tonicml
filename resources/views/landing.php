<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechTonicML - AI/ML Learning Platform</title>
    <meta name="description" content="Master Artificial Intelligence and Machine Learning with TechTonicML's expert-led courses.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a',
                        secondary: '#334155',
                        accent: '#3b82f6',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        }
        .glow {
            animation: glow 2s ease-in-out infinite alternate;
        }
        @keyframes glow {
            from { filter: drop-shadow(0 0 5px rgba(59, 130, 246, 0.5)); }
            to { filter: drop-shadow(0 0 20px rgba(59, 130, 246, 0.8)); }
        }
        .float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .mobile-menu { display: none; }
        .mobile-menu.active { display: block; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <!-- Navigation -->
    <nav class="absolute top-0 left-0 right-0 z-50 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <img src="/assets/images/logo.png" alt="TechTonicML" class="h-8 sm:h-12 w-auto glow mr-2 sm:mr-3">
                        <span class="text-lg sm:text-2xl font-bold text-white hidden sm:inline">TechTonicML</span>
                    </a>
                </div>
                
                <!-- Desktop Nav -->
                <div class="hidden sm:flex items-center space-x-4">
                    <a href="/courses" class="text-gray-200 hover:text-white px-3 py-2 text-sm font-medium transition-colors">Courses</a>
                    <a href="/login" class="text-gray-200 hover:text-white px-3 py-2 text-sm font-medium transition-colors">Login</a>
                    <a href="/register" class="bg-accent hover:bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-semibold transition-all hover:shadow-lg hover:shadow-blue-500/30">Get Started</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="sm:hidden">
                    <button onclick="toggleMobileMenu()" class="text-white p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="mobile-menu sm:hidden bg-primary/95 backdrop-blur rounded-lg p-4 mb-4">
                <a href="/courses" class="block text-gray-200 hover:text-white px-3 py-2 text-sm font-medium">Courses</a>
                <a href="/login" class="block text-gray-200 hover:text-white px-3 py-2 text-sm font-medium">Login</a>
                <a href="/register" class="block bg-accent hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-semibold mt-2 text-center">Get Started</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient min-h-screen flex items-center justify-center relative overflow-hidden pt-20 sm:pt-0">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 py-12 sm:py-0">
            <div class="float mb-6 sm:mb-8">
                <img src="/assets/images/logo.png" alt="TechTonicML" class="h-20 sm:h-32 w-auto mx-auto glow">
            </div>
            <h1 class="text-3xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-4 sm:mb-6 leading-tight">
                Master <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">AI & Machine Learning</span>
            </h1>
            <p class="text-base sm:text-xl lg:text-2xl text-gray-300 mb-8 sm:mb-10 max-w-3xl mx-auto px-4">
                Join TechTonicML and unlock the power of Artificial Intelligence with hands-on courses designed by industry experts.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4 px-4">
                <a href="/register" class="bg-accent hover:bg-blue-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-xl text-base sm:text-lg font-bold transition-all hover:shadow-2xl hover:shadow-blue-500/40 hover:-translate-y-1">
                    Start Learning Free
                </a>
                <a href="/courses" class="bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white border border-white/20 px-6 sm:px-8 py-3 sm:py-4 rounded-xl text-base sm:text-lg font-bold transition-all hover:-translate-y-1">
                    Browse Courses
                </a>
            </div>
            
            <!-- Stats -->
            <div class="mt-12 sm:mt-16 grid grid-cols-3 gap-4 sm:gap-8 max-w-md sm:max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-2xl sm:text-4xl font-bold text-white">10+</div>
                    <div class="text-xs sm:text-sm text-gray-400 mt-1">AI Courses</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl sm:text-4xl font-bold text-white">500+</div>
                    <div class="text-xs sm:text-sm text-gray-400 mt-1">Students</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl sm:text-4xl font-bold text-white">95%</div>
                    <div class="text-xs sm:text-sm text-gray-400 mt-1">Success Rate</div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-4 sm:bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl sm:text-4xl font-bold text-center text-gray-800 mb-3 sm:mb-4">Why Choose TechTonicML?</h2>
            <p class="text-gray-600 text-center mb-10 sm:mb-16 max-w-2xl mx-auto text-sm sm:text-base">We provide the best learning experience for aspiring AI engineers and data scientists.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8">
                <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $course): ?>
                        <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 hover:shadow-xl transition-shadow">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 sm:mb-6">
                                <span class="text-2xl sm:text-3xl">💡</span>
                            </div>
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 sm:mb-3"><?= htmlspecialchars($course['title']) ?></h3>
                            <p class="text-gray-600 text-sm sm:text-base"><?= htmlspecialchars($course['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-gray-600 col-span-full">No courses available at the moment. Please check back later!</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 sm:py-20 bg-gradient-to-r from-blue-600 to-cyan-500">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-2xl sm:text-4xl font-bold text-white mb-4 sm:mb-6">Ready to Start Your AI Journey?</h2>
            <p class="text-base sm:text-xl text-blue-100 mb-6 sm:mb-8">Join thousands of students already learning with TechTonicML.</p>
            <a href="/register" class="inline-block bg-white text-blue-600 px-8 sm:px-10 py-3 sm:py-4 rounded-xl text-base sm:text-lg font-bold hover:bg-gray-100 transition-all hover:shadow-2xl hover:-translate-y-1">
                Get Started Now - It's Free!
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="flex items-center">
                    <img src="/assets/images/logo.png" alt="TechTonicML" class="h-8 sm:h-10 w-auto mr-2 sm:mr-3 opacity-80">
                    <span class="text-lg sm:text-xl font-bold text-white">TechTonicML</span>
                </div>
                <div class="text-xs sm:text-sm text-center sm:text-right">
                    &copy; <?= date('Y') ?> TechTonicML. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('active');
        }
    </script>
</body>
</html>
