<?php

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/users.php';

startSession();
requireAdmin();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$credentialId = $data['credentialId'] ?? '';
$publicKeyB64 = $data['publicKey'] ?? '';
$alg = $data['alg'] ?? null;

if ($credentialId === '' || $publicKeyB64 === '' || $alg === null) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Data credential tidak lengkap']);
    exit;
}

if (empty($_SESSION['passkey_challenge'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Sesi challenge tidak ditemukan, muat ulang halaman']);
    exit;
}

unset($_SESSION['passkey_challenge']);

$userId = (int) currentUser()['id'];
savePasskeyCredential($userId, $credentialId, $publicKeyB64, (int) $alg);

echo json_encode([
    'success' => true,
    'message' => 'Registrasi passkey admin berhasil.',
]);
