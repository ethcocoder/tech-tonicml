<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\CourseController;
use App\Controllers\ApiController;
use App\Controllers\AdminController;
use App\Controllers\QuizController;
use App\Helpers\Session;

// Start Session globally
Session::start();

// Simple Router
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Routes
switch (true) {
    case $uri === '/':
        require __DIR__ . '/../resources/views/landing.php';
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
    
    // API Routes
    case $uri === '/api/progress':
        (new ApiController())->markProgress();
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
    
    case preg_match('#^/admin/courses/(\d+)/edit$#', $uri, $matches):
        (new AdminController())->editCourse($matches[1]);
        break;
    
    case preg_match('#^/admin/courses/(\d+)/modules/add$#', $uri, $matches):
        (new AdminController())->addModule($matches[1]);
        break;
    
    case preg_match('#^/admin/modules/(\d+)/lessons/add$#', $uri, $matches):
        (new AdminController())->addLesson($matches[1]);
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
