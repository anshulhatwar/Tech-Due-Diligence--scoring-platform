<?php
$title = $title ?? 'Credence Notification';
$preheader = $preheader ?? 'An update from Credence.';
$greeting = $greeting ?? 'Hello!';
$message = $message ?? '';
$details = $details ?? [];
$actionUrl = $actionUrl ?? '';
$actionLabel = $actionLabel ?? '';
$footerNote = $footerNote ?? 'Thank you for choosing Credence.';
$logoCid = $logoCid ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
</head>

<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,sans-serif;">

    <div style="display:none;max-height:0;overflow:hidden;">
        <?= esc($preheader) ?>
    </div>

    <table width="100%" cellpadding="0" cellspacing="0"
           style="background:#f1f5f9;padding:30px 10px;">

        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0"
                       style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;">

                    <!-- Header -->
<tr>
    <td style="background:#1e40af;padding:25px;text-align:center;">

        <?php if (!empty($logoCid)): ?>
            <img src="cid:<?= esc($logoCid) ?>"
                 alt="Credence Logo"
                 width="180"
                 style="display:block;margin:0 auto 12px;width:180px;max-width:100%;height:auto;border:0;">
        <?php else: ?>
            <h1 style="margin:0;color:#ffffff;font-size:30px;letter-spacing:2px;">
                CREDENCE
            </h1>
        <?php endif; ?>

        <p style="margin:8px 0 0;color:#dbeafe;font-size:13px;">
            Technology Due-Diligence & Trust Score Platform
        </p>

    </td>
</tr>

                    <!-- Main Content -->
                    <tr>
                        <td style="padding:35px 30px;color:#334155;">

                            <h2 style="margin:0 0 18px;color:#1e3a8a;font-size:23px;">
                                <?= esc($title) ?>
                            </h2>

                            <p style="font-size:15px;line-height:1.7;">
                                <?= esc($greeting) ?>
                            </p>

                            <p style="font-size:15px;line-height:1.7;">
                                <?= esc($message) ?>
                            </p>

                            <?php if (!empty($details)): ?>

                                <table width="100%" cellpadding="0" cellspacing="0"
                                       style="margin:25px 0;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">

                                    <?php foreach ($details as $label => $value): ?>

                                        <tr>
                                            <td style="padding:13px 15px;border-bottom:1px solid #e2e8f0;font-size:14px;color:#64748b;">
                                                <?= esc($label) ?>
                                            </td>

                                            <td align="right"
                                                style="padding:13px 15px;border-bottom:1px solid #e2e8f0;font-size:14px;font-weight:bold;color:#1e293b;">
                                                <?= esc($value) ?>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                </table>

                            <?php endif; ?>

                            <?php if (!empty($actionUrl) && !empty($actionLabel)): ?>

                                <div style="text-align:center;margin:30px 0;">

                                    <a href="<?= esc($actionUrl) ?>"
                                       style="display:inline-block;background:#2563eb;color:#ffffff;text-decoration:none;padding:14px 28px;border-radius:6px;font-size:14px;font-weight:bold;">
                                        <?= esc($actionLabel) ?>
                                    </a>

                                </div>

                            <?php endif; ?>

                            <p style="font-size:14px;line-height:1.7;color:#64748b;">
                                <?= esc($footerNote) ?>
                            </p>

                            <p style="font-size:14px;line-height:1.7;">
                                Regards,<br>
                                <strong style="color:#1e40af;">Credence Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f8fafc;padding:20px;text-align:center;border-top:1px solid #e2e8f0;">

                            <p style="margin:0;color:#64748b;font-size:12px;">
                                © <?= date('Y') ?> Credence. All rights reserved.
                            </p>

                            <p style="margin:8px 0 0;color:#94a3b8;font-size:11px;">
                                Technology Due-Diligence & Trust Score Platform
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>
</html>