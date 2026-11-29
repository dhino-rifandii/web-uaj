<?php
// admin/index.php - Dashboard CMS Khusyuk Itu Mudah
require_once __DIR__ . '/../config/db.php';
$activePage = 'dashboard';
$pageTitle = 'Dashboard Overview';

// Queries for statistics (actual database queries)
ensureFundraisingTable($pdo);
$total_articles = (int)$pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$published_articles = (int)$pdo->query("SELECT COUNT(*) FROM articles WHERE is_published = 1")->fetchColumn();
$draft_articles = (int)$pdo->query("SELECT COUNT(*) FROM articles WHERE is_published = 0")->fetchColumn();
$total_messages = (int)$pdo->query("SELECT COUNT(*) FROM feedbacks")->fetchColumn();
$unread_messages = (int)$pdo->query("SELECT COUNT(*) FROM feedbacks WHERE is_read = 0")->fetchColumn();
$total_prayers = (int)$pdo->query("SELECT COUNT(*) FROM daily_prayers")->fetchColumn();
$active_prayers = (int)$pdo->query("SELECT COUNT(*) FROM daily_prayers WHERE is_active = 1")->fetchColumn();
$total_fundraisings = (int)$pdo->query("SELECT COUNT(*) FROM fundraising_pamphlets")->fetchColumn();
$active_fundraisings = (int)$pdo->query("SELECT COUNT(*) FROM fundraising_pamphlets WHERE is_active = 1")->fetchColumn();

// Recent 5 messages
$recent_messages = $pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Recent 5 articles
$recent_articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Recent 4 prayer flyers
$recent_prayers = $pdo->query("SELECT * FROM daily_prayers ORDER BY prayer_date DESC, created_at DESC LIMIT 4")->fetchAll();

require_once __DIR__ . '/inc_header.php';
?>

