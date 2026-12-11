<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREDENCE Admin Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

<header class="navbar">

    <button id="sidebar-toggle" class="hamburger-btn">
        <span class="bar bar1"></span>
        <span class="bar bar2"></span>
        <span class="bar bar3"></span>
    </button>

    <a href="#" class="brand-logo">
        <img src="<?= base_url('images/logo.png') ?>" alt="Credence" style="height:42px;">

        <div>
            <div class="brand-title">Tech Due-Diligence & Trust Score</div>
            <span class="brand-sub">Verification & Assessment Platform</span>
        </div>
    </a>

            <div class="nav-controls">

            <!-- Dynamic User Info -->
            <div class="nav-user-info">
                <div class="nav-user-avatar">
                    <?= esc($userInitials ?? 'U') ?>
                </div>

                <span><?= esc($userName ?? 'User') ?></span>
            </div>

            <!-- Logout -->
            <button class="nav-logout-btn" id="btn-logout" type="button">
                Logout
            </button>

        </div>

    </header>


<div class="app-container">

    <!-- Sidebar -->

    <aside class="sidebar">

        <div class="role-nav">

            <div class="sidebar-title">CREDENCE Admin</div>

            <a class="nav-link active" href="<?= base_url('admin') ?>">
                Applications Overview
            </a>

            <a class="nav-link" href="<?= base_url('admin/params') ?>">
                Assessment Parameters
            </a>

            <a class="nav-link" href="<?= base_url('eval') ?>">
                Assigned Queue
            </a>

        </div>

    </aside>


    <!-- Main Content -->

    <main class="main-content">

        <div class="page-header">

            <h1 class="page-title">CREDENCE Admin Dashboard</h1>

            <p class="page-desc">
                Manage startup assessment applications, evaluator assignments, and certificates
            </p>

        </div>


        <div id="dashboard-message" role="status" style="margin-bottom:15px;"></div>


        <!-- Dashboard Metrics -->

        <div class="metrics-grid">

            <div class="metric-card">
                <div class="metric-icon">📋</div>

                <div>
                    <div class="metric-val" id="total-applications">0</div>
                    <div class="metric-label">Total Applications</div>
                </div>
            </div>


            <div class="metric-card">
                <div class="metric-icon">⏳</div>

                <div>
                    <div class="metric-val" id="under-review">0</div>
                    <div class="metric-label">Under Review</div>
                </div>
            </div>


            <div class="metric-card">
                <div class="metric-icon">🛡️</div>

                <div>
                    <div class="metric-val" id="active-verifications">0</div>
                    <div class="metric-label">Active Verifications</div>
                </div>
            </div>


            <div class="metric-card">
                <div class="metric-icon">💰</div>

                <div>
                    <div class="metric-val" id="assessment-revenue">₹0</div>
                    <div class="metric-label">Assessment Revenue</div>
                </div>
            </div>

        </div>
                <!-- Payment Management Summary -->

        <div class="metric-grid">

            <div class="metric-card">
                <div class="metric-icon">💳</div>
                <div>
                    <div class="metric-val" id="total-paid">0</div>
                    <div class="metric-label">Paid Applications</div>
                </div>
            </div>

            <div class="metric-card">
                <div class="metric-icon">⏳</div>
                <div>
                    <div class="metric-val" id="total-pending">0</div>
                    <div class="metric-label">Pending Applications</div>
                </div>
            </div>

        </div>


        <!-- Applications Table -->

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">Applications Pipeline</h3>

                <button type="button" id="refresh-applications">
                    Refresh
                </button>

            </div>


            <div class="table-responsive">

                <table class="custom-table">

                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Application Number</th>
                            <th>Assessment Type</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Evaluator Assignment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>


                    <tbody id="applications-table">

                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Loading applications...
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>
                <!-- Payment History -->

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Payment History</h3>
            </div>

            <div class="table-responsive">

                <table class="custom-table">

                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Application Number</th>
                            <th>Payment Amount</th>
                            <th>Payment Status</th>
                            <th>Razorpay Payment ID</th>
                            <th>Payment Date</th>
                        </tr>
                    </thead>

                    <tbody id="payment-history-table">
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Loading payment records...
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>
                <!-- Udyam Registration Verification -->

        <div class="card" style="margin-top:25px;">

            <div class="card-header">

                <h3 class="card-title">Udyam Registration Verification</h3>

                <button type="button" id="refresh-udyam">
                    Refresh
                </button>

            </div>

            <div id="udyam-admin-message"
                 role="status"
                 style="margin:10px 0;">
            </div>

            <div class="table-responsive">

                <table class="custom-table">

                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Udyam Number</th>
                            <th>MSME Category</th>
                            <th>Certificate</th>
                            <th>Status</th>
                            <th>Admin Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="udyam-admin-table">

                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Loading Udyam registrations...
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- CSRF token for Udyam status updates -->

              <form id="udyam-admin-csrf" style="display:none;">
            <?= csrf_field() ?>
        </form>

        <!-- Admin Activity Logs -->

        <div class="card" style="margin-top:25px;">

            <div class="card-header">

                <h3 class="card-title">Admin Activity Logs</h3>

                <button type="button" id="refresh-audit-logs">
                    Refresh
                </button>

            </div>

            <div class="table-responsive">

                <table class="custom-table">

                    <thead>
                        <tr>
                            <th>Admin</th>
                            <th>Action</th>
                            <th>Entity</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>

                    <tbody id="admin-audit-logs-table">

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Loading activity logs...
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </main>
</div>


