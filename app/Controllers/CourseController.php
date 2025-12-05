<?php

namespace App\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Helpers\Session;

class CourseController {
    private $courseModel;
    private $enrollmentModel;

    public function __construct() {
        $this->courseModel = new Course();
        $this->enrollmentModel = new Enrollment();
    }

    public function index() {
        $courses = $this->courseModel->getAll();
        $pageTitle = 'Courses';
        require __DIR__ . '/../../resources/views/courses/index.php';
    }

    public function show($slug) {
        $course = $this->courseModel->getBySlug($slug);
        if (!$course) {
            http_response_code(404);
            echo "Course not found";
            return;
        }

        $modules = $this->courseModel->getModules($course['id']);
        foreach ($modules as &$module) {
            $module['lessons'] = $this->courseModel->getLessons($module['id']);
        }

        $userId = Session::get('user_id');
        $userRole = Session::get('user_role');
        $isEnrolled = $userId ? $this->enrollmentModel->isEnrolled($userId, $course['id']) : false;
        
        // Admin/Instructor cannot enroll - they manage content
        $canEnroll = ($userId && $userRole === 'student');
        
        $totalLessons = 0;
        foreach ($modules as $m) {
            $totalLessons += count($m['lessons']);
        }
        $progress = $isEnrolled ? $this->enrollmentModel->getProgress($userId, $course['id'], $totalLessons) : 0;

        $pageTitle = $course['title'];
        require __DIR__ . '/../../resources/views/courses/show.php';
    }

    public function enroll($courseId) {
        $userId = Session::get('user_id');
        $userRole = Session::get('user_role');
        
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        // PREVENT Admin/Instructor from enrolling
        if ($userRole !== 'student') {
            Session::flash('error', 'Administrators and instructors cannot enroll in courses.');
            $course = $this->courseModel->getById($courseId);
            header('Location: /course/' . ($course['slug'] ?? ''));
            exit;
        }

        $course = $this->courseModel->getById($courseId);
        if (!$course) {
            http_response_code(404);
            echo "Course not found";
            return;
        }

        if (!$this->enrollmentModel->isEnrolled($userId, $courseId)) {
            $this->enrollmentModel->enroll($userId, $courseId);
            Session::flash('success', 'Successfully enrolled in ' . $course['title']);
        }

        header('Location: /course/' . $course['slug']);
        exit;
    }

    public function lesson($lessonId) {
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

        $course = $this->courseModel->getById($lesson['course_id']);
        $modules = $this->courseModel->getModules($course['id']);
        foreach ($modules as &$module) {
            $module['lessons'] = $this->courseModel->getLessons($module['id']);
        }

        $completedLessons = $this->enrollmentModel->getCompletedLessons($userId, $course['id']);
        $isCompleted = in_array($lessonId, $completedLessons);

        // Check if all lessons in the course are completed
        $allCourseLessons = $this->courseModel->getLessonsByCourse($course['id']);
        $allLessonsCompleted = true;
        if (empty($allCourseLessons)) {
            $allLessonsCompleted = false; // A course with no lessons cannot be completed
        } else {
            foreach ($allCourseLessons as $courseLesson) {
                if (!in_array($courseLesson['id'], $completedLessons)) {
                    $allLessonsCompleted = false;
                    break;
                }
            }
        }

        $pageTitle = $lesson['title'] . ' - ' . $course['title'];
        require __DIR__ . '/../../resources/views/courses/lesson.php';
    }
}
