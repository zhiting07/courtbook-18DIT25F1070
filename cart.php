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

require_once __DIR__ . '/includes/auth.php';

$_SESSION['cart'] ??= [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $removeIndex = filter_input(INPUT_POST, 'removeIndex', FILTER_VALIDATE_INT);

    if ($removeIndex !== false && $removeIndex !== null
        && isset($_SESSION['cart'][$removeIndex])) {
        unset($_SESSION['cart'][$removeIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'];
$total = 0.0;

foreach ($cart as $booking) {
    $total += (float) $booking['fee'];
}

$pageTitle = 'My Cart - CourtBook';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
    <h1>My Booking Cart</h1>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
        <a href="booking_form.php" class="btn btn-primary">Make a Booking</a>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Court</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>Hours</th>
                        <th>Fee</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $index => $booking): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['courtName'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($booking['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($booking['startTime'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $booking['hours'] ?></td>
                            <td>RM<?= number_format((float) $booking['fee'], 2) ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="removeIndex"
                                           value="<?= (int) $index ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">Total</th>
                        <th colspan="2">RM<?= number_format($total, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <a href="booking_form.php" class="btn btn-primary">Add Another Booking</a>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>