<!-- 1. Welcome Banner (Deep Navy #0D1E36) -->
<section class="admin-banner" aria-label="Selamat Datang">
    <div class="admin-banner-text">
        <span class="admin-banner-label">Selamat Datang</span>
        <h2 class="admin-banner-title">Panel Kelola Khusyuk Itu Mudah</h2>
        <p class="admin-banner-desc">
            Kelola konten website, publikasi artikel dakwah, flyer doa harian, dan pantau pesan masuk dari jamaah secara terpadu.
        </p>
    </div>
    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
        <a href="fundraising.php" class="admin-banner-cta" style="background-color: var(--admin-navy); border: 1px solid rgba(255,255,255,0.2);">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
            <span>Pamflet Donasi (<?= $total_fundraisings ?>)</span>
        </a>
        <a href="doa.php" class="admin-banner-cta" style="background-color: var(--admin-navy); border: 1px solid rgba(255,255,255,0.2);">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21 15 16 10 5 21"/>
            </svg>
            <span>Unggah Flyer Doa (<?= $total_prayers ?>)</span>
        </a>
        <a href="article-edit.php" class="admin-banner-cta">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Tulis Artikel Baru</span>
        </a>
    </div>
</section>

<!-- 2. Balanced 2-Column Statistics Cards -->
<section class="admin-stats-grid" aria-label="Statistik Dashboard">
    
    <!-- Group A: Statistik Artikel & Blog -->
    <div class="admin-stat-card">
        <div class="admin-stat-card-header">
            <div class="admin-stat-header-title">
                <div class="admin-stat-header-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
                <span class="admin-stat-title-text">Materi &amp; Artikel Dakwah</span>
            </div>
            <a href="articles.php" class="admin-stat-link">Kelola Semua &rarr;</a>
        </div>

        <div class="admin-stat-metrics-row admin-stat-metrics-3">
            <!-- Total Artikel -->
            <div class="admin-metric-cell">
                <span class="admin-metric-label">Total Artikel</span>
                <span class="admin-metric-value"><?= number_format($total_articles, 0, ',', '.') ?></span>
                <span class="admin-metric-desc">Semua naskah</span>
            </div>

            <!-- Artikel Tayang -->
            <div class="admin-metric-cell">
                <span class="admin-metric-label">Artikel Tayang</span>
                <span class="admin-metric-value is-success"><?= number_format($published_articles, 0, ',', '.') ?></span>
                <span class="admin-metric-desc">Live di website</span>
            </div>

            <!-- Artikel Draft -->
            <div class="admin-metric-cell">
                <span class="admin-metric-label">Artikel Draft</span>
                <span class="admin-metric-value"><?= number_format($draft_articles, 0, ',', '.') ?></span>
                <span class="admin-metric-desc">Belum tayang</span>
            </div>
        </div>
    </div>

    <!-- Group B: Statistik Pesan Masuk -->
    <div class="admin-stat-card">
        <div class="admin-stat-card-header">
            <div class="admin-stat-header-title">
                <div class="admin-stat-header-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
                <span class="admin-stat-title-text">Interaksi &amp; Pesan Jamaah</span>
            </div>
            <a href="messages.php" class="admin-stat-link">Buka Kotak Masuk &rarr;</a>
        </div>

        <div class="admin-stat-metrics-row admin-stat-metrics-2">
            <!-- Total Pesan -->
            <div class="admin-metric-cell">
                <span class="admin-metric-label">Total Pesan</span>
                <span class="admin-metric-value"><?= number_format($total_messages, 0, ',', '.') ?></span>
                <span class="admin-metric-desc">Dari formulir kontak</span>
            </div>

            <!-- Belum Dibaca -->
            <div class="admin-metric-cell">
                <span class="admin-metric-label">Pesan Belum Dibaca</span>
                <span class="admin-metric-value <?= $unread_messages > 0 ? 'is-rose' : '' ?>"><?= number_format($unread_messages, 0, ',', '.') ?></span>
                <span class="admin-metric-desc"><?= $unread_messages > 0 ? 'Perlu ditanggapi segera' : 'Semua telah dibaca' ?></span>
            </div>
        </div>
    </div>

</section>

<!-- 3. Aktivitas Terbaru (Artikel Terbaru & Pesan Masuk) -->
<section class="admin-activity-grid" aria-label="Aktivitas Terbaru">
    
    <!-- Left: Artikel Terbaru -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title">Artikel Terbaru</h3>
            <a href="articles.php" class="admin-card-link">Lihat Semua &rarr;</a>
        </div>

        <?php if (!empty($recent_articles)): ?>
            <div class="admin-list">
                <?php foreach ($recent_articles as $art): ?>
                    <div class="admin-list-item">
                        <div class="admin-list-info">
                            <h4 class="admin-list-title">
                                <a href="article-edit.php?id=<?= (int)$art['id'] ?>">
                                    <?= htmlspecialchars($art['title']) ?>
                                </a>
                            </h4>
                            <div class="admin-list-meta">
                                <span><?= date('d M Y', strtotime($art['created_at'])) ?></span>
                                <span>&bull;</span>
                                <span><?= number_format((int)$art['views'], 0, ',', '.') ?> pembaca</span>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <span class="admin-badge <?= $art['is_published'] ? 'badge-published' : 'badge-draft' ?>">
                                <?= $art['is_published'] ? 'Tayang' : 'Draft' ?>
                            </span>
                            <a href="article-edit.php?id=<?= (int)$art['id'] ?>" class="admin-stat-link" style="font-size: 0.6875rem;">
                                Edit
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="admin-empty-state">
                <p>Belum ada artikel yang ditambahkan.</p>
                <a href="article-edit.php" class="admin-stat-link">+ Buat Artikel Pertama</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right: Pesan Masuk Terbaru -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title">Pesan Masuk Terbaru</h3>
            <a href="messages.php" class="admin-card-link">Buka Semua &rarr;</a>
        </div>

        <?php if (!empty($recent_messages)): ?>
            <div class="admin-list">
                <?php foreach ($recent_messages as $msg): ?>
                    <div class="admin-message-item">
                        <div class="admin-message-header">
                            <strong class="admin-message-sender" title="<?= htmlspecialchars($msg['email']) ?>">
                                <?= htmlspecialchars($msg['email']) ?>
                            </strong>
                            <span class="admin-message-date"><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></span>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                            <span class="admin-topic-tag">
                                <?= htmlspecialchars($msg['topic']) ?>
                            </span>
                            <span class="admin-badge <?= !empty($msg['is_read']) ? 'badge-read' : 'badge-unread' ?>">
                                <?= !empty($msg['is_read']) ? 'Dibaca' : 'Baru' ?>
                            </span>
                        </div>
                        <p class="admin-message-body">
                            <?= htmlspecialchars($msg['message']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="admin-empty-state">
                <p>Belum ada pesan masuk dari formulir kontak.</p>
            </div>
        <?php endif; ?>
    </div>

</section>

<!-- 4. Flyer Doa Harian Terkini -->
<section style="margin-top: 2rem;">
    <div class="admin-card">
        <div class="admin-card-header">
            <div style="display: flex; align-items: center; gap: 0.625rem;">
                <h3 class="admin-card-title">Flyer Doa Harian Terkini</h3>
                <span style="font-size: 0.75rem; background: rgba(20,43,77,0.06); color: var(--admin-navy); padding: 0.15rem 0.5rem; border-radius: 999px; font-weight: 600;">
                    <?= $active_prayers ?> Tayang / <?= $total_prayers ?> Total
                </span>
            </div>
            <a href="doa.php" class="admin-card-link">Kelola Flyer &rarr;</a>
        </div>

        <?php if (!empty($recent_prayers)): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; padding: 1.25rem;">
                <?php foreach ($recent_prayers as $p): ?>
                    <div style="border: 1px solid var(--admin-border); border-radius: 10px; overflow: hidden; background: #FAF5ED; display: flex; flex-direction: column;">
                        <div style="background: #0D1E36; aspect-ratio: 4/5; width: 100%; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            <img src="../<?= htmlspecialchars($p['flyer_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" style="width: 100%; height: 100%; object-fit: contain;">
                            <span style="position: absolute; top: 6px; right: 6px; font-size: 0.625rem;" class="admin-badge <?= $p['is_active'] ? 'admin-badge-success' : 'admin-badge-draft' ?>">
                                <?= $p['is_active'] ? 'Tayang' : 'Draft' ?>
                            </span>
                        </div>
                        <div style="padding: 0.75rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <span style="font-size: 0.625rem; color: var(--admin-muted); display: block; margin-bottom: 0.25rem;">
                                    <?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>
                                </span>
                                <h4 style="font-family: var(--admin-font-serif); font-size: 0.875rem; font-weight: 700; color: var(--admin-navy); margin: 0; line-height: 1.3;">
                                    <?= htmlspecialchars($p['title']) ?>
                                </h4>
                            </div>
                            <div style="margin-top: 0.75rem; padding-top: 0.5rem; border-top: 1px solid var(--admin-border); display: flex; justify-content: flex-end;">
                                <a href="doa.php?edit=<?= (int)$p['id'] ?>" class="admin-stat-link" style="font-size: 0.6875rem;">Edit Flyer &rarr;</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="admin-empty-state">
                <p>Belum ada flyer doa harian.</p>
                <a href="doa.php" class="admin-stat-link">+ Unggah Flyer Pertama</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
