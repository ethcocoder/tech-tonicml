<?php use App\Helpers\Session; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-6 sm:mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Admin Dashboard</h1>
    <p class="text-gray-600 mt-2 text-sm sm:text-base">Manage your platform content and users.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 overflow-hidden shadow-lg rounded-xl">
        <div class="p-4 sm:px-4 sm:py-5 text-white">
            <dt class="text-xs sm:text-sm font-medium opacity-80 truncate">Total Users</dt>
            <dd class="mt-1 text-2xl sm:text-3xl font-bold"><?= $userCount ?></dd>
        </div>
    </div>
    <div class="bg-gradient-to-br from-green-500 to-green-600 overflow-hidden shadow-lg rounded-xl">
        <div class="p-4 sm:px-4 sm:py-5 text-white">
            <dt class="text-xs sm:text-sm font-medium opacity-80 truncate">Total Courses</dt>
            <dd class="mt-1 text-2xl sm:text-3xl font-bold"><?= $courseCount ?></dd>
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 overflow-hidden shadow-lg rounded-xl">
        <div class="p-4 sm:px-4 sm:py-5 text-white">
            <dt class="text-xs sm:text-sm font-medium opacity-80 truncate">Enrollments</dt>
            <dd class="mt-1 text-2xl sm:text-3xl font-bold"><?= $enrollmentCount ?></dd>
        </div>
    </div>
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 overflow-hidden shadow-lg rounded-xl">
        <div class="p-4 sm:px-4 sm:py-5 text-white">
            <dt class="text-xs sm:text-sm font-medium opacity-80 truncate">Completion</dt>
            <dd class="mt-1 text-2xl sm:text-3xl font-bold">--</dd>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white shadow-lg rounded-xl p-4 sm:p-6 mb-6 sm:mb-8">
    <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <a href="/admin/courses/add" class="bg-accent hover:bg-blue-600 text-white p-4 rounded-xl transition-colors flex items-center justify-center sm:justify-start">
            <span class="text-2xl mr-3">➕</span>
            <span class="font-semibold">Add New Course</span>
        </a>
        <a href="/admin/courses" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-xl transition-colors flex items-center justify-center sm:justify-start">
            <span class="text-2xl mr-3">📚</span>
            <span class="font-semibold">Manage Courses</span>
        </a>
        <a href="/admin/users" class="bg-gray-600 hover:bg-gray-700 text-white p-4 rounded-xl transition-colors flex items-center justify-center sm:justify-start">
            <span class="text-2xl mr-3">👥</span>
            <span class="font-semibold">Manage Users</span>
        </a>
    </div>
</div>

<!-- Admin Links -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Navigation</h2>
        <ul class="space-y-2">
            <li>
                <a href="/admin/courses" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <span class="text-xl mr-3">📚</span>
                    <span>All Courses</span>
                </a>
            </li>
            <li>
                <a href="/admin/users" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <span class="text-xl mr-3">👤</span>
                    <span>All Users</span>
                </a>
            </li>
            <li>
                <a href="/admin/certificates" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <span class="text-xl mr-3">📄</span>
                    <span>Certificate Requests</span>
                </a>
            </li>
            <li>
                <a href="/" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <span class="text-xl mr-3">🏠</span>
                    <span>View Site</span>
                </a>
            </li>
        </ul>
    </div>
    
    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">System Info</h2>
        <ul class="space-y-3 text-sm text-gray-600">
            <li class="flex justify-between">
                <span>PHP Version</span>
                <span class="font-mono"><?= phpversion() ?></span>
            </li>
            <li class="flex justify-between">
                <span>Platform</span>
                <span class="font-mono">TechTonicML v1.0</span>
            </li>
            <li class="flex justify-between">
                <span>Max Upload</span>
                <span class="font-mono"><?= ini_get('upload_max_filesize') ?></span>
            </li>
        </ul>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
