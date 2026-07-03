<?php

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/otp.php';

function findUserByEmailHash(string $emailSha512): ?array
{
    $pdo = db();

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email_sha512 = ? LIMIT 1');
    $stmt->execute([$emailSha512]);

    $user = $stmt->fetch();

    return $user ?: null;
}

function findUserById(int $id): ?array
{
    $pdo = db();

    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);

    $user = $stmt->fetch();

    return $user ?: null;
}

function getAllUsers(): array
{
    $pdo = db();

    return $pdo->query('SELECT * FROM users ORDER BY id ASC')->fetchAll();
}

function getAuditLogs(int $limit = 50): array
{
    $pdo = db();

    $stmt = $pdo->prepare(
        'SELECT l.*, u.name AS changed_by_name
         FROM user_audit_log l
         JOIN users u ON u.id = l.changed_by
         ORDER BY l.changed_at DESC
         LIMIT ?'
    );
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function userToAudit(array $user): array
{
    return [
        'id' => (int) $user['id'],
        'email_sha512' => $user['email_sha512'],
        'name' => $user['name'],
        'phone' => $user['phone'],
        'role' => $user['role'],
    ];
}

function writeAuditLog(string $action, int $changedBy, ?int $userId, ?array $oldData, ?array $newData): void
{
    $pdo = db();

    $stmt = $pdo->prepare(
        'INSERT INTO user_audit_log (user_id, action, changed_by, old_data, new_data)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $userId,
        $action,
        $changedBy,
        $oldData ? json_encode($oldData, JSON_UNESCAPED_UNICODE) : null,
        $newData ? json_encode($newData, JSON_UNESCAPED_UNICODE) : null,
    ]);
}

function createUser(int $changedBy, string $email, string $name, string $phone, string $role): array
{
    $pdo = db();

    $emailSha512 = hashEmail($email);
    $phone = formatPhone($phone);

    if (!in_array($role, ['admin', 'user'], true)) {
        throw new InvalidArgumentException('Role tidak valid.');
    }

    if (findUserByEmailHash($emailSha512)) {
        throw new InvalidArgumentException('Email sudah terdaftar.');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO users (email_sha512, name, phone, role) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$emailSha512, $name, $phone, $role]);

    $id = (int) $pdo->lastInsertId();
    $user = findUserById($id);

    writeAuditLog('CREATE', $changedBy, $id, null, userToAudit($user));

    return $user;
}

function updateUser(int $changedBy, int $id, ?string $email, string $name, string $phone, string $role): array
{
    $pdo = db();

    $existing = findUserById($id);
    if (!$existing) {
        throw new InvalidArgumentException('User tidak ditemukan.');
    }

    // Jika email baru tidak diisi, pertahankan email (hash) yang lama.
    if ($email === null || trim($email) === '') {
        $emailSha512 = $existing['email_sha512'];
    } else {
        $emailSha512 = hashEmail($email);
    }

    $phone = formatPhone($phone);

    if (!in_array($role, ['admin', 'user'], true)) {
        throw new InvalidArgumentException('Role tidak valid.');
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email_sha512 = ? AND id <> ? LIMIT 1');
    $stmt->execute([$emailSha512, $id]);
    if ($stmt->fetch()) {
        throw new InvalidArgumentException('Email sudah digunakan user lain.');
    }

    $oldData = userToAudit($existing);

    $stmt = $pdo->prepare(
        'UPDATE users SET email_sha512 = ?, name = ?, phone = ?, role = ? WHERE id = ?'
    );
    $stmt->execute([$emailSha512, $name, $phone, $role, $id]);

    $user = findUserById($id);
    writeAuditLog('UPDATE', $changedBy, $id, $oldData, userToAudit($user));

    return $user;
}

function deleteUser(int $changedBy, int $id): void
{
    $pdo = db();

    $existing = findUserById($id);
    if (!$existing) {
        throw new InvalidArgumentException('User tidak ditemukan.');
    }

    if ($id === $changedBy) {
        throw new InvalidArgumentException('Tidak dapat menghapus akun sendiri.');
    }

    $oldData = userToAudit($existing);

    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);

    // User sudah dihapus, jadi user_id pada audit log diset NULL (sesuai ON DELETE SET NULL).
    // Identitas user yang dihapus tetap tercatat pada kolom old_data.
    writeAuditLog('DELETE', $changedBy, null, $oldData, null);
}

function savePasskeyCredential(int $userId, string $credentialId, string $publicKeyCose, int $alg): void
{
    $pdo = db();

    $stmt = $pdo->prepare(
        'UPDATE users SET raw_id_base64url = ?, public_key = ?, credential_alg = ? WHERE id = ?'
    );
    $stmt->execute([$credentialId, $publicKeyCose, $alg, $userId]);
}

function emailHashPreview(string $hash): string
{
    return substr($hash, 0, 16) . '...';
}
