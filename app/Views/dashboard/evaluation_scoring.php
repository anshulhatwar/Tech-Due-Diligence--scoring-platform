<?php
$isPaid = !empty($isPaid);

$evaluatorName = $evaluatorName ?? 'Not Assigned Yet';
$evaluationStatus = $evaluationStatus ?? 'Not Started';
$finalScore = $finalScore ?? '-- / 100';
$applicationNumber = $applicationNumber ?? null;
$evaluationComments = $evaluationComments ?? null;
$evaluationParameters = $evaluationParameters ?? [];

$isAssigned = $evaluatorName !== 'Not Assigned Yet';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Evaluation & Scoring — Credence</title>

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

            <button class="nav-logout-btn" id="btn-logout">Logout</button>

        </div>

    </header>

    <div class="app-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="role-nav role-startup">

                <div class="sidebar-title">Startup Portal</div>

                <a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard & Status</a>
                <a class="nav-link" href="<?= base_url('profile') ?>">Company Profile</a>
                <a class="nav-link" href="<?= base_url('documents') ?>">Document Manager</a>
                <a class="nav-link" href="<?= base_url('apply') ?>">Assessment Application</a>

                <div style="margin-top:15px;padding-top:12px;border-top:1px solid var(--light-border);">

                    <div class="sidebar-title">Assessment Workflow</div>

                    <a class="nav-link" href="<?= base_url('evaluator-assignment') ?>">
                        Evaluator Assignment
                        <span style="margin-left:auto;">
                            <?= $isAssigned ? '✓' : '🔒' ?>
                        </span>
                    </a>

                    <a class="nav-link active" href="<?= base_url('evaluation-scoring') ?>">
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

                    <a class="nav-link" href="<?= base_url('certificate-verification') ?>">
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

                <h1 class="page-title">Evaluation & Scoring</h1>

                <p class="page-desc">
                    Track your company's evaluation progress and assessment scores.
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

                        if ($number <= 4) {
                            $class = 'completed';
                            $circle = '✓';
                        } elseif ($number === 5 && $isAssigned) {
                            $class = 'completed';
                            $circle = '✓';
                        } elseif ($number === 6) {
                            $class = 'active';
                            $circle = $number;
                        } else {
                            $class = 'locked';
                            $circle = $number;
                        }
                        ?>

                        <div class="wizard-step-8 <?= $class ?>" data-step="<?= $number ?>">
                            <div class="step-8-circle"><?= $circle ?></div>
                            <div class="step-8-label"><?= esc($step) ?></div>
                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

            <!-- EVALUATION CONTENT -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Evaluation Details</h3>
                </div>

                <?php if (!$isPaid): ?>

                    <div style="text-align:center;padding:45px 20px;">

                        <div style="font-size:48px;">🔒</div>

                        <h2>Evaluation & Scoring Locked</h2>

                        <p>
                            Complete your assessment application payment
                            to unlock the Evaluation & Scoring section.
                        </p>

                        <a href="<?= base_url('apply') ?>" class="btn btn-primary">
                            Go to Assessment Application
                        </a>

                    </div>

                <?php else: ?>

                    <div style="margin-bottom:20px;">
                        <span class="badge badge-active">Payment Verified</span>
                    </div>

                    <div class="metrics-grid">

                        <div class="metric-card">
                            <div class="metric-icon">📋</div>
                            <div>
                                <div class="metric-val">
                                    <?= esc($applicationNumber ?? 'N/A') ?>
                                </div>
                                <div class="metric-label">Application Number</div>
                            </div>
                        </div>

                        <div class="metric-card">
                            <div class="metric-icon">👤</div>
                            <div>
                                <div class="metric-val">
                                    <?= esc($evaluatorName) ?>
                                </div>
                                <div class="metric-label">Assigned Evaluator</div>
                            </div>
                        </div>

                        <div class="metric-card">
                            <div class="metric-icon">📊</div>
                            <div>
                                <div class="metric-val">
                                    <?= esc($evaluationStatus) ?>
                                </div>
                                <div class="metric-label">Evaluation Status</div>
                            </div>
                        </div>

                        <div class="metric-card">
                            <div class="metric-icon">⭐</div>
                            <div>
                                <div class="metric-val">
                                    <?= esc($finalScore) ?>
                                </div>
                                <div class="metric-label">Final Trust Score</div>
                            </div>
                        </div>

                    </div>

                    <h3 style="margin-top:30px;margin-bottom:15px;">
                        Evaluation Parameters & Scores
                    </h3>

                    <div class="table-responsive">

                        <table class="custom-table">

                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Evaluation Parameter</th>
                                    <th>Weight</th>
                                    <th>Score (0–10)</th>
                                    <th>Weighted Score</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($evaluationParameters)): ?>

                                    <?php foreach ($evaluationParameters as $index => $parameter): ?>

                                        <?php
                                        $score = $parameter['score'] ?? null;
                                        $weightedScore = $parameter['weighted_score'] ?? null;

                                        $hasScore = $score !== null && $score !== '';
                                        $hasWeightedScore = $weightedScore !== null && $weightedScore !== '';
                                        ?>

                                        <tr>

                                            <td><?= $index + 1 ?></td>

                                            <td>
                                                <?= esc($parameter['parameter_name'] ?? 'N/A') ?>
                                            </td>

                                            <td>
                                                <?= esc($parameter['weight'] ?? 0) ?>%
                                            </td>

                                            <td>
                                                <?= $hasScore ? esc($score) : 'Pending' ?>
                                            </td>

                                            <td>
                                                <?= $hasWeightedScore ? esc($weightedScore) : 'Pending' ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" style="text-align:center;padding:25px;">
                                            No evaluation parameters available.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    <!-- ADMIN COMMENTS -->
                    <h3 style="margin-top:30px;margin-bottom:15px;">
                        Evaluation Remarks
                    </h3>

                    <div style="padding:18px;background:#f8fafc;border-radius:8px;">

                        <?php if (!empty($evaluationComments)): ?>

                            <?= nl2br(esc($evaluationComments)) ?>

                        <?php else: ?>

                            <span style="color:#64748b;">
                                Evaluation remarks will appear here after the Admin completes the evaluation.
                            </span>

                        <?php endif; ?>

                    </div>

                    <p style="margin-top:20px;color:#64748b;">
                        The Admin will complete the evaluation and scoring process.
                        Your evaluation status, parameter scores and final trust score
                        will be displayed here once submitted.
                    </p>

                <?php endif; ?>

            </div>

        </main>

    </div>

</div>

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