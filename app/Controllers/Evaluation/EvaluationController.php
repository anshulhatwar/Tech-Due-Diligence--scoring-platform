<?php

namespace App\Controllers\Evaluation;

use App\Controllers\BaseController;
use App\Models\EvaluationModel;
use App\Models\EvaluationScoreModel;

class EvaluationController extends BaseController
{
    // Get evaluation parameters for an assigned application
  // Get evaluation parameters for Admin scoring
public function parameters($applicationId)
{
    $session = session();

    if (!$session->get('logged_in')) {
        return $this->response->setStatusCode(401)->setJSON([
            'status' => false,
            'message' => 'Please login first.'
        ]);
    }

    if ($session->get('role') !== 'Admin') {
        return $this->response->setStatusCode(403)->setJSON([
            'status' => false,
            'message' => 'Admin access required.'
        ]);
    }

    $db = \Config\Database::connect();

    // Fetch application and verify payment
    $application = $db->table('assessment_applications')
        ->where('id', $applicationId)
        ->where('payment_status', 'Paid')
        ->get()
        ->getRowArray();

    if (!$application) {
        return $this->response->setStatusCode(404)->setJSON([
            'status' => false,
            'message' => 'Paid application not found.'
        ]);
    }

    // Prevent scoring an already evaluated application
    $existingEvaluation = $db->table('evaluations')
        ->where('application_id', $applicationId)
        ->countAllResults();

    if ($existingEvaluation > 0) {
        return $this->response->setStatusCode(409)->setJSON([
            'status' => false,
            'message' => 'This application has already been evaluated.'
        ]);
    }

    // Fetch active evaluation parameters
    $parameters = $db->table('evaluation_parameters')
        ->where('is_active', 1)
        ->orderBy('id', 'ASC')
        ->get()
        ->getResultArray();

    return $this->response->setJSON([
        'status' => true,
        'application_id' => (int) $applicationId,
        'parameters' => $parameters
    ]);
}

    // Submit evaluation scores
  // Admin: Submit evaluation scores
public function submit()
{
    $session = session();

    if (!$session->get('logged_in')) {
        return $this->response->setStatusCode(401)->setJSON([
            'status' => false,
            'message' => 'Please login first.'
        ]);
    }

    if ($session->get('role') !== 'Admin') {
        return $this->response->setStatusCode(403)->setJSON([
            'status' => false,
            'message' => 'Admin access required.'
        ]);
    }

    $input = $this->request->getJSON(true);

    if (!is_array($input)) {
        return $this->response->setStatusCode(400)->setJSON([
            'status' => false,
            'message' => 'Invalid request data.'
        ]);
    }

    $applicationId = (int) ($input['application_id'] ?? 0);
    $scores = $input['scores'] ?? [];
    $comments = trim($input['comments'] ?? '');

    if ($applicationId <= 0 || !is_array($scores)) {
        return $this->response->setStatusCode(422)->setJSON([
            'status' => false,
            'message' => 'Valid application ID and scores are required.'
        ]);
    }

    $db = \Config\Database::connect();

    // Verify application and payment
    $application = $db->table('assessment_applications')
        ->where('id', $applicationId)
        ->where('payment_status', 'Paid')
        ->get()
        ->getRowArray();

    if (!$application) {
        return $this->response->setStatusCode(404)->setJSON([
            'status' => false,
            'message' => 'Paid application not found.'
        ]);
    }

    // Prevent scoring rejected or approved applications
    if (in_array($application['status'], ['Approved', 'Rejected'], true)) {
        return $this->response->setStatusCode(409)->setJSON([
            'status' => false,
            'message' => 'This application has already been finalized.'
        ]);
    }

    // Fetch active parameters
    $parameters = $db->table('evaluation_parameters')
        ->where('is_active', 1)
        ->orderBy('id', 'ASC')
        ->get()
        ->getResultArray();

    if (empty($parameters) || count($scores) !== count($parameters)) {
        return $this->response->setStatusCode(422)->setJSON([
            'status' => false,
            'message' => 'Scores for all active parameters are required.'
        ]);
    }

    $parameterWeights = [];

    foreach ($parameters as $parameter) {
        $parameterWeights[(int) $parameter['id']] = (float) $parameter['weight'];
    }

    $totalScore = 0;
    $scoreData = [];
    $submittedIds = [];

    foreach ($scores as $item) {
        if (!is_array($item)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => false,
                'message' => 'Invalid score data.'
            ]);
        }

