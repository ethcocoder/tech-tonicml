<?php use App\Helpers\Session; use App\Helpers\Csrf; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6 sm:mb-8">
        <a href="/admin/courses" class="text-accent hover:underline text-sm">← Back to Courses</a>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-4">Add New Course</h1>
    </div>

    <?php if ($error = Session::getFlash('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center">
            <span class="mr-2">✗</span> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-6">
        <form action="/admin/courses/add" method="POST">
            <?= Csrf::field() ?>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Course Title *</label>
                <input class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all" 
                       id="title" type="text" name="title" required placeholder="e.g., Introduction to Machine Learning">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description</label>
                <textarea class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all" 
                          id="description" name="description" rows="4" placeholder="Describe what students will learn..."></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="thumbnail_url">Thumbnail URL</label>
                <input class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all" 
                       id="thumbnail_url" type="url" name="thumbnail_url" placeholder="https://example.com/image.jpg">
                <p class="text-xs text-gray-500 mt-2">Paste a direct image URL for the course thumbnail. Recommended size: 640x360px</p>
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3">
                <a href="/admin/courses" class="text-center py-2 px-4 text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white px-6 py-3 rounded-lg font-semibold transition-all hover:shadow-lg">
                    Create Course
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
