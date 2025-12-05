<?php

namespace App\Models;

use Database;
use PDO;

class Certificate {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function requestCertificate($userId, $courseId) {
        // Check if a request already exists for this user and course
        $stmt = $this->pdo->prepare("SELECT id FROM certificate_requests WHERE user_id = :user_id AND course_id = :course_id AND status = 'pending'");
        $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
        if ($stmt->fetch()) {
            return true; // Already requested, consider it a success
        }

        $stmt = $this->pdo->prepare("INSERT INTO certificate_requests (user_id, course_id, status) VALUES (:user_id, :course_id, 'pending')");
        return $stmt->execute([
            ':user_id' => $userId,
            ':course_id' => $courseId
        ]);
    }

    public function hasCertificate($userId, $courseId) {
        $stmt = $this->pdo->prepare("SELECT id FROM certificates WHERE user_id = :user_id AND course_id = :course_id");
        $stmt->execute([':user_id' => $userId, ':course_id' => $courseId]);
        return $stmt->fetch() !== false;
    }

    public function issueCertificate($userId, $courseId, $uniqueCode) {
        $stmt = $this->pdo->prepare("INSERT INTO certificates (user_id, course_id, unique_code) VALUES (:user_id, :course_id, :unique_code)");
        return $stmt->execute([
            ':user_id' => $userId,
            ':course_id' => $courseId,
            ':unique_code' => $uniqueCode
        ]);
    }

    public function generateUniqueCode() {
        return uniqid('CERT-');
    }

    public function getByUserId($userId) {
        $stmt = $this->pdo->prepare("
            SELECT
                cert.*,
                c.title as course_title
            FROM
                certificates cert
            JOIN
                courses c ON cert.course_id = c.id
            WHERE
                cert.user_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUniqueCode($uniqueCode) {
        $stmt = $this->pdo->prepare("
            SELECT
                cert.*,
                u.name as user_name,
                c.title as course_title
            FROM
                certificates cert
            JOIN
                users u ON cert.user_id = u.id
            JOIN
                courses c ON cert.course_id = c.id
            WHERE
                cert.unique_code = :unique_code
        ");
        $stmt->execute([':unique_code' => $uniqueCode]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("SELECT * FROM certificates");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllRequests() {
        $stmt = $this->pdo->prepare("
            SELECT
                cr.id,
                cr.user_id,
                cr.course_id,
                cr.status,
                u.name as user_name,
                c.title as course_title
            FROM
                certificate_requests cr
            JOIN
                users u ON cr.user_id = u.id
            JOIN
                courses c ON cr.course_id = c.id
            ORDER BY
                cr.id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function approveCertificate($requestId) {
        $this->pdo->beginTransaction();
        try {
            // 1. Get request details
            $stmt = $this->pdo->prepare("SELECT user_id, course_id FROM certificate_requests WHERE id = :id AND status = 'pending'");
            $stmt->execute([':id' => $requestId]);
            $request = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$request) {
                $this->pdo->rollBack();
                return false; // Request not found or not pending
            }

            // 2. Update request status to approved
            $stmt = $this->pdo->prepare("UPDATE certificate_requests SET status = 'approved' WHERE id = :id");
            $stmt->execute([':id' => $requestId]);

            // 3. Issue the actual certificate
            $uniqueCode = $this->generateUniqueCode();
            $this->issueCertificate($request['user_id'], $request['course_id'], $uniqueCode);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            // Log error $e->getMessage();
            return false;
        }
    }

    public function rejectCertificate($requestId) {
        $stmt = $this->pdo->prepare("UPDATE certificate_requests SET status = 'rejected' WHERE id = :id");
        return $stmt->execute([':id' => $requestId]);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT
                cert.*,
                u.name as user_name,
                c.title as course_title
            FROM
                certificates cert
            JOIN
                users u ON cert.user_id = u.id
            JOIN
                courses c ON cert.course_id = c.id
            WHERE
                cert.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteCertificate($id) {
        $stmt = $this->pdo->prepare("DELETE FROM certificates WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}