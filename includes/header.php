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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'CourtBook', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourtBook</a>

        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Home</a>

            <?php if (!empty($_SESSION['user'])): ?>
                <a class="nav-link" href="booking_form.php">Book</a>
                <a class="nav-link" href="cart.php">Cart</a>
                <a class="nav-link" href="logout.php">Log out</a>
            <?php else: ?>
                <a class="nav-link" href="login.php">Log in</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main>