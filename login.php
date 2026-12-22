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

require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$users = require __DIR__ . '/data/users.php';

$status = filter_input(INPUT_GET, 'status', FILTER_UNSAFE_RAW);
$timeoutNotice = ($status === 'timeout')
    ? 'Your session expired due to inactivity. Please log in again.'
    : '';

$emailInput = '';
$errorMessage = '';

$attempts = (int) ($_SESSION['login_attempts'] ?? 0);
$lockoutUntil = (int) ($_SESSION['login_lockout_until'] ?? 0);
$now = time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawEmail = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');
    $emailInput = is_string($rawEmail) ? strtolower(trim($rawEmail)) : '';

    if ($lockoutUntil > $now) {
        $remaining = $lockoutUntil - $now;
        $minutes = intdiv($remaining, 60);
        $seconds = $remaining % 60;
        $errorMessage = "Too many failed attempts. Please wait {$minutes}m {$seconds}s before trying again.";
    } else {
        if ($lockoutUntil > 0 && $lockoutUntil <= $now) {
            $attempts = 0;
            $lockoutUntil = 0;
            $_SESSION['login_attempts'] = 0;
            $_SESSION['login_lockout_until'] = 0;
        }

        $authenticatedUser = null;
        foreach ($users as $user) {
            if (strtolower((string) $user['email']) === $emailInput && password_verify($password, (string) $user['password_hash'])) {
                $authenticatedUser = $user;
                break;
            }
        }

        if ($authenticatedUser !== null) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'name' => $authenticatedUser['name'],
                'email' => $authenticatedUser['email'],
            ];
            $_SESSION['last_activity'] = time();
            $_SESSION['login_attempts'] = 0;
            $_SESSION['login_lockout_until'] = 0;

            header('Location: index.php');
            exit;
        }

        $attempts++;
        $_SESSION['login_attempts'] = $attempts;

        if ($attempts >= LOGIN_MAX_ATTEMPTS) {
            $lockoutUntil = time() + LOGIN_LOCKOUT_SECONDS;
            $_SESSION['login_lockout_until'] = $lockoutUntil;
            $remaining = $lockoutUntil - time();
            $minutes = intdiv($remaining, 60);
            $seconds = $remaining % 60;
            $errorMessage = "Invalid credentials. Account locked for {$minutes}m {$seconds}s.";
        } else {
            $errorMessage = 'Invalid email or password.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Login to CourtBook</h1>

                <?php if ($timeoutNotice !== ''): ?>
                    <div class="alert alert-warning"><?= e($timeoutNotice) ?></div>
                <?php endif; ?>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-danger"><?= e($errorMessage) ?></div>
                <?php endif; ?>

                <form method="post" action="login.php" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?= e($emailInput) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';