<?php
// blog.php - Arsip Artikel & Hikmah
require_once __DIR__ . '/config/db.php';

$settings = getSiteSettings($pdo);

// Fetch all published articles
try {
    $stmt = $pdo->query("SELECT * FROM articles WHERE is_published = 1 ORDER BY created_at DESC");
    $articles = $stmt->fetchAll();
} catch (Exception $e) {
    $articles = [];
}

$pageTitle = 'Artikel & Hikmah | Khusyuk Itu Mudah';
require_once __DIR__ . '/includes/header.php';
?>

<main class="min-h-screen bg-[#FAF5ED] py-16 sm:py-20 px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        
        <!-- Header Page -->
        <div class="text-center max-w-3xl mx-auto space-y-3 mb-16">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#C98283]">KUMPULAN TULISAN</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-[#142B4D] tracking-tight">
                Artikel &amp; Hikmah Salat
            </h1>
            <p class="text-sm sm:text-base text-[#737985] leading-relaxed">
                Renungan berkala, tanya jawab fikih, dan panduan praktis untuk menghidupkan kekhusyukan dalam setiap ibadah salat.
            </p>
        </div>

        <!-- Articles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (!empty($articles)): ?>
                <?php foreach ($articles as $art): ?>
                    <article class="bg-[#FFFDF9] border border-[#E8DDD2] rounded-2xl overflow-hidden shadow-xs hover:border-[#142B4D]/30 transition flex flex-col justify-between">
                        <div class="p-6 sm:p-8 space-y-3">
                            <div class="text-xs text-[#737985] flex items-center gap-2">
                                <span><?= date('d M Y', strtotime($art['created_at'])) ?></span>
                                <span>•</span>
                                <span><?= htmlspecialchars($art['author'] ?: 'Admin') ?></span>
                            </div>
                            <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#142B4D] leading-snug">
                                <a href="blog-detail.php?slug=<?= urlencode($art['slug']) ?>" class="hover:text-[#C98283] transition">
                                    <?= htmlspecialchars($art['title']) ?>
                                </a>
                            </h2>
                            <p class="text-xs sm:text-sm text-[#737985] leading-relaxed line-clamp-3">
                                <?= htmlspecialchars($art['excerpt'] ?: substr(strip_tags($art['content']), 0, 140) . '...') ?>
                            </p>
                        </div>
                        <div class="px-6 sm:px-8 pb-6 sm:pb-8 pt-2">
                            <a href="blog-detail.php?slug=<?= urlencode($art['slug']) ?>" class="text-xs font-bold uppercase tracking-wider text-[#C98283] hover:text-[#142B4D] transition flex items-center gap-1.5">
                                <span>Baca Selengkapnya</span>
                                <span>→</span>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-16 text-[#737985]">
                    Belum ada artikel yang dipublikasikan.
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
