<?php

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/users.php';

startSession();
requirePasskeyVerified();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: ' . url('admin/users.php'));
    exit;
}

$target = findUserById($id);

if (!$target) {
    header('Location: ' . url('admin/users.php?msg=' . urlencode('User tidak ditemukan.')));
    exit;
}

// Menghapus user ber-role admin membutuhkan verifikasi biometrik ulang (step-up).
if ($target['role'] === 'admin') {
    $key = 'stepup_delete_seq_' . $id;
    $currentSeq = $_SESSION['passkey_verify_seq'] ?? 0;

    if (!isset($_SESSION[$key]) || $currentSeq <= $_SESSION[$key]) {
        // Catat baseline verifikasi lalu paksa scan biometrik ulang.
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = $currentSeq;
        }
        $returnPath = 'admin/user-delete.php?id=' . $id;
        header('Location: ' . url('admin/biometric-gate.php?force=1&return=' . urlencode($returnPath)));
        exit;
    }

    // Verifikasi baru berhasil dilakukan setelah permintaan hapus.
    unset($_SESSION[$key]);
}

try {
    deleteUser((int) currentUser()['id'], $id);
    $msg = 'User berhasil dihapus.';
} catch (InvalidArgumentException $e) {
    $msg = $e->getMessage();
    header('Location: ' . url('admin/users.php?msg=' . urlencode($msg)));
    exit;
}

header('Location: ' . url('admin/users.php?msg=' . urlencode($msg)));
exit;
