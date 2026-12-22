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

require_once __DIR__ . '/config.php';

function isLoggedIn(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) && !empty($_SESSION['user']['email']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
    if ($lastActivity > 0 && (time() - $lastActivity) > SESSION_TIMEOUT_SECONDS) {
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
        header('Location: login.php?status=timeout');
        exit;
    }

    $_SESSION['last_activity'] = time();
}