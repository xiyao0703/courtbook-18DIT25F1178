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

require_once __DIR__ . '/includes/auth.php';

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';
$calculator = new FeeCalculator($courts);

$resolveCourtId = static function (array $courts): string {
    foreach ([
        $_GET['court_id'] ?? null,
        $_COOKIE['preferred_court'] ?? null,
    ] as $candidate) {
        if (is_string($candidate) && isset($courts[$candidate])) {
            return $candidate;
        }
    }
    return (string) array_key_first($courts);
};

$validateBooking = static function (array $courts, array $input): array {
    $messages = [];

    if (!isset($courts[$input['court_id']])) {
        $messages[] = 'Please select a valid court.';
    }

    $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $input['date']);
    $today = new DateTimeImmutable('today');
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $input['date']) {
        $messages[] = 'Booking date must be a valid YYYY-MM-DD date.';
    } elseif ($parsedDate < $today) {
        $messages[] = 'Booking date cannot be in the past.';
    }

    if (!preg_match('/^(?:0[89]|1\d|2[01]):00$/', $input['start_time'])) {
        $messages[] = 'Start time must be a full hour between 08:00 and 21:00.';
    }

    if ($input['hours'] < 1 || $input['hours'] > 4) {
        $messages[] = 'Hours must be between 1 and 4.';
    }

    return $messages;
};

$persistPreferredCourt = static function (string $courtId): void {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);

    setcookie('preferred_court', $courtId, [
        'expires' => time() + 2592000,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
};

$selectedCourtId = $resolveCourtId($courts);
$bookingDate = (new DateTimeImmutable('today'))->format('Y-m-d');
$startTime = '16:00';
$hoursInput = 3;

$errors = [];
$lastCalculatedFee = null;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $payload = [
        'court_id' => trim((string) ($_POST['court_id'] ?? '')),
        'date' => trim((string) ($_POST['booking_date'] ?? '')),
        'start_time' => trim((string) ($_POST['start_time'] ?? '')),
        'hours' => filter_var($_POST['hours'] ?? 0, FILTER_VALIDATE_INT) ?: 0,
    ];

    [$selectedCourtId, $bookingDate, $startTime, $hoursInput] = [
        $payload['court_id'],
        $payload['date'],
        $payload['start_time'],
        $payload['hours'],
    ];

    $errors = $validateBooking($courts, $payload);

    if ($errors !== []) {
        $actor = $_SESSION['user']['email'] ?? 'guest';
        writeAppLog("Booking validation failed for {$actor}: " . implode(' | ', $errors));
    } else {
        try {
            $fee = $calculator->calculateBookingFee($selectedCourtId, $startTime, $hoursInput);

            $_SESSION['cart'] ??= [];
            $_SESSION['cart'][] = [
                'court_id' => $selectedCourtId,
                'court_name' => $courts[$selectedCourtId]['name'],
                'date' => $bookingDate,
                'start_time' => $startTime,
                'hours' => $hoursInput,
                'fee' => $fee,
            ];

            $persistPreferredCourt($selectedCourtId);
            $lastCalculatedFee = $fee;
        } catch (InvalidArgumentException $e) {
            $errors[] = $e->getMessage();
            writeAppLog('Booking error: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Book a Court';
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($lastCalculatedFee !== null): ?>
    <div class="alert alert-success">
        Booking added to cart. Calculated fee: RM <?= e(number_format($lastCalculatedFee, 2)) ?>.
        <a href="cart.php" class="alert-link">View Cart</a>
    </div>
<?php endif; ?>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="booking_form.php" class="card card-body shadow-sm" style="max-width: 540px;">
    <div class="mb-3">
        <label for="court_id" class="form-label">Court</label>
        <select id="court_id" name="court_id" class="form-select" required>
            <?php foreach ($courts as $court): ?>
                <?php $cid = (string) $court['id']; ?>
                <option value="<?= e($cid) ?>" <?= $selectedCourtId === $cid ? 'selected' : '' ?>>
                    <?= e((string) $court['name']) ?> (<?= e((string) $court['type']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="booking_date" class="form-label">Date</label>
        <input type="date" id="booking_date" name="booking_date" class="form-control"
               value="<?= e($bookingDate) ?>" required>
    </div>

    <div class="mb-3">
        <label for="start_time" class="form-label">Start Time</label>
        <select id="start_time" name="start_time" class="form-select" required>
            <?php foreach (range(8, 21) as $h): ?>
                <?php $slot = sprintf('%02d:00', $h); ?>
                <option value="<?= e($slot) ?>" <?= $startTime === $slot ? 'selected' : '' ?>>
                    <?= e($slot) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="hours" class="form-label">Hours (1 - 4)</label>
        <input type="number" id="hours" name="hours" min="1" max="4" class="form-control"
               value="<?= e((string) $hoursInput) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Add Booking to Cart</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>