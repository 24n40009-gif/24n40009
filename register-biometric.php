<?php

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/users.php';
require_once __DIR__ . '/lib/webauthn.php';

startSession();
requireAdmin();

$user = currentUser();
$dbUser = findUserById((int) $user['id']);

if (!empty($dbUser['raw_id_base64url'])) {
    header('Location: ' . url('dashboard.php'));
    exit;
}

$challenge = generateChallenge();
$_SESSION['passkey_challenge'] = $challenge;
$challengeB64 = base64UrlEncode($challenge);

require_once __DIR__ . '/lib/layout.php';
pageHead('Registrasi Passkey Admin');
?>
<div class="bio-wrap">
    <div class="bio-card">
        <div class="bio-icon-wrap">
            <div class="bio-shield">🔐</div>
            <div class="bio-pulse"></div>
        </div>
        <h1 class="bio-title">Daftarkan Passkey</h1>
        <p class="bio-subtitle">Aktifkan biometrik HP atau security key untuk akses admin</p>

        <div class="bio-user">
            <div class="bio-avatar"><?= mb_substr(htmlspecialchars($user['name']), 0, 1) ?></div>
            <div class="bio-user-info">
                <strong><?= htmlspecialchars($user['name']) ?></strong>
                <span>Administrator</span>
            </div>
        </div>

        <div class="bio-hint">
            <span class="bio-hint-icon">📱</span>
            <span>Scan QR dengan HP untuk mendaftarkan Face ID / fingerprint</span>
        </div>

        <button type="button" class="btn btn-block" onclick="register()">Registrasi Sekarang</button>
        <pre id="output" class="bio-output">Klik tombol di atas untuk memulai.</pre>

        <a class="bio-back" href="<?= url('dashboard.php') ?>">← Kembali ke Dashboard</a>
    </div>
</div>
<script>
function bufferToBase64Url(buffer) {
    const bytes = new Uint8Array(buffer);
    let binary = '';
    for (let i = 0; i < bytes.length; i++) {
        binary += String.fromCharCode(bytes[i]);
    }
    return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}

function base64UrlToUint8Array(base64url) {
    const base64 = base64url.replace(/-/g, '+').replace(/_/g, '/');
    const padded = base64 + '='.repeat((4 - base64.length % 4) % 4);
    const raw = atob(padded);
    return new Uint8Array([...raw].map(c => c.charCodeAt(0)));
}

async function register() {
    const output = document.getElementById('output');
    output.textContent = 'Meminta autentikasi perangkat...';

    try {
        const challenge = base64UrlToUint8Array(<?= json_encode($challengeB64) ?>);
        const userId = crypto.getRandomValues(new Uint8Array(16));
        const displayName = <?= json_encode($user['name']) ?>;

        const credential = await navigator.credentials.create({
            publicKey: {
                challenge,
                rp: { name: 'UAS KTE', id: window.location.hostname },
                user: {
                    id: userId,
                    name: displayName,
                    displayName
                },
                pubKeyCredParams: [
                    { type: 'public-key', alg: -7 },
                    { type: 'public-key', alg: -257 }
                ],
                authenticatorSelection: {
                    authenticatorAttachment: 'cross-platform',
                    userVerification: 'preferred',
                    residentKey: 'preferred',
                    requireResidentKey: false
                },
                timeout: 120000,
                attestation: 'none'
            }
        });

        const publicKey = credential.response.getPublicKey();
        if (!publicKey) {
            throw new Error('Browser tidak mendukung getPublicKey(). Gunakan browser modern.');
        }

        const cred = {
            credentialId: credential.id,
            publicKey: bufferToBase64Url(publicKey),
            alg: credential.response.getPublicKeyAlgorithm()
        };

        const res = await fetch('<?= url('api/store-credential.php') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'ngrok-skip-browser-warning': '1' },
            body: JSON.stringify(cred)
        });

        const data = await res.json();
        output.textContent = data.message || JSON.stringify(data);

        if (data.success) {
            setTimeout(() => {
                window.location.href = '<?= url('dashboard.php') ?>';
            }, 1500);
        }
    } catch (err) {
        output.textContent = 'Error: ' + err.message;
    }
}
</script>
<?php pageFoot(); ?>
