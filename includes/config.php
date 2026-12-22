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

date_default_timezone_set('Asia/Kuala_Lumpur');

define('BASE_PATH', dirname(__DIR__));
define('LOG_FILE_PATH', BASE_PATH . '/logs/app.log');
define('SESSION_TIMEOUT_SECONDS', 600); // 10 minit (boleh dikecilkan sementara untuk ujian)
define('LOGIN_MAX_ATTEMPTS', 3);
define('LOGIN_LOCKOUT_SECONDS', 300); // 5 minit

spl_autoload_register(static function (string $className): void {
    $prefix = 'App\\';
    if (!str_starts_with($className, $prefix)) {
        return;
    }
    $relativeClass = substr($className, strlen($prefix));
    $filePath = BASE_PATH . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($filePath)) {
        require_once $filePath;
    }
});

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}