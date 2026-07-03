<?php

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/users.php';

startSession();
requireLogin();

$user = currentUser();
$dbUser = findUserById((int) $user['id']);
$hasPasskey = !empty($dbUser['raw_id_base64url']);
$recentLogs = isAdmin() ? getAuditLogs(5) : [];

require_once __DIR__ . '/lib/layout.php';
pageHead('Dashboard');
?>
<div class="dash-wrap">
    <div class="dash-header">
        <div class="dash-profile">
            <div class="dash-avatar">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </div>
            <div class="dash-info">
                <h1 class="dash-name">Halo, <?= htmlspecialchars($user['name']) ?></h1>
                <p class="dash-role">
                    <span class="badge badge-<?= htmlspecialchars($user['role']) ?>"><?= htmlspecialchars($user['role']) ?></span>
                </p>
            </div>
        </div>
        <a class="btn btn-secondary" href="<?= url('logout.php') ?>">🚪 Logout</a>
    </div>

    <div class="dash-grid">
        <div class="dash-card">
            <div class="dash-card-icon dash-card-icon-purple">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            </div>
            <div class="dash-card-label">Telepon</div>
            <div class="dash-card-value"><?= htmlspecialchars(maskPhone($user['phone'] ?? $dbUser['phone'])) ?></div>
        </div>

        <div class="dash-card">
            <div class="dash-card-icon dash-card-icon-blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>
            </div>
            <div class="dash-card-label">Metode Login</div>
            <div class="dash-card-value">Google SSO + OTP</div>
        </div>

        <?php if (isAdmin()): ?>
            <div class="dash-card">
                <div class="dash-card-icon dash-card-icon-<?= $hasPasskey ? 'green' : 'orange' ?>">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M12 8v4"></path><path d="M12 16h.01"></path></svg>
                </div>
                <div class="dash-card-label">Status Passkey</div>
                <div class="dash-card-value">
                    <?php if ($hasPasskey): ?>
                        <span style="color:var(--success)">Aktif</span>
                    <?php else: ?>
                        <span style="color:var(--warning)">Belum Terdaftar</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="dash-card">
                <div class="dash-card-icon dash-card-icon-green">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <div class="dash-card-label">Email</div>
                <div class="dash-card-value" style="font-size:14px;word-break:break-all"><?= htmlspecialchars($user['email'] ?? '-') ?></div>
            </div>
        <?php endif; ?>
    </div>

    <?php if (isAdmin()): ?>
        <div class="dash-actions">
            <a class="btn" href="<?= url('admin/biometric-gate.php') ?>">👥 Kelola User</a>
            <?php if (!$hasPasskey): ?>
                <a class="btn btn-success" href="<?= url('register-biometric.php') ?>">🔐 Daftarkan Passkey</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (isAdmin() && !$hasPasskey): ?>
        <div class="alert alert-warning" style="margin-top:24px">
            ⚠️ Sebelum mengakses halaman CRUD, admin harus mendaftarkan passkey terlebih dahulu.
        </div>
    <?php endif; ?>

    <?php if (isAdmin()): ?>
        <div class="dash-section">
            <div class="dash-section-header">
                <h2 class="dash-section-title">🕒 5 Riwayat Perubahan Terbaru</h2>
                <a class="dash-section-link" href="<?= url('admin/users.php') ?>">Lihat semua →</a>
            </div>
            <?php if (empty($recentLogs)): ?>
                <div class="dash-empty">Belum ada riwayat perubahan.</div>
            <?php else: ?>
                <div class="dash-history">
                    <?php foreach ($recentLogs as $log): ?>
                        <div class="dash-history-item">
                            <div class="dash-history-dot dash-history-dot-<?= strtolower($log['action']) === 'delete' ? 'delete' : (strtolower($log['action']) === 'create' ? 'create' : 'update') ?>"></div>
                            <div class="dash-history-body">
                                <div class="dash-history-top">
                                    <span class="dash-history-action"><?= htmlspecialchars($log['action']) ?></span>
                                    <span class="dash-history-time"><?= htmlspecialchars($log['changed_at']) ?></span>
                                </div>
                                <div class="dash-history-detail">
                                    User ID <strong>#<?= htmlspecialchars((string) $log['user_id']) ?></strong> oleh <?= htmlspecialchars($log['changed_by_name']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php pageFoot(); ?>