<!-- Evaluation Review Modal -->

<div class="modal-backdrop" id="review-modal">

    <div class="modal-box" style="max-width:750px;max-height:90vh;overflow-y:auto;">

        <div class="modal-header">

            <h3 class="card-title">
                Evaluation Review:
                <span id="review-company"></span>
            </h3>

            <button class="modal-close" onclick="closeReview()">
                &times;
            </button>

        </div>


        <!-- Evaluation Information -->

        <div id="review-loading" style="padding:15px;">
            Loading evaluation details...
        </div>
        <!-- Admin Scoring Form -->

<div id="scoring-content" style="display:none;">

    <div style="background:#eff6ff;padding:15px;border-radius:10px;margin-bottom:20px;">
        <h3 style="margin-bottom:8px;">Application Evaluation</h3>

        <p>
            Application Number:
            <strong id="scoring-app-number">--</strong>
        </p>

        <p>
            Company:
            <strong id="scoring-company">--</strong>
        </p>

        <p>
            Payment Status:
            <strong id="scoring-payment">--</strong>
        </p>
    </div>

    <h3 style="margin-bottom:15px;">Score Evaluation Parameters</h3>

    <div id="scoring-parameters"></div>

    <div style="background:#f8fafc;padding:15px;border-radius:10px;margin-top:20px;">

        <h3>
            Calculated Trust Score:
            <span id="calculated-total" style="color:var(--primary);">0.00</span>
            / 100
        </h3>

    </div>

    <div class="form-group" style="margin-top:20px;">

        <label class="form-label">Admin Evaluation Remarks</label>

        <textarea
            id="scoring-comments"
            class="form-control"
            rows="4"
            placeholder="Enter evaluation remarks..."
        ></textarea>

    </div>

    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">

        <button type="button" class="btn btn-secondary" onclick="closeReview()">
            Cancel
        </button>

        <button
            type="button"
            class="btn btn-success"
            id="submit-scoring-button"
            onclick="submitScoring()"
        >
            Submit Evaluation
        </button>

    </div>

    <div id="scoring-message" role="status" style="margin-top:15px;"></div>

</div>


        <div id="review-content" style="display:none;">

            <div style="background:#f8fafc;padding:15px;border-radius:10px;margin-bottom:20px;border:1px solid #e2e8f0;">

                <p>
                    <strong>Application Number:</strong>
                    <span id="review-app-number">--</span>
                </p>

                <p>
                    <strong>Evaluator:</strong>
                    <span id="review-evaluator">--</span>
                </p>

                <p>
                    <strong>Evaluation Status:</strong>
                    <span id="review-status">--</span>
                </p>

                <p>
                    <strong>Total Score:</strong>

                    <span id="review-score" style="color:var(--primary);font-weight:700;">
                        --
                    </span>
                    / 100

                </p>

                <br>

                <strong>Evaluator Remarks:</strong>

                <p id="review-comments" style="margin-top:8px;">
                    --
                </p>

            </div>


            <!-- Parameter Scores -->

            <h3 style="margin-bottom:12px;">
                Parameter-wise Evaluation
            </h3>


            <div class="table-responsive">

                <table class="custom-table">

                    <thead>
                        <tr>
                            <th>Parameter</th>
                            <th>Weight</th>
                            <th>Score</th>
                            <th>Weighted Score</th>
                        </tr>
                    </thead>

                    <tbody id="review-scores"></tbody>

                </table>

            </div>


            <!-- Admin Remarks -->

            <div class="form-group" style="margin-top:20px;">

                <label class="form-label">
                    Admin Remarks
                </label>

                <textarea
                    id="admin-remarks"
                    class="form-control"
                    placeholder="Enter your decision remarks..."
                ></textarea>

            </div>


            <!-- Decision Buttons -->

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:15px;flex-wrap:wrap;">

                <button class="btn btn-secondary" onclick="closeReview()">
                    Cancel
                </button>

                <button
                    class="btn btn-danger"
                    id="reject-button"
                    onclick="rejectReview()"
                >
                    Reject
                </button>

                <button
                    class="btn btn-success"
                    id="approve-button"
                    onclick="approveReview()"
                >
                    Approve
                </button>

            </div>

        </div>

    </div>