        $parameterId = (int) ($item['parameter_id'] ?? 0);
        $score = $item['score'] ?? null;

        if (
            !isset($parameterWeights[$parameterId]) ||
            !is_numeric($score) ||
            !is_finite((float) $score) ||
            (float) $score < 0 ||
            (float) $score > 10 ||
            in_array($parameterId, $submittedIds, true)
        ) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => false,
                'message' => 'Invalid or duplicate parameter score.'
            ]);
        }

        $score = (float) $score;

        $weightedScore = ($score / 10) * $parameterWeights[$parameterId];

        $totalScore += $weightedScore;
        $submittedIds[] = $parameterId;

        $scoreData[] = [
            'parameter_id' => $parameterId,
            'score' => $score,
            'weighted_score' => round($weightedScore, 2)
        ];
    }

    if (count($submittedIds) !== count($parameters)) {
        return $this->response->setStatusCode(422)->setJSON([
            'status' => false,
            'message' => 'All active parameters must be scored.'
        ]);
    }

    // Start transaction
    $db->transBegin();

    // Lock application row and prevent duplicate evaluations
    $lockedApplication = $db->query(
        "SELECT id FROM assessment_applications WHERE id = ? AND payment_status = 'Paid' FOR UPDATE",
        [$applicationId]
    )->getRowArray();

    if (!$lockedApplication) {
        $db->transRollback();

        return $this->response->setStatusCode(404)->setJSON([
            'status' => false,
            'message' => 'Paid application not found.'
        ]);
    }

    $existing = $db->table('evaluations')
        ->where('application_id', $applicationId)
        ->countAllResults();

    if ($existing > 0) {
        $db->transRollback();

        return $this->response->setStatusCode(409)->setJSON([
            'status' => false,
            'message' => 'This application has already been evaluated.'
        ]);
    }

    // Save evaluation using Admin ID internally
    $evaluationModel = new EvaluationModel();

    $evaluationId = $evaluationModel->insert([
        'application_id' => $applicationId,
        'evaluator_id' => $session->get('user_id'),
        'total_score' => round($totalScore, 2),
        'comments' => $comments,
        'status' => 'Submitted'
    ]);

    if (!$evaluationId) {
        $db->transRollback();

        return $this->response->setStatusCode(500)->setJSON([
            'status' => false,
            'message' => 'Failed to save evaluation.'
        ]);
    }

    $evaluationScoreModel = new EvaluationScoreModel();

    foreach ($scoreData as $item) {
        $saved = $evaluationScoreModel->insert([
            'evaluation_id' => $evaluationId,
            'parameter_id' => $item['parameter_id'],
            'score' => $item['score'],
            'weighted_score' => $item['weighted_score']
        ]);

        if (!$saved) {
            $db->transRollback();

            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Failed to save parameter scores.'
            ]);
        }
    }

    if ($db->transStatus() === false) {
        $db->transRollback();

        return $this->response->setStatusCode(500)->setJSON([
            'status' => false,
            'message' => 'Evaluation transaction failed.'
        ]);
    }

    $db->transCommit();
        // Send evaluation completed email to company
    try {
        $company = $db->table('assessment_applications a')
            ->select('u.Name, u.Email, a.application_number')
            ->join('users u', 'u.ID = a.user_id')
            ->where('a.id', $applicationId)
            ->get()
            ->getRowArray();

        if ($company && !empty($company['Email'])) {
            $email = \Config\Services::email();

            $email->setTo($company['Email']);
            $email->setSubject('Evaluation Completed - Credence');
            $logoPath = FCPATH . 'images/logo.png';
$logoCid = '';

if (is_file($logoPath) && $email->attach($logoPath, 'inline')) {
    $logoCid = $email->setAttachmentCID($logoPath) ?: '';
}

            $email->setMessage(view('emails/template', [
    'title' => 'Evaluation Completed!',
    'preheader' => 'Your Credence technical evaluation has been completed.',
    'greeting' => 'Hello ' . $company['Name'] . ',',
    'message' => 'Your Credence technical evaluation has been completed successfully. Your overall assessment score is available below.',
    'details' => [
        'Application Number' => $company['application_number'],
        'Application ID' => $applicationId,
        'Overall Score' => number_format((float) $totalScore, 2) . ' / 100',
        'Evaluation Status' => 'Submitted'
    ],
    'actionUrl' => base_url('dashboard'),
    'actionLabel' => 'View Dashboard',
    'footerNote' => 'Your application will proceed to the Credence review stage.',
'logoCid' => $logoCid
]));

            if (!$email->send()) {
                log_message('error', 'Evaluation email failed: ' . $email->printDebugger(['headers']));
            }
        }
    } catch (\Throwable $e) {
        log_message('error', 'Evaluation email error: ' . $e->getMessage());
    }

    return $this->response->setJSON([
        'status' => true,
        'message' => 'Evaluation submitted successfully.',
        'evaluation' => [
            'evaluation_id' => $evaluationId,
            'application_id' => $applicationId,
            'total_score' => round($totalScore, 2),
            'status' => 'Submitted'
        ]
    ]);
}


    // Admin: View submitted evaluation details
    public function review($applicationId)
    {
        $session = session();

        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Please login first.'
            ]);
        }

        if ($session->get('role') !== 'Admin') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => false,
                'message' => 'Admin access required.'
            ]);
        }

        $db = \Config\Database::connect();

        // Fetch evaluation with application, company and evaluator details
       $evaluation = $db->table('evaluations e')
    ->select('
        e.id AS evaluation_id,
        e.application_id,
        e.total_score,
        e.comments,
        e.status AS evaluation_status,
        e.submitted_at,
        e.verification_id,
        e.certificate_issued_at,
        e.certificate_path,
        e.admin_remarks,
        a.application_number,
        a.assessment_type,
        a.status AS application_status,
        c.name AS company_name,
        COALESCE(
            NULLIF(aa.assigned_evaluator_name, ""),
            "Not Assigned Yet"
        ) AS evaluator_name
    ')
    ->join('assessment_applications a', 'a.id = e.application_id')
    ->join('companies c', 'c.id = a.company_id')
    ->join(
        'application_assignments aa',
        'aa.application_id = a.id',
        'left'
    )
    ->where('e.application_id', $applicationId)
    ->get()
    ->getRowArray();

        if (!$evaluation) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Evaluation not found.'
            ]);
        }

        // Fetch individual parameter scores
        $scores = $db->table('evaluation_scores es')
            ->select('
                es.parameter_id,
                ep.parameter_name,
                ep.description,
                ep.weight,
                es.score,
                es.weighted_score
            ')
            ->join(
                'evaluation_parameters ep',
                'ep.id = es.parameter_id'
            )
            ->where('es.evaluation_id', $evaluation['evaluation_id'])
            ->orderBy('ep.id', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Evaluation details fetched successfully.',
            'evaluation' => $evaluation,
            'scores' => $scores
        ]);
    }


    // Admin: Approve or Reject an evaluation
    public function approveReject()
    {
        $session = session();

        // Check login
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Please login first.'
            ]);
        }

        // Admin access only
        if ($session->get('role') !== 'Admin') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => false,
                'message' => 'Admin access required.'
            ]);
        }

        $input = $this->request->getJSON(true);

        $applicationId = (int) ($input['application_id'] ?? 0);
        $decision = trim($input['decision'] ?? '');
        $remarks = trim($input['admin_remarks'] ?? '');

        // Validate input
        if (
            $applicationId <= 0 ||
            !in_array($decision, ['Approved', 'Rejected'], true)
        ) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => false,
                'message' => 'Valid application ID and decision are required.'
            ]);
        }

        $db = \Config\Database::connect();

        // Find submitted evaluation
        $evaluation = $db->table('evaluations')
            ->where('application_id', $applicationId)
            ->get()
            ->getRowArray();

        if (!$evaluation) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Evaluation not found.'
            ]);
        }

        // Prevent changing an already approved/rejected evaluation
        if (in_array($evaluation['status'], ['Approved', 'Rejected'], true)) {
            return $this->response->setStatusCode(409)->setJSON([
                'status' => false,
                'message' => 'This evaluation has already been reviewed.'
            ]);
        }
        $previousDecision = $evaluation['status'] ?? '';
