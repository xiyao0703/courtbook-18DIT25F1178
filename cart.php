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

$cart = &$_SESSION['cart'];
$cart = is_array($cart) ? array_values($cart) : [];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && array_key_exists('remove_index', $_POST)) {
    $idx = filter_var($_POST['remove_index'], FILTER_VALIDATE_INT);
    if (is_int($idx) && $idx >= 0 && $idx < count($cart)) {
        array_splice($cart, $idx, 1);
    }
    header('Location: cart.php');
    exit;
}

$totalFee = array_reduce(
    $cart,
    static fn(float $carry, array $entry): float => $carry + (float) ($entry['fee'] ?? 0.0),
    0.0
);

$pageTitle = 'Booking Cart';
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($cart === []): ?>
    <div class="alert alert-info">
        Your booking cart is currently empty.
        <a href="booking_form.php" class="alert-link">Book a court</a>.
    </div>
<?php else: ?>
    <div class="table-responsive card shadow-sm">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>Hours</th>
                    <th>Fee (RM)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $pos => $item): ?>
                    <tr>
                        <td><?= e((string) ($pos + 1)) ?></td>
                        <td><?= e((string) $item['court_name']) ?></td>
                        <td><?= e((string) $item['date']) ?></td>
                        <td><?= e((string) $item['start_time']) ?></td>
                        <td><?= e((string) $item['hours']) ?></td>
                        <td><?= e(number_format((float) $item['fee'], 2)) ?></td>
                        <td>
                            <form method="post" action="cart.php" class="d-inline">
                                <input type="hidden" name="remove_index" value="<?= e((string) $pos) ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Total Fee</th>
                    <th>RM <?= e(number_format($totalFee, 2)) ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>