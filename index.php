<?php
/*
 * Full Name: [TAN YEE THONG]
 * Student Reg. Number: [18DIT25F1178]
 * Class: [DIT4C]
 * Track & Group: [SW4_G2]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$courts = require __DIR__ . '/data/courts.php';
$pageTitle = 'Available Courts';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-3">
    <?php foreach ($courts as $court): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 card-title"><?= e((string) $court['name']) ?></h2>
                    <p class="card-text text-muted mb-2">
                        ID: <?= e((string) $court['id']) ?> | Type: <?= e((string) $court['type']) ?>
                    </p>
                    <p class="card-text mb-1">
                        Normal Rate: RM <?= e(number_format((float) $court['normal_rate'], 2)) ?> / hr
                    </p>
                    <p class="card-text mb-3">
                        Peak Rate (17:00-22:00): RM <?= e(number_format((float) $court['peak_rate'], 2)) ?> / hr
                    </p>
                    <a href="booking_form.php?court_id=<?= urlencode((string) $court['id']) ?>"
                       class="btn btn-primary btn-sm">
                        Book This Court
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>