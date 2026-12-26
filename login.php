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

$users = require __DIR__ . '/data/users.php';

$maxAttempts = 3;
$lockoutSeconds = 300;

$_SESSION['login_attempts'] ??= 0;
$_SESSION['lockout_until'] ??= 0;

$emailInput = '';
$errorMessage = '';
$status = $_GET['status'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailRaw = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $emailInput = is_string($emailRaw) ? strtolower(trim($emailRaw)) : '';
    $password = (string) ($_POST['password'] ?? '');

    $now = time();
    $lockoutUntil = (int) $_SESSION['lockout_until'];

    if ($lockoutUntil > $now) {
        $remaining = $lockoutUntil - $now;
        $minutes = intdiv($remaining, 60);
        $seconds = $remaining % 60;
        $errorMessage = "Too many failed attempts. Please wait {$minutes}m {$seconds}s before trying again.";
    } else {
        if ($lockoutUntil !== 0 && $lockoutUntil <= $now) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['lockout_until'] = 0;
        }

        $user = $users[$emailInput] ?? null;
        $isValid = is_array($user)
            && isset($user['password_hash'])
            && is_string($user['password_hash'])
            && password_verify($password, $user['password_hash']);

        if ($isValid) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'name' => $user['name'],
                'email' => $user['email'],
            ];
            $_SESSION['last_activity'] = time();
            $_SESSION['login_attempts'] = 0;
            $_SESSION['lockout_until'] = 0;

            header('Location: booking_form.php');
            exit;
        }

        $_SESSION['login_attempts'] = (int) $_SESSION['login_attempts'] + 1;

        if ((int) $_SESSION['login_attempts'] >= $maxAttempts) {
            $_SESSION['lockout_until'] = time() + $lockoutSeconds;
            $remaining = (int) $_SESSION['lockout_until'] - time();
            $minutes = intdiv($remaining, 60);
            $seconds = $remaining % 60;
            $errorMessage = "Account locked due to 3 failed attempts. Please wait {$minutes}m {$seconds}s.";
        } else {
            $attemptsLeft = $maxAttempts - (int) $_SESSION['login_attempts'];
            $errorMessage = "Invalid email or password. ({$attemptsLeft} attempt(s) remaining)";
        }
    }
}

$now = time();
$lockoutUntil = (int) $_SESSION['lockout_until'];
$isLocked = $lockoutUntil > $now;
$remainingSeconds = $isLocked ? ($lockoutUntil - $now) : 0;

$pageTitle = 'Log in';
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($status === 'timeout'): ?>
    <div class="alert alert-warning">
        Your session expired due to inactivity. Please log in again.
    </div>
<?php endif; ?>

<?php if ($isLocked): ?>
    <div class="alert alert-danger">
        Login is temporarily locked. Remaining time:
        <?= e((string) intdiv($remainingSeconds, 60)) ?>m
        <?= e((string) ($remainingSeconds % 60)) ?>s.
    </div>
<?php elseif ($errorMessage !== ''): ?>
    <div class="alert alert-danger">
        <?= e($errorMessage) ?>
    </div>
<?php endif; ?>

<form method="post" action="login.php" class="card card-body shadow-sm" style="max-width: 460px;">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email"
               id="email"
               name="email"
               class="form-control"
               value="<?= e($emailInput) ?>"
               <?= $isLocked ? 'disabled' : '' ?>
               required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password"
               id="password"
               name="password"
               class="form-control"
               <?= $isLocked ? 'disabled' : '' ?>
               required>
    </div>

    <button type="submit" class="btn btn-primary" <?= $isLocked ? 'disabled' : '' ?>>
        Log in
    </button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>