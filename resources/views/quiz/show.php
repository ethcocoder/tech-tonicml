<?php use App\Helpers\Csrf; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8">
        <div class="mb-6">
            <a href="/lesson/<?= $lessonId ?>" class="text-accent hover:underline">← Back to Lesson</a>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">Quiz: <?= htmlspecialchars($lesson['title']) ?></h1>
        <p class="text-gray-600 mb-8">Answer all questions to complete this lesson. Passing score: 70%</p>

        <form action="/lesson/<?= $lessonId ?>/quiz/submit" method="POST">
            <?= Csrf::field() ?>
            
            <div id="quiz-container">
                <?php foreach ($quizzes as $index => $quiz): ?>
                    <?php $options = json_decode($quiz['options'], true); ?>
                    <div class="quiz-question mb-8 p-6 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <span class="text-accent">Q<?= $index + 1 ?>.</span> <?= htmlspecialchars($quiz['question']) ?>
                        </h3>
                        <div class="space-y-3">
                            <?php foreach ($options as $key => $value): ?>
                                <label class="flex items-center p-3 bg-white border border-gray-200 rounded-lg cursor-pointer hover:border-accent transition-colors option-label">
                                    <input type="radio" name="question_<?= $quiz['id'] ?>" value="<?= $key ?>" class="mr-3 text-accent" required>
                                    <span class="option-key font-semibold text-gray-600 mr-2"><?= strtoupper($key) ?>.</span>
                                    <span><?= htmlspecialchars($value) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                    Submit Quiz
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Highlight selected option
    document.querySelectorAll('.option-label').forEach(label => {
        label.addEventListener('click', function() {
            // Find the radio input inside this label
            const radio = this.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;

            // Remove highlight from siblings
            this.closest('.quiz-question').querySelectorAll('.option-label').forEach(l => {
                l.classList.remove('border-accent', 'bg-blue-50');
            });
            // Add highlight to this
            this.classList.add('border-accent', 'bg-blue-50');
        });
    });
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
