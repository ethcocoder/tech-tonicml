<?php

namespace App\Controllers;

use App\Models\Quiz;
use App\Models\Course;
use App\Models\Enrollment;
use App\Helpers\Session;
use App\Helpers\Csrf;

class QuizController {
    private $quizModel;
    private $courseModel;
    private $enrollmentModel;

    public function __construct() {
        $this->quizModel = new Quiz();
        $this->courseModel = new Course();
        $this->enrollmentModel = new Enrollment();
    }

    public function show($lessonId) {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $lesson = $this->courseModel->getLessonById($lessonId);
        if (!$lesson) {
            http_response_code(404);
            echo "Lesson not found";
            return;
        }

        $quizzes = $this->quizModel->getByLessonId($lessonId);
        if (empty($quizzes)) {
            header('Location: /lesson/' . $lessonId);
            exit;
        }

        // Check if user has already completed this quiz
        if ($this->enrollmentModel->hasCompletedQuiz($userId, $lessonId)) {
            header('Location: /lesson/' . $lessonId . '/quiz/results');
            exit;
        }

        $course = $this->courseModel->getById($lesson['course_id']);
        $pageTitle = 'Quiz - ' . $lesson['title'];
        
        require __DIR__ . '/../../resources/views/quiz/show.php';
    }

    public function submitQuiz($lessonId) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /lesson/' . $lessonId . '/quiz');
            exit;
        }

        $userId = Session::get('user_id');
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid CSRF token');
            header('Location: /lesson/' . $lessonId . '/quiz');
            exit;
        }

        $quizzes = $this->quizModel->getByLessonId($lessonId);
        $score = 0;
        $total = count($quizzes);
        $userAnswers = [];

        foreach ($quizzes as $quiz) {
            $userAnswer = $_POST['question_' . $quiz['id']] ?? '';
            $userAnswers[$quiz['id']] = $userAnswer; // Store user's answer
            if (strtolower($userAnswer) === strtolower($quiz['correct_answer'])) {
                $score++;
            }
        }

        // Save attempt
        $pdo = \Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("INSERT INTO quiz_attempts (user_id, lesson_id, score, total_questions, user_answers) VALUES (:uid, :lid, :score, :total, :user_answers)");
        $stmt->execute([
            ':uid' => $userId,
            ':lid' => $lessonId,
            ':score' => $score,
            ':total' => $total,
            ':user_answers' => json_encode($userAnswers) // Store user answers as JSON
        ]);

        // Mark complete if score > 70%
        $percentage = ($total > 0) ? ($score / $total) * 100 : 0;
        if ($percentage >= 70) {
            $lesson = $this->courseModel->getLessonById($lessonId);
            $this->enrollmentModel->markLessonComplete($userId, $lesson['course_id'], $lessonId);
            Session::flash('success', "You passed! Score: $score/$total (" . round($percentage) . "%)");
        } else {
            Session::flash('error', "You scored $score/$total (" . round($percentage) . "%). You need 70% to pass.");
        }

        header('Location: /lesson/' . $lessonId . '/quiz/results');
        exit;
    }

    public function results($lessonId) {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $pdo = \Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM quiz_attempts WHERE user_id = :uid AND lesson_id = :lid ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([':uid' => $userId, ':lid' => $lessonId]);
        $quizAttempt = $stmt->fetch();

        $lesson = $this->courseModel->getLessonById($lessonId);
        if (!$lesson) {
            http_response_code(404);
            echo "Lesson not found";
            return;
        }
        $course = $this->courseModel->getById($lesson['course_id']);

        $questions = $this->quizModel->getByLessonId($lessonId); // Fetch all questions for the lesson
        $userAnswers = json_decode($quizAttempt['user_answers'] ?? '{}', true); // Decode user answers
        
        require __DIR__ . '/../../resources/views/quiz/results.php';
    }
}
