<?php
/*
 * Full Name: Lim Zhi Ting
 * Student Reg. Number: 18DIT25F1070
 * Class: DIT4E
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$courts = require __DIR__ . '/data/courts.php';

$pageTitle = 'Home - CourtBook';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
    <h1>Welcome to CourtBook</h1>
    <p>Book your favourite sports court easily.</p>

    <h2>Available Courts</h2>

    <div class="row">
        <?php foreach ($courts as $court): ?>
            <div class="col-md-4 mb-3">
                <div class="card p-3">
                    <h3><?= htmlspecialchars($court['name']) ?></h3>
                    <p>Type: <?= htmlspecialchars($court['type']) ?></p>
                    <p>Normal Rate: RM<?= number_format($court['normalRate'], 2) ?>/hour</p>
                    <p>Peak Rate: RM<?= number_format($court['peakRate'], 2) ?>/hour</p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($_SESSION['user'])): ?>
        <a href="booking_form.php" class="btn btn-primary">Make a Booking</a>
        <a href="cart.php" class="btn btn-success">View Cart</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-primary">Log in to Book</a>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>