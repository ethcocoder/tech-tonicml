<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-6 sm:mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">All Courses</h1>
    <p class="text-gray-600 mt-2 text-sm sm:text-base">Expand your AI/ML knowledge with our expert-led courses.</p>
</div>

<?php if (empty($courses)): ?>
    <div class="text-center py-12 sm:py-16 bg-white rounded-xl shadow-lg">
        <div class="text-6xl mb-4">📚</div>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">No courses available yet</h3>
        <p class="text-gray-500">Check back soon for new content!</p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        <?php foreach ($courses as $course): ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                <div class="relative overflow-hidden">
                    <img src="<?= htmlspecialchars($course['thumbnail_url'] ?? 'https://via.placeholder.com/640x360.png?text=Course') ?>" 
                         alt="<?= htmlspecialchars($course['title']) ?>" 
                         class="w-full h-40 sm:h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-2 line-clamp-1"><?= htmlspecialchars($course['title']) ?></h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?= htmlspecialchars($course['description']) ?></p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Free</span>
                        <a href="/course/<?= htmlspecialchars($course['slug']) ?>" 
                           class="inline-flex items-center bg-accent text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors text-sm font-medium">
                            View Course
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
