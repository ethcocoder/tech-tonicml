<?php use App\Helpers\Session; use App\Helpers\Csrf; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto">
    <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="/admin/courses/<?= $lesson['course_id'] ?>/edit" class="text-accent hover:underline text-sm">← Back to Course Editing</a>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-2">Edit Lesson: <?= htmlspecialchars($lesson['title']) ?></h1>
        </div>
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

    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-6 mb-6 sm:mb-8">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Lesson Details</h2>
        <form action="/admin/lessons/<?= $lesson['id'] ?>/edit" method="POST" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            
            <div class="grid grid-cols-1 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Lesson Title *</label>
                    <input class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none focus:border-transparent" 
                           id="title" type="text" name="title" value="<?= htmlspecialchars($lesson['title']) ?>" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="type">Content Type</label>
                    <select name="type" id="lessonType" onchange="toggleContentInput()"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none bg-white">
                        <option value="video" <?= $lesson['type'] === 'video' ? 'selected' : '' ?>>▶ Video (YouTube/URL)</option>
                        <option value="pdf" <?= $lesson['type'] === 'pdf' ? 'selected' : '' ?>>📄 PDF Document</option>
                        <option value="text" <?= $lesson['type'] === 'text' ? 'selected' : '' ?>>📝 Text/Article</option>
                        <option value="quiz" <?= $lesson['type'] === 'quiz' ? 'selected' : '' ?>>🧠 Quiz</option>
                    </select>
                </div>
            </div>

            <!-- Video URL Input -->
            <div id="urlInput" class="<?= $lesson['type'] === 'video' ? '' : 'hidden' ?> mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="content_url">Video URL</label>
                <input type="text" name="content_url" id="content_url" placeholder="Paste video URL (YouTube, Vimeo, etc.)" 
                       value="<?= htmlspecialchars($lesson['content_url'] ?? '') ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none">
            </div>
            
            <!-- PDF Input Options -->
            <div id="pdfInput" class="<?= $lesson['type'] === 'pdf' ? '' : 'hidden' ?> space-y-2 mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">PDF Content</label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <div class="flex-1">
                        <label class="block text-xs text-gray-500 mb-1">Upload New PDF File (optional):</label>
                        <input type="file" name="pdf_file" accept=".pdf" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs text-gray-500 mb-1">Or paste PDF URL:</label>
                        <input type="text" name="pdf_url" placeholder="https://example.com/document.pdf" 
                               value="<?= htmlspecialchars($lesson['content_url'] ?? '') ?>"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none">
                    </div>
                </div>
                <?php if ($lesson['type'] === 'pdf' && $lesson['content_url']): ?>
                    <p class="text-sm text-gray-500">Current PDF: <a href="<?= htmlspecialchars($lesson['content_url']) ?>" target="_blank" class="text-accent hover:underline">View Current PDF</a></p>
                <?php endif; ?>
            </div>
            
            <!-- Text Content Input -->
            <div id="textInput" class="<?= $lesson['type'] === 'text' ? '' : 'hidden' ?> mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="body_text">HTML Content</label>
                <textarea name="body_text" id="body_text" placeholder="<h2>Lesson Title</h2><p>Your content here...</p>" rows="8"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none font-mono"><?= htmlspecialchars($lesson['body_text'] ?? '') ?></textarea>
            </div>

            <!-- Quiz Inputs (simplified for edit, actual questions managed separately) -->
            <div id="quizInput" class="<?= $lesson['type'] === 'quiz' ? '' : 'hidden' ?> mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Quiz Management</label>
                <p class="text-gray-600 text-sm mb-2">Quiz questions are managed on a separate page.</p>
                <a href="/admin/lessons/<?= $lesson['id'] ?>/quiz" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors inline-flex items-center">
                    Manage Questions
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M12 15h.01"></path></svg>
                </a>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-accent hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold transition-colors">
                Save Lesson Changes
            </button>
        </form>
    </div>
</div>

<script>
function toggleContentInput() {
    const type = document.getElementById('lessonType').value;
    const urlInput = document.getElementById('urlInput');
    const pdfInput = document.getElementById('pdfInput');
    const textInput = document.getElementById('textInput');
    const quizInput = document.getElementById('quizInput');
    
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