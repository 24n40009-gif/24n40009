<?php

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/users.php';
require_once __DIR__ . '/../lib/webauthn.php';

startSession();
requireAdmin();

$user = currentUser();
$dbUser = findUserById((int) $user['id']);

if (empty($dbUser['raw_id_base64url'])) {
    header('Location: ' . url('register-biometric.php'));
    exit;
}

$force = isset($_GET['force']) && $_GET['force'] === '1';
$return = $_GET['return'] ?? 'admin/users.php';
if (preg_match('#^https?://#i', $return) || str_starts_with($return, '//') || str_contains($return, '\\')) {
    $return = 'admin/users.php';
}

if (!$force && isPasskeyVerified()) {
    header('Location: ' . url($return));
    exit;
}

$rawId = $dbUser['raw_id_base64url'];
$challenge = generateChallenge();
$_SESSION['passkey_challenge'] = $challenge;
$challengeB64 = base64UrlEncode($challenge);
$error = $_GET['error'] ?? null;

require_once __DIR__ . '/../lib/layout.php';
pageHead('Verifikasi Passkey');
?>
<div class="gate-wrap">
    <div class="gate-card">
        <div class="gate-icon-wrap">
            <div class="gate-shield">🔒</div>
            <div class="gate-ring gate-ring-1"></div>
            <div class="gate-ring gate-ring-2"></div>
        </div>
        <h1 class="gate-title">Verifikasi Passkey</h1>
        <p class="gate-subtitle"><?= $force ? 'Verifikasi ulang biometrik untuk melanjutkan aksi sensitif' : 'Konfirmasi identitas untuk mengakses kelola user' ?></p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="gate-hint">
            <span class="gate-hint-icon">📱</span>
            <span>Scan QR dengan HP, lalu konfirmasi Face ID / fingerprint</span>
        </div>

        <div class="gate-status" id="output">
            <span class="loading"></span>
            <span>Menunggu verifikasi...</span>
        </div>

        <a class="gate-back" href="<?= url('dashboard.php') ?>">← Kembali ke Dashboard</a>
    </div>
</div>
<script>
const savedRawIdBase64Url = <?= json_encode($rawId) ?>;
const challengeB64 = <?= json_encode($challengeB64) ?>;

function base64UrlToUint8Array(base64url) {
    const base64 = base64url.replace(/-/g, '+').replace(/_/g, '/');
    const padded = base64 + '='.repeat((4 - base64.length % 4) % 4);
    const raw = atob(padded);
    return new Uint8Array([...raw].map(c => c.charCodeAt(0)));
}

function bufferToBase64Url(buffer) {
    const bytes = new Uint8Array(buffer);
    let binary = '';
    for (let i = 0; i < bytes.length; i++) {
        binary += String.fromCharCode(bytes[i]);
    }
    return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}

async function verifyPasskey() {
    try {
        const options = {
            publicKey: {
                challenge: base64UrlToUint8Array(challengeB64),
                timeout: 120000,
                userVerification: 'preferred',
                allowCredentials: [{
                    id: base64UrlToUint8Array(savedRawIdBase64Url),
                    type: 'public-key',
                    transports: ['internal', 'hybrid']
                }]
            }
        };

        const credential = await navigator.credentials.get(options);
        const response = credential.response;

        const payload = {
            credential_id: credential.id,
            client_data_json: bufferToBase64Url(response.clientDataJSON),
            authenticator_data: bufferToBase64Url(response.authenticatorData),
            signature: bufferToBase64Url(response.signature)
        };

        const res = await fetch('<?= url('api/biometric-verify.php') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'ngrok-skip-browser-warning': '1' },
            body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (data.success) {
            document.getElementById('output').textContent = 'Verifikasi passkey berhasil. Mengalihkan...';
            window.location.href = <?= json_encode(url($return)) ?>;
        } else {
            let msg = 'Gagal: ' + (data.message || 'Verifikasi ditolak');
            if (data.debug) {
                msg += '\n\n--- DEBUG ---\n' + JSON.stringify(data.debug, null, 2);
            }
            document.getElementById('output').textContent = msg;
        }
    } catch (error) {
        document.getElementById('output').textContent = 'Gagal: ' + error.message;
    }
}

verifyPasskey();
</script>
<?php pageFoot(); ?>
