<?php
$isPaid = !empty($isPaid);

$verificationUrl = (
    isset($verificationUrl) && is_string($verificationUrl)
) ? $verificationUrl : base_url('verify');

$certificateStatus = $certificateStatus ?? 'Not Issued';
$verificationStatus = $verificationStatus ?? 'Not Issued';
$paymentStatus = $paymentStatus ?? 'Unpaid';
$approvalStatus = $approvalStatus ?? 'Awaiting';
$finalScore = $finalScore ?? '-- / 100';
$verificationId = $verificationId ?? null;
$issueDate = $issueDate ?? null;
$qrStatus = $qrStatus ?? 'Not Available';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Certificate & QR Verification | Credence</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

<div class="app-wrapper active" id="app-wrapper">

    <!-- HEADER -->
    <header class="navbar">

        <button id="sidebar-toggle" class="hamburger-btn">
            <span class="bar bar1"></span>
            <span class="bar bar2"></span>
            <span class="bar bar3"></span>
        </button>

        <a href="<?= base_url('dashboard') ?>" class="brand-logo">
            <img src="<?= base_url('images/logo.png') ?>" alt="Credence" style="height:42px;">

            <div>
                <div class="brand-title">Tech Due-Diligence & Trust Score</div>
                <span class="brand-sub">Verification & Assessment Platform</span>
            </div>
        </a>

        <div class="nav-controls">

            <div class="nav-user-info">
                <div class="nav-user-avatar">
                    <?= esc($userInitials ?? 'U') ?>
                </div>

                <span><?= esc($userName ?? 'User') ?></span>
            </div>

            <button class="nav-logout-btn" id="btn-logout">
                Logout
            </button>

        </div>

    </header>

    <div class="app-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="role-nav role-startup">

                <div class="sidebar-title">Startup Portal</div>

                <a class="nav-link" href="<?= base_url('dashboard') ?>">
                    Dashboard & Status
                </a>

                <a class="nav-link" href="<?= base_url('profile') ?>">
                    Company Profile
                </a>

                <a class="nav-link" href="<?= base_url('documents') ?>">
                    Document Manager
                </a>

                <a class="nav-link" href="<?= base_url('apply') ?>">
                    Assessment Application
                </a>

                <div style="margin-top:15px;padding-top:12px;border-top:1px solid var(--light-border);">

                    <div class="sidebar-title">Assessment Workflow</div>

                    <a class="nav-link" href="<?= base_url('evaluator-assignment') ?>">
                        Evaluator Assignment
                        <span style="margin-left:auto;">
                            <?= $isPaid ? '✓' : '🔒' ?>
                        </span>
                    </a>

                    <a class="nav-link" href="<?= base_url('evaluation-scoring') ?>">
                        Evaluation & Scoring
                        <span style="margin-left:auto;">
                            <?= $isPaid ? '✓' : '🔒' ?>
                        </span>
                    </a>

                    <a class="nav-link" href="<?= base_url('credence-review') ?>">
                        Credence Review
                        <span style="margin-left:auto;">
                            <?= $isPaid ? '✓' : '🔒' ?>
                        </span>
                    </a>

                    <a class="nav-link active" href="<?= base_url('certificate-verification') ?>">
                        Certificate & QR Verification
                        <span style="margin-left:auto;">
                            <?= $isPaid ? '✓' : '🔒' ?>
                        </span>
                    </a>

                </div>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <div class="page-header">

                <h1 class="page-title">
                    Certificate & QR Verification
                </h1>

                <p class="page-desc">
                    View your Credence assessment certificate, trust score
                    and public verification details.
                </p>

            </div>

            <!-- WORKFLOW PROGRESS -->
            <div class="workflow-wizard">

                <div class="workflow-wizard-title">
                    Assessment Workflow Progress
                </div>

                <div class="wizard-steps-8">

                    <?php
                    $steps = [
                        'Registration',
                        'Company Profile',
                        'Documents',
                        'Assessment Application',
                        'Evaluator Assignment',
                        'Evaluation & Scoring',
                        'Credence Review',
                        'Certificate & QR'
                    ];
                    ?>

                    <?php foreach ($steps as $index => $step): ?>

                        <?php
                        $number = $index + 1;

                        $class = $number <= 7
                            ? 'completed'
                            : 'active';

                        $circle = $number <= 7 ? '✓' : $number;
                        ?>

                        <div class="wizard-step-8 <?= $class ?>"
                             data-step="<?= $number ?>">

                            <div class="step-8-circle">
                                <?= $circle ?>
                            </div>

                            <div class="step-8-label">
                                <?= esc($step) ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

            <!-- CERTIFICATE CONTENT -->
            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">
                        Certificate & Verification Details
                    </h3>

                </div>

                <?php if (!$isPaid): ?>

                    <div style="text-align:center;padding:45px 20px;">

                        <div style="font-size:48px;">🔒</div>

                        <h2>Certificate Section Locked</h2>

                        <p>
                            Complete your assessment application payment
                            to access the certificate and verification section.
                        </p>

                        <a href="<?= base_url('apply') ?>" class="btn btn-primary">
                            Go to Assessment Application
                        </a>

                    </div>

                <?php else: ?>

                    <div style="margin-bottom:20px;">

                        <span class="badge badge-active">
                            Payment Verified
                        </span>

                    </div>

                    <!-- STATUS CARDS -->
                    <div class="metrics-grid">

                        <div class="metric-card">

                            <div class="metric-icon">📜</div>

                            <div>
                                <div class="metric-val">
                                    <?= esc($certificateStatus) ?>
                                </div>

                                <div class="metric-label">
                                    Certificate Status
                                </div>
                            </div>

                        </div>

                        <div class="metric-card">

                            <div class="metric-icon">🛡️</div>

                            <div>
                                <div class="metric-val">
                                    <?= esc($verificationStatus) ?>
                                </div>

                                <div class="metric-label">
                                    Verification Status
                                </div>
                            </div>

                        </div>

                        <div class="metric-card">

                            <div class="metric-icon">🏆</div>

                            <div>
                                <div class="metric-val">
                                    <?= esc($finalScore) ?>
                                </div>

                                <div class="metric-label">
                                    Final Trust Score
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- CERTIFICATE INFORMATION -->
                    <h3 style="margin-top:30px;margin-bottom:15px;">
                        Certificate Information
                    </h3>

                    <div class="table-responsive">

                        <table class="custom-table">

                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Certificate Details</th>
                                    <th>Current Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td>Payment Status</td>
                                    <td><?= esc($paymentStatus) ?></td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>Approval Status</td>
                                    <td><?= esc($approvalStatus) ?></td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>Verification ID</td>
                                    <td>
                                        <?= esc($verificationId ?? 'Not Available') ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>Certificate Issue Date</td>
                                    <td>
                                        <?php if (!empty($issueDate)): ?>
                                            <?= esc(date('d M Y', strtotime($issueDate))) ?>
                                        <?php else: ?>
                                            Not Issued
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>5</td>
                                    <td>QR Code Status</td>
                                    <td><?= esc($qrStatus) ?></td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <!-- QR CODE -->
                    <?php if (!empty($isCertificateGenerated)): ?>

                        <div style="margin-top:30px;" class="card">

                            <div class="card-header">

                                <h3 class="card-title">
                                    Certificate QR Code
                                </h3>

                            </div>

                            <div style="text-align:center;padding:25px 15px;">

                                <?php if (!empty($qrImageData)): ?>

                                    <img
                                        src="<?= esc($qrImageData) ?>"
                                        alt="Certificate QR Code"
                                        style="width:190px;max-width:100%;padding:10px;border:1px solid #e2e8f0;border-radius:10px;"
                                    >

                                <?php else: ?>

                                    <p>QR image is currently unavailable.</p>

                                <?php endif; ?>

                                <p style="margin-top:15px;color:#64748b;">
                                    Scan the QR code to verify this certificate.
                                </p>

                                <div style="margin-top:20px;">

                                    <?php if (!empty($downloadUrl)): ?>

                                        <a href="<?= esc($downloadUrl) ?>"
                                           class="btn btn-primary">

                                            Download Certificate PDF

                                        </a>

                                    <?php endif; ?>

                                    <a href="<?= esc($verificationUrl) ?>"
                                       class="btn btn-secondary"
                                       target="_blank">

                                        Public Verification

                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php else: ?>

                        <div class="card" style="margin-top:25px;padding:25px;">

                            <h3>Certificate Not Generated</h3>

                            <p>
                                Your certificate has not been generated yet.
                                Please wait for the required approval and
                                certificate generation.
                            </p>

                        </div>

                    <?php endif; ?>

                <?php endif; ?>

            </div>

        </main>

    </div>

</div>

<!-- SIDEBAR AND LOGOUT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('sidebar-toggle')?.addEventListener('click', function () {

        document.querySelector('.sidebar')?.classList.toggle('collapsed');

        this.classList.toggle('active');

    });

    document.getElementById('btn-logout')?.addEventListener('click', async function () {

        try {

            await fetch('<?= base_url('api/logout') ?>', {
                method: 'POST',
                credentials: 'same-origin'
            });

        } catch (error) {

            console.error('Logout failed:', error);

        }

        window.location.href = '<?= base_url('login') ?>';

    });

});
</script>

</body>
</html>