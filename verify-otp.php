<?php

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/users.php';

startSession();

if (isLoggedIn()) {
    header('Location: ' . url('dashboard.php'));
    exit;
}

requirePendingLogin();

$pending = getPendingLogin();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'resend') {
        $waResult = resendPendingOtp();

        if ($waResult['success']) {
            $success = 'OTP baru telah dikirim ke WhatsApp Anda.';
        } else {
            $error = $waResult['message'];
        }
    }

    if ($action === 'verify') {
        $inputOtp = trim($_POST['otp'] ?? '');

        if (!preg_match('/^\d{6}$/', $inputOtp)) {
            $error = 'OTP harus 6 digit angka.';
        } elseif (isOtpCodeExpired()) {
            $error = 'Kode OTP sudah kadaluarsa. Silakan kirim ulang kode OTP.';
        } elseif (verifyPendingOtp($inputOtp)) {
            $user = findUserById($pending['id']);
            completeLogin($user);
            header('Location: ' . url('dashboard.php'));
            exit;
        } else {
            $error = 'OTP salah. Silakan coba lagi.';
        }
    }
}

$codeExpired = isOtpCodeExpired();
$secondsRemaining = otpSecondsRemaining();

require_once __DIR__ . '/lib/layout.php';
pageHead('Verifikasi OTP');
?>
<div class="otp-wrap">
    <div class="otp-card">
        <div class="otp-badge">📱 Verifikasi 2FA</div>
        <h1 class="otp-title">Masukkan Kode OTP</h1>
        <p class="otp-subtitle">Kode 6 digit telah dikirim ke WhatsApp Anda</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['demo_otp'])): ?>
            <div class="alert alert-info">🔑 Mode demo — OTP: <strong><?= htmlspecialchars($_SESSION['demo_otp']) ?></strong></div>
        <?php endif; ?>

        <div class="otp-user">
            <div class="otp-avatar"><?= mb_substr(htmlspecialchars($pending['name']), 0, 1) ?></div>
            <div class="otp-user-info">
                <strong><?= htmlspecialchars($pending['name']) ?></strong>
                <span><?= htmlspecialchars(maskPhone($pending['phone'])) ?></span>
            </div>
        </div>

        <form method="POST">
            <input type="hidden" name="action" value="verify">
            <div class="otp-input-wrap">
                <input type="text" id="otp-input" name="otp" placeholder="000000" maxlength="6" inputmode="numeric" pattern="\d{6}" <?= $codeExpired ? 'disabled' : 'required autofocus' ?>>
            </div>
            <button type="submit" class="btn btn-block" id="verify-btn" <?= $codeExpired ? 'disabled' : '' ?>>Verifikasi</button>
        </form>

        <div id="countdown-area" class="otp-countdown" style="<?= $codeExpired ? 'display:none' : '' ?>">
            Kode OTP berlaku <strong id="countdown"><?= (int) $secondsRemaining ?></strong> detik lagi
        </div>

        <form method="POST" id="resend-form" style="margin-top:14px;<?= $codeExpired ? '' : 'display:none' ?>">
            <input type="hidden" name="action" value="resend">
            <button type="submit" class="btn-secondary btn-block">Kirim Ulang OTP</button>
        </form>

        <p class="otp-hint" id="resend-hint" style="<?= $codeExpired ? 'display:none' : '' ?>">Tombol kirim ulang akan muncul setelah kode kadaluarsa.</p>
    </div>
</div>
<script>
const otpInput = document.getElementById('otp-input');
if (otpInput) {
    otpInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });
}

(function () {
    let remaining = <?= (int) $secondsRemaining ?>;
    const countdownEl = document.getElementById('countdown');
    const countdownArea = document.getElementById('countdown-area');
    const resendForm = document.getElementById('resend-form');
    const resendHint = document.getElementById('resend-hint');
    const verifyBtn = document.getElementById('verify-btn');

    if (remaining <= 0) {
        return;
    }

    const timer = setInterval(function () {
        remaining -= 1;

        if (remaining <= 0) {
            clearInterval(timer);
            if (countdownArea) countdownArea.style.display = 'none';
            if (resendHint) resendHint.style.display = 'none';
            if (resendForm) resendForm.style.display = 'block';
            if (verifyBtn) verifyBtn.disabled = true;
            if (otpInput) {
                otpInput.disabled = true;
                otpInput.value = '';
            }
            return;
        }

        if (countdownEl) countdownEl.textContent = remaining;
    }, 1000);
})();
</script>
<?php pageFoot(); ?>
