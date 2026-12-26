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
// Set $pageTitle before loading this file, e.g. $pageTitle = 'Cart';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'CourtBook') ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourtBook</a>
        <div class="d-flex gap-3">
            <?php if ($isLoggedIn): ?>
                <a class="link-light" href="booking_form.php">Book</a>
                <a class="link-light" href="cart.php">Cart (<?= e((string) $cartCount) ?>)</a>
                <a class="link-light" href="logout.php">Log out</a>
            <?php else: ?>
                <a class="link-light" href="login.php">Log in</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
    <h1 class="h3 mb-3"><?= htmlspecialchars($pageTitle ?? 'CourtBook') ?></h1>
