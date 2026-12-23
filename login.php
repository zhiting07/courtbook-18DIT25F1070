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

$users = require __DIR__ . '/data/users.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = (string) ($_POST['password'] ?? '');

    $attempts = $_SESSION['failed_attempts'] ?? 0;
    $lockUntil = $_SESSION['lock_until'] ?? 0;

    if (time() < $lockUntil) {
        $remaining = $lockUntil - time();
        $error = "Too many failed attempts. Please wait {$remaining} seconds.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL)
        && isset($users[$email])
        && password_verify($password, $users[$email]['password'])) {

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'email' => $email,
            'name' => $users[$email]['name']
        ];

        $_SESSION['failed_attempts'] = 0;
        $_SESSION['lock_until'] = 0;
        $_SESSION['last_activity'] = time();

        header('Location: booking_form.php');
        exit;
    } else {
        $_SESSION['failed_attempts'] = $attempts + 1;

        if ($_SESSION['failed_attempts'] >= 3) {
            $_SESSION['lock_until'] = time() + 300;
            $error = 'Too many failed attempts. Please wait 300 seconds.';
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Log in - CourtBook';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4" style="max-width: 500px;">
    <h1>Log in</h1>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'timeout'): ?>
        <div class="alert alert-warning">
            Your session has expired. Please log in again.
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">Log in</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>