<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
/**
 * TechTonicML AI/ML Platform
 * Main Entry Point - InfinityFree Compatible
 */

// Autoload
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/db.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\CourseController;
use App\Controllers\ApiController;
use App\Controllers\AdminController;
use App\Controllers\QuizController;
use App\Helpers\Session;
use App\Models\Course;

// Start Session globally
Session::start();

// Get the request URI and parse it
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];

// Remove script name from URI for proper routing
$basePath = dirname($scriptName);
if ($basePath !== '/' && $basePath !== '\\') {
    $uri = substr($requestUri, strlen($basePath));
} else {
    $uri = $requestUri;
}

// Remove query string
$uri = parse_url($uri, PHP_URL_PATH);

// Normalize: ensure leading slash, remove trailing slash
$uri = '/' . trim($uri, '/');
if ($uri !== '/') {
    $uri = rtrim($uri, '/');
}

// Routes
switch (true) {
    case $uri === '/' || $uri === '/index.php':
        $courseModel = new Course();
        $courses = $courseModel->getAll();
        require __DIR__ . '/resources/views/landing.php';
        break;
    
    case $uri === '/login':
        (new AuthController())->login();
        break;
        
    case $uri === '/register':
        (new AuthController())->register();
        break;
        
    case $uri === '/logout':
        (new AuthController())->logout();
        break;
        
    case $uri === '/dashboard':
        (new DashboardController())->index();
        break;
    
    case $uri === '/courses':
        (new CourseController())->index();
        break;
    
    // Dynamic route: /course/{id}/enroll
    case preg_match('#^/course/(\d+)/enroll$#', $uri, $matches):
        (new CourseController())->enroll($matches[1]);
        break;
    
    // Dynamic route: /course/{slug}
    case preg_match('#^/course/([a-zA-Z0-9-]+)$#', $uri, $matches):
        (new CourseController())->show($matches[1]);
        break;
    
    // Dynamic route: /lesson/{id}
    case preg_match('#^/lesson/(\d+)$#', $uri, $matches):
        (new CourseController())->lesson($matches[1]);
        break;
    
    // Quiz routes
    case preg_match('#^/lesson/(\d+)/quiz$#', $uri, $matches):
        (new QuizController())->show($matches[1]);
        break;

    case preg_match('#^/lesson/(\d+)/quiz/submit$#', $uri, $matches):
        (new QuizController())->submitQuiz($matches[1]);
        break;

    case preg_match('#^/lesson/(\d+)/quiz/results$#', $uri, $matches):
        (new QuizController())->results($matches[1]);
        break;

    // Certificate routes
    case $uri === '/certificates':
        (new \App\Controllers\CertificateController())->listCertificates();
        break;

    case preg_match('#^/certificate/([a-zA-Z0-9-]+)$#', $uri, $matches):
        (new \App\Controllers\CertificateController())->show($matches[1]);
        break;

    case preg_match('#^/course/(\d+)/certificate$#', $uri, $matches):
        (new \App\Controllers\CertificateController())->show($matches[1]);
        break;
    
    // User Profile Route
    case $uri === '/profile-view':
        (new \App\Controllers\UserController())->profileView();
        break;
    
    // User Settings Routes
    case $uri === '/profile-settings':
        (new \App\Controllers\UserController())->profileSettings();
        break;

    case $uri === '/profile-settings/update':
        (new \App\Controllers\UserController())->updateProfileSettings();
        break;
    
    // API Routes
    case $uri === '/api/progress':
        (new ApiController())->markProgress();
        break;

    case $uri === '/api/finish-course':
        (new ApiController())->finishCourse();
        break;
    
    case $uri === '/api/quiz/submit':
        (new QuizController())->submit();
        break;
    
    // Admin Routes
    case $uri === '/admin':
        (new AdminController())->index();
        break;
    
    case $uri === '/admin/users':
        (new AdminController())->users();
        break;
    
    case $uri === '/admin/courses':
        (new AdminController())->courses();
        break;
    
    case $uri === '/admin/courses/add':
        (new AdminController())->addCourse();
        break;

    case $uri === '/admin/certificates':
        (new \App\Controllers\AdminCertificateController())->index();
        break;

    case preg_match('#^/admin/certificates/(\d+)$#', $uri, $matches):
        (new \App\Controllers\AdminCertificateController())->show($matches[1]);
        break;

    case preg_match('#^/admin/certificates/(\d+)/delete$#', $uri, $matches):
        (new \App\Controllers\AdminCertificateController())->delete($matches[1]);
        break;

    case preg_match('#^/admin/certificates/(\d+)/approve$#', $uri, $matches) && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new \App\Controllers\AdminCertificateController())->approve($matches[1]);
        break;

    case preg_match('#^/admin/certificates/(\d+)/reject$#', $uri, $matches) && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new \App\Controllers\AdminCertificateController())->reject($matches[1]);
        break;
    
    case preg_match('#^/admin/courses/(\d+)/edit$#', $uri, $matches):
        (new AdminController())->editCourse($matches[1]);
        break;
    
    case preg_match('#^/admin/courses/(\d+)/modules/add$#', $uri, $matches):
        (new AdminController())->addModule($matches[1]);
        break;
    
    case preg_match('#^/admin/modules/(\d+)/lessons/add$#', $uri, $matches):
        (new AdminController())->addLesson($matches[1]);
        break;
    
    case preg_match('#^/admin/lessons/(\d+)/quiz$#', $uri, $matches):
        (new AdminController())->manageQuiz($matches[1]);
        break;

    case preg_match('#^/admin/lessons/(\d+)/quiz/add$#', $uri, $matches):
        (new AdminController())->addQuizQuestion($matches[1]);
        break;

    case preg_match('#^/admin/quiz/(\d+)/delete$#', $uri, $matches):
        (new AdminController())->deleteQuizQuestion($matches[1]);
        break;

    case preg_match('#^/admin/lessons/(\d+)/edit$#', $uri, $matches):
        (new AdminController())->editLesson($matches[1]);
        break;

    case preg_match('#^/admin/lessons/(\d+)/delete-lesson$#', $uri, $matches) && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new AdminController())->deleteLesson($matches[1]);
        break;

    case preg_match('#^/admin/courses/(\d+)/deleting$#', $uri, $matches) && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new AdminController())->deletingCourse($matches[1]);
        break;

    case $uri === '/about':
        (new \App\Controllers\HomeController())->aboutUs();
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/resources/views/errors/404.php';
        break;
}
