<?php

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/users.php';
require_once __DIR__ . '/config.php';

startSession();

$client = createGoogleClient();

if (isset($_GET['error'])) {
    require_once __DIR__ . '/lib/layout.php';
    $oauthError = $_GET['error'];
    $oauthDesc = $_GET['error_description'] ?? $oauthError;
    pageHead('Login Gagal');
    ?>
    <div class="center">
        <div class="card">
            <h1>Login Google Gagal</h1>
            <div class="alert alert-error"><?= htmlspecialchars($oauthDesc) ?></div>
            <p class="note">Redirect URI yang dipakai: <code><?= htmlspecialchars(googleRedirectUri()) ?></code></p>
            <a class="btn btn-block" href="<?= url('index.php') ?>">Kembali ke Login</a>
        </div>
    </div>
    <?php
    pageFoot();
    exit;
}

if (!isset($_GET['code'])) {
    require_once __DIR__ . '/lib/layout.php';
    $isNgrok = str_contains(requestHost(), 'ngrok');
    pageHead('OAuth Gagal');
    ?>
    <div class="center">
        <div class="card">
            <h1>Kode OAuth Tidak Ditemukan</h1>
            <p class="subtitle">Google tidak mengirim kode ke halaman ini.</p>
            <?php if ($isNgrok): ?>
                <div class="alert alert-info">
                    <strong>Pakai ngrok di HP?</strong> Buka halaman login dulu, klik <strong>Visit Site</strong> pada peringatan ngrok,
                    baru klik Login Google. Setelah pilih akun Google, jika muncul peringatan ngrok lagi,
                    klik <strong>Visit Site</strong> sekali — jangan refresh halaman.
                </div>
            <?php endif; ?>
            <p class="note">Redirect URI: <code><?= htmlspecialchars(googleRedirectUri()) ?></code></p>
            <p class="note">Pastikan URI itu sama persis di Google Cloud Console.</p>
            <a class="btn btn-block" href="<?= url('index.php') ?>">Kembali ke Login</a>
        </div>
    </div>
    <?php
    pageFoot();
    exit;
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    http_response_code(400);
    echo 'Login gagal: ' . htmlspecialchars($token['error_description'] ?? $token['error']);
    exit;
}

$client->setAccessToken($token);
$oauth = new Google_Service_Oauth2($client);
$userInfo = $oauth->userinfo->get();
$email = strtolower(trim((string) $userInfo->email));
$emailHash = hashEmail($email);

$user = findUserByEmailHash($emailHash);

if (!$user) {
    require_once __DIR__ . '/lib/layout.php';
    pageHead('Akses Ditolak');
    ?>
    <div class="center">
        <div class="card">
            <h1>Akses Ditolak</h1>
            <p class="subtitle">Email Google Anda tidak terdaftar di sistem.</p>
            <div class="alert alert-error">
                Email <strong><?= htmlspecialchars($userInfo->email) ?></strong> tidak ditemukan di tabel user.
            </div>
            <a class="btn btn-block" href="<?= url('index.php') ?>">Kembali ke Login</a>
        </div>
    </div>
    <?php
    pageFoot();
    exit;
}

$otp = generateOtp();
$waResult = sendOTPWhatsApp($user['phone'], $otp);

if (!$waResult['success']) {
    require_once __DIR__ . '/lib/layout.php';
    pageHead('OTP Gagal');
    ?>
    <div class="center">
        <div class="card">
            <h1>Gagal Mengirim OTP</h1>
            <div class="alert alert-error"><?= htmlspecialchars($waResult['message']) ?></div>
            <a class="btn btn-block" href="<?= url('index.php') ?>">Coba Lagi</a>
        </div>
    </div>
    <?php
    pageFoot();
    exit;
}

setPendingLogin($user, $otp);
$_SESSION['pending_email'] = $email;

if (!empty($waResult['demo_otp'])) {
    $_SESSION['demo_otp'] = $waResult['demo_otp'];
}

header('Location: ' . url('verify-otp.php'));
exit;
