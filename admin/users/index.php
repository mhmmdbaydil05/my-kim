<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$db = getDB();

// Handle approve/reject
if (isset($_GET['action']) && isset($_GET['uid'])) {
    $uid    = intval($_GET['uid']);
    $action = $_GET['action'];

    if ($uid != $_SESSION['user_id']) {
        if ($action === 'approve') {
            $db->prepare("UPDATE users SET status = 'active' WHERE id = ? AND role = 'kim'")->execute([$uid]);
            setFlash('success', 'Pendaftaran KIM berhasil disetujui.');
        } elseif ($action === 'reject') {
            $db->prepare("UPDATE users SET status = 'rejected' WHERE id = ? AND role = 'kim'")->execute([$uid]);
            setFlash('success', 'Pendaftaran KIM telah ditolak.');
        } elseif ($action === 'toggle_role') {
            $user = $db->prepare("SELECT role FROM users WHERE id = ?");
            $user->execute([$uid]);
            $user = $user->fetch();
            if ($user) {
                $newRole = $user['role'] === 'admin' ? 'user' : 'admin';
                $db->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$newRole, $uid]);
                setFlash('success', 'Role pengguna berhasil diubah.');
            }
        }
    } else {
        setFlash('error', 'Anda tidak bisa mengubah akun sendiri.');
    }
    header('Location: ' . BASE_URL . '/admin/users/');
    exit;
}

// Filter
$filter = $_GET['filter'] ?? 'all';
$filterMap = [
    'pending'  => "WHERE role = 'kim' AND (status = 'pending' OR status IS NULL)",
    'active'   => "WHERE status = 'active'",
    'rejected' => "WHERE status = 'rejected'",
    'all'      => '',
];
$whereClause = $filterMap[$filter] ?? '';
$users = $db->query("SELECT * FROM users $whereClause ORDER BY created_at DESC")->fetchAll();

$pendingCount = $db->query("SELECT COUNT(*) FROM users WHERE role = 'kim' AND (status = 'pending' OR status IS NULL)")->fetchColumn();

