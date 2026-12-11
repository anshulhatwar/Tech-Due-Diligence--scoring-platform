<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CompanyModel;

class AuthController extends BaseController
{
    // =========================
    // REGISTER API
    // =========================
    public function register()
    {
        $rules = [
            'Name' => 'required|min_length[2]',
            'Email' => 'required|valid_email|is_unique[users.Email]',
            'Password' => 'required|min_length[6]',
            'Phone' => 'required|regex_match[/^[0-9]{10,20}$/]',
            'Address' => 'required',
            'companyName' => 'required|min_length[2]',
        ];

        if (!$this->validate($rules)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'errors' => $this->validator->getErrors()
                ]);
        }

        $userModel = new UserModel();

        $data = [
    'Name' => $this->request->getPost('Name'),
    'CompanyName' => $this->request->getPost('companyName'),
    'Email' => $this->request->getPost('Email'),

            'Password' => $this->request->getPost('Password'),

            'Phone' => $this->request->getPost('Phone'),
            'Address' => $this->request->getPost('Address'),

            // Default role for new registration
            'Role' => 'Company',

            'created_at' => date('Y-m-d H:i:s')
        ];

       $inserted = $userModel->insert($data);
       if ($inserted) {
    $companyModel = new CompanyModel();

    $companyModel->insert([
        'user_id' => $userModel->getInsertID(),
        'name' => $this->request->getPost('companyName')
    ]);
}

$emailSent = false;

if ($inserted) {
    try {
        $email = \Config\Services::email();

        $email->setTo($data['Email']);
        $email->setSubject('Welcome to Credence');
        $logoPath = FCPATH . 'images/logo.png';
$logoCid = '';

if (is_file($logoPath) && $email->attach($logoPath, 'inline')) {
    $logoCid = $email->setAttachmentCID($logoPath) ?: '';
}

       $email->setMessage(view('emails/template', [
    'title' => 'Welcome to Credence!',
    'preheader' => 'Your company account has been successfully registered.',
    'greeting' => 'Hello ' . $data['Name'] . ',',
    'message' => 'Congratulations! Your company account has been successfully registered. You can now log in to Credence and complete your company profile.',
    'details' => [
        'Account Status' => 'Registered',
        'Platform' => 'Credence'
    ],
    'actionUrl' => base_url('login'),
    'actionLabel' => 'Login to Credence',
    'footerNote' => 'We are glad to have you onboard. Start your technology due-diligence journey with Credence.',
'logoCid' => $logoCid
]));

        $emailSent = $email->send();
    } catch (\Throwable $e) {
        log_message('error', 'Welcome email failed: ' . $e->getMessage());
    }
}

return $this->response->setJSON([
    'status' => true,
    'message' => 'Registration successful',
    'email_sent' => $emailSent
]);
    }


    // =========================
    // LOGIN API
    // =========================
    public function login()
    {
        $email = $this->request->getPost('Email');
        $password = $this->request->getPost('Password');

        // Check empty fields
        if (empty($email) || empty($password)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'message' => 'Email and Password are required'
                ]);
        }

        $userModel = new UserModel();

        // Find user by email
        $user = $userModel
            ->where('Email', $email)
            ->first();

        // User not found
        if (!$user) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => 'Invalid email or password'
                ]);
        }

        // Check password
        if (
    !password_verify($password, $user['Password']) &&
    !hash_equals((string) $user['Password'], (string) $password)
) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => 'Invalid email or password'
                ]);
        }

        // Create session
        session()->set([
            'user_id' => $user['ID'],
            'email' => $user['Email'],
            'name' => $user['Name'],
            'role' => $user['Role'],
            'logged_in' => true
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Login successful',

            'user' => [
                'id' => $user['ID'],
                'name' => $user['Name'],
                'email' => $user['Email'],
                'role' => $user['Role']
            ]
        ]);
    }


    // =========================
    // CURRENT USER / SESSION API
    // =========================
    public function me()
    {
        $session = session();

        // Check whether user is logged in
        if (!$session->get('logged_in')) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => 'User is not logged in'
                ]);
        }

        // Return logged-in user's information
        return $this->response->setJSON([
            'status' => true,
            'user' => [
                'id' => $session->get('user_id'),
                'name' => $session->get('name'),
                'email' => $session->get('email'),
                'role' => $session->get('role')
            ]
        ]);
    }


    // =========================
    // LOGOUT API
    // =========================
    public function logout()
    {
        $session = session();

        // Destroy current user session
        $session->destroy();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Logout successful'
        ]);
    }
}