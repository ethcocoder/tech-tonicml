<?php

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Quiz;
use App\Helpers\Session;
use App\Helpers\Csrf;
use App\Helpers\FileUpload;
use Database;

class AdminController {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
        
        // Middleware: Admin only
        if (!Session::get('user_id') || Session::get('user_role') !== 'admin') {
            header('Location: /login');
            exit;
        }
    }

    public function index() {
        // Get stats
        $userCount = $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $courseCount = $this->pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
        $enrollmentCount = $this->pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
        
        $pageTitle = 'Admin Dashboard';
        require __DIR__ . '/../../resources/views/admin/dashboard.php';
    }

    public function users() {
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        $users = $stmt->fetchAll();
        
        $pageTitle = 'Manage Users';
        require __DIR__ . '/../../resources/views/admin/users.php';
    }

    public function courses() {
        $courseModel = new Course();
        $courses = $courseModel->getAll();
        
        $pageTitle = 'Manage Courses';
        require __DIR__ . '/../../resources/views/admin/courses.php';
    }

    public function addCourse() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /admin/courses/add');
                exit;
            }

            $title = htmlspecialchars($_POST['title'] ?? '');
            $slug = $this->createSlug($title);
            $description = htmlspecialchars($_POST['description'] ?? '');
            $thumbnail = $_POST['thumbnail_url'] ?? '';

            $courseModel = new Course();
            if ($courseModel->create($title, $slug, $description, $thumbnail)) {
                Session::flash('success', 'Course created successfully!');
                header('Location: /admin/courses');
                exit;
            } else {
                Session::flash('error', 'Failed to create course.');
            }
        }

        $pageTitle = 'Add Course';
        require __DIR__ . '/../../resources/views/admin/add_course.php';
    }

    public function editCourse($id) {
        $courseModel = new Course();
        $course = $courseModel->getById($id);

        if (!$course) {
            http_response_code(404);
            echo "Course not found";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /admin/courses/' . $id . '/edit');
                exit;
            }

            $title = htmlspecialchars($_POST['title'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');
            $thumbnail = $_POST['thumbnail_url'] ?? '';

            $stmt = $this->pdo->prepare("UPDATE courses SET title = :title, description = :description, thumbnail_url = :thumbnail WHERE id = :id");
            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':thumbnail' => $thumbnail,
                ':id' => $id
            ]);

            Session::flash('success', 'Course updated successfully!');
            header('Location: /admin/courses');
            exit;
        }

        $modules = $courseModel->getModules($id);
        foreach ($modules as &$module) {
            $module['lessons'] = $courseModel->getLessons($module['id']);
        }

        $pageTitle = 'Edit Course: ' . $course['title'];
        require __DIR__ . '/../../resources/views/admin/edit_course.php';
    }

    public function addModule($courseId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /admin/courses/' . $courseId . '/edit');
                exit;
            }

            $title = htmlspecialchars($_POST['title'] ?? '');
            $order = (int)($_POST['order_index'] ?? 0);

            $stmt = $this->pdo->prepare("INSERT INTO modules (course_id, title, order_index) VALUES (:course_id, :title, :order_index)");
            $stmt->execute([
                ':course_id' => $courseId,
                ':title' => $title,
                ':order_index' => $order
            ]);

            Session::flash('success', 'Module added!');
        }

        header('Location: /admin/courses/' . $courseId . '/edit');
        exit;
    }

    public function addLesson($moduleId) {
        // Get course ID for redirect
        $stmt = $this->pdo->prepare("SELECT course_id FROM modules WHERE id = :id");
        $stmt->execute([':id' => $moduleId]);
        $module = $stmt->fetch();
        $courseId = $module['course_id'] ?? 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /admin/courses/' . $courseId . '/edit');
                exit;
            }

            $title = htmlspecialchars($_POST['title'] ?? '');
            $type = $_POST['type'] ?? 'text';
            $contentUrl = $_POST['content_url'] ?? null;
            $bodyText = $_POST['body_text'] ?? null;
            $order = (int)($_POST['order_index'] ?? 0);

            // Handle PDF file upload
            if ($type === 'pdf' && isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $result = FileUpload::uploadPdf($_FILES['pdf_file']);
                if ($result['success']) {
                    $contentUrl = $result['path'];
                } else {
                    Session::flash('error', $result['error']);
                    header('Location: /admin/courses/' . $courseId . '/edit');
                    exit;
                }
            }

            $stmt = $this->pdo->prepare("INSERT INTO lessons (module_id, title, type, content_url, body_text, order_index) VALUES (:module_id, :title, :type, :content_url, :body_text, :order_index)");
            $stmt->execute([
                ':module_id' => $moduleId,
                ':title' => $title,
                ':type' => $type,
                ':content_url' => $contentUrl,
                ':body_text' => $bodyText,
                ':order_index' => $order
            ]);

            $lessonId = $this->pdo->lastInsertId();

            // Handle initial quiz question
            if ($type === 'quiz' && !empty($_POST['quiz_question'])) {
                $question = htmlspecialchars($_POST['quiz_question']);
                $options = [
                    'a' => htmlspecialchars($_POST['quiz_option_a'] ?? ''),
                    'b' => htmlspecialchars($_POST['quiz_option_b'] ?? ''),
                    'c' => htmlspecialchars($_POST['quiz_option_c'] ?? ''),
                    'd' => htmlspecialchars($_POST['quiz_option_d'] ?? '')
                ];
                $correct = $_POST['quiz_correct'] ?? 'a';

                $quizModel = new Quiz();
                $quizModel->create($lessonId, $question, $options, $correct);
            }

            Session::flash('success', 'Lesson added!');
        }

        header('Location: /admin/courses/' . $courseId . '/edit');
        exit;
    }

    public function editLesson($lessonId) {
        $courseModel = new Course();
        $lesson = $courseModel->getLessonById($lessonId);

        if (!$lesson) {
            http_response_code(404);
            echo "Lesson not found";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /admin/lessons/' . $lessonId . '/edit');
                exit;
            }

            $title = htmlspecialchars($_POST['title'] ?? '');
            $type = $_POST['type'] ?? 'text';
            $contentUrl = null;
            $bodyText = null;

            switch ($type) {
                case 'video':
                    $contentUrl = $_POST['content_url'] ?? null;
                    break;
                case 'pdf':
                    // Handle PDF file upload or URL
                    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                        $result = FileUpload::uploadPdf($_FILES['pdf_file']);
                        if ($result['success']) {
                            $contentUrl = $result['path'];
                        } else {
                            Session::flash('error', $result['error']);
                            header('Location: /admin/lessons/' . $lessonId . '/edit');
                            exit;
                        }
                    } else if (!empty($_POST['pdf_url'])) {
                        $contentUrl = $_POST['pdf_url'];
                    } else {
                        // Keep existing content_url if no new file or URL is provided
                        $contentUrl = $lesson['content_url'];
                    }
                    break;
                case 'text':
                    $bodyText = $_POST['body_text'] ?? null;
                    break;
                case 'quiz':
                    // Quiz content is managed separately, only update type
                    break;
            }

            $stmt = $this->pdo->prepare("UPDATE lessons SET title = :title, type = :type, content_url = :content_url, body_text = :body_text WHERE id = :id");
            $stmt->execute([
                ':title' => $title,
                ':type' => $type,
                ':content_url' => $contentUrl,
                ':body_text' => $bodyText,
                ':id' => $lessonId
            ]);

            Session::flash('success', 'Lesson updated successfully!');
            header('Location: /admin/courses/' . $lesson['course_id'] . '/edit');
            exit;
        }

        $pageTitle = 'Edit Lesson: ' . $lesson['title'];
        require __DIR__ . '/../../resources/views/admin/edit_lesson.php';
    }

    public function deletingCourse($courseId) {
        // Delete course (cascades to modules, lessons, enrollments via foreign keys)
        $stmt = $this->pdo->prepare("DELETE FROM courses WHERE id = :id");
        $stmt->execute([':id' => $courseId]);
        
        Session::flash('success', 'Course deleted successfully!');
        header('Location: /admin/courses');
        exit;
    }

    public function manageQuiz($lessonId) {
        $courseModel = new Course();
        $lesson = $courseModel->getLessonById($lessonId);
        
        if (!$lesson || $lesson['type'] !== 'quiz') {
            http_response_code(404);
            echo "Quiz lesson not found";
            return;
        }

        $quizModel = new Quiz();
        $quizzes = $quizModel->getByLessonId($lessonId);
        
        $course = $courseModel->getById($lesson['course_id']);

        $pageTitle = 'Manage Quiz: ' . $lesson['title'];
        require __DIR__ . '/../../resources/views/admin/manage_quiz.php';
    }

    public function addQuizQuestion($lessonId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /admin/lessons/' . $lessonId . '/quiz');
                exit;
            }

            $question = htmlspecialchars($_POST['question'] ?? '');
            $optionA = htmlspecialchars($_POST['option_a'] ?? '');
            $optionB = htmlspecialchars($_POST['option_b'] ?? '');
            $optionC = htmlspecialchars($_POST['option_c'] ?? '');
            $optionD = htmlspecialchars($_POST['option_d'] ?? '');
            $correctAnswer = $_POST['correct_answer'] ?? 'a';

            $options = [
                'a' => $optionA,
                'b' => $optionB,
                'c' => $optionC,
                'd' => $optionD
            ];

            $quizModel = new Quiz();
            $quizModel->create($lessonId, $question, $options, $correctAnswer);

            Session::flash('success', 'Question added!');
        }

        header('Location: /admin/lessons/' . $lessonId . '/quiz');
        exit;
    }

    public function deleteQuizQuestion($id) {
        $quizModel = new Quiz();
        $quiz = $quizModel->getById($id);
        
        if ($quiz) {
            $quizModel->delete($id);
            Session::flash('success', 'Question deleted!');
            header('Location: /admin/lessons/' . $quiz['lesson_id'] . '/quiz');
        } else {
            header('Location: /admin/courses');
        }
        exit;
    }

    public function deleteLesson($lessonId) {
        if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid CSRF token.');
            header('Location: /admin/courses'); // Redirect to a safe page
            exit;
        }
        // Get course ID for redirect
        $stmt = $this->pdo->prepare("SELECT m.course_id, l.module_id FROM lessons l JOIN modules m ON l.module_id = m.id WHERE l.id = :id");
        $stmt->execute([':id' => $lessonId]);
        $lesson = $stmt->fetch();
        $courseId = $lesson['course_id'] ?? 0;

        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            header('Location: /admin/courses');
            exit;
        }

        $stmt = $this->pdo->prepare("DELETE FROM lessons WHERE id = :id");
        $stmt->execute([':id' => $lessonId]);
        
        Session::flash('success', 'Lesson deleted successfully!');
        header('Location: /admin/courses/' . $courseId . '/edit');
        exit;
    }

    private function createSlug($string) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
        return $slug;
    }
}
