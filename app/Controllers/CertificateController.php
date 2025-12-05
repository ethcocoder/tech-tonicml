<?php

namespace App\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Certificate;
use App\Helpers\Session;

class CertificateController {
    public function show($uniqueCode) {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /login');
            exit;
        }
        $certificateModel = new Certificate();
        $certificate = $certificateModel->getByUniqueCode($uniqueCode);

        if (!$certificate || $certificate['user_id'] !== $userId) {
            Session::flash('error', 'Certificate not found or you do not have permission to view it.');
            header('Location: /certificates');
            exit;
        }
        $studentName = $certificate['user_name'];
        $courseName = $certificate['course_title'];
        $date = date('F j, Y', strtotime($certificate['issue_date']));
        $certificateUniqueCode = $certificate['unique_code'];

        require __DIR__ . '/../../resources/views/certificate/show.php';
    }

    public function listCertificates() {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $certificateModel = new Certificate();
        $certificates = $certificateModel->getByUserId($userId);

        $pageTitle = 'My Certificates';
        require __DIR__ . '/../../resources/views/certificate/list.php';
    }
}
