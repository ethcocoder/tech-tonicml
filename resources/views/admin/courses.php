<?php use App\Helpers\Session; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-6 sm:mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Manage Courses</h1>
        <p class="text-gray-600 mt-1 text-sm sm:text-base">Create and manage platform courses.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2 sm:gap-4">
        <a href="/admin" class="text-accent hover:underline text-sm">← Dashboard</a>
        <a href="/admin/courses/add" class="bg-accent hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors text-sm sm:text-base">
            + Add Course
        </a>
    </div>
</div>

<?php if ($success = Session::getFlash('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center">
        <span class="mr-2">✓</span> <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<!-- Mobile View: Cards -->
<div class="sm:hidden space-y-4">
    <?php if (empty($courses)): ?>
        <div class="bg-white rounded-xl p-8 text-center text-gray-500 shadow">
            <div class="text-4xl mb-2">📚</div>
            <p>No courses yet.</p>
            <a href="/admin/courses/add" class="text-accent hover:underline">Create your first course</a>
        </div>
    <?php else: ?>
        <?php foreach ($courses as $course): ?>
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <img src="<?= htmlspecialchars($course['thumbnail_url'] ?? 'https://via.placeholder.com/400x200.png?text=Course') ?>" 
                     alt="" class="w-full h-32 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($course['title']) ?></h3>
                    <p class="text-sm text-gray-500 mt-1">Slug: <?= htmlspecialchars($course['slug']) ?></p>
                    <p class="text-xs text-gray-400 mt-1"><?= date('M d, Y', strtotime($course['created_at'])) ?></p>
                    <div class="flex gap-3 mt-3">
                        <a href="/admin/courses/<?= $course['id'] ?>/edit" class="text-accent hover:underline text-sm">Edit</a>
                        <a href="/course/<?= $course['slug'] ?>" class="text-green-600 hover:underline text-sm" target="_blank">View</a>
                        <form action="/admin/courses/<?= $course['id'] ?>/deleting" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this course? This action cannot be undone.');">
                            <?= \App\Helpers\Csrf::field() ?>
                            <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Desktop View: Table -->
<div class="hidden sm:block bg-white shadow-lg rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($courses)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            No courses yet. <a href="/admin/courses/add" class="text-accent hover:underline">Create your first course</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($courses as $course): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img src="<?= htmlspecialchars($course['thumbnail_url'] ?? 'https://via.placeholder.com/50') ?>" 
                                         alt="" class="w-12 h-12 rounded-lg object-cover mr-4">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($course['title']) ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                <?= htmlspecialchars($course['slug']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                <?= date('M d, Y', strtotime($course['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="/admin/courses/<?= $course['id'] ?>/edit" class="text-accent hover:underline mr-3">Edit</a>
                                <a href="/course/<?= $course['slug'] ?>" class="text-green-600 hover:underline mr-3" target="_blank">View</a>
                                <form action="/admin/courses/<?= $course['id'] ?>/deleting" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this course? This action cannot be undone.');">
                                    <?= \App\Helpers\Csrf::field() ?>
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
