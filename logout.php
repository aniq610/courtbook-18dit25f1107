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

require_once __DIR__ . '/includes/config.php';

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}

session_destroy();

header('Location: login.php');
exit;