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

require_once __DIR__ . '/includes/auth.php';
requireLogin();

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';
$calculator = new FeeCalculator($courts);

$preferredCookie = filter_input(INPUT_COOKIE, 'preferred_court', FILTER_UNSAFE_RAW);
$defaultCourtId = (is_string($preferredCookie) && isset($courts[$preferredCookie]))
    ? $preferredCookie
    : (string) array_key_first($courts);

$queryCourt = filter_input(INPUT_GET, 'court', FILTER_UNSAFE_RAW);
if (is_string($queryCourt) && isset($courts[$queryCourt])) {
    $defaultCourtId = $queryCourt;
}

$formData = [
    'court_id' => $defaultCourtId,
    'date' => date('Y-m-d'),
    'start_time' => '08:00',
    'hours' => '1',
];

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawCourt = filter_input(INPUT_POST, 'court_id', FILTER_UNSAFE_RAW);
    $rawDate = filter_input(INPUT_POST, 'date', FILTER_UNSAFE_RAW);
    $rawStartTime = filter_input(INPUT_POST, 'start_time', FILTER_UNSAFE_RAW);
    $rawHours = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4],
    ]);

    $formData['court_id'] = is_string($rawCourt) ? trim($rawCourt) : '';
    $formData['date'] = is_string($rawDate) ? trim($rawDate) : '';
    $formData['start_time'] = is_string($rawStartTime) ? trim($rawStartTime) : '';
    $formData['hours'] = $rawHours !== false && $rawHours !== null ? (string) $rawHours : (string) (filter_input(INPUT_POST, 'hours', FILTER_UNSAFE_RAW) ?? '');

    if ($formData['court_id'] === '' || !isset($courts[$formData['court_id']])) {
        $errors[] = 'Please select a valid court.';
    }

    $dateObj = DateTimeImmutable::createFromFormat('Y-m-d', $formData['date']);
    $today = new DateTimeImmutable('today');
    if (!$dateObj || $dateObj->format('Y-m-d') !== $formData['date']) {
        $errors[] = 'Please enter a valid booking date (YYYY-MM-DD).';
    } elseif ($dateObj < $today) {
        $errors[] = 'Booking date cannot be in the past.';
    }

    $validTime = filter_var(
        $formData['start_time'],
        FILTER_VALIDATE_REGEXP,
        ['options' => ['regexp' => '/^(0[8-9]|1[0-9]|2[0-1]):00$/']]
    );
    if ($validTime === false) {
        $errors[] = 'Start time must be a full hour from 08:00 to 21:00.';
    }

    if ($rawHours === false || $rawHours === null) {
        $errors[] = 'Duration must be between 1 and 4 hours.';
    }

    if ($errors === []) {
        $hoursInt = (int) $rawHours;
        try {
            $fee = $calculator->calculateBookingFee($formData['court_id'], $formData['start_time'], $hoursInt);

            $_SESSION['cart'][] = [
                'court_id' => $formData['court_id'],
                'court_name' => (string) $courts[$formData['court_id']]['name'],
                'date' => $formData['date'],
                'start_time' => $formData['start_time'],
                'hours' => $hoursInt,
                'fee' => $fee,
            ];

            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

            setcookie('preferred_court', $formData['court_id'], [
                'expires' => time() + (86400 * 30),
                'path' => '/',
                'domain' => '',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            $successMessage = 'Booking added to cart (Fee: RM ' . number_format($fee, 2) . ').';
        } catch (InvalidArgumentException $exception) {
            error_log('[' . date('Y-m-d H:i:s') . '] booking_form.php: ' . $exception->getMessage() . PHP_EOL, 3, LOG_FILE_PATH);
            $errors[] = 'Unable to add booking: please check the time range (must end by 22:00).';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">Book a Court</h1>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($successMessage !== ''): ?>
    <div class="alert alert-success">
        <?= e($successMessage) ?> <a href="cart.php" class="alert-link">View Cart</a>
    </div>
<?php endif; ?>

<form method="post" action="booking_form.php" class="card p-4 shadow-sm" novalidate>
    <div class="mb-3">
        <label for="court_id" class="form-label">Court</label>
        <select name="court_id" id="court_id" class="form-select">
            <?php foreach ($courts as $court): ?>
                <option value="<?= e((string) $court['id']) ?>" <?= $formData['court_id'] === $court['id'] ? 'selected' : '' ?>>
                    <?= e((string) $court['name']) ?> (Normal: RM<?= e(number_format((float) $court['normal_rate'], 2)) ?>, Peak: RM<?= e(number_format((float) $court['peak_rate'], 2)) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" class="form-control" value="<?= e($formData['date']) ?>">
        </div>
        <div class="col-md-4">
            <label for="start_time" class="form-label">Start Time</label>
            <input type="time" step="3600" name="start_time" id="start_time" class="form-control" value="<?= e($formData['start_time']) ?>">
        </div>
        <div class="col-md-4">
            <label for="hours" class="form-label">Hours (1&ndash;4)</label>
            <input type="number" min="1" max="4" name="hours" id="hours" class="form-control" value="<?= e($formData['hours']) ?>">
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Add to Cart</button>
        <a href="cart.php" class="btn btn-outline-secondary">Go to Cart</a>
    </div>
</form>

<?php
require_once __DIR__ . '/includes/footer.php';