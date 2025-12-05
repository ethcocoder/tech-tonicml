<?php use App\Helpers\Session; use App\Helpers\Csrf; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-5xl mx-auto">
    <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="/admin/courses" class="text-accent hover:underline text-sm">← Back to Courses</a>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-2">Edit: <?= htmlspecialchars($course['title']) ?></h1>
        </div>
        <a href="/course/<?= $course['slug'] ?>" target="_blank" class="text-green-600 hover:underline flex items-center">
            View Course
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
        </a>
    </div>

    <?php if ($success = Session::getFlash('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center">
            <span class="mr-2">✓</span> <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error = Session::getFlash('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center">
            <span class="mr-2">✗</span> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Course Details -->
    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-6 mb-6 sm:mb-8">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Course Details</h2>
        <form action="/admin/courses/<?= $course['id'] ?>/edit" method="POST">
            <?= Csrf::field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Title *</label>
                    <input class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none focus:border-transparent" 
                           id="title" type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="thumbnail_url">Thumbnail URL</label>
                    <input class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none focus:border-transparent" 
                           id="thumbnail_url" type="url" name="thumbnail_url" value="<?= htmlspecialchars($course['thumbnail_url'] ?? '') ?>" placeholder="https://example.com/image.jpg">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description</label>
                <textarea class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none focus:border-transparent" 
                          id="description" name="description" rows="3"><?= htmlspecialchars($course['description']) ?></textarea>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-accent hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold transition-colors">
                Save Changes
            </button>
        </form>
    </div>

    <!-- Content Type Legend -->
    <div class="bg-gradient-to-r from-blue-50 to-cyan-50 border border-blue-200 rounded-xl p-4 mb-6">
        <h3 class="font-semibold text-blue-800 mb-3">📚 Content Types</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
            <div class="bg-white rounded-lg p-3 shadow-sm">
                <span class="text-blue-600 font-semibold">▶ Video</span>
                <p class="text-gray-500 text-xs mt-1">YouTube/Vimeo URL</p>
            </div>
            <div class="bg-white rounded-lg p-3 shadow-sm">
                <span class="text-red-600 font-semibold">📄 PDF</span>
                <p class="text-gray-500 text-xs mt-1">Upload file or URL</p>
            </div>
            <div class="bg-white rounded-lg p-3 shadow-sm">
                <span class="text-green-600 font-semibold">📝 Text</span>
                <p class="text-gray-500 text-xs mt-1">HTML content</p>
            </div>
            <div class="bg-white rounded-lg p-3 shadow-sm">
                <span class="text-yellow-600 font-semibold">🧠 Quiz</span>
                <p class="text-gray-500 text-xs mt-1">Interactive quiz</p>
            </div>
        </div>
    </div>

    <!-- Modules & Lessons -->
    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-6 mb-6 sm:mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
            <h2 class="text-lg sm:text-xl font-semibold text-gray-800">Curriculum Builder</h2>
            <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full"><?= count($modules) ?> modules</span>
        </div>

        <?php if (empty($modules)): ?>
            <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                <div class="text-4xl mb-2">📁</div>
                <p>No modules yet. Add your first module below.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($modules as $module): ?>
            <div class="border border-gray-200 rounded-xl mb-4 overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 py-3 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                    <div class="flex items-center">
                        <span class="text-lg mr-2">📂</span>
                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($module['title']) ?></span>
                    </div>
                    <span class="text-sm text-gray-500 bg-white px-2 py-1 rounded"><?= count($module['lessons']) ?> lessons</span>
                </div>
                
                <?php if (!empty($module['lessons'])): ?>
                    <ul class="divide-y divide-gray-100">
                        <?php foreach ($module['lessons'] as $lesson): ?>
                            <li class="px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 hover:bg-gray-50">
                                <div class="flex items-center min-w-0">
                                    <?php if ($lesson['type'] === 'video'): ?>
                                        <span class="text-blue-500 mr-2 flex-shrink-0">▶</span>
                                    <?php elseif ($lesson['type'] === 'pdf'): ?>
                                        <span class="text-red-500 mr-2 flex-shrink-0">📄</span>
                                    <?php elseif ($lesson['type'] === 'text'): ?>
                                        <span class="text-green-500 mr-2 flex-shrink-0">📝</span>
                                    <?php elseif ($lesson['type'] === 'quiz'): ?>
                                        <span class="text-yellow-500 mr-2 flex-shrink-0">🧠</span>
                                    <?php endif; ?>
                                    <span class="text-gray-800 truncate"><?= htmlspecialchars($lesson['title']) ?></span>
                                </div>
                                <div class="flex items-center gap-2 text-sm ml-6 sm:ml-0">
                                    <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-600"><?= $lesson['type'] ?></span>
                                    <?php if ($lesson['type'] === 'quiz'): ?>
                                        <a href="/admin/lessons/<?= $lesson['id'] ?>/quiz" class="text-purple-600 hover:underline font-medium">Manage Questions</a>
                                    <?php endif; ?>
                                    <a href="/admin/lessons/<?= $lesson['id'] ?>/edit" class="text-accent hover:underline">Edit</a>
                                    <form action="/admin/lessons/<?= $lesson['id'] ?>/delete-lesson" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this lesson? This action cannot be undone.');">
                                        <?= Csrf::field() ?>
                                        <button type="submit" class="text-red-600 hover:underline ml-2">Delete</button>
                                    </form>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                
                <!-- Add Lesson Form with File Upload -->
                <div class="px-4 py-4 bg-gray-50 border-t">
                    <form action="/admin/modules/<?= $module['id'] ?>/lessons/add" method="POST" enctype="multipart/form-data" id="lessonForm_<?= $module['id'] ?>">
                        <?= Csrf::field() ?>
                        <div class="grid grid-cols-1 gap-3">
                            <!-- Row 1: Title and Type -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="title" placeholder="Lesson title" required 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none">
                                <select name="type" id="lessonType_<?= $module['id'] ?>" onchange="toggleContentInput(<?= $module['id'] ?>)"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none bg-white">
                                    <option value="video">▶ Video (YouTube/URL)</option>
                                    <option value="pdf">📄 PDF Document</option>
                                    <option value="text">📝 Text/Article</option>
                                    <option value="quiz">🧠 Quiz</option>
                                </select>
                            </div>
                            
                            <!-- Video URL Input -->
                            <div id="urlInput_<?= $module['id'] ?>">
                                <input type="text" name="content_url" placeholder="Paste video URL (YouTube, Vimeo, etc.)" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none">
                            </div>
                            
                            <!-- PDF Input Options -->
                            <div id="pdfInput_<?= $module['id'] ?>" class="hidden space-y-2">
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <div class="flex-1">
                                        <label class="block text-xs text-gray-500 mb-1">Upload PDF File:</label>
                                        <input type="file" name="pdf_file" accept=".pdf" 
                                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-xs text-gray-500 mb-1">Or paste PDF URL:</label>
                                        <input type="text" name="content_url" placeholder="https://example.com/document.pdf" 
                                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Text Content Input -->
                            <div id="textInput_<?= $module['id'] ?>" class="hidden">
                                <label class="block text-xs text-gray-500 mb-1">HTML Content:</label>
                                <textarea name="body_text" placeholder="<h2>Lesson Title</h2><p>Your content here...</p>" rows="4"
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none font-mono"></textarea>
                            </div>

                            <!-- Quiz Inputs -->
                            <div id="quizInput_<?= $module['id'] ?>" class="hidden space-y-3">
                                <div class="bg-yellow-50 border border-yellow-200 p-3 rounded-lg mb-2">
                                    <p class="text-xs text-yellow-800 font-semibold">Add your first question (you can add more later):</p>
                                </div>
                                
                                <textarea name="quiz_question" rows="2" placeholder="Question (e.g. What is AI?)"
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none"></textarea>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <input type="text" name="quiz_option_a" placeholder="Option A" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                    <input type="text" name="quiz_option_b" placeholder="Option B" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                    <input type="text" name="quiz_option_c" placeholder="Option C" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                    <input type="text" name="quiz_option_d" placeholder="Option D" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                </div>
                                
                                <div>
                                    <label class="text-xs text-gray-500">Correct Answer:</label>
                                    <select name="quiz_correct" class="border border-gray-300 rounded-lg px-2 py-1 text-sm bg-white">
                                        <option value="a">Option A</option>
                                        <option value="b">Option B</option>
                                        <option value="c">Option C</option>
                                        <option value="d">Option D</option>
                                    </select>
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full sm:w-auto bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg text-sm font-semibold transition-colors">
                                + Add Lesson
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Add Module Form -->
        <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl border-2 border-dashed border-blue-200">
            <h3 class="font-semibold text-gray-700 mb-3">➕ Add New Module</h3>
            <form action="/admin/courses/<?= $course['id'] ?>/modules/add" method="POST" class="flex flex-col sm:flex-row gap-3">
                <?= Csrf::field() ?>
                <input type="text" name="title" placeholder="Module title (e.g., 'Getting Started')" required 
                       class="flex-grow border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent focus:outline-none">
                <input type="number" name="order_index" placeholder="Order" value="<?= count($modules) + 1 ?>" 
                       class="w-20 border border-gray-300 rounded-lg px-3 py-2 text-center focus:ring-2 focus:ring-accent focus:outline-none">
                <button type="submit" class="bg-accent hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold transition-colors whitespace-nowrap">
                    Add Module
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function toggleContentInput(moduleId) {
    const type = document.getElementById('lessonType_' + moduleId).value;
    const urlInput = document.getElementById('urlInput_' + moduleId);
    const pdfInput = document.getElementById('pdfInput_' + moduleId);
    const textInput = document.getElementById('textInput_' + moduleId);
    const quizInput = document.getElementById('quizInput_' + moduleId);
    
    // Hide all first
    urlInput.classList.add('hidden');
    pdfInput.classList.add('hidden');
    textInput.classList.add('hidden');
    quizInput.classList.add('hidden');
    
    // Show relevant input
    if (type === 'video') {
        urlInput.classList.remove('hidden');
    } else if (type === 'pdf') {
        pdfInput.classList.remove('hidden');
    } else if (type === 'text') {
        textInput.classList.remove('hidden');
    } else if (type === 'quiz') {
        quizInput.classList.remove('hidden');
    }
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