$shouldNotify = $previousDecision !== $decision;

        // Generate unique Verification ID only for approval
        $verificationId = null;

        if ($decision === 'Approved') {
            do {
                $verificationId = 'CRD-' . strtoupper(bin2hex(random_bytes(6)));

                $existingId = $db->table('evaluations')
                    ->where('verification_id', $verificationId)
                    ->countAllResults();

            } while ($existingId > 0);
        }

        // Start database transaction
        $db->transBegin();

        // Update evaluation decision
        $db->table('evaluations')
            ->where('id', $evaluation['id'])
            ->update([
                'status' => $decision,
                'reviewed_by' => $session->get('user_id'),
                'admin_remarks' => $remarks,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'verification_id' => $verificationId
            ]);

        // Update application status
        $db->table('assessment_applications')
            ->where('id', $applicationId)
            ->update([
                'status' => $decision
            ]);

        // Check transaction
        if ($db->transStatus() === false) {
            $db->transRollback();

            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Failed to update evaluation decision.'
            ]);
        }

        $db->transCommit();
                // Send approval/rejection email to company
        try {
            $company = $db->table('assessment_applications a')
                ->select('u.Name, u.Email, a.application_number')
                ->join('users u', 'u.ID = a.user_id')
                ->where('a.id', $applicationId)
                ->get()
                ->getRowArray();

            if ($shouldNotify && $company && !empty($company['Email'])) {
                $email = \Config\Services::email();

                $email->setTo($company['Email']);
                $email->setSubject('Credence Application ' . $decision);
                $logoPath = FCPATH . 'images/logo.png';
$logoCid = '';

if (is_file($logoPath) && $email->attach($logoPath, 'inline')) {
    $logoCid = $email->setAttachmentCID($logoPath) ?: '';
}

                $email->setMessage(view('emails/template', [
    'title' => 'Credence Application ' . $decision,
    'preheader' => 'Your Credence assessment application has been reviewed.',
    'greeting' => 'Hello ' . $company['Name'] . ',',
    'message' => 'Your Credence assessment application has been reviewed by our team. Please find the decision details below.',
    'details' => array_merge([
        'Application Number' => $company['application_number'],
        'Decision' => $decision,
        'Admin Remarks' => $remarks ?: 'No remarks provided.'
    ], $decision === 'Approved' ? [
        'Verification ID' => $verificationId
    ] : []),
    'actionUrl' => base_url('dashboard'),
    'actionLabel' => 'View Dashboard',
       'footerNote' => $decision === 'Approved'
        ? 'Congratulations! Your application has been approved. You can access your certificate from the dashboard once it is generated.'
        : 'Please review the remarks provided above for further information.',
    'logoCid' => $logoCid
]));

                if (!$email->send()) {
                    log_message('error', 'Review decision email failed: ' . $email->printDebugger(['headers']));
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Review decision email error: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Evaluation ' . strtolower($decision) . ' successfully.',
            'decision' => [
                'application_id' => $applicationId,
                'evaluation_id' => $evaluation['id'],
                'status' => $decision,
                'admin_remarks' => $remarks,
                'reviewed_by' => $session->get('user_id'),
                'verification_id' => $verificationId
            ]
        ]);
    }
}