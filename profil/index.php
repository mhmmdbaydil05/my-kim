<?php
$pageTitle = 'Profil Saya';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$user = getCurrentUser();
?>

<div class="profile-header"></div>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="profile-avatar-section">
                        <?php if ($user['foto_profil']): ?>
                            <img src="<?= BASE_URL ?>/uploads/profiles/<?= $user['foto_profil'] ?>" alt="Profil" class="profile-avatar">
                        <?php else: ?>
                            <div class="profile-avatar-placeholder-lg">
                                <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <h2 class="profile-name"><?= sanitize($user['nama_lengkap']) ?></h2>
                        <span class="profile-role">
                            <iconify-icon icon="mdi:shield-check" class="iconify"></iconify-icon>
                            <?= $user['role'] === 'admin' ? 'Administrator' : 'Anggota' ?>
                        </span>
                        <?php if ($user['bio']): ?>
                            <p style="color:var(--gray-500);margin-top:var(--space-3);font-size:var(--font-size-sm);"><?= sanitize($user['bio']) ?></p>
                        <?php endif; ?>
                        <div class="mt-4">
                            <a href="<?= BASE_URL ?>/profil/edit.php" class="btn btn-admin btn-admin-primary">
                                <iconify-icon icon="mdi:pencil" class="iconify"></iconify-icon>
                                Edit Profil
                            </a>
                        </div>
                    </div>
                    
                    <div class="profile-info">
                        <div class="profile-info-item">
                            <iconify-icon icon="mdi:email-outline" class="iconify"></iconify-icon>
                            <div>
                                <div class="profile-info-label">Email</div>
                                <div class="profile-info-value"><?= sanitize($user['email']) ?></div>
                            </div>
                        </div>
                        <?php if ($user['no_hp']): ?>
                        <div class="profile-info-item">
                            <iconify-icon icon="mdi:phone-outline" class="iconify"></iconify-icon>
                            <div>
                                <div class="profile-info-label">Nomor HP</div>
                                <div class="profile-info-value"><?= sanitize($user['no_hp']) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($user['provinsi'] || $user['kota']): ?>
                        <div class="profile-info-item">
                            <iconify-icon icon="mdi:map-marker-outline" class="iconify"></iconify-icon>
                            <div>
                                <div class="profile-info-label">Asal</div>
                                <div class="profile-info-value"><?= sanitize(($user['kota'] ? $user['kota'] . ', ' : '') . ($user['provinsi'] ?? '')) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($user['alamat']): ?>
                        <div class="profile-info-item">
                            <iconify-icon icon="mdi:home-outline" class="iconify"></iconify-icon>
                            <div>
                                <div class="profile-info-label">Alamat</div>
                                <div class="profile-info-value"><?= sanitize($user['alamat']) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($user['instagram'] || $user['youtube'] || $user['twitter']): ?>
                        <div class="profile-info-item">
                            <iconify-icon icon="mdi:link-variant" class="iconify"></iconify-icon>
                            <div>
                                <div class="profile-info-label">Sosial Media</div>
                                <div class="profile-info-value d-flex gap-3 flex-wrap">
                                    <?php if ($user['instagram']): ?>
                                        <a href="<?= sanitize($user['instagram']) ?>" target="_blank" style="color:var(--primary-500);">
                                            <iconify-icon icon="mdi:instagram" class="iconify me-1"></iconify-icon>Instagram
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($user['youtube']): ?>
                                        <a href="<?= sanitize($user['youtube']) ?>" target="_blank" style="color:var(--error);">
                                            <iconify-icon icon="mdi:youtube" class="iconify me-1"></iconify-icon>YouTube
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($user['twitter']): ?>
                                        <a href="<?= sanitize($user['twitter']) ?>" target="_blank" style="color:var(--info);">
                                            <iconify-icon icon="mdi:twitter" class="iconify me-1"></iconify-icon>Twitter
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="profile-info-item">
                            <iconify-icon icon="mdi:calendar-outline" class="iconify"></iconify-icon>
                            <div>
                                <div class="profile-info-label">Bergabung Sejak</div>
                                <div class="profile-info-value"><?= formatDate($user['created_at']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