</div>


<script>

// ===============================
// API URLS
// ===============================

const adminApplicationsUrl =
    <?= json_encode(base_url('api/admin/applications')) ?>;

    const certificateGenerateUrl =
    <?= json_encode(base_url('admin/certificate/generate/')) ?>;

const certificateDownloadUrl =
    <?= json_encode(base_url('api/certificate/download/')) ?>;

const reviewUrl =
    <?= json_encode(base_url('api/admin/evaluations/')) ?>;

const decisionUrl =
    <?= json_encode(base_url('api/admin/evaluations/decision')) ?>;
    const scoringParametersUrl =
    <?= json_encode(base_url('api/admin/evaluation/parameters/')) ?>;

const scoringSubmitUrl =
    <?= json_encode(base_url('api/admin/evaluation/submit')) ?>;

const logoutUrl =
    <?= json_encode(base_url('api/logout')) ?>;

const loginUrl =
    <?= json_encode(base_url('login')) ?>;
    const adminUdyamUrl = <?= json_encode(base_url('api/admin/udyam')) ?>;
const adminUdyamStatusUrl = <?= json_encode(base_url('api/admin/udyam/status')) ?>;
const udyamCertificateUrl = <?= json_encode(base_url('api/udyam/certificate/')) ?>;
const adminAuditLogsUrl = <?= json_encode(base_url('api/admin/audit-logs')) ?>;

let currentReviewApplicationId = null;
let decisionInProgress = false;
let currentScoringParameters = [];
let scoringInProgress = false;


// ===============================
// SIDEBAR
// ===============================

document.getElementById('sidebar-toggle')?.addEventListener('click', function() {

    document.querySelector('.sidebar')?.classList.toggle('collapsed');

    this.classList.toggle('active');

});


// ===============================
// HTML ESCAPE
// ===============================

function escapeHtml(value) {

    return String(value ?? '').replace(/[&<>"']/g, function(char) {

        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];

    });

}


// ===============================
// LOAD APPLICATIONS
// ===============================

