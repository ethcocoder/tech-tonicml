<?php use App\Helpers\Session; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Quiz Results for <?= htmlspecialchars($lesson['title']) ?></h1>

        <?php if (isset($quizAttempt) && $quizAttempt): ?>
            <div class="mb-4">
                <p class="text-lg text-gray-700">Your Score: <span class="font-semibold"><?= htmlspecialchars($quizAttempt['score']) ?> / <?= htmlspecialchars($quizAttempt['total_questions']) ?></span></p>
                <?php
                    $percentage = ($quizAttempt['total_questions'] > 0) ? round(($quizAttempt['score'] / $quizAttempt['total_questions']) * 100) : 0;
                    $passed = $percentage >= 70; // Assuming 70% is passing
                ?>
                <p class="text-lg text-gray-700">Percentage: <span class="font-semibold"><?= htmlspecialchars($percentage) ?>%</span></p>
                <?php if ($passed): ?>
                    <p class="text-green-600 font-bold text-xl mt-2">Congratulations! You passed the quiz!</p>
                <?php else: ?>
                    <p class="text-red-600 font-bold text-xl mt-2">Keep trying! You did not pass this quiz.</p>
                <?php endif; ?>
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Answers</h2>
            <?php if (!empty($questions)): ?>
                <?php foreach ($questions as $question): ?>
                    <div class="bg-gray-50 p-4 rounded-lg mb-4">
                        <p class="font-semibold text-gray-800 mb-2">Q: <?= htmlspecialchars($question['question']) ?></p>
                        <?php
                            $userAnswerText = $userAnswers[$question['id']] ?? null;
                            $correctAnswerText = $question['correct_answer'];
                            $options = json_decode($question['options'], true); // Decode options from JSON
                        ?>
                        <ul class="list-disc pl-5">
                            <?php foreach ($options as $optionKey => $optionValue): ?>
                                <li class="<?php
                                    $isUserAnswer = (strtolower($userAnswerText) === strtolower($optionKey));
                                    $isCorrectAnswer = (strtolower($correctAnswerText) === strtolower($optionKey));

                                    if ($isCorrectAnswer) {
                                        echo 'text-green-600 font-medium';
                                    } elseif ($isUserAnswer && !$isCorrectAnswer) {
                                        echo 'text-red-600 font-medium';
                                    }
                                ?>">
                                    <?= htmlspecialchars($optionValue) ?>
                                    <?php if ($isUserAnswer): ?>
                                        (Your Answer)
                                    <?php endif; ?>
                                    <?php if ($isCorrectAnswer && !$isUserAnswer): ?>
                                        (Correct Answer)
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-600">No questions found for this quiz.</p>
            <?php endif; ?>

            <div class="mt-6 flex justify-between items-center">
                <a href="/lesson/<?= htmlspecialchars($lesson['id']) ?>" class="text-accent hover:underline">Back to Lesson</a>
                <?php if (!$passed): // Only show retake option if not passed ?>
                    <a href="/lesson/<?= htmlspecialchars($lesson['id']) ?>/quiz" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                        Retake Quiz
                    </a>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <p class="text-lg text-gray-700">No quiz attempt found for this lesson.</p>
            <a href="/lesson/<?= htmlspecialchars($lesson['id']) ?>/quiz" class="text-accent hover:underline mt-4 inline-block">Take Quiz</a>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>