<?php

namespace App\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Certificate;
use App\Helpers\Session;
use App\Helpers\Csrf;

class ApiController {
    public function markProgress() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $userId = Session::get('user_id');
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!Csrf::verify($input['csrf_token'] ?? '')) {
            http_response_code(403);
            echo json_encode(['error' => 'Invalid CSRF token']);
            return;
        }

        $lessonId = $input['lesson_id'] ?? null;
        $courseId = $input['course_id'] ?? null;



        if (!$lessonId || !$courseId) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing lesson_id or course_id']);
            return;
        }

        $enrollmentModel = new Enrollment();
        $result = $enrollmentModel->markLessonComplete($userId, $courseId, $lessonId);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Lesson marked as complete']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to mark lesson as complete']);
        }
    }

    public function finishCourse() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $userId = Session::get('user_id');
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!Csrf::verify($input['csrf_token'] ?? '')) {
            http_response_code(403);
            echo json_encode(['error' => 'Invalid CSRF token']);
            return;
        }

        $courseId = $input['course_id'] ?? null;

        if (!$courseId) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing course_id']);
            return;
        }

        $enrollmentModel = new Enrollment();
        $courseModel = new Course();
        $certificateModel = new Certificate();

        // 1. Verify all lessons are completed for this course by the user
        $allLessons = $courseModel->getLessonsByCourse($courseId);
        $completedLessons = $enrollmentModel->getCompletedLessonsForUserCourse($userId, $courseId);

        $allCompleted = true;
        if (empty($allLessons)) {
            $allCompleted = false; // Course with no lessons cannot be completed
        } else {
            foreach ($allLessons as $lesson) {
                if (!in_array($lesson['id'], $completedLessons)) {
                    $allCompleted = false;
                    break;
                }
            }
        }

        if (!$allCompleted) {
            http_response_code(400);
            echo json_encode(['error' => 'Not all lessons in the course are completed.']);
            return;
        }

        // 2. Mark enrollment as completed
        $enrollmentModel->markCourseComplete($userId, $courseId);

        // 3. Request certificate
        $certificateRequested = $certificateModel->requestCertificate($userId, $courseId);

        if ($certificateRequested) {
            echo json_encode(['success' => true, 'message' => 'Course finished and certificate request sent.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to request certificate.']);
        }
    }
}
