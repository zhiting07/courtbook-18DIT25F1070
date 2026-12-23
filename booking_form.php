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
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

requireLogin();

$courts = require __DIR__ . '/data/courts.php';

$preferredCourt = $_COOKIE['preferred_court'] ?? '';
$selectedCourt = $preferredCourt;
$selectedDate = '';
$startTime = '08:00';
$hours = '1';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedCourt = trim((string) filter_input(INPUT_POST, 'courtId'));
    $selectedDate = trim((string) filter_input(INPUT_POST, 'bookingDate'));
    $startTime = trim((string) filter_input(INPUT_POST, 'startTime'));
    $hours = trim((string) filter_input(INPUT_POST, 'hours'));

    if (!isset($courts[$selectedCourt])) {
        $errors[] = 'Please select a valid court.';
    }

    $dateObject = DateTime::createFromFormat('Y-m-d', $selectedDate);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $selectedDate
        || $selectedDate < date('Y-m-d')) {
        $errors[] = 'Please select a valid date that is not in the past.';
    }

    if (!preg_match('/^(?:0[8-9]|1\d|2[01]):00$/', $startTime)) {
        $errors[] = 'Start time must be between 08:00 and 21:00.';
    }

    $hourValue = filter_var($hours, FILTER_VALIDATE_INT);

    if ($hourValue === false || $hourValue < 1 || $hourValue > 4) {
        $errors[] = 'Hours must be between 1 and 4.';
    }
    
    if (preg_match('/^(?:0[8-9]|1\d|2[01]):00$/', $startTime)
        && isset($hourValue) && $hourValue !== false
        && (int) $hourValue >= 1 && (int) $hourValue <= 4) {
        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + (int) $hourValue > 22) {
            $errors[] = 'Booking must finish by 22:00.';
            }
        }

    if (!$errors) {
        try {
            $calculator = new FeeCalculator($courts);
            $fee = $calculator->calculateBookingFee(
                $selectedCourt,
                $startTime,
                (int) $hourValue
            );

            setcookie('preferred_court', $selectedCourt, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            $_SESSION['cart'] ??= [];

            $_SESSION['cart'][] = [
                'courtId' => $selectedCourt,
                'courtName' => $courts[$selectedCourt]['name'],
                'date' => $selectedDate,
                'startTime' => $startTime,
                'hours' => (int) $hourValue,
                'fee' => $fee
            ];

            header('Location: cart.php');
            exit;
        } catch (InvalidArgumentException $exception) {
            error_log(
                '[' . date('Y-m-d H:i:s') . '] ' . $exception->getMessage() . PHP_EOL,
                3,
                LOG_FILE
            );

            $errors[] = $exception->getMessage();
        }
    }
}

$pageTitle = 'Book a Court - CourtBook';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4" style="max-width: 600px;">
    <h1>Book a Court</h1>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endforeach; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Court</label>
            <select name="courtId" class="form-select" required>
                <option value="">Select Court</option>
                <?php foreach ($courts as $court): ?>
                    <option value="<?= htmlspecialchars($court['id']) ?>"
                        <?= $selectedCourt === $court['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($court['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="bookingDate" class="form-control"
                   min="<?= date('Y-m-d') ?>"
                   value="<?= htmlspecialchars($selectedDate) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <select name="startTime" class="form-select" required>
                <?php for ($hour = 8; $hour <= 21; $hour++): ?>
                    <?php $time = sprintf('%02d:00', $hour); ?>
                    <option value="<?= $time ?>"
                        <?= $startTime === $time ? 'selected' : '' ?>>
                        <?= $time ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Hours</label>
            <select name="hours" class="form-select" required>
                <?php for ($number = 1; $number <= 4; $number++): ?>
                    <option value="<?= $number ?>"
                        <?= $hours === (string) $number ? 'selected' : '' ?>>
                        <?= $number ?> hour(s)
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Add Booking</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>