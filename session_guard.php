<?php
const TIMEOUT = 900; // 15 minit, dalam saat | 15 minutes, in seconds
date_default_timezone_set('Asia/Kuala_Lumpur');

// Kuki sesi yang selamat | A secure session cookie
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();

/** Tamatkan sesi sepenuhnya | End the session completely */
function end_session(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
    }

    session_destroy();
}

/** Benarkan pengguna yang telah log masuk sahaja | Allow logged-in users only */
function require_login(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: login.php?error=login');
        exit;
    }

    $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
    if ($lastActivity === 0 || time() - $lastActivity > TIMEOUT) {
        end_session();
        header('Location: login.php?error=timeout');
        exit;
    }

    $_SESSION['last_activity'] = time();
}
