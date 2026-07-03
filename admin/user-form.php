<?php

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/users.php';

startSession();
requirePasskeyVerified();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$user = $isEdit ? findUserById($id) : null;
$error = null;

if ($isEdit && !$user) {
    header('Location: ' . url('admin/users.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $phone = preg_replace('/\D/', '', $_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $adminId = (int) currentUser()['id'];

    try {
        if ($name === '' || $phone === '') {
            throw new InvalidArgumentException('Nama dan nomor wajib diisi.');
        }

        if ($isEdit) {
            // Email opsional saat edit: kosong = email lama dipertahankan.
            updateUser($adminId, $id, $email === '' ? null : $email, $name, $phone, $role);
            $msg = 'Data berhasil diperbarui.';
        } else {
            if ($email === '') {
                throw new InvalidArgumentException('Email wajib diisi.');
            }
            createUser($adminId, $email, $name, $phone, $role);
            $msg = 'User berhasil ditambahkan.';
        }

        header('Location: ' . url('admin/users.php?msg=' . urlencode($msg)));
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

$editingAdmin = $isEdit && ($user['role'] ?? '') === 'admin';
$pageTitle = $isEdit ? ($editingAdmin ? 'Edit Admin' : 'Edit User') : 'Tambah User';

require_once __DIR__ . '/../lib/layout.php';
pageHead($pageTitle);
?>
<div class="wrap">
    <div class="card card-wide" style="max-width:520px">
        <div class="header-bar" style="margin-bottom:20px">
            <div class="header-title">
                <div class="header-icon"><?= $isEdit ? '✏️' : '➕' ?></div>
                <div>
                    <h1><?= htmlspecialchars($pageTitle) ?></h1>
                    <p class="subtitle" style="margin:0">
                        <?= $isEdit ? 'Klik "Ganti" untuk mengubah data tertentu' : 'Lengkapi data user baru' ?>
                    </p>
                </div>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">📧 Email</label>
                <?php if ($isEdit): ?>
                    <div class="field-locked">
                        <input type="email" id="email" name="email" data-locked="1"
                               placeholder="•••••• (email tersimpan)" disabled>
                        <button type="button" class="btn-secondary btn-ganti" data-target="email">Ganti</button>
                    </div>
                <?php else: ?>
                    <input type="email" id="email" name="email" required
                           placeholder="user@example.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="name">👤 Nama Lengkap</label>
                <?php if ($isEdit): ?>
                    <div class="field-locked">
                        <input type="text" id="name" name="name" required data-locked="1"
                               placeholder="Nama user" readonly
                               value="<?= htmlspecialchars($_POST['name'] ?? ($user['name'] ?? '')) ?>">
                        <button type="button" class="btn-secondary btn-ganti" data-target="name">Ganti</button>
                    </div>
                <?php else: ?>
                    <input type="text" id="name" name="name" required
                           placeholder="Nama user"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="phone">📱 Nomor WhatsApp</label>
                <?php if ($isEdit): ?>
                    <div class="field-locked">
                        <input type="text" id="phone" name="phone" required data-locked="1"
                               placeholder="62812xxxxxxx" inputmode="numeric" readonly
                               value="<?= htmlspecialchars($_POST['phone'] ?? ($user['phone'] ?? '')) ?>">
                        <button type="button" class="btn-secondary btn-ganti" data-target="phone">Ganti</button>
                    </div>
                <?php else: ?>
                    <input type="text" id="phone" name="phone" required
                           placeholder="62812xxxxxxx" inputmode="numeric"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="role">🛡️ Role</label>
                <select id="role" name="role">
                    <?php
                    $selectedRole = $_POST['role'] ?? ($user['role'] ?? 'user');
                    foreach (['user' => 'User', 'admin' => 'Administrator'] as $roleOption => $roleLabel):
                    ?>
                        <option value="<?= $roleOption ?>" <?= $selectedRole === $roleOption ? 'selected' : '' ?>>
                            <?= $roleLabel ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-block"><?= $isEdit ? '💾 Simpan Perubahan' : '➕ Tambah User' ?></button>
        </form>

        <div class="nav" style="margin-top:20px; justify-content:center">
            <a class="btn btn-secondary" href="<?= url('admin/users.php') ?>">← Kembali ke Daftar User</a>
        </div>
    </div>
</div>
<style>
.field-locked { display: flex; gap: 8px; align-items: stretch; }
.field-locked input { flex: 1; }
.field-locked .btn-ganti { white-space: nowrap; padding: 0 16px; }
.field-locked input[disabled],
.field-locked input[readonly] { opacity: 0.7; cursor: not-allowed; }
</style>
<script>
document.querySelectorAll('.btn-ganti').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-target');
        var input = document.getElementById(id);
        if (!input) return;

        input.disabled = false;
        input.readOnly = false;
        input.removeAttribute('data-locked');

        if (id === 'email') {
            input.value = '';
            input.placeholder = 'Masukkan email baru';
        }

        input.focus();
        btn.remove();
    });
});

var phoneInput = document.getElementById('phone');
if (phoneInput) {
    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });
}
</script>
<?php pageFoot(); ?>
