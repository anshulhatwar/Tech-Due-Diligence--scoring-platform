<?php

namespace App\Controllers;

use App\Models\UdyamRegistrationModel;
use App\Models\CompanyModel;

class UdyamController extends BaseController
{
    private function isLoggedIn()
    {
        return session()->get('logged_in') === true
            || session()->get('logged_in') == 1;
    }

    private function isAdmin()
    {
        return $this->isLoggedIn()
            && session()->get('role') === 'Admin';
    }

    // COMPANY: Submit Udyam Registration
    public function submit()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please login first.'
            ])->setStatusCode(401);
        }

        $userId = session()->get('user_id');

        $companyModel = new CompanyModel();
        $company = $companyModel
            ->where('user_id', $userId)
            ->first();

        if (!$company) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please complete your company profile first.'
            ])->setStatusCode(400);
        }

        $udyamNumber = strtoupper(trim(
            $this->request->getPost('udyam_number') ?? ''
        ));

        $category = trim(
            $this->request->getPost('msme_category') ?? ''
        );

        if (!preg_match('/^UDYAM-[A-Z]{2}-\d{2}-\d{7}$/', $udyamNumber)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Enter a valid Udyam Registration Number.'
            ])->setStatusCode(400);
        }

        $allowedCategories = ['Micro', 'Small', 'Medium'];

        if ($category !== '' && !in_array($category, $allowedCategories, true)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid MSME category.'
            ])->setStatusCode(400);
        }

        $model = new UdyamRegistrationModel();

        $existing = $model
            ->where('company_id', $company['id'])
            ->first();

        $file = $this->request->getFile('certificate');

        $newFileName = null;
        $newFilePath = null;
        $uploadDirectory = WRITEPATH . 'uploads/udyam/';

        // Certificate is mandatory for first submission.
        if (!$existing && (!$file || !$file->isValid())) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please upload your Udyam certificate.'
            ])->setStatusCode(400);
        }

        // Validate and upload certificate if provided.
        if ($file && $file->isValid()) {

            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
            $extension = strtolower($file->getExtension());

            if (!in_array($extension, $allowedExtensions, true)) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Only PDF, JPG, JPEG and PNG files are allowed.'
                ])->setStatusCode(400);
            }

            if ($file->getSizeByUnit('kb') > 5120) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Certificate must not exceed 5 MB.'
                ])->setStatusCode(400);
            }

            $mime = $file->getMimeType();

            $allowedMimes = [
                'application/pdf',
                'image/jpeg',
                'image/png'
            ];

            if (!in_array($mime, $allowedMimes, true)) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Invalid certificate file type.'
                ])->setStatusCode(400);
            }

            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            $newFileName = $file->getRandomName();

            if (!$file->move($uploadDirectory, $newFileName)) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Certificate upload failed.'
                ])->setStatusCode(500);
            }

            $newFilePath = 'uploads/udyam/' . $newFileName;
        }

        $data = [
            'user_id' => $userId,
            'company_id' => $company['id'],
            'udyam_number' => $udyamNumber,
            'msme_category' => $category ?: null,
            'verification_status' => 'Pending',
            'admin_remarks' => null,
            'verified_by' => null,
            'verified_at' => null
        ];

        if ($newFileName !== null) {
            $data['certificate_file_name'] = $newFileName;
            $data['certificate_file_path'] = $newFilePath;
        }

        try {
            if ($existing) {
                $saved = $model->update($existing['id'], $data);
            } else {
                $saved = $model->insert($data);
            }

            if (!$saved) {
                if ($newFileName) {
                    @unlink($uploadDirectory . $newFileName);
                }

                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Unable to save Udyam registration.'
                ])->setStatusCode(500);
            }

            // Delete previous certificate after successful update.
            if (
                $existing &&
                $newFileName &&
                !empty($existing['certificate_file_name'])
            ) {
                $oldPath = $uploadDirectory .
                    basename($existing['certificate_file_name']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Udyam registration submitted successfully. Verification is pending.'
            ]);

        } catch (\Throwable $e) {

            if ($newFileName) {
                @unlink($uploadDirectory . $newFileName);
            }

            log_message('error', 'Udyam submission error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Something went wrong while submitting registration.'
            ])->setStatusCode(500);
        }
    }

    // COMPANY: Get own Udyam status
    public function myStatus()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please login first.'
            ])->setStatusCode(401);
        }

        $company = (new CompanyModel())
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$company) {
            return $this->response->setJSON([
                'status' => true,
                'data' => null
            ]);
        }

        $registration = (new UdyamRegistrationModel())
            ->where('company_id', $company['id'])
            ->first();

        return $this->response->setJSON([
            'status' => true,
            'data' => $registration
        ]);
    }

    // ADMIN: List all Udyam registrations
    public function adminIndex()
    {
        if (!$this->isAdmin()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Access denied.'
            ])->setStatusCode(403);
        }

        $db = \Config\Database::connect();

        $registrations = $db->table('udyam_registrations u')
            ->select('u.*, c.name AS company_name')
            ->join('companies c', 'c.id = u.company_id', 'left')
            ->orderBy('u.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => true,
            'data' => $registrations
        ]);
    }

    // ADMIN: View uploaded certificate
    public function viewCertificate($id)
    {
        if (!$this->isAdmin() && !$this->isLoggedIn()) {
            return redirect()->to(base_url('login'));
        }

        $model = new UdyamRegistrationModel();
        $registration = $model->find($id);

        if (!$registration) {
            return $this->response->setStatusCode(404);
        }

        $isOwner = (int) $registration['user_id'] ===
            (int) session()->get('user_id');

        if (!$this->isAdmin() && !$isOwner) {
            return $this->response->setStatusCode(403);
        }

        $fileName = basename(
            $registration['certificate_file_name'] ?? ''
        );

        if (!$fileName) {
            return $this->response->setStatusCode(404);
        }

        $path = WRITEPATH . 'uploads/udyam/' . $fileName;

        if (!is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        $mime = mime_content_type($path);

        if (!in_array($mime, [
            'application/pdf',
            'image/jpeg',
            'image/png'
        ], true)) {
            return $this->response->setStatusCode(403);
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
            ->setBody(file_get_contents($path));
    }

    // ADMIN: Verify or reject registration
    public function updateStatus()
    {
        if (!$this->isAdmin()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Access denied.'
            ])->setStatusCode(403);
        }

        $id = $this->request->getPost('id');

        $status = $this->request->getPost('verification_status');

        $remarks = trim(
            $this->request->getPost('admin_remarks') ?? ''
        );

        if (!in_array($status, ['Verified', 'Rejected'], true)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid verification status.'
            ])->setStatusCode(400);
        }

        if ($status === 'Rejected' && $remarks === '') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please provide a reason for rejection.'
            ])->setStatusCode(400);
        }

        $model = new UdyamRegistrationModel();
        $registration = $model->find($id);

        if (!$registration) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Registration not found.'
            ])->setStatusCode(404);
        }

        $model->update($id, [
            'verification_status' => $status,
            'admin_remarks' => $remarks,
            'verified_by' => session()->get('user_id'),
            'verified_at' => date('Y-m-d H:i:s')
        ]);
                $this->logAdminAction(
            'Udyam ' . $status,
            'Udyam Registration',
            (int) $id,
            'Udyam registration ' . $status .
            '. Registration Number: ' . $registration['udyam_number'] .
            '. Remarks: ' . ($remarks ?: 'None')
        );

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Udyam verification status updated.'
        ]);
    }
}