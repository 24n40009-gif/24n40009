<?php

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/users.php';
require_once __DIR__ . '/../lib/webauthn.php';

startSession();
requireAdmin();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$credentialId = $data['credential_id'] ?? '';
$clientDataJsonB64 = $data['client_data_json'] ?? '';
$authDataB64 = $data['authenticator_data'] ?? '';
$signatureB64 = $data['signature'] ?? '';

if ($credentialId === '' || $clientDataJsonB64 === '' || $authDataB64 === '' || $signatureB64 === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Data verifikasi tidak lengkap']);
    exit;
}

if (empty($_SESSION['passkey_challenge'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Sesi challenge tidak ditemukan, muat ulang halaman']);
    exit;
}

$expectedChallenge = $_SESSION['passkey_challenge'];
unset($_SESSION['passkey_challenge']);

$dbUser = findUserById((int) currentUser()['id']);

if (empty($dbUser['raw_id_base64url']) || empty($dbUser['public_key'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Passkey admin belum terdaftar']);
    exit;
}

$storedCredentialId = $dbUser['raw_id_base64url'];
$storedPublicKeyCoseB64 = $dbUser['public_key'];
$storedAlg = (int) ($dbUser['credential_alg'] ?? -7);

$credentialIdNormalized = rtrim(strtr($credentialId, '+/', '-_'), '=');
$storedNormalized = rtrim(strtr($storedCredentialId, '+/', '-_'), '=');

if ($credentialIdNormalized !== $storedNormalized) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Credential ID tidak cocok']);
    exit;
}

$clientDataJson = base64UrlDecode($clientDataJsonB64);
$authData = base64UrlDecode($authDataB64);
$signature = base64UrlDecode($signatureB64);

$coseBinary = base64UrlDecode($storedPublicKeyCoseB64);

try {
    $pemPublicKey = coseToPem($coseBinary);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal decode public key: ' . $e->getMessage()]);
    exit;
}

$clientData = json_decode($clientDataJson, true);
$debug = [
    'client_type' => $clientData['type'] ?? 'missing',
    'client_challenge' => $clientData['challenge'] ?? 'missing',
    'client_origin' => $clientData['origin'] ?? 'missing',
    'expected_origin' => expectedOrigin(),
    'expected_rp_id' => expectedRpId(),
    'origin_match' => ($clientData['origin'] ?? '') === expectedOrigin(),
    'challenge_match' => hash_equals($expectedChallenge, base64UrlDecode($clientData['challenge'] ?? '')),
    'alg' => $storedAlg,
    'pem_preview' => substr($pemPublicKey, 0, 40),
    'sig_len' => strlen($signature),
    'auth_data_len' => strlen($authData),
];

$valid = verifyAssertion(
    $clientDataJson,
    $authData,
    $signature,
    $pemPublicKey,
    $storedAlg,
    $expectedChallenge,
    expectedOrigin(),
    expectedRpId()
);

if (!$valid) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Verifikasi signature passkey gagal', 'debug' => $debug]);
    exit;
}

setPasskeyVerified();
$_SESSION['passkey_verify_seq'] = ($_SESSION['passkey_verify_seq'] ?? 0) + 1;

echo json_encode([
    'success' => true,
    'message' => 'Verifikasi passkey berhasil',
]);
