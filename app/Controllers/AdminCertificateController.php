<?php

namespace App\Controllers;

use App\Models\Certificate;
use App\Helpers\Session;

class AdminCertificateController {
    private $certificateModel;

    public function __construct() {
        $this->certificateModel = new Certificate();
    }

    public function index() {
        // Admin middleware check (simplified for example)
        if (!Session::get('user_id') || Session::get('user_role') !== 'admin') {
            header('Location: /login');
            exit;
        }

        $certificates = $this->certificateModel->getAllRequests();

        $pageTitle = 'Manage Certificates';
        require __DIR__ . '/../../resources/views/admin/certificates/index.php';
    }

    public function approve($id) {
        if (!Session::get('user_id') || Session::get('user_role') !== 'admin') {
            header('Location: /login');
            exit;
        }

        if ($this->certificateModel->approveCertificate($id)) {
            Session::flash('success', 'Certificate approved successfully!');
        } else {
            Session::flash('error', 'Failed to approve certificate.');
        }

        header('Location: /admin/certificates');
        exit;
    }

    public function reject($id) {
        if (!Session::get('user_id') || Session::get('user_role') !== 'admin') {
            header('Location: /login');
            exit;
        }

        if ($this->certificateModel->rejectCertificate($id)) {
            Session::flash('success', 'Certificate rejected successfully!');
        } else {
            Session::flash('error', 'Failed to reject certificate.');
        }

        header('Location: /admin/certificates');
        exit;
    }

    public function show($id) {
        // Admin middleware check
        if (!Session::get('user_id') || Session::get('user_role') !== 'admin') {
            header('Location: /login');
            exit;
        }

        $certificate = $this->certificateModel->getById($id);

        if (!$certificate) {
            http_response_code(404);
            echo "Certificate not found";
            return;
        }

        $pageTitle = 'Certificate Details';
        require __DIR__ . '/../../resources/views/admin/certificates/show.php';
    }

    public function delete($id) {
        // Admin middleware check
        if (!Session::get('user_id') || Session::get('user_role') !== 'admin') {
            header('Location: /login');
            exit;
        }

        if ($this->certificateModel->deleteCertificate($id)) {
            Session::flash('success', 'Certificate deleted successfully!');
        } else {
            Session::flash('error', 'Failed to delete certificate.');
        }

        header('Location: /admin/certificates');
        exit;
    }
}