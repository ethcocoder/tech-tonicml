<?php use App\Helpers\Session; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="relative">
    <!-- Course Header with Gradient Overlay -->
    <div class="relative h-64 sm:h-80 lg:h-96 bg-gray-900 overflow-hidden">
        <img src="<?= htmlspecialchars($course['thumbnail_url'] ?? 'https://via.placeholder.com/1200x400.png?text=Course') ?>" 
             alt="<?= htmlspecialchars($course['title']) ?>" 
             class="w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/50 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 lg:p-8">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-2"><?= htmlspecialchars($course['title']) ?></h1>
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-300">
                    <span class="flex items-center"><span class="mr-1">📚</span> <?= count($modules) ?> Modules</span>
                    <span class="flex items-center"><span class="mr-1">📖</span> <?= array_sum(array_map(fn($m) => count($m['lessons']), $modules)) ?> Lessons</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-0 -mt-8 relative z-10">
    <!-- Action Card -->
    <div class="bg-white rounded-xl shadow-xl p-4 sm:p-6 mb-8">
        <?php if ($success = Session::getFlash('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        <?php if ($error = Session::getFlash('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <!-- Progress Bar (if enrolled) -->
            <?php if ($isEnrolled): ?>
                <div class="flex-1 w-full">
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span class="font-medium">Your Progress</span>
                        <span class="font-bold text-accent"><?= $progress ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 h-3 rounded-full transition-all duration-500" style="width: <?= $progress ?>%"></div>
                    </div>
                </div>
                <a href="#curriculum" class="w-full sm:w-auto bg-accent hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-all text-center">
                    Continue Learning
                </a>
            <?php elseif (Session::get('user_id')): ?>
                <?php if ($canEnroll): ?>
                    <div class="flex-1">
                        <p class="text-gray-600">Ready to start learning?</p>
                    </div>
                    <form action="/course/<?= $course['id'] ?>/enroll" method="POST" class="w-full sm:w-auto">
                        <?= \App\Helpers\Csrf::field() ?>
                        <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white px-8 py-3 rounded-lg font-bold transition-all shadow-lg hover:shadow-xl">
                            Enroll Now — Free
                        </button>
                    </form>
                <?php else: ?>
                    <div class="flex-1">
                        <p class="text-gray-600">You are viewing as <span class="font-semibold text-purple-600"><?= ucfirst(Session::get('user_role')) ?></span></p>
                    </div>
                    <a href="/admin/courses/<?= $course['id'] ?>/edit" class="w-full sm:w-auto bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all text-center">
                        Edit Course
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <div class="flex-1">
                    <p class="text-gray-600">Login to enroll in this course</p>
                </div>
                <a href="/login" class="w-full sm:w-auto bg-accent hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-all text-center">
                    Login to Enroll
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Description -->
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">About This Course</h2>
        <p class="text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($course['description'])) ?></p>
    </div>

    <!-- Curriculum -->
    <div id="curriculum" class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Course Curriculum</h2>
        
        <?php if (empty($modules)): ?>
            <div class="text-center py-8 text-gray-500">
                <div class="text-4xl mb-2">📦</div>
                <p>Course content coming soon!</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($modules as $moduleIndex => $module): ?>
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 py-3 sm:px-5 font-semibold text-gray-800 flex items-center justify-between">
                            <span class="flex items-center">
                                <span class="bg-accent text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center mr-3"><?= $moduleIndex + 1 ?></span>
                                <?= htmlspecialchars($module['title']) ?>
                            </span>
                            <span class="text-sm text-gray-500"><?= count($module['lessons']) ?> lessons</span>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            <?php foreach ($module['lessons'] as $lessonIndex => $lesson): ?>
                                <li class="px-4 py-3 sm:px-5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center min-w-0">
                                        <?php if ($lesson['type'] === 'video'): ?>
                                            <span class="text-blue-500 mr-3 flex-shrink-0">▶️</span>
                                        <?php elseif ($lesson['type'] === 'text'): ?>
                                            <span class="text-green-500 mr-3 flex-shrink-0">📝</span>
                                        <?php elseif ($lesson['type'] === 'pdf'): ?>
                                            <span class="text-red-500 mr-3 flex-shrink-0">📄</span>
                                        <?php elseif ($lesson['type'] === 'quiz'): ?>
                                            <span class="text-yellow-500 mr-3 flex-shrink-0">🧠</span>
                                        <?php endif; ?>
                                        <span class="text-gray-700 truncate"><?= htmlspecialchars($lesson['title']) ?></span>
                                    </div>
                                    <?php if ($isEnrolled): ?>
                                        <a href="/lesson/<?= $lesson['id'] ?>" class="text-accent hover:text-blue-700 text-sm font-medium flex-shrink-0 ml-2">
                                            Start →
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-sm flex-shrink-0">🔒</span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
