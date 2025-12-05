<?php

namespace App\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Certificate;
use App\Helpers\Session;

class DashboardController {
    public function index() {
        // Middleware check
        if (!Session::get('user_id')) {
            header('Location: /login');
            exit;
        }

        $userId = Session::get('user_id');
        $enrollmentModel = new Enrollment();
        $courseModel = new Course();
        $certificateModel = new Certificate();
        
        // Get user's enrolled courses with progress
        $enrollments = $enrollmentModel->getByUser($userId);
        
        // Calculate stats
        $enrolledCount = count($enrollments);
        $completedLessonsCount = 0;
        
        // Add progress info to each enrollment
        foreach ($enrollments as &$enrollment) {
            // Get total lessons for the course
            $modules = $courseModel->getModules($enrollment['course_id']);
            $totalLessons = 0;
            foreach ($modules as $module) {
                $lessons = $courseModel->getLessons($module['id']);
                $totalLessons += count($lessons);
            }
            
            // Get completed lessons
            $completedLessons = json_decode($enrollment['completed_lessons'] ?? '[]', true);
            $completedLessonsCount += count($completedLessons);
            
            // Calculate progress percentage
            $enrollment['progress'] = $totalLessons > 0 ? round((count($completedLessons) / $totalLessons) * 100) : 0;
            $enrollment['total_lessons'] = $totalLessons;
            $enrollment['completed_count'] = count($completedLessons);
        }

        $certificatesCount = count($certificateModel->getByUserId($userId));

        $pageTitle = 'My Dashboard';
        require __DIR__ . '/../../resources/views/dashboard.php';
    }
}
