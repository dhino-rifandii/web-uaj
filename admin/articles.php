<?php
// admin/articles.php - Manajemen Artikel Khusyuk Itu Mudah
require_once __DIR__ . '/../config/db.php';
$activePage = 'articles';
$pageTitle = 'Artikel & Blog';

// Handle Action Toggle Status
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && !empty($_GET['id'])) {
    $token = $_GET['token'] ?? '';
    if (verifyCsrfToken($token)) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("UPDATE articles SET is_published = NOT is_published WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: articles.php?msg=status_updated');
        exit;
    }
}

// Handle Action Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    $token = $_GET['token'] ?? '';
    if (verifyCsrfToken($token)) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: articles.php?msg=deleted');
        exit;
    }
}

// Search filter
$search = trim($_GET['q'] ?? '');
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%"]);
    $articles = $stmt->fetchAll();
} else {
    $articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll();
}

require_once __DIR__ . '/inc_header.php';
?>

<!-- Header & CTA -->
<div class="admin-header-row">
    <div>
        <h2 class="admin-page-heading">Daftar Artikel &amp; Blog</h2>
        <p class="admin-page-desc">Kelola materi dakwah, kajian salat, dan artikel hikmah untuk website publik.</p>
    </div>
    <div>
        <a href="article-edit.php" class="admin-btn admin-btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Tulis Artikel Baru</span>
        </a>
    </div>
</div>

<!-- Feedback Message -->
<?php if (isset($_GET['msg'])): ?>
    <div class="admin-alert admin-alert-success">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <span>
            <?php
            if ($_GET['msg'] === 'status_updated') echo 'Status publikasi artikel berhasil diperbarui.';
            elseif ($_GET['msg'] === 'deleted') echo 'Artikel berhasil dihapus dari database.';
            elseif ($_GET['msg'] === 'created') echo 'Artikel baru berhasil dipublikasikan!';
            elseif ($_GET['msg'] === 'updated') echo 'Perubahan artikel berhasil disimpan!';
            else echo 'Operasi berhasil diproses.';
            ?>
        </span>
    </div>
<?php endif; ?>

<!-- Search Toolbar & Table Card -->
<div class="admin-table-card">
    <div class="admin-table-toolbar">
        <form method="GET" action="articles.php" style="display: flex; align-items: center; gap: 0.5rem; max-width: 320px; width: 100%;">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari judul artikel..." class="admin-form-input" style="height: 38px; font-size: 0.75rem;">
            <button type="submit" class="admin-btn admin-btn-secondary admin-btn-sm" style="height: 38px;">
                Cari
            </button>
            <?php if (!empty($search)): ?>
                <a href="articles.php" class="admin-btn admin-btn-sm" style="color: var(--admin-muted); font-size: 0.6875rem;">Reset</a>
            <?php endif; ?>
        </form>
        <span style="font-size: 0.75rem; color: var(--admin-muted); font-weight: 600;">
            Total: <?= count($articles) ?> artikel
        </span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="admin-th">Judul Artikel</th>
                    <th class="admin-th">Status</th>
                    <th class="admin-th">Penulis</th>
                    <th class="admin-th">Pembaca</th>
                    <th class="admin-th">Tanggal</th>
                    <th class="admin-th admin-th-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($articles)): ?>
                    <?php foreach ($articles as $art): ?>
                        <tr class="admin-tr">
                            <td class="admin-td" style="max-width: 280px;">
                                <a href="article-edit.php?id=<?= (int)$art['id'] ?>" style="font-weight: 700; color: var(--admin-primary); text-decoration: none; display: block; line-height: 1.35;" class="hover:text-[#C98283]">
                                    <?= htmlspecialchars($art['title']) ?>
                                </a>
                                <span style="font-size: 0.6875rem; color: var(--admin-muted); display: block; margin-top: 2px;">
                                    /blog/<?= htmlspecialchars($art['slug']) ?>
                                </span>
                            </td>
                            <td class="admin-td">
                                <a href="articles.php?action=toggle&id=<?= (int)$art['id'] ?>&token=<?= urlencode(generateCsrfToken()) ?>" title="Klik untuk ubah status" class="admin-badge <?= $art['is_published'] ? 'badge-published' : 'badge-draft' ?>" style="text-decoration: none; cursor: pointer;">
                                    <?= $art['is_published'] ? '● Tayang' : '○ Draft' ?>
                                </a>
                            </td>
                            <td class="admin-td" style="color: var(--admin-muted); font-size: 0.75rem;">
                                <?= htmlspecialchars($art['author'] ?: 'Admin') ?>
                            </td>
                            <td class="admin-td" style="color: var(--admin-muted); font-size: 0.75rem;">
                                <?= number_format((int)$art['views'], 0, ',', '.') ?> views
                            </td>
                            <td class="admin-td" style="color: var(--admin-muted); font-size: 0.75rem; white-space: nowrap;">
                                <?= date('d M Y', strtotime($art['created_at'])) ?>
                            </td>
                            <td class="admin-td admin-th-right" style="white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <a href="article-edit.php?id=<?= (int)$art['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm">
                                        Edit
                                    </a>
                                    <a href="articles.php?action=delete&id=<?= (int)$art['id'] ?>&token=<?= urlencode(generateCsrfToken()) ?>" data-confirm="Apakah Anda yakin ingin menghapus artikel ini? Tindakan ini tidak dapat dibatalkan." class="admin-btn admin-btn-danger-soft admin-btn-sm">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="admin-empty-state">
                            <p style="margin: 0 0 0.5rem;">
                                <?= !empty($search) ? 'Tidak ditemukan artikel yang sesuai dengan pencarian.' : 'Belum ada artikel dakwah di database.' ?>
                            </p>
                            <a href="article-edit.php" class="admin-stat-link">+ Tulis Artikel Sekarang</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
