<?php
$paid = !empty($isPaid);

$workflowLinks = [
    ['title' => 'Evaluator Assignment', 'url' => 'evaluator-assignment'],
    ['title' => 'Evaluation & Scoring', 'url' => 'evaluation-scoring'],
    ['title' => 'Credence Review', 'url' => 'credence-review'],
    ['title' => 'Certificate & QR Verification', 'url' => 'certificate-verification']
];
?>

<div class="role-nav role-startup">
    <div class="sidebar-title">Startup Portal</div>

    <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>"
       href="<?= base_url('dashboard') ?>">
        Dashboard & Status
    </a>

    <a class="nav-link <?= $active === 'profile' ? 'active' : '' ?>"
       href="<?= base_url('profile') ?>">
        Company Profile
    </a>

    <a class="nav-link <?= $active === 'documents' ? 'active' : '' ?>"
       href="<?= base_url('documents') ?>">
        Document Manager
    </a>

    <a class="nav-link <?= $active === 'apply' ? 'active' : '' ?>"
       href="<?= base_url('apply') ?>">
        Assessment Application
    </a>

    <div style="margin-top:15px; padding-top:12px; border-top:1px solid var(--light-border);">
        <div class="sidebar-title">Assessment Workflow</div>

        <?php foreach ($workflowLinks as $link): ?>
            <a class="nav-link"
               href="<?= $paid ? base_url($link['url']) : base_url('apply') ?>"
               style="<?= !$paid ? 'opacity:0.65;' : '' ?>">

                <span><?= esc($link['title']) ?></span>

                <span style="margin-left:auto;font-size:13px;">
                    <?= $paid ? '&#10003;' : '&#128274;' ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</div>