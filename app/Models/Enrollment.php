<?php

namespace App\Models;

use Database;
use PDO;
use App\Models\Course;
use App\Models\Certificate;

class Enrollment {
    private $pdo;
    private $courseModel;
    private $certificateModel;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
        $this->courseModel = new Course();
        $this->certificateModel = new Certificate();
    }

    public function enroll($userId, $courseId) {
        $stmt = $this->pdo->prepare("INSERT INTO enrollments (user_id, course_id, completed_lessons) VALUES (:user_id, :course_id, '[]')");
        return $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
    }

    public function isEnrolled($userId, $courseId) {
        $stmt = $this->pdo->prepare("SELECT id FROM enrollments WHERE user_id = :user_id AND course_id = :course_id");
        $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
        return $stmt->fetch() !== false;
    }

    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("
            SELECT e.*, c.title, c.slug, c.thumbnail_url, c.description 
            FROM enrollments e 
            JOIN courses c ON e.course_id = c.id 
            WHERE e.user_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function markLessonComplete($userId, $courseId, $lessonId) {
        $stmt = $this->pdo->prepare("SELECT completed_lessons FROM enrollments WHERE user_id = :user_id AND course_id = :course_id");
        $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
        $row = $stmt->fetch();

        if (!$row) return false;

        $completed = json_decode($row['completed_lessons'], true) ?? [];
        if (!in_array($lessonId, $completed)) {
            $completed[] = $lessonId;
        }

        $update = $this->pdo->prepare("UPDATE enrollments SET completed_lessons = :completed WHERE user_id = :user_id AND course_id = :course_id");
        $success = $update->execute([
            ':completed' => json_encode($completed),
            ':user_id' => $userId,
            ':course_id' => $courseId
        ]);

        if ($success) {
            // Check if course is 100% complete
            $course = $this->courseModel->getById($courseId);
            if ($course) {
                $modules = $this->courseModel->getModules($course['id']);
                $totalLessons = 0;
                foreach ($modules as $module) {
                    $lessons = $this->courseModel->getLessons($module['id']);
                    $totalLessons += count($lessons);
                }

                $currentProgress = $this->getProgress($userId, $courseId, $totalLessons);

                if ($currentProgress === 100) {
                    // Check if a certificate already exists for this user and course
                    if (!$this->certificateModel->hasCertificate($userId, $courseId)) {
                        $uniqueCode = $this->certificateModel->generateUniqueCode();
                        $this->certificateModel->issueCertificate($userId, $courseId, $uniqueCode);
                    }
                }
            }
        }
        return $success;
    }

    public function getCompletedLessons($userId, $courseId) {
        $stmt = $this->pdo->prepare("SELECT completed_lessons FROM enrollments WHERE user_id = :user_id AND course_id = :course_id");
        $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
        $row = $stmt->fetch();
        return $row ? (json_decode($row['completed_lessons'], true) ?? []) : [];
    }

    public function getProgress($userId, $courseId, $totalLessons) {
        $completed = $this->getCompletedLessons($userId, $courseId);
        if ($totalLessons === 0) return 0;
        return round((count($completed) / $totalLessons) * 100);
    }

   

    public function getCompletedLessonsForUserCourse($userId, $courseId) {
        $stmt = $this->pdo->prepare("SELECT completed_lessons FROM enrollments WHERE user_id = :user_id AND course_id = :course_id");
        $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (json_decode($row['completed_lessons'], true) ?? []) : [];
    }

    public function markCourseComplete($userId, $courseId) {
        $stmt = $this->pdo->prepare("UPDATE enrollments SET status = 'completed', completion_date = NOW() WHERE user_id = :user_id AND course_id = :course_id");
        return $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
    }

    public function hasCompletedQuiz($userId, $lessonId) {
        $stmt = $this->pdo->prepare("SELECT score, total_questions FROM quiz_attempts WHERE user_id = :user_id AND lesson_id = :lesson_id ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([':user_id' => $userId, ':lesson_id' => $lessonId]);
        $attempt = $stmt->fetch();

        if ($attempt && $attempt['total_questions'] > 0) {
            $percentage = ($attempt['score'] / $attempt['total_questions']) * 100;
            return $percentage >= 70; // Assuming 70% is passing
        }
        return false;
    }
}