async function loadApplications() {

    const table = document.getElementById('applications-table');
    const message = document.getElementById('dashboard-message');

    table.innerHTML = `
        <tr>
            <td colspan="7" style="text-align:center;">
                Loading applications...
            </td>
        </tr>
    `;

    message.textContent = '';

    try {

        const response = await fetch(adminApplicationsUrl, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (!response.ok || !data.status) {
            throw new Error(data.message || 'Unable to load applications.');
        }

        const applications = data.applications || [];

        document.getElementById('total-applications').textContent =
            data.total ?? applications.length;

        document.getElementById('under-review').textContent =
            applications.filter(app =>
                ['submitted', 'under review', 'in review', 'under_review']
                    .includes(String(app.status || '').toLowerCase())
            ).length;

        document.getElementById('active-verifications').textContent =
            applications.filter(app =>
                ['approved', 'verified', 'certified']
                    .includes(String(app.status || '').toLowerCase())
            ).length;

        const revenue = Number(data.total_revenue || 0);
        document.getElementById('total-paid').textContent =
    data.total_paid ?? 0;

document.getElementById('total-pending').textContent =
    data.total_pending ?? 0;

document.getElementById('assessment-revenue').textContent =
    '\u20B9' + revenue.toLocaleString('en-IN', {
        maximumFractionDigits: 2
    });
    // Render Payment History
const paymentTable = document.getElementById('payment-history-table');
const paymentRecords = data.payment_history || applications;

if (paymentRecords.length === 0) {
    paymentTable.innerHTML = `
        <tr>
            <td colspan="6" style="text-align:center;">
                No payment records found.
            </td>
        </tr>
    `;
} else {
    paymentTable.innerHTML = paymentRecords.map(app => {

        const amount = app.payment_amount !== null &&
                       app.payment_amount !== ''
            ? Number(app.payment_amount)
            : null;

        const currency = app.payment_currency || 'INR';

        const formattedAmount = amount !== null && Number.isFinite(amount)
            ? (currency === 'INR' ? '₹' : currency + ' ') +
              amount.toLocaleString('en-IN', {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2
              })
            : '—';

        const paymentDate = app.paid_at
            ? new Date(app.paid_at.replace(' ', 'T')).toLocaleString('en-IN')
            : '—';

        return `
            <tr>
                <td>${escapeHtml(app.company_name || 'N/A')}</td>

                <td>${escapeHtml(app.application_number || 'N/A')}</td>

                <td>${formattedAmount}</td>

                <td>${escapeHtml(app.payment_status || 'Pending')}</td>

                <td>${escapeHtml(app.razorpay_payment_id || '—')}</td>

                <td>${escapeHtml(paymentDate)}</td>
            </tr>
        `;
    }).join('');
}

        if (applications.length === 0) {
            table.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center;">
                        No applications found.
                    </td>
                </tr>
            `;
            return;
        }

        table.innerHTML = applications.map(app => {

            const selectedName = app.assigned_evaluator || '';

            const canGenerateCertificate =
    String(app.status || '').toLowerCase() === 'approved' &&
    String(app.payment_status || '').toLowerCase() === 'paid' &&
    String(app.evaluation_status || '').toLowerCase() === 'approved' &&
    !!app.verification_id;

const certificateGenerated =
    canGenerateCertificate &&
    !!app.certificate_issued_at &&
    !!app.certificate_path;

            return `
                <tr>

                    <td>
                        ${escapeHtml(app.company_name || 'Company #' + (app.company_id || 'N/A'))}
                    </td>

                    <td>
                        ${escapeHtml(app.application_number || 'N/A')}
                    </td>

                    <td>
                        ${escapeHtml(app.assessment_type || 'N/A')}
                    </td>

                    <td>
                        <span class="badge badge-new">
                            ${escapeHtml(app.status || 'Submitted')}
                        </span>
                    </td>

                    <td>
                        ${escapeHtml(app.payment_status || 'Pending')}
                    </td>

                    <td>
                        <select class="evaluator-select"
                                data-id="${Number(app.id)}"
                                style="padding:7px;width:130px;">

                            <option value="">Select Member</option>

                            <option value="Anshul" ${selectedName === 'Anshul' ? 'selected' : ''}>
                                Anshul
                            </option>

                            <option value="Madhur" ${selectedName === 'Madhur' ? 'selected' : ''}>
                                Madhur
                            </option>

                            <option value="Aryan" ${selectedName === 'Aryan' ? 'selected' : ''}>
                                Aryan
                            </option>

                        </select>

                        <button type="button"
                                class="btn btn-primary btn-sm save-evaluator"
                                data-id="${Number(app.id)}"
                                style="margin-top:5px;">
                            Save Assignment
                        </button>
                    </td>

                    <td>
    <button
        type="button"
        class="btn btn-primary btn-sm view-application"
        data-id="${Number(app.id)}">
        View
    </button>

    ${
        certificateGenerated
        ? `
            <a href="${certificateDownloadUrl}${encodeURIComponent(app.verification_id)}"
               class="btn btn-primary btn-sm"
               style="margin-top:5px;display:inline-block;">
                Download Certificate
            </a>
          `
        : canGenerateCertificate
        ? `
            <a href="${certificateGenerateUrl}${encodeURIComponent(app.verification_id)}"
               class="btn btn-primary btn-sm"
               style="margin-top:5px;display:inline-block;">
                Generate Certificate
            </a>
          `
        : ''
    }
</td>

                </tr>
            `;
        }).join('');

    } catch (error) {

        table.innerHTML = `
            <tr>
                <td colspan="7" style="text-align:center;color:#b91c1c;">
                    Failed to load applications.
                </td>
            </tr>
        `;

        message.textContent = error.message;
    }
}
document.getElementById('applications-table')
    .addEventListener('click', async function(event) {

        const button = event.target.closest('.save-evaluator');

        if (!button) {
            return;
        }

        const applicationId = button.dataset.id;

        const dropdown = document.querySelector(
            `.evaluator-select[data-id="${applicationId}"]`
        );

        const evaluatorName = dropdown.value;

        if (!evaluatorName) {
            alert('Please select a team member first.');
            return;
        }

        button.disabled = true;
        button.textContent = 'Saving...';

        try {

            const response = await fetch(
                <?= json_encode(base_url('api/admin/assign-evaluator')) ?>,
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'Accept': 'application/json'
                    },
                    body: new URLSearchParams({
                        application_id: applicationId,
                        evaluator_name: evaluatorName
                    })
                }
            );

            const data = await response.json();

            if (!response.ok || !data.status) {
                throw new Error(data.message || 'Assignment failed.');
            }

            alert(data.message);

            await loadApplications();

        } catch (error) {

            alert(error.message);

            button.disabled = false;
            button.textContent = 'Save Assignment';

        }

    });


// ===============================
// VIEW BUTTON
// ===============================

document.getElementById('applications-table').addEventListener('click', function(event) {

    const button = event.target.closest('.view-application');

    if (!button) {
        return;
    }

    openReview(button.dataset.id);

});


// ===============================
// LOAD EVALUATION DETAILS
// ===============================
// ===============================
// OPEN APPLICATION
// ===============================

async function openReview(applicationId) {

    currentReviewApplicationId = Number(applicationId);

    const modal = document.getElementById('review-modal');
    const loading = document.getElementById('review-loading');

    modal.classList.add('active');

    loading.style.display = 'block';
    loading.textContent = 'Loading application details...';

    document.getElementById('review-content').style.display = 'none';
    document.getElementById('scoring-content').style.display = 'none';

    try {

        const response = await fetch(adminApplicationsUrl, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (!response.ok || !data.status) {
            throw new Error(data.message || 'Unable to load application.');
        }

        const application = (data.applications || []).find(
            item => Number(item.id) === Number(applicationId)
        );

        if (!application) {
            throw new Error('Application not found.');
        }

        // Already evaluated application
        if (
            application.evaluation_status !== null &&
            application.evaluation_status !== undefined &&
            String(application.evaluation_status).trim() !== ''
        ) {

            await loadExistingReview(applicationId);
            return;

        }

        // Paid application without evaluation
        if (
            String(application.payment_status || '').toLowerCase() === 'paid'
        ) {

            await loadScoringForm(application);
            return;

        }

        // Payment pending
        loading.textContent =
            'Payment Pending. Evaluation can start only after successful payment.';

    } catch (error) {

        loading.style.display = 'block';
        loading.textContent = error.message;

    }

}

async function loadExistingReview(applicationId) {

    currentReviewApplicationId = Number(applicationId);

    document.getElementById('review-modal').classList.add('active');

    document.getElementById('review-loading').style.display = 'block';

    document.getElementById('review-loading').textContent =
        'Loading evaluation details...';

    document.getElementById('review-content').style.display = 'none';
    document.getElementById('scoring-content').style.display = 'none';

    document.getElementById('review-company').textContent = 'Loading...';

    try {

        const response = await fetch(reviewUrl + applicationId, {

            method: 'GET',

            credentials: 'same-origin',

            headers: {
                'Accept': 'application/json'
            }

        });

        const data = await response.json();

        if (!response.ok || !data.status) {

            throw new Error(data.message || 'Evaluation not found.');

        }


        const evaluation = data.evaluation;

        const scores = data.scores || [];


        // Company

        document.getElementById('review-company').textContent =
            evaluation.company_name || 'N/A';


        // Application Number

        document.getElementById('review-app-number').textContent =
            evaluation.application_number || 'N/A';


        // Evaluator

        document.getElementById('review-evaluator').textContent =
            evaluation.evaluator_name || 'N/A';


        // Evaluation Status

        document.getElementById('review-status').textContent =
            evaluation.evaluation_status || 'N/A';


        // Total Score

        document.getElementById('review-score').textContent =
            Number(evaluation.total_score || 0).toFixed(2);


        // Evaluator Comments

        document.getElementById('review-comments').textContent =
            evaluation.comments || 'No remarks provided.';


        // Admin Remarks

        document.getElementById('admin-remarks').value =
            evaluation.admin_remarks || '';


        // Parameter Scores

        const scoreTable = document.getElementById('review-scores');

        if (scores.length === 0) {

            scoreTable.innerHTML = `
                <tr>
                    <td colspan="4" style="text-align:center;">
                        No parameter scores found.
                    </td>
                </tr>
            `;

        } else {

            scoreTable.innerHTML = scores.map(item => `

                <tr>

                    <td>
                        ${escapeHtml(item.parameter_name)}
                    </td>

                    <td>
                        ${escapeHtml(item.weight)}%
                    </td>

                    <td>
                        ${escapeHtml(item.score)} / 10
                    </td>

                    <td>
                        ${escapeHtml(item.weighted_score)}
                    </td>

                </tr>

            `).join('');

        }


        // Disable buttons if already reviewed

        const alreadyReviewed = ['Approved', 'Rejected']
            .includes(evaluation.evaluation_status);


        document.getElementById('approve-button').disabled =
            alreadyReviewed;

        document.getElementById('reject-button').disabled =
            alreadyReviewed;

        document.getElementById('admin-remarks').disabled =
            alreadyReviewed;


        if (alreadyReviewed) {

            document.getElementById('approve-button').textContent =
                'Already Reviewed';

            document.getElementById('reject-button').style.display =
                'none';

        } else {

            document.getElementById('approve-button').textContent =
                'Approve';

            document.getElementById('reject-button').style.display =
                'inline-block';

        }


        document.getElementById('review-loading').style.display = 'none';

        document.getElementById('review-content').style.display = 'block';


    } catch (error) {

        document.getElementById('review-loading').textContent =
            error.message;

        document.getElementById('review-company').textContent =
            'Evaluation Details';

    }

}
// ===============================
// LOAD ADMIN SCORING FORM
// ===============================

async function loadScoringForm(application) {

    const loading = document.getElementById('review-loading');

    loading.style.display = 'block';
    loading.textContent = 'Loading scoring parameters...';

    document.getElementById('review-content').style.display = 'none';
    document.getElementById('scoring-content').style.display = 'none';

    try {

        const response = await fetch(
            scoringParametersUrl + application.id,
            {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const data = await response.json();

        if (!response.ok || !data.status) {
            throw new Error(data.message || 'Unable to load scoring parameters.');
        }

        currentScoringParameters = data.parameters || [];

        if (currentScoringParameters.length !== 9) {
            throw new Error('Expected 9 active evaluation parameters.');
        }

        document.getElementById('scoring-app-number').textContent =
            application.application_number || 'N/A';

        document.getElementById('scoring-company').textContent =
            application.company_name || 'N/A';

        document.getElementById('scoring-payment').textContent =
            application.payment_status || 'N/A';

        document.getElementById('scoring-comments').value = '';

        document.getElementById('scoring-message').textContent = '';

        document.getElementById('submit-scoring-button').disabled = false;

        const container = document.getElementById('scoring-parameters');

        container.innerHTML = currentScoringParameters.map(parameter => `

            <div style="
                background:#ffffff;
                border:1px solid #e2e8f0;
                border-radius:10px;
                padding:15px;
                margin-bottom:12px;
            ">

                <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    gap:15px;
                    margin-bottom:10px;
                ">

                    <strong>${escapeHtml(parameter.parameter_name)}</strong>

                    <span style="color:#64748b;">
                        Weight: ${escapeHtml(parameter.weight)}%
                    </span>

                </div>

                <label style="display:block;margin-bottom:6px;">
                    Score (0–10)
                </label>

                <input
                    type="number"
                    class="form-control scoring-input"
                    data-parameter-id="${Number(parameter.id)}"
                    data-weight="${Number(parameter.weight)}"
                    min="0"
                    max="10"
                    step="0.1"
                    placeholder="Enter score between 0 and 10"
                    oninput="calculateScoringTotal()"
                >

            </div>

        `).join('');

        calculateScoringTotal();

        loading.style.display = 'none';

        document.getElementById('scoring-content').style.display = 'block';

    } catch (error) {

        loading.style.display = 'block';
        loading.textContent = error.message;

    }

}


// ===============================
// CALCULATE WEIGHTED TRUST SCORE
// ===============================

function calculateScoringTotal() {

    const inputs = document.querySelectorAll('.scoring-input');

    let total = 0;

    inputs.forEach(input => {

        const score = Number(input.value || 0);
        const weight = Number(input.dataset.weight || 0);

        total += (score / 10) * weight;

    });

    document.getElementById('calculated-total').textContent =
        total.toFixed(2);

    return total;

}


// ===============================
// SUBMIT ADMIN EVALUATION
// ===============================

async function submitScoring() {

    if (!currentReviewApplicationId || scoringInProgress) {
        return;
    }

    const inputs = document.querySelectorAll('.scoring-input');

    const scores = [];

    for (const input of inputs) {

        const value = input.value.trim();

        if (value === '') {

            alert('Please enter scores for all 9 parameters.');
            input.focus();
            return;

        }

        const score = Number(value);

        if (!Number.isFinite(score) || score < 0 || score > 10) {

            alert('Every score must be between 0 and 10.');
            input.focus();
            return;

        }

        scores.push({

            parameter_id: Number(input.dataset.parameterId),

            score: score

        });

    }

    if (scores.length !== 9) {

        alert('Exactly 9 parameter scores are required.');
        return;

    }

    const button = document.getElementById('submit-scoring-button');

    const message = document.getElementById('scoring-message');

    scoringInProgress = true;

    button.disabled = true;
    button.textContent = 'Submitting...';

    message.textContent = '';

    try {

        const response = await fetch(scoringSubmitUrl, {

            method: 'POST',

            credentials: 'same-origin',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },

            body: JSON.stringify({

                application_id: currentReviewApplicationId,

                scores: scores,

                comments: document.getElementById('scoring-comments').value.trim()

            })

        });

        const data = await response.json();

        if (!response.ok || !data.status) {

            throw new Error(data.message || 'Evaluation submission failed.');

        }

        message.style.color = 'green';
        message.textContent = 'Evaluation submitted successfully!';

        await loadApplications();

        const submittedApplicationId = currentReviewApplicationId;

        scoringInProgress = false;

        await openReview(submittedApplicationId);

    } catch (error) {

        message.style.color = 'red';
        message.textContent = error.message;

        button.disabled = false;
        button.textContent = 'Submit Evaluation';

        scoringInProgress = false;

    }

}


// ===============================
// CLOSE REVIEW MODAL
// ===============================

function closeReview() {

    document.getElementById('review-modal').classList.remove('active');

    currentReviewApplicationId = null;

    decisionInProgress = false;

}


// ===============================
// APPROVE / REJECT API
// ===============================

async function submitDecision(decision) {

    if (!currentReviewApplicationId || decisionInProgress) {
        return;
    }

    const remarks = document.getElementById('admin-remarks').value.trim();


    const confirmed = confirm(
        'Are you sure you want to ' + decision + ' this application?'
    );

    if (!confirmed) {
        return;
    }


    decisionInProgress = true;

    const approveButton = document.getElementById('approve-button');

    const rejectButton = document.getElementById('reject-button');

    approveButton.disabled = true;

    rejectButton.disabled = true;


    try {

        const response = await fetch(decisionUrl, {

            method: 'POST',

            credentials: 'same-origin',

            headers: {

                'Content-Type': 'application/json',

                'Accept': 'application/json'

            },

            body: JSON.stringify({

                application_id: currentReviewApplicationId,

                decision: decision,

                admin_remarks: remarks

            })

        });


        const data = await response.json();


        if (!response.ok || !data.status) {

            throw new Error(data.message || 'Unable to update decision.');

        }


        alert(data.message || 'Decision updated successfully.');


        closeReview();

        loadApplications();


    } catch (error) {

        alert(error.message);

        approveButton.disabled = false;

        rejectButton.disabled = false;

    } finally {

        decisionInProgress = false;

    }

}


// ===============================
// APPROVE
// ===============================

function approveReview() {

    submitDecision('Approved');

}


// ===============================
// REJECT
// ===============================

function rejectReview() {

    submitDecision('Rejected');

}
// ===============================
// UDYAM REGISTRATION VERIFICATION
// ===============================

async function loadUdyamRegistrations() {

    const table = document.getElementById('udyam-admin-table');
    const message = document.getElementById('udyam-admin-message');

    table.innerHTML = `
        <tr>
            <td colspan="7" style="text-align:center;">
                Loading...
            </td>
        </tr>
    `;

    try {

        const response = await fetch(adminUdyamUrl, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();

        if (!response.ok || result.status === false) {
            throw new Error(result.message || 'Unable to load registrations.');
        }

        table.innerHTML = '';

        const registrations = result.data || [];

        if (registrations.length === 0) {
            table.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center;">
                        No Udyam registrations submitted yet.
                    </td>
                </tr>
            `;
            return;
        }

        registrations.forEach(registration => {

            const row = document.createElement('tr');

            function addCell(value) {
                const cell = document.createElement('td');
                cell.textContent = value || '-';
                row.appendChild(cell);
                return cell;
            }

            addCell(registration.company_name);
            addCell(registration.udyam_number);
            addCell(registration.msme_category);
            addCell(registration.verification_status);

            const certificateCell = document.createElement('td');

            if (registration.certificate_file_path) {

                const link = document.createElement('a');

                link.href = udyamCertificateUrl +
                    encodeURIComponent(registration.id);

                link.textContent = 'View Certificate';
                link.target = '_blank';
                link.rel = 'noopener';

                certificateCell.appendChild(link);

            } else {
                certificateCell.textContent = 'Not Available';
            }

            row.appendChild(certificateCell);

            // Move certificate column before status
            row.insertBefore(certificateCell, row.children[3]);

            addCell(registration.admin_remarks);

            const actionsCell = document.createElement('td');

            if (registration.verification_status !== 'Verified') {

                const verifyButton = document.createElement('button');
                verifyButton.type = 'button';
                verifyButton.textContent = 'Verify';
                verifyButton.className = 'btn btn-primary';

                verifyButton.addEventListener('click', () => {
                    updateUdyamStatus(registration.id, 'Verified');
                });

                actionsCell.appendChild(verifyButton);
            }

            if (registration.verification_status !== 'Rejected') {

                const rejectButton = document.createElement('button');
                rejectButton.type = 'button';
                rejectButton.textContent = 'Reject';
                rejectButton.className = 'btn btn-danger';
                rejectButton.style.marginLeft = '5px';

                rejectButton.addEventListener('click', () => {

                    const remarks = prompt('Enter reason for rejection:');

                    if (remarks === null || !remarks.trim()) {
                        alert('Please enter a rejection reason.');
                        return;
                    }

                    updateUdyamStatus(
                        registration.id,
                        'Rejected',
                        remarks.trim()
                    );
                });

                actionsCell.appendChild(rejectButton);
            }

            row.appendChild(actionsCell);
            table.appendChild(row);

        });

        message.textContent = '';

    } catch (error) {

        console.error('Udyam loading error:', error);

        message.textContent = error.message;

        table.innerHTML = `
            <tr>
                <td colspan="7" style="text-align:center;">
                    Unable to load Udyam registrations.
                </td>
            </tr>
        `;
    }
}


// Update Udyam verification status

async function updateUdyamStatus(id, status, remarks = '') {

    const message = document.getElementById('udyam-admin-message');

    const formData = new FormData();

    formData.append('id', id);
    formData.append('verification_status', status);
    formData.append('admin_remarks', remarks);

    const csrfInput = document.querySelector(
        '#udyam-admin-csrf input[type="hidden"]'
    );

    if (csrfInput) {
        formData.append(csrfInput.name, csrfInput.value);
    }

    try {

        const response = await fetch(adminUdyamStatusUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();

        if (!response.ok || result.status === false) {
            throw new Error(result.message || 'Status update failed.');
        }

        message.textContent = result.message ||
            'Udyam status updated successfully.';

        await loadUdyamRegistrations();

    } catch (error) {

        console.error('Udyam update error:', error);
        message.textContent = error.message;
    }
}


// Refresh Udyam registrations
// ===============================
// ADMIN AUDIT LOGS
// ===============================

async function loadAuditLogs() {

    const table = document.getElementById('admin-audit-logs-table');

    if (!table) return;

    table.innerHTML = `
        <tr>
            <td colspan="6" style="text-align:center;">
                Loading activity logs...
            </td>
        </tr>
    `;

    try {

        const response = await fetch(adminAuditLogsUrl, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();

        if (!response.ok || result.status === false) {
            throw new Error(result.message || 'Unable to load audit logs.');
        }

        const logs = result.data || [];

        table.innerHTML = '';

        if (logs.length === 0) {
            table.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align:center;">
                        No admin activities recorded yet.
                    </td>
                </tr>
            `;
            return;
        }

        logs.forEach(log => {

            const row = document.createElement('tr');

            const entity = (log.entity_type || '—') +
                (log.entity_id ? ' #' + log.entity_id : '');

            const date = log.created_at
                ? new Date(log.created_at.replace(' ', 'T')).toLocaleString('en-IN')
                : '—';

            const values = [
                log.admin_name || '—',
                log.action || '—',
                entity,
                log.description || '—',
                log.ip_address || '—',
                date
            ];

            values.forEach(value => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });

            table.appendChild(row);
        });

    } catch (error) {

        console.error('Audit logs error:', error);

        table.innerHTML = `
            <tr>
                <td colspan="6" style="text-align:center;">
                    Unable to load activity logs.
                </td>
            </tr>
        `;
    }
}

document.getElementById('refresh-udyam')?.addEventListener(
    'click',
    loadUdyamRegistrations
);
document.getElementById('refresh-audit-logs')?.addEventListener(
    'click',
    loadAuditLogs
);
// ===============================
// REFRESH
// ===============================

document.getElementById('refresh-applications')?.addEventListener(
    'click',
    loadApplications
);


// ===============================
// LOGOUT
// ===============================

document.getElementById('btn-logout')?.addEventListener('click', async function() {

    try {

        await fetch(logoutUrl, {

            method: 'POST',

            credentials: 'same-origin'

        });

    } finally {

        window.location.href = loginUrl;

    }

});


// ===============================
// INITIAL LOAD
// ===============================

document.addEventListener('DOMContentLoaded', () => {
    loadApplications();
    loadUdyamRegistrations();
    loadAuditLogs();
});
</script>

</body>
</html>