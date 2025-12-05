<?php require __DIR__ . '/layouts/header.php'; ?>

<div class="flex flex-col lg:flex-row gap-6 min-h-[calc(100vh-10rem)]">
    <!-- Sidebar -->
    <aside class="w-full lg:w-64 flex-shrink-0 z-10">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden sticky top-24">
            <!-- Mobile Toggle -->
            <div class="lg:hidden p-4 border-b flex justify-between items-center cursor-pointer bg-gray-50" onclick="toggleDashboardSidebar()">
                <span class="font-bold text-gray-700 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    Dashboard Menu
                </span>
                <svg id="sidebarArrow" class="w-5 h-5 transform transition-transform text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
            
            <!-- Links -->
            <nav id="dashboardSidebar" class="hidden lg:block p-2 space-y-1">
                <a href="/dashboard" class="flex items-center px-4 py-3 rounded-lg bg-blue-50 text-accent font-semibold">
                    <span class="mr-3">📊</span> Overview
                </a>
                <a href="/courses" class="flex items-center px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                    <span class="mr-3">📚</span> Browse Courses
                </a>
                <a href="/certificates" class="flex items-center px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                    <span class="mr-3">📜</span> My Certificates
                </a>
                <div class="border-t border-gray-100 my-2"></div>
                <a href="/profile-view" class="flex items-center px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                    <span class="mr-3">👤</span> Profile View
                </a>
                <a href="/profile-settings" class="flex items-center px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                    <span class="mr-3">⚙️</span> Profile Settings
                </a>
                <a href="/logout" class="flex items-center px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors lg:hidden">
                    <span class="mr-3">🚪</span> Logout
                </a>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1">
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Welcome back, <?= htmlspecialchars(\App\Helpers\Session::get('user_name')) ?>!</h1>
            <p class="text-gray-600 mt-1 text-sm sm:text-base">Track your progress and continue learning.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 overflow-hidden shadow-lg rounded-xl transform hover:scale-105 transition-transform">
                <div class="px-4 sm:px-6 py-4 sm:py-5 text-white">
                    <dt class="text-sm font-medium opacity-80">Enrolled Courses</dt>
                    <dd class="mt-1 text-3xl sm:text-4xl font-bold"><?= $enrolledCount ?></dd>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 overflow-hidden shadow-lg rounded-xl transform hover:scale-105 transition-transform">
                <div class="px-4 sm:px-6 py-4 sm:py-5 text-white">
                    <dt class="text-sm font-medium opacity-80">Completed Lessons</dt>
                    <dd class="mt-1 text-3xl sm:text-4xl font-bold"><?= $completedLessonsCount ?></dd>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 overflow-hidden shadow-lg rounded-xl transform hover:scale-105 transition-transform">
                <div class="px-4 sm:px-6 py-4 sm:py-5 text-white">
                    <dt class="text-sm font-medium opacity-80">Certificates</dt>
                    <dd class="mt-1 text-3xl sm:text-4xl font-bold"><?= $certificatesCount ?></dd>
                </div>
            </div>
        </div>

        <!-- My Courses -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-800">My Courses</h2>
                <a href="/courses" class="text-accent hover:underline text-sm font-medium">View All →</a>
            </div>
            
            <?php if (empty($enrollments)): ?>
                <div class="bg-white shadow rounded-xl p-8 sm:p-12 text-center border border-gray-100">
                    <div class="text-5xl sm:text-6xl mb-4">📚</div>
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-700 mb-2">No courses yet</h3>
                    <p class="text-gray-500 mb-6 text-sm sm:text-base">Start your AI learning journey today!</p>
                    <a href="/courses" class="inline-block bg-accent hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        Browse Courses
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php foreach ($enrollments as $enrollment): ?>
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full">
                            <div class="relative">
                                <img src="<?= htmlspecialchars($enrollment['thumbnail_url'] ?? 'https://via.placeholder.com/640x360.png?text=Course') ?>" 
                                     alt="<?= htmlspecialchars($enrollment['title']) ?>" 
                                     class="w-full h-40 object-cover">
                                <?php if ($enrollment['progress'] === 100): ?>
                                    <div class="absolute top-2 right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow">
                                        COMPLETED
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2"><?= htmlspecialchars($enrollment['title']) ?></h3>
                                
                                <div class="mt-auto">
                                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                                        <span>Progress</span>
                                        <span class="font-semibold"><?= $enrollment['progress'] ?>%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2 mb-4">
                                        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 h-2 rounded-full transition-all duration-500" 
                                             style="width: <?= $enrollment['progress'] ?>%"></div>
                                    </div>
                                    
                                    <div class="flex justify-between items-center pt-2 border-t border-gray-50">
                                        <?php if ($enrollment['progress'] === 100): ?>
                                            <a href="/course/<?= $enrollment['course_id'] ?>/certificate" class="text-purple-600 hover:text-purple-700 text-sm font-semibold flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Certificate
                                            </a>
                                            <a href="/course/<?= htmlspecialchars($enrollment['slug']) ?>" class="text-gray-500 hover:text-gray-700 text-sm">Review</a>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400">In Progress</span>
                                            <a href="/course/<?= htmlspecialchars($enrollment['slug']) ?>" class="bg-accent hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm hover:shadow">
                                                Continue
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleDashboardSidebar() {
    const sidebar = document.getElementById('dashboardSidebar');
    const arrow = document.getElementById('sidebarArrow');
    sidebar.classList.toggle('hidden');
    arrow.classList.toggle('rotate-180');
}
</script>

<?php require __DIR__ . '/layouts/footer.php'; ?>
