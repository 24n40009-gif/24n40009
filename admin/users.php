<?php

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/users.php';

startSession();
requirePasskeyVerified();

$users = getAllUsers();
$auditLogs = getAuditLogs(20);
$message = $_GET['msg'] ?? null;

require_once __DIR__ . '/../lib/layout.php';
pageHead('Kelola User');
?>
<div class="wrap">
    <div class="card card-wide">
        <div class="header-bar">
            <div class="header-title">
                <div class="header-icon">👥</div>
                <div>
                    <h1>Pengelolaan User</h1>
                    <p class="subtitle" style="margin:0">CRUD user dengan audit log</p>
                </div>
            </div>
            <div class="nav" style="margin:0">
                <a class="btn" href="<?= url('admin/user-form.php') ?>">+ Tambah User</a>
                <a class="btn btn-secondary" href="<?= url('dashboard.php') ?>">Dashboard</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr))">
            <div class="stat-card">
                <div class="stat-label">Total User</div>
                <div class="stat-value"><?= count($users) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Admin</div>
                <div class="stat-value"><?= count(array_filter($users, fn($u) => $u['role'] === 'admin')) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">User</div>
                <div class="stat-value"><?= count(array_filter($users, fn($u) => $u['role'] === 'user')) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Log Perubahan</div>
                <div class="stat-value"><?= count($auditLogs) ?></div>
            </div>
        </div>

        <h2>Daftar User</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email Hash</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Role</th>
                        <th>Diperbarui</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $row): ?>
                        <tr>
                            <td><?= (int) $row['id'] ?></td>
                            <td><code><?= htmlspecialchars(emailHashPreview($row['email_sha512'])) ?></code></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td>
                                <span class="badge badge-<?= $row['role'] === 'admin' ? 'admin' : 'user' ?>">
                                    <?= htmlspecialchars($row['role']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['updated_at']) ?></td>
                            <td class="actions">
                                <a class="btn btn-secondary" style="padding:8px 14px; font-size:13px" href="<?= url('admin/user-form.php?id=' . (int) $row['id']) ?>">✏️ Edit</a>
                                <?php if ((int) $row['id'] !== (int) currentUser()['id']): ?>
                                    <a class="btn btn-danger" style="padding:8px 14px; font-size:13px" href="<?= url('admin/user-delete.php?id=' . (int) $row['id']) ?>"
                                       onclick="return confirm('Hapus user ini?')">🗑️ Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="divider"></div>

        <h2>Riwayat Perubahan (Audit Log)</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aksi</th>
                        <th>User ID</th>
                        <th>Oleh</th>
                        <th>Data Lama</th>
                        <th>Data Baru</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($auditLogs)): ?>
                        <tr><td colspan="6" class="empty-state">Belum ada perubahan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($auditLogs as $log): ?>
                            <tr>
                                <td><?= htmlspecialchars($log['changed_at']) ?></td>
                                <td><span class="badge badge-<?= strtolower($log['action']) === 'delete' ? 'admin' : (strtolower($log['action']) === 'create' ? 'user' : 'admin') ?>"><?= htmlspecialchars($log['action']) ?></span></td>
                                <td><?= htmlspecialchars((string) $log['user_id']) ?></td>
                                <td><?= htmlspecialchars($log['changed_by_name']) ?></td>
                                <td><code><?= htmlspecialchars((string) $log['old_data']) ?></code></td>
                                <td><code><?= htmlspecialchars((string) $log['new_data']) ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php pageFoot(); ?>
