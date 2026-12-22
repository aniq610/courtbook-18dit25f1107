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

$currentUser = $_SESSION['user'] ?? null;
$cartCount = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourtBook - Polytechnic Court Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">CourtBook</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="index.php">Courts</a>
            <a class="nav-link" href="booking_form.php">Book Court</a>
            <a class="nav-link" href="cart.php">Cart (<?= e((string) $cartCount) ?>)</a>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if (is_array($currentUser)): ?>
                <span class="text-light small"><?= e((string) $currentUser['name']) ?></span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-primary btn-sm" href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container flex-grow-1">