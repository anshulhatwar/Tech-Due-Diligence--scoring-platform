<?php

namespace App\Controllers\Document;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\CompanyModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class DocumentController extends BaseController
{
    protected $documentModel;
    protected $companyModel;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->companyModel = new CompanyModel();
    }

    // Get logged-in user ID
    private function getUserId()
    {
        return session()->get('user_id');
    }

    // Check whether user is logged in
    private function checkLogin()
    {
        if (!$this->getUserId()) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Please login first.'
            ])->setStatusCode(401);
        }

        return null;
    }

    // GET: List documents belonging to logged-in user
    public function index()
    {
        $loginError = $this->checkLogin();

        if ($loginError !== null) {
            return $loginError;
        }

        $documents = $this->documentModel
            ->where('user_id', $this->getUserId())
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'count'  => count($documents),
            'data'   => $documents
        ]);
    }

    // GET: Get one document
    public function show($id = null)
    {
        $loginError = $this->checkLogin();

        if ($loginError !== null) {
            return $loginError;
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Valid document ID is required.'
            ])->setStatusCode(400);
        }

        $document = $this->documentModel
            ->where('id', (int) $id)
            ->where('user_id', $this->getUserId())
            ->first();

        if (!$document) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Document not found.'
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $document
        ]);
    }
       // GET: View an uploaded document securely