$pageTitle = 'Kelola Pengguna';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Filter Tabs -->
<div style="display:flex;gap:var(--space-2);margin-bottom:var(--space-4);flex-wrap:wrap;">
    <?php
    $tabs = [
        'all'      => ['label' => 'Semua', 'icon' => 'mdi:account-group'],
        'pending'  => ['label' => 'Pending KIM', 'icon' => 'mdi:clock-outline', 'badge' => $pendingCount],
        'active'   => ['label' => 'Aktif', 'icon' => 'mdi:check-circle'],
        'rejected' => ['label' => 'Ditolak', 'icon' => 'mdi:close-circle'],
    ];
    foreach ($tabs as $key => $tab):
        $isActive = $filter === $key;
    ?>
    <a href="?filter=<?= $key ?>"
       style="display:inline-flex;align-items:center;gap:6px;padding:var(--space-2) var(--space-4);border-radius:var(--radius-md);border:1px solid <?= $isActive ? 'var(--primary-500)' : 'var(--gray-200)' ?>;background:<?= $isActive ? 'var(--primary-500)' : '#fff' ?>;color:<?= $isActive ? '#fff' : 'var(--gray-700)' ?>;font-weight:600;font-size:var(--font-size-sm);text-decoration:none;">
        <iconify-icon icon="<?= $tab['icon'] ?>"></iconify-icon>
        <?= $tab['label'] ?>
        <?php if (!empty($tab['badge']) && $tab['badge'] > 0): ?>
            <span style="background:<?= $isActive ? '#fff' : '#ef4444' ?>;color:<?= $isActive ? 'var(--primary-600)' : '#fff' ?>;border-radius:99px;padding:0 7px;font-size:11px;font-weight:700;min-width:20px;text-align:center;"><?= $tab['badge'] ?></span>
        <?php endif; ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="admin-table-card">
    <div class="admin-table-header">
        <h3 class="admin-table-title">
            <?= $tabs[$filter]['label'] ?? 'Semua' ?> (<?= count($users) ?>)
        </h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>Asal</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($u['foto_profil']): ?>
                                <img src="<?= BASE_URL ?>/uploads/profiles/<?= $u['foto_profil'] ?>" alt="" class="user-avatar-sm">
                            <?php else: ?>
                                <div class="user-avatar-sm user-avatar-placeholder"><?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <div style="font-weight:600;font-size:var(--font-size-sm);"><?= sanitize($u['nama_lengkap']) ?></div>
                        </div>
                    </td>
                    <td style="font-size:var(--font-size-sm);"><?= sanitize($u['email']) ?></td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);">
                        <?= sanitize(($u['kota'] ? $u['kota'] : '') . ($u['provinsi'] ? ', ' . $u['provinsi'] : '')) ?: '-' ?>
                    </td>
                    <td>
                        <?php
                        $roleColor = ['admin' => 'badge-admin', 'kim' => 'badge-published', 'user' => 'badge-user'];
                        $roleName  = ['admin' => 'Admin', 'kim' => 'KIM Daerah', 'user' => 'User'];
                        ?>
                        <span class="badge-status <?= $roleColor[$u['role']] ?? 'badge-user' ?>">
                            <?= $roleName[$u['role']] ?? ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $status = $u['status'] ?? 'active';
                        $statusColor = ['active' => '#16a34a', 'pending' => '#d97706', 'rejected' => '#ef4444'];
                        $statusLabel = ['active' => 'Aktif', 'pending' => 'Menunggu', 'rejected' => 'Ditolak'];
                        ?>
                        <span style="display:inline-flex;align-items:center;gap:4px;font-size:var(--font-size-xs);font-weight:600;color:<?= $statusColor[$status] ?? '#6b7280' ?>;">
                            <span style="width:7px;height:7px;border-radius:50%;background:<?= $statusColor[$status] ?? '#6b7280' ?>;display:inline-block;"></span>
                            <?= $statusLabel[$status] ?? ucfirst($status) ?>
                        </span>
                    </td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= formatDate($u['created_at']) ?></td>
                    <td>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <div class="d-flex gap-2 flex-wrap">
                            <?php if ($u['role'] === 'kim' && ($u['status'] === 'pending' || empty($u['status']))): ?>
                                <!-- Tombol approve/reject untuk KIM pending -->
                                <a href="?action=approve&uid=<?= $u['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-success" data-confirm="Setujui pendaftaran KIM ini?">
                                    <iconify-icon icon="mdi:check"></iconify-icon> Setujui
                                </a>
                                <a href="?action=reject&uid=<?= $u['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-danger" data-confirm="Tolak pendaftaran KIM ini?">
                                    <iconify-icon icon="mdi:close"></iconify-icon> Tolak
                                </a>
                            <?php elseif ($u['role'] !== 'kim' || $u['status'] === 'active'): ?>
                                <!-- Toggle role untuk user biasa -->
                                <a href="?action=toggle_role&uid=<?= $u['id'] ?>"
                                   class="btn btn-admin btn-admin-sm <?= $u['role'] === 'admin' ? 'btn-admin-warning' : 'btn-admin-primary' ?>"
                                   data-confirm="Ubah role pengguna ini?">
                                    <?= $u['role'] === 'admin' ? 'Jadikan User' : 'Jadikan Admin' ?>
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                            <span style="font-size:var(--font-size-xs);color:var(--gray-400);">Anda</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($users)): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">Tidak ada pengguna di kategori ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<div class="admin-table-card">
    <div class="admin-table-header">
        <h3 class="admin-table-title">Semua Pengguna (<?= count($users) ?>)</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>Asal</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($u['foto_profil']): ?>
                                <img src="<?= BASE_URL ?>/uploads/profiles/<?= $u['foto_profil'] ?>" alt="" class="user-avatar-sm">
                            <?php else: ?>
                                <div class="user-avatar-sm user-avatar-placeholder"><?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <div style="font-weight:600;font-size:var(--font-size-sm);"><?= sanitize($u['nama_lengkap']) ?></div>
                        </div>
                    </td>
                    <td style="font-size:var(--font-size-sm);"><?= sanitize($u['email']) ?></td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);">
                        <?= sanitize(($u['kota'] ? $u['kota'] : '') . ($u['provinsi'] ? ', ' . $u['provinsi'] : '')) ?: '-' ?>
                    </td>
                    <td>
                        <span class="badge-status <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= formatDate($u['created_at']) ?></td>
                    <td>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <a href="<?= BASE_URL ?>/admin/users/?toggle_role=<?= $u['role'] ?>&uid=<?= $u['id'] ?>" 
                               class="btn btn-admin btn-admin-sm <?= $u['role'] === 'admin' ? 'btn-admin-warning' : 'btn-admin-primary' ?>"
                               data-confirm="Ubah role pengguna ini?">
                                <?= $u['role'] === 'admin' ? 'Jadikan User' : 'Jadikan Admin' ?>
                            </a>
                        <?php else: ?>
                            <span style="font-size:var(--font-size-xs);color:var(--gray-400);">Anda</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
