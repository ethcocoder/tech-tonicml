<?php use App\Helpers\Session; use App\Helpers\Csrf; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6 sm:mb-8">
        <a href="/admin/courses/<?= $course['id'] ?>/edit" class="text-accent hover:underline text-sm">← Back to Course Editor</a>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-2">Manage Quiz: <?= htmlspecialchars($lesson['title']) ?></h1>
        <p class="text-gray-600">Add questions to this quiz lesson.</p>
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

    <!-- Add Question Form -->
    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Add New Question</h2>
        <form action="/admin/lessons/<?= $lesson['id'] ?>/quiz/add" method="POST">
            <?= Csrf::field() ?>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="question">Question</label>
                <textarea class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:ring-2 focus:ring-accent focus:outline-none" 
                          id="question" name="question" rows="2" required placeholder="e.g., What is a neural network?"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Option A</label>
                    <input type="text" name="option_a" required class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-accent focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Option B</label>
                    <input type="text" name="option_b" required class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-accent focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Option C</label>
                    <input type="text" name="option_c" required class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-accent focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Option D</label>
                    <input type="text" name="option_d" required class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-accent focus:outline-none">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Correct Answer</label>
                <select name="correct_answer" class="w-full sm:w-auto border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-accent focus:outline-none bg-white">
                    <option value="a">Option A</option>
                    <option value="b">Option B</option>
                    <option value="c">Option C</option>
                    <option value="d">Option D</option>
                </select>
            </div>

            <button type="submit" class="bg-accent hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold transition-colors">
                Add Question
            </button>
        </form>
    </div>

    <!-- Existing Questions -->
    <div class="space-y-4">
        <h2 class="text-xl font-bold text-gray-800">Questions (<?= count($quizzes) ?>)</h2>
        
        <?php if (empty($quizzes)): ?>
            <div class="bg-gray-50 rounded-xl p-8 text-center text-gray-500">
                <p>No questions added yet.</p>
            </div>
        <?php else: ?>
            <?php foreach ($quizzes as $index => $quiz): ?>
                <?php $options = json_decode($quiz['options'], true); ?>
                <div class="bg-white rounded-xl shadow p-4 sm:p-6 relative">
                    <div class="absolute top-4 right-4">
                        <a href="/admin/quiz/<?= $quiz['id'] ?>/delete" 
                           onclick="return confirm('Delete this question?')"
                           class="text-red-500 hover:text-red-700 text-sm font-medium">
                            Delete
                        </a>
                    </div>
                    
                    <h3 class="font-semibold text-gray-800 mb-3 pr-12">
                        <span class="text-accent mr-2">Q<?= $index + 1 ?>.</span> <?= htmlspecialchars($quiz['question']) ?>
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                        <?php foreach ($options as $key => $value): ?>
                            <div class="p-2 rounded border <?= $key === $quiz['correct_answer'] ? 'bg-green-50 border-green-200 text-green-800' : 'bg-gray-50 border-gray-100 text-gray-600' ?>">
                                <span class="font-bold mr-2"><?= strtoupper($key) ?>.</span> <?= htmlspecialchars($value) ?>
                                <?php if ($key === $quiz['correct_answer']): ?>
                                    <span class="ml-2 text-green-600">✓</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