public function viewDocument($id = null)
{
    $loginError = $this->checkLogin();

    if ($loginError !== null) {
        return $loginError;
    }

    if (!is_numeric($id) || (int) $id <= 0) {
        return $this->response->setStatusCode(400)
            ->setBody('Invalid document ID.');
    }

    // Only allow the logged-in user to access their own document
    $document = $this->documentModel
        ->where('id', (int) $id)
        ->where('user_id', $this->getUserId())
        ->first();

    if (!$document) {
        return $this->response->setStatusCode(404)
            ->setBody('Document not found or access denied.');
    }

    // Build the path using the stored filename
    $fileName = basename((string) ($document['file_name'] ?? ''));

    if ($fileName === '') {
        return $this->response->setStatusCode(404)
            ->setBody('Document file not found.');
    }

    $uploadDirectory = realpath(WRITEPATH . 'uploads/documents');

    if ($uploadDirectory === false) {
        return $this->response->setStatusCode(404)
            ->setBody('Upload directory not found.');
    }

    $filePath = realpath($uploadDirectory . DIRECTORY_SEPARATOR . $fileName);

    // Ensure the file exists inside the document upload directory
    if (
        $filePath === false ||
        !is_file($filePath) ||
        dirname($filePath) !== $uploadDirectory
    ) {
        return $this->response->setStatusCode(404)
            ->setBody('Document file not found.');
    }

    $mimeType = mime_content_type($filePath);

    $allowedMimeTypes = [
        'application/pdf',
        'image/jpeg',
        'image/png'
    ];

    if (!in_array($mimeType, $allowedMimeTypes, true)) {
        return $this->response->setStatusCode(415)
            ->setBody('Unsupported document format.');
    }

    return $this->response
        ->setContentType($mimeType)
        ->setHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
        ->setHeader('X-Content-Type-Options', 'nosniff')
        ->setBody(file_get_contents($filePath));
}
    // POST: Upload a document
    public function upload()
    {
        $loginError = $this->checkLogin();

        if ($loginError !== null) {
            return $loginError;
        }

        $userId = $this->getUserId();

        $documentName = trim((string) $this->request->getPost('document_name'));
        $documentType = trim((string) $this->request->getPost('document_type'));

        if ($documentName === '' || $documentType === '') {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Document name and document type are required.'
            ])->setStatusCode(400);
        }

        // Check company profile
        $company = $this->companyModel
            ->where('user_id', $userId)
            ->first();

        if (!$company) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Please create your company profile before uploading documents.'
            ])->setStatusCode(400);
        }

        // Validate uploaded file
        $file = $this->request->getFile('document');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Please select a valid document file.'
            ])->setStatusCode(400);
        }

        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $extension = strtolower($file->getClientExtension());

        if (!in_array($extension, $allowedExtensions, true)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Only PDF, JPG, JPEG and PNG files are allowed.'
            ])->setStatusCode(400);
        }

        if ($file->getSizeByUnit('mb') > 5) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'File size must not exceed 5 MB.'
            ])->setStatusCode(400);
        }

        // Create upload directory
        $uploadPath = WRITEPATH . 'uploads/documents/';

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Generate a safe unique file name
        $newFileName = $file->getRandomName();

        if (!$file->move($uploadPath, $newFileName)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Failed to upload document.'
            ])->setStatusCode(500);
        }

        // Save document information
        $documentData = [
            'user_id'       => $userId,
            'company_id'    => $company['id'],
            'document_name' => $documentName,
            'document_type' => $documentType,
            'file_name'     => $newFileName,
            'file_path'     => $uploadPath . $newFileName,
            'status'        => 'Pending'
        ];

        $documentId = $this->documentModel->insert($documentData);

        if (!$documentId) {
            // Remove uploaded file if database insert fails
            if (is_file($uploadPath . $newFileName)) {
                unlink($uploadPath . $newFileName);
            }

            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Document uploaded, but its database record could not be saved.'
            ])->setStatusCode(500);
        }

        return $this->response->setJSON([
            'status'      => true,
            'message'     => 'Document uploaded successfully.',
            'document_id' => $documentId,
            'file_name'   => $newFileName,
            'status_name' => 'Pending'
        ])->setStatusCode(201);
    }

    // DELETE: Delete a document owned by the logged-in user
    public function deleteDocument($id = null)
    {
        $loginError = $this->checkLogin();

        if ($loginError !== null) {
            return $loginError;
        }

        if (!is_numeric($id) || (int) $id <= 0) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Valid document ID is required.'
            ])->setStatusCode(400);
        }

        $document = $this->documentModel
            ->where('id', (int) $id)
            ->where('user_id', $this->getUserId())
            ->first();

        if (!$document) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Document not found or access denied.'
            ])->setStatusCode(404);
        }

        // Delete database record
        if (!$this->documentModel->delete((int) $id)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Failed to delete document.'
            ])->setStatusCode(500);
        }

        // Delete physical file
        $filePath = $document['file_path'] ?? '';

        if ($filePath !== '' && is_file($filePath)) {
            unlink($filePath);
        }

        return $this->response->setJSON([
            'status'      => true,
            'message'     => 'Document deleted successfully.',
            'document_id' => (int) $id
        ]);
    }

    // PUT: Update document status (Admin/Evaluator only)
    public function updateStatus($id = null)
    {
        // Check login
        $loginError = $this->checkLogin();

        if ($loginError !== null) {
            return $loginError;
        }

        // Check user role
        $role = strtolower(trim((string) session()->get('role')));

        if (!in_array($role, ['admin', 'evaluator'], true)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Access denied. Only Admin or Evaluator can update document status.'
            ])->setStatusCode(403);
        }

        // Validate document ID
        if (!is_numeric($id) || (int) $id <= 0) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Valid document ID is required.'
            ])->setStatusCode(400);
        }

        // Read PUT request data
        $data = $this->request->getRawInput();
        $status = trim((string) ($data['status'] ?? ''));

        // Only Approved or Rejected are accepted
        if (!in_array($status, ['Approved', 'Rejected'], true)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Status must be Approved or Rejected.'
            ])->setStatusCode(400);
        }

        // Check whether document exists
        $document = $this->documentModel->find((int) $id);

        if (!$document) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Document not found.'
            ])->setStatusCode(404);
        }

        // Update status
        $updated = $this->documentModel->update((int) $id, [
            'status' => $status
        ]);

        if (!$updated) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Failed to update document status.'
            ])->setStatusCode(500);
        }

        return $this->response->setJSON([
            'status'      => true,
            'message'     => 'Document status updated successfully.',
            'document_id' => (int) $id,
            'status_name' => $status
        ]);
    }
        // GET: Download Company Submission Summary PDF
    public function downloadSubmissionSummary()
    {
        $loginError = $this->checkLogin();

        if ($loginError !== null) {
            return $loginError;
        }

        $userId = (int) $this->getUserId();

        // Fetch logged-in user's company profile
        $company = $this->companyModel
            ->where('user_id', $userId)
            ->first();

        if (!$company) {
            return redirect()->back()
                ->with('error', 'Company profile not found. Please complete your profile first.');
        }

        // Fetch only logged-in user's uploaded documents
        $documents = $this->documentModel
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();

        $fields = [
            'Company / Startup Name' => $company['name'] ?? '',
            'Founder Details' => $company['founder_details'] ?? '',
            'Contact Email' => $company['contact_email'] ?? '',
            'Contact Phone' => $company['contact_phone'] ?? '',
            'Website' => $company['website'] ?? '',
            'Industry' => $company['industry'] ?? '',
            'Stage' => $company['stage'] ?? '',
            'Location' => $company['location'] ?? '',
            'Year Established' => $company['year_established'] ?? '',
            'Team Size' => $company['team_size'] ?? '',
            'Company Description' => $company['company_description'] ?? '',
            'Problem Statement' => $company['problem_statement'] ?? '',
            'Product / Service' => $company['product_service'] ?? '',
            'Business Model' => $company['business_model'] ?? '',
            'Unique Selling Proposition (USP)' => $company['usp'] ?? '',
            'Technology Used' => $company['technology_used'] ?? '',
            'Intellectual Property' => $company['intellectual_property'] ?? '',
        ];

        $escape = static function ($value) {
            return htmlspecialchars(
                (string) ($value !== '' && $value !== null ? $value : 'Not provided'),
                ENT_QUOTES,
                'UTF-8'
            );
        };

        $profileRows = '';

        foreach ($fields as $label => $value) {
            $profileRows .= '
                <tr>
                    <th>' . $escape($label) . '</th>
                    <td>' . nl2br($escape($value)) . '</td>
                </tr>';
        }

        $documentRows = '';

        if (!empty($documents)) {
            foreach ($documents as $index => $document) {
                $uploadedAt = $document['uploaded_at'] ?? '';

                $documentRows .= '
                    <tr>
                        <td>' . ($index + 1) . '</td>
                        <td>' . $escape($document['document_name'] ?? '') . '</td>
                        <td>' . $escape($document['document_type'] ?? '') . '</td>
                        <td>' . $escape($document['file_name'] ?? '') . '</td>
                        <td>' . $escape($uploadedAt) . '</td>
                    </tr>';
            }
        } else {
            $documentRows = '
                <tr>
                    <td colspan="5">No documents uploaded.</td>
                </tr>';
        }

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body {
                    font-family: DejaVu Sans, sans-serif;
                    font-size: 11px;
                    color: #222;
                }

                h1 {
                    text-align: center;
                    color: #17365d;
                    margin-bottom: 5px;
                }

                .subtitle {
                    text-align: center;
                    color: #666;
                    margin-bottom: 25px;
                }

                h2 {
                    background: #17365d;
                    color: white;
                    padding: 9px;
                    font-size: 14px;
                    margin-top: 22px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 15px;
                }

                th, td {
                    border: 1px solid #ccc;
                    padding: 8px;
                    text-align: left;
                    vertical-align: top;
                }

                th {
                    background: #f0f3f7;
                    width: 30%;
                }

                .documents th {
                    width: auto;
                }

                .count {
                    margin-bottom: 10px;
                    font-weight: bold;
                }

                .footer {
                    margin-top: 25px;
                    text-align: center;
                    color: #777;
                    font-size: 9px;
                }
            </style>
        </head>
        <body>

            <h1>CREDENCE</h1>
            <div class="subtitle">Company Submission Summary</div>

            <h2>1. Company Profile</h2>

            <table>
                ' . $profileRows . '
            </table>

            <h2>2. Uploaded Documents</h2>

            <div class="count">
                Total Documents: ' . count($documents) . '
            </div>

            <table class="documents">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Document Name</th>
                        <th>Document Type</th>
                        <th>File Name</th>
                        <th>Upload Date</th>
                    </tr>
                </thead>
                <tbody>
                    ' . $documentRows . '
                </tbody>
            </table>

            <div class="footer">
                Generated on ' . date('d-m-Y h:i A') . ' | Credence Submission Summary
            </div>

        </body>
        </html>';

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader(
                'Content-Disposition',
                'attachment; filename="Credence_Submission_Summary.pdf"'
            )
            ->setBody($pdf->output());
    }
}
