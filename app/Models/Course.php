<?php

namespace App\Models;

use Database;
use PDO;

class Course {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getBySlug($slug) {
        $stmt = $this->pdo->prepare("SELECT * FROM courses WHERE slug = :slug");
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM courses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getModules($courseId) {
        $stmt = $this->pdo->prepare("SELECT * FROM modules WHERE course_id = :course_id ORDER BY order_index ASC");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }

    public function getLessons($moduleId) {
        $stmt = $this->pdo->prepare("SELECT * FROM lessons WHERE module_id = :module_id ORDER BY order_index ASC");
        $stmt->execute([':module_id' => $moduleId]);
        return $stmt->fetchAll();
    }

    public function getLessonById($lessonId) {
        $stmt = $this->pdo->prepare("SELECT l.*, m.course_id FROM lessons l JOIN modules m ON l.module_id = m.id WHERE l.id = :id");
        $stmt->execute([':id' => $lessonId]);
        return $stmt->fetch();
    }

    public function getLessonsByCourse($courseId) {
        $stmt = $this->pdo->prepare("
            SELECT l.* FROM lessons l
            JOIN modules m ON l.module_id = m.id
            WHERE m.course_id = :course_id
            ORDER BY m.order_index ASC, l.order_index ASC
        ");
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($title, $slug, $description, $thumbnailUrl = null) {
        $stmt = $this->pdo->prepare("INSERT INTO courses (title, slug, description, thumbnail_url) VALUES (:title, :slug, :description, :thumbnail)");
        return $stmt->execute([
            ':title' => $title,
            ':slug' => $slug,
            ':description' => $description,
            ':thumbnail' => $thumbnailUrl
        ]);
    }
}
