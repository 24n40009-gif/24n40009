<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/otp.php';

define('OTP_SESSION_TIMEOUT', 1800);
define('OTP_CODE_VALIDITY', 60);

function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => BASE_PATH . '/',
            'httponly' => true,
            'secure' => $isHttps,
            'samesite' => $isHttps ? 'None' : 'Lax',
        ]);
        session_start();
    }
}

function setPendingLogin(array $user, string $otp): void
{
    $_SESSION['pending_user_id'] = (int) $user['id'];
    $_SESSION['pending_name'] = $user['name'];
    $_SESSION['pending_phone'] = formatPhone($user['phone']);
    $_SESSION['pending_role'] = $user['role'];
    $_SESSION['pending_otp'] = $otp;
    $_SESSION['pending_at'] = time();
    $_SESSION['otp_attempts'] = 0;
}

function getPendingLogin(): ?array
{
    if (empty($_SESSION['pending_user_id'])) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['pending_user_id'],
        'name' => $_SESSION['pending_name'] ?? '',
        'phone' => $_SESSION['pending_phone'] ?? '',
        'role' => $_SESSION['pending_role'] ?? 'user',
    ];
}

function isPendingOtp(): bool
{
    return !empty($_SESSION['pending_user_id']);
}

function isOtpSessionExpired(): bool
{
    if (empty($_SESSION['pending_at'])) {
        return true;
    }

    return (time() - $_SESSION['pending_at']) > OTP_SESSION_TIMEOUT;
}

function isOtpCodeExpired(): bool
{
    if (empty($_SESSION['pending_at'])) {
        return true;
    }

    return (time() - $_SESSION['pending_at']) > OTP_CODE_VALIDITY;
}

function otpSecondsRemaining(): int
{
    if (empty($_SESSION['pending_at'])) {
        return 0;
    }

    $remaining = OTP_CODE_VALIDITY - (time() - $_SESSION['pending_at']);

    return $remaining > 0 ? $remaining : 0;
}

function clearPending(): void
{
    unset(
        $_SESSION['pending_user_id'],
        $_SESSION['pending_name'],
        $_SESSION['pending_phone'],
        $_SESSION['pending_role'],
        $_SESSION['pending_otp'],
        $_SESSION['pending_at'],
        $_SESSION['otp_attempts'],
        $_SESSION['demo_otp']
    );
}

function requirePendingLogin(): void
{
    if (!isPendingOtp() || isOtpSessionExpired()) {
        clearPending();
        header('Location: ' . url('index.php') . '?error=' . urlencode('Sesi OTP kadaluarsa. Silakan login ulang.'));
        exit;
    }
}

function incrementOtpAttempts(): int
{
    $_SESSION['otp_attempts'] = ($_SESSION['otp_attempts'] ?? 0) + 1;

    return $_SESSION['otp_attempts'];
}

function verifyPendingOtp(string $inputOtp): bool
{
    return isset($_SESSION['pending_otp']) && hash_equals($_SESSION['pending_otp'], $inputOtp);
}

function completeLogin(array $user): void
{
    $email = $_SESSION['pending_email'] ?? '';

    clearPending();
    unset($_SESSION['pending_email']);
    session_regenerate_id(true);

    $_SESSION['logged_in'] = true;
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'role' => $user['role'],
        'phone' => $user['phone'],
        'email' => $email,
    ];
    $_SESSION['login_at'] = time();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['logged_in']) && !empty($_SESSION['user']['id']);
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isAdmin(): bool
{
    $user = currentUser();

    return $user !== null && ($user['role'] ?? '') === 'admin';
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . url('index.php'));
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();

    if (!isAdmin()) {
        http_response_code(403);
        echo 'Akses ditolak.';
        exit;
    }
}

function redirectIfLoggedIn(): void
{
    if (isLoggedIn()) {
        header('Location: ' . url('dashboard.php'));
        exit;
    }
}

function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function isPasskeyVerified(): bool
{
    if (empty($_SESSION['passkey_verified']) || empty($_SESSION['passkey_verified_at'])) {
        return false;
    }

    return (time() - $_SESSION['passkey_verified_at']) <= PASSKEY_VERIFY_TIMEOUT;
}

function setPasskeyVerified(): void
{
    $_SESSION['passkey_verified'] = true;
    $_SESSION['passkey_verified_at'] = time();
}

function clearPasskeyVerified(): void
{
    unset($_SESSION['passkey_verified'], $_SESSION['passkey_verified_at']);
}

function requirePasskeyVerified(): void
{
    requireAdmin();

    if (!isPasskeyVerified()) {
        header('Location: ' . url('admin/biometric-gate.php'));
        exit;
    }
}

function resendPendingOtp(): array
{
    $pending = getPendingLogin();

    if (!$pending) {
        return ['success' => false, 'message' => 'Sesi tidak ditemukan'];
    }

    $otp = generateOtp();
    $_SESSION['pending_otp'] = $otp;
    $_SESSION['pending_at'] = time();
    $_SESSION['otp_attempts'] = 0;

    $result = sendOTPWhatsApp($pending['phone'], $otp);

    if (!empty($result['demo_otp'])) {
        $_SESSION['demo_otp'] = $result['demo_otp'];
    }

    return $result;
}
