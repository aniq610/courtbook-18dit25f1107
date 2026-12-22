<?php
/*
Full Name: MUHAMMAD ANIQ AKMAL BIN MUHAMAD SHABANI
Student Reg. Number: 18DIT25F1107
Class: SW4_G1
Track & Group: SOFTWARE
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: II:2026/2027
*/

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';
$calculator = new FeeCalculator($courts);

$sampleError = '';
$sampleFee = null;
try {
    $sampleFee = $calculator->calculateBookingFee('CRT-01', '16:00', 3);
} catch (InvalidArgumentException $exception) {
    error_log('[' . date('Y-m-d H:i:s') . '] index.php: ' . $exception->getMessage() . PHP_EOL, 3, LOG_FILE_PATH);
    $sampleError = 'Unable to calculate sample fee at the moment.';
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Available Courts</h1>
        <p class="text-muted mb-0">Peak hours: 17:00&ndash;22:00 &bull; 10% discount for 3+ hours</p>
    </div>
    <a href="booking_form.php" class="btn btn-primary">Book a Court</a>
</div>

<?php if ($sampleError !== ''): ?>
    <div class="alert alert-warning"><?= e($sampleError) ?></div>
<?php elseif ($sampleFee !== null): ?>
    <div class="alert alert-info">
        Sample (CRT-01, 16:00, 3 hours - peak + 10% discount): <strong>RM <?= e(number_format($sampleFee, 2)) ?></strong>
    </div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($courts as $court): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2"><?= e((string) $court['type']) ?></span>
                    <h2 class="h5 card-title"><?= e((string) $court['name']) ?></h2>
                    <p class="card-text small text-muted mb-2">ID: <?= e((string) $court['id']) ?></p>
                    <ul class="list-unstyled mb-3">
                        <li>Normal Rate: <strong>RM <?= e(number_format((float) $court['normal_rate'], 2)) ?>/hr</strong></li>
                        <li>Peak Rate: <strong>RM <?= e(number_format((float) $court['peak_rate'], 2)) ?>/hr</strong></li>
                    </ul>
                    <a href="booking_form.php?court=<?= urlencode((string) $court['id']) ?>" class="btn btn-outline-primary btn-sm">
                        Select Court
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';