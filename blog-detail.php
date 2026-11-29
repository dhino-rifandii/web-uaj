<?php
// blog-detail.php - Detail Artikel
require_once __DIR__ . '/config/db.php';

$settings = getSiteSettings($pdo);
$slug = trim($_GET['slug'] ?? '');

if (empty($slug) || !preg_match('/^[a-zA-Z0-9_-]+$/', $slug)) {
    http_response_code(404);
    header('Location: blog.php');
    exit;
}

// Fetch article
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? AND is_published = 1 LIMIT 1");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    header('Location: blog.php');
    exit;
}

// Increment views
try {
    $upStmt = $pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?");
    $upStmt->execute([$article['id']]);
} catch (Exception $e) {}

// Fetch related articles
$relStmt = $pdo->prepare("SELECT * FROM articles WHERE is_published = 1 AND id != ? ORDER BY created_at DESC LIMIT 2");
$relStmt->execute([$article['id']]);
$related = $relStmt->fetchAll();

$pageTitle = $article['title'] . ' | Khusyuk Itu Mudah';
require_once __DIR__ . '/includes/header.php';
?>

<main class="min-h-screen bg-[#FAF5ED] py-16 sm:py-20 px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#737985] mb-8">
            <a href="index.php" class="hover:text-[#142B4D]">Beranda</a>
            <span>/</span>
            <a href="blog.php" class="hover:text-[#142B4D]">Artikel</a>
            <span>/</span>
            <span class="text-[#142B4D] truncate max-w-[200px]"><?= htmlspecialchars($article['title']) ?></span>
        </nav>

        <!-- Article Container -->
        <article class="bg-[#FFFDF9] border border-[#E8DDD2] rounded-3xl p-8 sm:p-12 shadow-xs space-y-8">
            
            <!-- Header Meta -->
            <header class="space-y-4 border-b border-[#E8DDD2] pb-8">
                <div class="flex items-center gap-3 text-xs text-[#737985]">
                    <span class="px-3 py-1 rounded-full bg-[#FAF5ED] border border-[#E8DDD2] text-[#142B4D] font-medium">Artikel Dakwah</span>
                    <span>•</span>
                    <time datetime="<?= $article['created_at'] ?>"><?= date('d F Y', strtotime($article['created_at'])) ?></time>
                    <span>•</span>
                    <span>Oleh <strong><?= htmlspecialchars($article['author'] ?: 'Admin') ?></strong></span>
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl lg:text-[42px] font-bold text-[#142B4D] tracking-tight leading-tight">
                    <?= htmlspecialchars($article['title']) ?>
                </h1>

                <?php if (!empty($article['excerpt'])): ?>
                    <p class="text-base sm:text-lg text-[#737985] font-light leading-relaxed italic border-l-2 border-[#C98283] pl-4">
                        <?= htmlspecialchars($article['excerpt']) ?>
                    </p>
                <?php endif; ?>
            </header>

            <!-- Featured Image (Optional) -->
            <?php if (!empty($article['cover_image'])): ?>
                <div class="rounded-2xl overflow-hidden border border-[#E8DDD2]">
                    <img src="<?= htmlspecialchars($article['cover_image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="w-full h-auto object-cover max-h-[460px]">
                </div>
            <?php endif; ?>

            <!-- Article Body -->
            <div class="prose prose-lg max-w-none text-[#252A32] leading-relaxed space-y-4 font-light text-base sm:text-lg">
                <?= nl2br($article['content']) ?>
            </div>

            <!-- Share / Closing Note -->
            <div class="pt-8 border-t border-[#E8DDD2] flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="blog.php" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#142B4D] hover:text-[#C98283] transition">
                    <span>← Kembali ke Semua Artikel</span>
                </a>
                <a href="index.php#bulk-order" class="h-10 px-6 rounded-full bg-[#C98283] hover:bg-[#B57172] text-white text-xs font-semibold tracking-wide flex items-center justify-center transition shadow-xs">
                    Pesan Buku Fisik
                </a>
            </div>

        </article>

        <!-- Related Articles -->
        <?php if (!empty($related)): ?>
            <div class="mt-16 space-y-6">
                <h3 class="font-serif text-2xl font-bold text-[#142B4D]">Artikel Terkait Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <?php foreach ($related as $rel): ?>
                        <div class="bg-[#FFFDF9] border border-[#E8DDD2] rounded-2xl p-6 shadow-xs flex flex-col justify-between">
                            <div class="space-y-2">
                                <span class="text-xs text-[#737985]"><?= date('d M Y', strtotime($rel['created_at'])) ?></span>
                                <h4 class="font-serif text-lg font-bold text-[#142B4D] leading-snug">
                                    <a href="blog-detail.php?slug=<?= urlencode($rel['slug']) ?>" class="hover:text-[#C98283] transition">
                                        <?= htmlspecialchars($rel['title']) ?>
                                    </a>
                                </h4>
                            </div>
                            <div class="pt-4">
                                <a href="blog-detail.php?slug=<?= urlencode($rel['slug']) ?>" class="text-xs font-bold uppercase tracking-wider text-[#C98283]">
                                    Baca →
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
