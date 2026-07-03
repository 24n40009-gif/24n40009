<?php

require_once __DIR__ . '/vendor/autoload.php';

function env(string $key, string $default = ''): string
{
    static $vars = null;

    if ($vars === null) {
        $vars = [];
        $path = __DIR__ . '/.env';

        if (file_exists($path)) {
            foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = explode('=', $line, 2);
                $vars[trim($k)] = trim($v);
            }
        }
    }

    return $vars[$key] ?? $default;
}

define('GOOGLE_CLIENT_ID', env('GOOGLE_CLIENT_ID'));
define('GOOGLE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET'));
define('GOOGLE_REDIRECT_URI_LOCAL', env('GOOGLE_REDIRECT_URI_LOCAL', 'http://localhost/uasktee/callback.php'));

define('DB_HOST', 'localhost');
define('DB_NAME', 'uaskte');
define('DB_USER', 'root');
define('DB_PASS', '');

define('PASSKEY_VERIFY_TIMEOUT', 900);

function detectBasePath(): string
{
    if (PHP_SAPI === 'cli') {
        return '/uasktee';
    }

    $docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
    $appRoot = str_replace('\\', '/', __DIR__);

    if ($docRoot !== '' && str_starts_with($appRoot, $docRoot)) {
        $relative = substr($appRoot, strlen($docRoot));

        return ($relative === '' || $relative === '/') ? '' : $relative;
    }

    return '/uasktee';
}

define('BASE_PATH', detectBasePath());

function requestHost(): string
{
    $forwarded = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? '';

    if ($forwarded !== '') {
        return trim(explode(',', $forwarded)[0]);
    }

    return $_SERVER['HTTP_HOST'] ?? 'localhost';
}

function googleRedirectUri(): string
{
    $override = env('GOOGLE_REDIRECT_URI');
    if ($override !== '') {
        return $override;
    }

    $host = requestHost();
    $hostOnly = strtolower(explode(':', $host)[0]);

    if (str_contains($hostOnly, 'ngrok')) {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

        return ($https ? 'https' : 'http') . '://' . $host . BASE_PATH . '/callback.php';
    }

    if ($hostOnly === 'localhost' || $hostOnly === '127.0.0.1' || str_ends_with($hostOnly, '.test')) {
        return GOOGLE_REDIRECT_URI_LOCAL;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $https ? 'https' : 'http';

    return $scheme . '://' . $host . BASE_PATH . '/callback.php';
}

function createGoogleClient(): Google_Client
{
    $client = new Google_Client();
    $client->setClientId(GOOGLE_CLIENT_ID);
    $client->setClientSecret(GOOGLE_CLIENT_SECRET);
    $client->setRedirectUri(googleRedirectUri());
    $client->addScope('email');
    $client->addScope('profile');

    return $client;
}

function hashEmail(string $email): string
{
    return hash('sha512', strtolower(trim($email)));
}

function url(string $path = ''): string
{
    return BASE_PATH . ($path !== '' ? '/' . ltrim($path, '/') : '');
}
