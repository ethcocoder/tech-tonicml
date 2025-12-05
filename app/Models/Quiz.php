<?php

namespace App\Models;

use Database;
use PDO;

class Quiz {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getByLessonId($lessonId) {
        $stmt = $this->pdo->prepare("SELECT * FROM quizzes WHERE lesson_id = :lesson_id");
        $stmt->execute([':lesson_id' => $lessonId]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM quizzes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function checkAnswer($quizId, $answer) {
        $quiz = $this->getById($quizId);
        if (!$quiz) return false;
        return strtolower($quiz['correct_answer']) === strtolower($answer);
    }

    public function create($lessonId, $question, $options, $correctAnswer) {
        $stmt = $this->pdo->prepare("INSERT INTO quizzes (lesson_id, question, options, correct_answer) VALUES (:lesson_id, :question, :options, :correct_answer)");
        return $stmt->execute([
            ':lesson_id' => $lessonId,
            ':question' => $question,
            ':options' => json_encode($options),
            ':correct_answer' => $correctAnswer
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM quizzes WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
