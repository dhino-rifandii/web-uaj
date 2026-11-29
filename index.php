<?php
// index.php - Landing Page Khusyuk Itu Mudah
require_once __DIR__ . '/config/db.php';

$settings = getSiteSettings($pdo);

// Setting defaults
$wa_number = !empty($settings['whatsapp_number']) ? $settings['whatsapp_number'] : '628176671188';
$book_price = !empty($settings['book_price']) ? $settings['book_price'] : '110.000';
$synopsis_text = !empty($settings['synopsis_text']) ? $settings['synopsis_text'] : "Banyak orang bertanya,\nBagaimana salat bisa sampai menitikkan air mata?\nPertanyaan ini muncul karena salat sering dijalani sebagai rutinitas. Gerakannya benar, bacaannya hafal, tetapi hati terasa jauh.";
$bismillah_text = !empty($settings['bismillah_text']) ? $settings['bismillah_text'] : 'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ';
$author_text = !empty($settings['author_profile_text']) ? $settings['author_profile_text'] : 'Arifin Jayadiningrat bin Abdurrahman Romli adalah seorang ustadz dan konsultan pendidikan karakter.';
$video_id = !empty($settings['video_youtube_url']) ? $settings['video_youtube_url'] : '9l0udCYaDXY';

// Fetch 3 latest published articles
try {
    $stmt = $pdo->query("SELECT * FROM articles WHERE is_published = 1 ORDER BY created_at DESC LIMIT 3");
    $articles = $stmt->fetchAll();
} catch (Exception $e) {
    $articles = [];
}

// Fetch published daily prayers (Flyer Doa Harian)
try {
    $stmt = $pdo->query("SELECT * FROM daily_prayers WHERE is_active = 1 ORDER BY prayer_date DESC, created_at DESC LIMIT 12");
    $prayers = $stmt->fetchAll();
} catch (Exception $e) {
    $prayers = [];
}

// Fetch published fundraising pamphlets (Pamflet Infaq & Donasi)
try {
    ensureFundraisingTable($pdo);
    $stmtFund = $pdo->query("SELECT * FROM fundraising_pamphlets WHERE is_active = 1 ORDER BY created_at DESC");
    $fundraisings = $stmtFund->fetchAll();
} catch (Exception $e) {
    $fundraisings = [];
}

// Pre-fill WhatsApp Order message
$order_text = "Assalamualaikum Warahmatullahi Wabarakatuh,\n\nBismillah, saya ingin memesan buku *\"Khusyuk Itu Mudah\"* karya Ustadz Arifin Jayadiningrat (Rp{$book_price}/eks).\n\nNama: \nJumlah Pesanan: \nAlamat Lengkap: \n\nMohon informasi ketersediaan stok dan konfirmasi total ongkos kirim. Terima kasih.";
$wa_order_url = "https://wa.me/{$wa_number}?text=" . urlencode($order_text);

// Page title for header
$pageTitle = 'Khusyuk Itu Mudah | Ustadz Arifin Jayadiningrat';
require_once __DIR__ . '/includes/header.php';
?>

    <main class="min-h-screen bg-[#FAF5ED] w-full">

        <!-- HERO SECTION (Deep Navy) -->
        <section id="hero" class="hero-section">
            <div class="hero-container">
                <div class="hero-grid">
                    
                    <!-- Left Column: Copywriting & CTA (52% desktop) -->
                    <div class="hero-left">
                        <div class="hero-tag">
                            <span>✦</span> Sebuah Renungan tentang Salat
                        </div>

                        <h1 class="hero-title">
                            Khusyuk Itu <span class="hero-title-accent">Mudah</span>
                        </h1>

                        <p class="hero-desc">
                            Panduan kesadaran akan kebesaran Allah dan ketidakberdayaan diri dalam salat. Mengubah rutinitas gerakan lahiriah menjadi perjumpaan batin yang penuh kedamaian.
                        </p>

                        <!-- Penulis Attribution -->
                        <div class="hero-author">
                            <span class="hero-author-line"></span>
                            <span>Karya <strong class="text-white font-medium">Ustadz Arifin Jayadiningrat</strong></span>
                        </div>

                        <!-- CTA Group -->
                        <div class="hero-actions">
                            <a href="#bulk-order" class="hero-btn-primary">
                                <span>Pesan Buku Fisik</span>
                                <span>→</span>
                            </a>
                            <a href="#sinopsis" class="hero-btn-secondary">
                                Pelajari Lebih Lanjut
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Book Cover Focus (48% desktop) -->
                    <div class="hero-right">
                        <div class="hero-book-wrap">
                            <div class="hero-book-frame">
                                <img src="assets/images/banner.jpeg" alt="Cover Buku Khusyuk Itu Mudah" class="hero-book">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- BENEFIT STRIP SECTION (Cream White) -->
        <section class="py-14 sm:py-16 bg-[#FFFDF9] border-b border-[#E8DDD2]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF5ED] border border-[#E8DDD2] flex items-center justify-center text-[#142B4D]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="font-serif text-lg font-bold text-[#142B4D]">Fondasi Hati</h3>
                        <p class="text-xs sm:text-sm text-[#737985] leading-relaxed">Menghadirkan kesadaran batin, bukan sekadar ketepatan mekanik gerakan raga.</p>
                    </div>

                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF5ED] border border-[#E8DDD2] flex items-center justify-center text-[#142B4D]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="font-serif text-lg font-bold text-[#142B4D]">Praktis &amp; Nyata</h3>
                        <p class="text-xs sm:text-sm text-[#737985] leading-relaxed">Langkah konkret yang bisa langsung diamalkan sejak takbiratul ihram pertama.</p>
                    </div>

                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF5ED] border border-[#E8DDD2] flex items-center justify-center text-[#142B4D]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="font-serif text-lg font-bold text-[#142B4D]">Reflektif &amp; Mendalam</h3>
                        <p class="text-xs sm:text-sm text-[#737985] leading-relaxed">Gaya penuturan hangat, menenangkan jiwa, dan mengajak menyelami makna doa.</p>
                    </div>

                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF5ED] border border-[#E8DDD2] flex items-center justify-center text-[#142B4D]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="font-serif text-lg font-bold text-[#142B4D]">Untuk Semua Kalangan</h3>
                        <p class="text-xs sm:text-sm text-[#737985] leading-relaxed">Cocok untuk pribadi, keluarga, majelis taklim, maupun komunitas dakwah.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- SYNOPSIS SECTION (Warm Ivory) -->
        <section id="sinopsis" class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#FAF5ED] border-b border-[#E8DDD2]">
            <div class="mx-auto max-w-4xl text-center space-y-6">
                
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#C98283]">SINOPSIS BUKU</span>
                
                <div class="font-arabic text-3xl sm:text-4xl text-[#142B4D] py-2">
                    <?= htmlspecialchars($bismillah_text) ?>
                </div>

                <h2 class="font-serif text-2xl sm:text-4xl font-bold text-[#142B4D] tracking-tight">
                    Mengapa Salat Terasa Rutinitas?
                </h2>

                <div class="mx-auto max-w-[760px] text-[#252A32]/85 text-base sm:text-lg leading-relaxed text-justify sm:text-center space-y-4 font-light">
                    <?= nl2br(htmlspecialchars($synopsis_text)) ?>
                </div>

                <div class="pt-6">
                    <div class="inline-block p-6 rounded-2xl bg-[#FFFDF9] border-l-4 border-[#C98283] shadow-xs text-left max-w-2xl">
                        <p class="font-serif italic text-base sm:text-lg text-[#142B4D]">
                            "Kemuliaan sejati ada pada kerendahan hati saat bersujud di hadapan-Nya."
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <!-- AUTHOR PROFILE SECTION (Cream White) -->
        <section id="penulis" class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#FFFDF9] border-b border-[#E8DDD2]">
            <div class="mx-auto max-w-6xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                    
                    <!-- Left: Author Image -->
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="relative w-full max-w-[340px] rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(20,43,77,0.12)] border border-[#E8DDD2] bg-[#FAF5ED]">
                            <img src="assets/images/events/kuliahSubuh.jpeg?v=<?= filemtime(__DIR__ . '/assets/images/events/kuliahSubuh.jpeg') ?>" alt="Kuliah Subuh Pencerahan Iman - Ustadz Arifin Jayadiningrat" class="author-photo">
                        </div>
                    </div>

                    <!-- Right: Biography -->
                    <div class="lg:col-span-7 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#C98283]">TENTANG PENULIS</span>
                        <h2 class="font-serif text-2xl sm:text-4xl font-bold text-[#142B4D] tracking-tight leading-snug">
                            Ustadz Arifin Jayadiningrat
                        </h2>
                        
                        <div class="text-[#252A32]/85 text-sm sm:text-base leading-relaxed space-y-3 font-light text-justify">
                            <?= nl2br(htmlspecialchars($author_text)) ?>
                        </div>

                        <!-- Riwayat Pendidikan Badges -->
                        <div class="pt-2">
                            <span class="text-xs uppercase font-bold tracking-wider text-[#737985] block mb-2">Riwayat Pendidikan &amp; Keilmuan:</span>
                            <div class="flex flex-wrap gap-2 text-xs">
                                <span class="px-3 py-1 rounded-full bg-[#FAF5ED] border border-[#E8DDD2] text-[#142B4D]">Ponpes Gontor</span>
                                <span class="px-3 py-1 rounded-full bg-[#FAF5ED] border border-[#E8DDD2] text-[#142B4D]">IPD Gontor</span>
                                <span class="px-3 py-1 rounded-full bg-[#FAF5ED] border border-[#E8DDD2] text-[#142B4D]">IAIN Jakarta</span>
                                <span class="px-3 py-1 rounded-full bg-[#FAF5ED] border border-[#E8DDD2] text-[#142B4D]">Zaituna Univ (Tunisia)</span>
                                <span class="px-3 py-1 rounded-full bg-[#FAF5ED] border border-[#E8DDD2] text-[#142B4D]">Al-Azhar Univ (Mesir)</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ARTICLES SECTION (Warm Ivory) -->
        <section id="artikel" class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#FAF5ED] border-b border-[#E8DDD2]">
            <div class="mx-auto max-w-7xl">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#C98283]">ARTIKEL &amp; HIKMAH</span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#142B4D] tracking-tight mt-1">
                            Refleksi Menuju Kekhusyukan
                        </h2>
                    </div>
                    <a href="blog.php" class="inline-flex items-center gap-2 text-sm font-semibold text-[#142B4D] hover:text-[#C98283] transition">
                        <span>Lihat Semua Artikel</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php if (!empty($articles)): ?>
                        <?php foreach ($articles as $art): ?>
                            <article class="bg-[#FFFDF9] border border-[#E8DDD2] rounded-2xl overflow-hidden shadow-xs hover:border-[#142B4D]/30 transition flex flex-col justify-between">
                                <div class="p-6 space-y-3">
                                    <div class="text-xs text-[#737985] flex items-center gap-2">
                                        <span><?= date('d M Y', strtotime($art['created_at'])) ?></span>
                                        <span>•</span>
                                        <span><?= htmlspecialchars($art['author'] ?: 'Admin') ?></span>
                                    </div>
                                    <h3 class="font-serif text-xl font-bold text-[#142B4D] leading-snug line-clamp-2">
                                        <a href="blog-detail.php?slug=<?= urlencode($art['slug']) ?>" class="hover:text-[#C98283] transition">
                                            <?= htmlspecialchars($art['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs sm:text-sm text-[#737985] leading-relaxed line-clamp-3">
                                        <?= htmlspecialchars($art['excerpt'] ?: substr(strip_tags($art['content']), 0, 120) . '...') ?>
                                    </p>
                                </div>
                                <div class="px-6 pb-6 pt-2">
                                    <a href="blog-detail.php?slug=<?= urlencode($art['slug']) ?>" class="text-xs font-bold uppercase tracking-wider text-[#C98283] hover:text-[#142B4D] transition flex items-center gap-1">
                                        <span>Baca Selengkapnya</span>
                                        <span>→</span>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-3 text-center py-12 text-[#737985] text-sm">
                            Belum ada artikel yang dipublikasikan.
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </section>

        <!-- VIDEO SECTION (Midnight Navy) -->
        <section id="video" class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#0B1D36] text-[#FFFDF9] border-b border-[#1D3B65]">
            <div class="mx-auto max-w-5xl text-center space-y-8">
                <div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white tracking-tight">
                        Menyelami Makna Salat Bersama Ustadz
                    </h2>
                    <p class="text-sm sm:text-base text-[#FAF5ED]/80 max-w-2xl mx-auto mt-2 font-light">
                        Simak kajian dan renungan spiritual bersama Ustadz Arifin Jayadiningrat.
                    </p>
                </div>

                <div id="video-player-container" class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-2xl border border-white/10 bg-black group">
                    <button type="button" onclick="playKajianVideo('<?= htmlspecialchars($video_id) ?>')" class="absolute inset-0 w-full h-full flex items-center justify-center cursor-pointer focus:outline-none" aria-label="Putar Video Kajian">
                        <img src="assets/images/maxresdefault.jpg" onerror="this.src='https://img.youtube.com/vi/<?= htmlspecialchars($video_id) ?>/maxresdefault.jpg'" alt="Thumbnail Video Kajian Khusyuk Itu Mudah" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-[#0B1D36]/40 group-hover:bg-[#0B1D36]/25 transition-colors"></div>
                        <div class="relative z-10 w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center rounded-full bg-[#C98283] group-hover:bg-[#E9C5BC] text-white group-hover:text-[#0B1D36] border-2 border-white shadow-2xl transition-all duration-300 group-hover:scale-110">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8 ml-1 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                        <div class="absolute bottom-4 left-4 sm:left-6 pointer-events-none">
                            <span class="inline-block px-3.5 py-1.5 rounded-full bg-[#0B1D36]/85 backdrop-blur-sm border border-white/20 text-[#FAF5ED] text-xs font-semibold tracking-wide">
                                ▶ Putar Video Kajian
                            </span>
                        </div>
                    </button>
                </div>
            </div>
        </section>

        <!-- DAILY PRAYERS / SECTION DOA (Warm Ivory) -->
        <section id="doa" class="doa-section">
            <div class="doa-container">
                
                <div class="text-center max-w-2xl mx-auto space-y-3 mb-12 sm:mb-14">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#C98283]">DOA HARIAN &amp; DZIKIR</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#142B4D] tracking-tight">
                        Untaian Doa Penyejuk Hati
                    </h2>
                    <p class="text-sm sm:text-base text-[#737985] leading-relaxed">
                        Kumpulan flyer doa harian pilihan karya Ustadz Arifin Jayadiningrat. Silakan simpan untuk amalan harian atau bagikan kepada keluarga dan sahabat tercinta.
                    </p>
                </div>

                <?php 
                $prayer_count = count($prayers);
                $site_base_url = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
                if ($prayer_count === 0): 
                ?>
                    <div class="text-center py-12 p-8 rounded-2xl bg-[#FFFDF9] border border-[#E8DDD2] max-w-lg mx-auto">
                        <div class="w-12 h-12 rounded-xl bg-[#FAF5ED] border border-[#E8DDD2] flex items-center justify-center text-[#C98283] mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h4 class="font-serif text-lg font-bold text-[#142B4D] mb-1">Flyer Doa Sedang Disiapkan</h4>
                        <p class="text-xs sm:text-sm text-[#737985] leading-relaxed">
                            Flyer doa harian terbaru akan segera hadir. Anda juga dapat menyimak kumpulan doa melalui media sosial resmi kami.
                        </p>
                    </div>

                <?php elseif ($prayer_count === 1): 
                    $p = $prayers[0];
                    $wa_share = "https://wa.me/?text=" . urlencode("Bismillah, simak doa harian dari Ustadz Arifin Jayadiningrat:\n\n*" . $p['title'] . "*\n" . (!empty($p['caption']) ? $p['caption'] . "\n\n" : "\n") . "Baca selengkapnya di: " . $site_base_url . "/index.php#doa");
                ?>
                    <!-- 1 Flyer: Spotlight Single Card -->
                    <div class="max-w-[460px] mx-auto">
                        <div class="doa-card">
                            <div class="doa-flyer-wrap" onclick="openDoaModal('<?= htmlspecialchars($p['flyer_image']) ?>', '<?= htmlspecialchars(addslashes($p['title'])) ?>', '<?= htmlspecialchars(addslashes($p['caption'] ?? '')) ?>', '<?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>')">
                                <span class="doa-date-badge">
                                    ✦ <?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>
                                </span>
                                <img src="<?= htmlspecialchars($p['flyer_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="doa-flyer-img" loading="lazy">
                                <div class="doa-zoom-overlay">
                                    <span class="px-4 py-2 rounded-full bg-white text-[#142B4D] text-xs font-semibold shadow-lg flex items-center gap-1.5">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                        Perbesar Flyer
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 flex flex-col justify-between flex-1 gap-4">
                                <div>
                                    <h3 class="font-serif text-xl font-bold text-[#142B4D] leading-tight mb-2">
                                        <?= htmlspecialchars($p['title']) ?>
                                    </h3>
                                    <?php if (!empty($p['caption'])): ?>
                                        <p class="text-xs sm:text-sm text-[#737985] leading-relaxed">
                                            <?= nl2br(htmlspecialchars($p['caption'])) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="pt-4 border-t border-[#E8DDD2] flex items-center justify-between gap-3 flex-wrap">
                                    <button type="button" onclick="openDoaModal('<?= htmlspecialchars($p['flyer_image']) ?>', '<?= htmlspecialchars(addslashes($p['title'])) ?>', '<?= htmlspecialchars(addslashes($p['caption'] ?? '')) ?>', '<?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>')" class="py-2.5 px-4 rounded-xl bg-[#FAF5ED] hover:bg-[#E8DDD2]/60 text-[#142B4D] text-xs font-semibold border border-[#E8DDD2] transition flex items-center gap-1.5 cursor-pointer">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Buka Flyer</span>
                                    </button>

                                    <div class="flex items-center gap-2">
                                        <a href="<?= htmlspecialchars($p['flyer_image']) ?>" download class="p-2.5 rounded-xl bg-[#FAF5ED] hover:bg-[#E8DDD2]/60 text-[#142B4D] border border-[#E8DDD2] transition" title="Unduh Flyer">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                        <a href="<?= $wa_share ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white text-xs font-semibold shadow-xs transition flex items-center gap-1.5" title="Bagikan ke WhatsApp">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                            <span>Bagikan</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($prayer_count === 2): ?>
                    <!-- 2 Flyers: Balanced 2-Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto gap-8">
                        <?php foreach ($prayers as $p): 
                            $wa_share = "https://wa.me/?text=" . urlencode("Bismillah, simak doa harian dari Ustadz Arifin Jayadiningrat:\n\n*" . $p['title'] . "*\n" . (!empty($p['caption']) ? $p['caption'] . "\n\n" : "\n") . "Baca selengkapnya di: " . $site_base_url . "/index.php#doa");
                        ?>
                            <div class="doa-card">
                                <div class="doa-flyer-wrap" onclick="openDoaModal('<?= htmlspecialchars($p['flyer_image']) ?>', '<?= htmlspecialchars(addslashes($p['title'])) ?>', '<?= htmlspecialchars(addslashes($p['caption'] ?? '')) ?>', '<?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>')">
                                    <span class="doa-date-badge">
                                        ✦ <?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>
                                    </span>
                                    <img src="<?= htmlspecialchars($p['flyer_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="doa-flyer-img" loading="lazy">
                                    <div class="doa-zoom-overlay">
                                        <span class="px-3.5 py-1.5 rounded-full bg-white text-[#142B4D] text-xs font-semibold shadow-lg flex items-center gap-1.5">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                            Perbesar
                                        </span>
                                    </div>
                                </div>

                                <div class="p-5 sm:p-6 flex flex-col justify-between flex-1 gap-4">
                                    <div>
                                        <h3 class="font-serif text-lg sm:text-xl font-bold text-[#142B4D] leading-tight mb-2">
                                            <?= htmlspecialchars($p['title']) ?>
                                        </h3>
                                        <?php if (!empty($p['caption'])): ?>
                                            <p class="text-xs sm:text-sm text-[#737985] leading-relaxed line-clamp-3">
                                                <?= htmlspecialchars($p['caption']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="pt-4 border-t border-[#E8DDD2] flex items-center justify-between gap-3">
                                        <button type="button" onclick="openDoaModal('<?= htmlspecialchars($p['flyer_image']) ?>', '<?= htmlspecialchars(addslashes($p['title'])) ?>', '<?= htmlspecialchars(addslashes($p['caption'] ?? '')) ?>', '<?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>')" class="text-xs font-bold uppercase tracking-wider text-[#C98283] hover:text-[#142B4D] transition flex items-center gap-1 cursor-pointer">
                                            <span>Lihat Flyer</span>
                                            <span>→</span>
                                        </button>
                                        <div class="flex items-center gap-2">
                                            <a href="<?= htmlspecialchars($p['flyer_image']) ?>" download class="p-2 rounded-lg bg-[#FAF5ED] hover:bg-[#E8DDD2]/60 text-[#142B4D] border border-[#E8DDD2] transition" title="Unduh Flyer">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            </a>
                                            <a href="<?= $wa_share ?>" target="_blank" rel="noopener noreferrer" class="p-2 rounded-lg bg-[#25D366] hover:bg-[#20bd5a] text-white transition" title="Bagikan ke WhatsApp">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php else: ?>
                    <!-- 3+ Flyers: Responsive Adaptive Grid (1 col mobile, 2 col tablet, 4 col desktop) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 items-stretch">
                        <?php foreach ($prayers as $p): 
                            $wa_share = "https://wa.me/?text=" . urlencode("Bismillah, simak doa harian dari Ustadz Arifin Jayadiningrat:\n\n*" . $p['title'] . "*\n" . (!empty($p['caption']) ? $p['caption'] . "\n\n" : "\n") . "Baca selengkapnya di: " . $site_base_url . "/index.php#doa");
                        ?>
                            <div class="doa-card flex flex-col justify-between">
                                <div class="doa-flyer-wrap cursor-pointer" onclick="openDoaModal('<?= htmlspecialchars($p['flyer_image']) ?>', '<?= htmlspecialchars(addslashes($p['title'])) ?>', '<?= htmlspecialchars(addslashes($p['caption'] ?? '')) ?>', '<?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>')">
                                    <span class="doa-date-badge">
                                        ✦ <?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>
                                    </span>
                                    <img src="<?= htmlspecialchars($p['flyer_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="doa-flyer-img" loading="lazy">
                                    <div class="doa-zoom-overlay">
                                        <span class="px-3.5 py-1.5 rounded-full bg-white text-[#142B4D] text-xs font-semibold shadow-lg flex items-center gap-1.5">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                            Perbesar
                                        </span>
                                    </div>
                                </div>

                                <div class="p-5 flex flex-col justify-between flex-1 gap-3">
                                    <div>
                                        <h3 class="font-serif text-base sm:text-lg font-bold text-[#142B4D] leading-snug mb-1.5 line-clamp-2">
                                            <?= htmlspecialchars($p['title']) ?>
                                        </h3>
                                        <?php if (!empty($p['caption'])): ?>
                                            <p class="text-xs text-[#737985] line-clamp-2 leading-relaxed">
                                                <?= htmlspecialchars($p['caption']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="pt-3 border-t border-[#E8DDD2] flex items-center justify-between gap-2">
                                        <button type="button" onclick="openDoaModal('<?= htmlspecialchars($p['flyer_image']) ?>', '<?= htmlspecialchars(addslashes($p['title'])) ?>', '<?= htmlspecialchars(addslashes($p['caption'] ?? '')) ?>', '<?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>')" class="text-xs font-bold text-[#C98283] hover:text-[#142B4D] transition flex items-center gap-1 cursor-pointer">
                                            <span>Lihat</span>
                                            <span>→</span>
                                        </button>
                                        <div class="flex items-center gap-1.5">
                                            <a href="<?= htmlspecialchars($p['flyer_image']) ?>" download class="p-1.5 rounded-lg bg-[#FAF5ED] hover:bg-[#E8DDD2]/60 text-[#142B4D] border border-[#E8DDD2] transition" title="Unduh Flyer">
                                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            </a>
                                            <a href="<?= $wa_share ?>" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-lg bg-[#25D366] hover:bg-[#20bd5a] text-white transition" title="Bagikan ke WhatsApp">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </section>

        <!-- LIGHTBOX MODAL UNTUK FLYER DOA -->
        <div id="doa-lightbox-modal" class="doa-modal" onclick="closeDoaModalOnBackdrop(event)">
            <div style="background-color: #FFFDF9; border-radius: 16px; max-width: 560px; width: 100%; max-height: 92vh; overflow-y: auto; display: flex; flex-direction: column; position: relative; box-shadow: 0 25px 50px rgba(0,0,0,0.35); border: 1px solid #E8DDD2;">
                <!-- Close Button -->
                <button type="button" onclick="closeDoaModal()" style="position: absolute; top: 12px; right: 12px; width: 32px; height: 32px; border-radius: 50%; background: rgba(13,30,54,0.6); color: #fff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; transition: background 0.2s;" onmouseover="this.style.background='rgba(13,30,54,0.9)'" onmouseout="this.style.background='rgba(13,30,54,0.6)'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>

                <!-- Modal Image Container -->
                <div style="background: #0D1E36; width: 100%; display: flex; align-items: center; justify-content: center; padding: 1rem; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <img id="modal-doa-img" src="" alt="Flyer Doa" style="max-height: 68vh; max-width: 100%; object-fit: contain; border-radius: 8px;">
                </div>

                <!-- Modal Info -->
                <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <span id="modal-doa-date" style="font-size: 0.6875rem; font-weight: 700; color: #C98283; letter-spacing: 0.08em; text-transform: uppercase;"></span>
                    </div>
                    <h3 id="modal-doa-title" style="font-family: var(--font-serif); font-size: 1.25rem; font-weight: 700; color: #142B4D; margin: 0; line-height: 1.3;"></h3>
                    <p id="modal-doa-desc" style="font-size: 0.8125rem; color: #737985; line-height: 1.6; margin: 0; white-space: pre-line;"></p>

                    <div style="padding-top: 1rem; border-top: 1px solid #E8DDD2; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-top: 0.5rem;">
                        <a id="modal-doa-download" href="" download class="py-2.5 px-5 rounded-xl bg-[#142B4D] hover:bg-[#0B1D36] text-white text-xs font-semibold tracking-wide transition flex items-center gap-2">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Flyer</span>
                        </a>
                        <button type="button" onclick="closeDoaModal()" class="py-2.5 px-4 rounded-xl bg-[#FAF5ED] hover:bg-[#E8DDD2]/60 text-[#142B4D] text-xs font-semibold border border-[#E8DDD2] transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function openDoaModal(imgSrc, title, desc, dateStr) {
            const modal = document.getElementById('doa-lightbox-modal');
            document.getElementById('modal-doa-img').src = imgSrc;
            document.getElementById('modal-doa-title').textContent = title;
            document.getElementById('modal-doa-desc').textContent = desc || '';
            document.getElementById('modal-doa-date').textContent = dateStr ? '✦ ' + dateStr : '';
            document.getElementById('modal-doa-download').href = imgSrc;
            modal.classList.add('is-active');
            document.body.style.overflow = 'hidden';
        }
        function closeDoaModal() {
            const modal = document.getElementById('doa-lightbox-modal');
            modal.classList.remove('is-active');
            document.body.style.overflow = '';
        }
        function closeDoaModalOnBackdrop(e) {
            if (e.target.id === 'doa-lightbox-modal') {
                closeDoaModal();
            }
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeDoaModal();
        });
        </script>

        <!-- BOOK ORDER SECTION (Cream White — COVER BUKU UTAMA & FLYER SEKUNDER) -->
        <section id="bulk-order" class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#FFFDF9] border-b border-[#E8DDD2]">
            <div class="mx-auto max-w-6xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                    
                    <!-- Left: Product Showcase (Flyer Promosi) -->
                    <div class="lg:col-span-5 flex flex-col items-center justify-center">
                        <!-- Image Display Card (Border pas presisi dengan flyer) -->
                        <div class="w-full max-w-[340px] sm:max-w-[360px] rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(20,43,77,0.18)] border border-[#E8DDD2] transition-transform duration-300 hover:scale-[1.01]">
                            <img src="assets/images/bookFlyer.jpeg" alt="Flyer Promosi Buku Khusyuk Itu Mudah" class="book-flyer">
                        </div>
                    </div>

                    <!-- Right: Info Pemesanan & Single Direct WhatsApp Button -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="space-y-3">
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#C98283]">
                                PEMESANAN BUKU FISIK
                            </span>
                            <h2 class="font-serif text-2xl sm:text-3xl lg:text-[40px] font-bold text-[#142B4D] tracking-tight leading-snug">
                                Dapatkan Buku <span class="inline-block">Khusyuk Itu Mudah</span>
                            </h2>
                            <p class="text-[#252A32]/85 text-base sm:text-lg leading-relaxed max-w-xl">
                                Melayani pemesanan satuan maupun kolektif untuk majelis taklim, pengajian, komunitas, perpustakaan, dan wakaf dakwah.
                            </p>
                        </div>

                        <!-- Price Card -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#FAF5ED] border border-[#E8DDD2] shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 max-w-lg">
                            <div>
                                <span class="text-[11px] uppercase font-semibold text-[#737985] tracking-wider block">
                                    Harga Satuan
                                </span>
                                <div class="flex items-baseline gap-2 mt-0.5">
                                    <span class="text-2xl sm:text-3xl font-serif font-extrabold text-[#142B4D] tracking-tight">
                                        Rp<?= htmlspecialchars($book_price) ?>
                                    </span>
                                    <span class="text-xs text-[#737985]">/ eksemplar</span>
                                </div>
                            </div>
                            <div class="sm:text-right border-t sm:border-t-0 sm:border-l border-[#E8DDD2] pt-2 sm:pt-0 sm:pl-4">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-[#FFFDF9] text-[#142B4D] border border-[#E8DDD2]">
                                    Belum termasuk ongkir
                                </span>
                            </div>
                        </div>

                        <p class="text-xs font-medium text-[#C98283] flex items-center gap-2">
                            <span>✦</span> Membeli buku sama dengan berdakwah di pedalaman.
                        </p>

                        <!-- Langsung Pesan Buku Sekarang (Single CTA) -->
                        <div class="pt-2 max-w-md w-full">
                            <a href="<?= $wa_order_url ?>" target="_blank" rel="noopener noreferrer" class="h-12 w-full sm:w-auto px-8 rounded-full bg-[#C98283] hover:bg-[#B57172] text-white font-semibold text-sm tracking-wide transition shadow-xs flex items-center justify-center gap-2 hover:scale-[1.01] active:scale-[0.99] text-center">
                                <span>Pesan Buku Sekarang</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- DONATION SECTION (Warm Ivory) -->
        <section id="donasi" class="py-20 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#FAF5ED] border-b border-[#E8DDD2]">
            <?php 
            $fundCount = count($fundraisings);
            if ($fundCount === 1):
                $containerMax = 'max-w-md';
                $gridClass = 'max-w-md mx-auto';
            elseif ($fundCount === 2):
                $containerMax = 'max-w-4xl';
                $gridClass = 'grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 items-stretch max-w-4xl mx-auto';
            elseif ($fundCount === 3):
                $containerMax = 'max-w-6xl';
                $gridClass = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch max-w-6xl mx-auto';
            else:
                $containerMax = 'max-w-7xl';
                $gridClass = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 items-stretch max-w-7xl mx-auto';
            endif;
            ?>
            <div class="mx-auto <?= $containerMax ?>">
                
                <div class="text-center max-w-2xl mx-auto space-y-3 mb-12 sm:mb-14">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#C98283]">INFAQ &amp; SEDEKAH</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#142B4D] tracking-tight">
                        Berbagi Kebaikan
                    </h2>
                    <p class="text-sm sm:text-base text-[#737985] leading-relaxed">
                        Infaq dan sedekah Anda mendukung keberlangsungan dakwah, pengadaan kajian rutin, serta penyebaran buku dan materi pembinaan salat khusyuk bagi umat di berbagai pelosok.
                    </p>
                </div>

                <?php if (empty($fundraisings)): ?>
                <div class="text-center py-12 text-[#737985] text-sm">
                    Belum ada program donasi aktif saat ini.
                </div>
                <?php else: ?>
                <div class="<?= $gridClass ?>">
                    
                    <?php foreach ($fundraisings as $fund): ?>
                    <!-- Pamphlet Card -->
                    <div class="bg-[#FFFDF9] border border-[#E8DDD2] rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col justify-between group">
                        <div>
                            <div class="relative bg-[#0B1D36] aspect-4/5 overflow-hidden cursor-pointer"
                                 data-img="<?= htmlspecialchars($fund['pamphlet_image'], ENT_QUOTES, 'UTF-8') ?>"
                                 data-title="<?= htmlspecialchars($fund['title'], ENT_QUOTES, 'UTF-8') ?>"
                                 data-desc="<?= htmlspecialchars($fund['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                 data-target="<?= htmlspecialchars($fund['target_amount'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                 onclick="openPamphletModalFromEl(this)">
                                <img src="<?= htmlspecialchars($fund['pamphlet_image']) ?>" alt="<?= htmlspecialchars($fund['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                <div class="absolute inset-0 bg-[#0B1D36]/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white gap-2 font-medium text-xs">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    <span>Lihat Pamflet</span>
                                </div>
                                <?php if (!empty($fund['target_amount'])): ?>
                                <span class="absolute top-3 right-3 text-[10px] font-bold uppercase tracking-wider bg-[#142B4D]/90 backdrop-blur-xs text-white px-2.5 py-1 rounded-full shadow-xs">
                                    <?= htmlspecialchars($fund['target_amount']) ?>
                                </span>
                                <?php endif; ?>
                            </div>

                            <div class="p-5">
                                <h4 class="font-serif text-base sm:text-lg font-bold text-[#142B4D] mb-2 leading-snug">
                                    <?= htmlspecialchars($fund['title']) ?>
                                </h4>
                                <?php if (!empty($fund['description'])): ?>
                                <p class="text-xs text-[#737985] line-clamp-3 leading-relaxed mb-4 text-justify">
                                    <?= nl2br(htmlspecialchars($fund['description'])) ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="p-5 pt-0">
                            <button type="button"
                                    data-img="<?= htmlspecialchars($fund['pamphlet_image'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-title="<?= htmlspecialchars($fund['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-desc="<?= htmlspecialchars($fund['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    data-target="<?= htmlspecialchars($fund['target_amount'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    onclick="openPamphletModalFromEl(this)"
                                    class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold tracking-wide bg-[#FAF5ED] hover:bg-[#E8DDD2]/60 text-[#142B4D] border border-[#E8DDD2] transition flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4 text-[#C98283]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Lihat Rincian Pamflet</span>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="text-center pt-8 text-xs text-[#737985] italic font-serif">
                    "<?= htmlspecialchars(!empty($settings['donation_note']) ? $settings['donation_note'] : 'Mari Ambil Bagian dalam Kebaikan. Semoga menjadi amal jariyah. Jazaakumullahu khairan.') ?>"
                </div>

            </div>
        </section>

        <!-- LIGHTBOX MODAL UNTUK PAMFLET FUNDRAISING -->
        <div id="pamphlet-lightbox-modal" class="doa-modal" onclick="closePamphletModalOnBackdrop(event)">
            <div class="doa-modal-card" style="max-width: 680px; position: relative;">
                <button type="button" onclick="closePamphletModal()" style="position: absolute; top: 12px; right: 12px; width: 32px; height: 32px; border-radius: 50%; background: rgba(13,30,54,0.6); color: #fff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; transition: background 0.2s;" onmouseover="this.style.background='rgba(13,30,54,0.9)'" onmouseout="this.style.background='rgba(13,30,54,0.6)'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
                <div style="background: #0B1D36; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 250px;">
                    <img id="modal-pamphlet-img" src="" alt="Pamflet Fundraising" style="max-height: 60vh; max-width: 100%; object-fit: contain; border-radius: 8px;">
                </div>
                <div style="padding: 1.25rem 0.5rem 0.5rem 0.5rem; display: flex; flex-direction: column; gap: 0.625rem;">
                    <span id="modal-pamphlet-target" style="font-size: 0.6875rem; font-weight: 700; color: #C98283; letter-spacing: 0.08em; text-transform: uppercase;"></span>
                    <h3 id="modal-pamphlet-title" style="font-family: var(--font-serif); font-size: 1.25rem; font-weight: 700; color: #142B4D; margin: 0; line-height: 1.3;"></h3>
                    <p id="modal-pamphlet-desc" style="font-size: 0.8125rem; color: #737985; line-height: 1.6; margin: 0; white-space: pre-line;"></p>
                    <div style="display: flex; gap: 0.75rem; align-items: center; margin-top: 0.5rem; flex-wrap: wrap;">
                        <a id="modal-pamphlet-download" href="" download class="py-2.5 px-5 rounded-xl bg-[#142B4D] hover:bg-[#0B1D36] text-white text-xs font-semibold tracking-wide transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Pamflet</span>
                        </a>
                        <button type="button" onclick="closePamphletModal()" class="py-2.5 px-4 rounded-xl bg-[#FAF5ED] hover:bg-[#E8DDD2]/60 text-[#142B4D] text-xs font-semibold border border-[#E8DDD2] transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function openPamphletModalFromEl(el) {
            if (!el) return;
            const imgSrc = el.getAttribute('data-img') || '';
            const title = el.getAttribute('data-title') || '';
            const desc = el.getAttribute('data-desc') || '';
            const target = el.getAttribute('data-target') || '';
            openPamphletModal(imgSrc, title, desc, target);
        }

        function openPamphletModal(imgSrc, title, desc, target) {
            const modal = document.getElementById('pamphlet-lightbox-modal');
            if (!modal) return;
            document.getElementById('modal-pamphlet-img').src = imgSrc;
            document.getElementById('modal-pamphlet-title').textContent = title;
            document.getElementById('modal-pamphlet-desc').textContent = desc || '';
            document.getElementById('modal-pamphlet-target').textContent = target ? '✦ ' + target : '';
            document.getElementById('modal-pamphlet-download').href = imgSrc;
            modal.classList.add('is-active');
            document.body.style.overflow = 'hidden';
        }
        function closePamphletModal() {
            const modal = document.getElementById('pamphlet-lightbox-modal');
            modal.classList.remove('is-active');
            document.body.style.overflow = '';
        }
        function closePamphletModalOnBackdrop(e) {
            if (e.target.id === 'pamphlet-lightbox-modal') {
                closePamphletModal();
            }
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closePamphletModal();
        });
        </script>

        <!-- CONTACT / FEEDBACK SECTION (Premium Literary & Islamic Editorial) -->
        <section id="kontak" class="contact-section">
            <div class="contact-container">
                
                <!-- Section Header -->
                <div class="contact-header">
                    <span class="contact-eyebrow">HUBUNGI KAMI</span>
                    <h2 class="contact-title">
                        Mari Terhubung Dalam Kebaikan
                    </h2>
                    <p class="contact-subtitle">
                        Silakan hubungi kami untuk informasi seputar buku, jadwal kajian, konfirmasi infaq, maupun saran dan silaturahmi dakwah.
                    </p>
                </div>

                <div class="contact-grid">
                    
                    <!-- Left: Contact Information Panel (Navy #142B4D) -->
                    <div class="contact-info-panel">
                        <div>
                            <div class="contact-info-header">
                                <h3 class="contact-info-heading">Layanan Jamaah &amp; Pembaca</h3>
                                <p class="contact-info-desc">
                                    Kami siap melayani kebutuhan informasi dan komunikasi Anda bersama tim dakwah Ustadz Arifin Jayadiningrat.
                                </p>
                            </div>

                            <div class="contact-channels">
                                <!-- Instagram -->
                                <a href="<?= htmlspecialchars(!empty($settings['instagram_url']) ? $settings['instagram_url'] : 'https://www.instagram.com/kajianuaj/') ?>" target="_blank" rel="noopener noreferrer" class="contact-channel-item group">
                                    <div class="contact-icon-box">
                                        <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="contact-channel-label">Instagram</span>
                                        <span class="contact-channel-value">@kajianuaj</span>
                                    </div>
                                </a>

                                <!-- YouTube -->
                                <a href="<?= htmlspecialchars(!empty($settings['youtube_url']) ? $settings['youtube_url'] : 'https://www.youtube.com/@UstArifinJayadiningrat') ?>" target="_blank" rel="noopener noreferrer" class="contact-channel-item group">
                                    <div class="contact-icon-box">
                                        <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/>
                                            <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="contact-channel-label">YouTube</span>
                                        <span class="contact-channel-value">@UstArifinJayadiningrat</span>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Organization Footnote -->
                        <div class="contact-info-footer">
                            Aksi Peduli Bangsa &bull; Yayasan Pendidikan Islam Al Husna
                        </div>
                    </div>

                    <!-- Right: Contact Form Panel (Ivory #FFFDF9) -->
                    <div class="contact-form-panel">
                        <div class="contact-form-header">
                            <h3 class="contact-form-title">Kirim Pesan / Masukan</h3>
                            <p class="contact-form-desc">Tuliskan pesan Anda, tim kami akan merespons secepatnya.</p>
                        </div>

                        <?php if (isset($_GET['error']) && $_GET['error'] === 'csrf'): ?>
                            <div class="mb-4 p-4 rounded-xl bg-[#C98283]/15 border border-[#C98283]/40 text-[#142B4D] text-xs font-medium">
                                ⚠ Sesi pengiriman kedaluwarsa. Silakan muat ulang halaman dan coba lagi.
                            </div>
                        <?php endif; ?>

                        <form action="api/feedback.php" method="POST" class="contact-form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
                            
                            <div class="contact-field">
                                <label for="contact-whatsapp" class="contact-label">Nomor WhatsApp Anda</label>
                                <input type="tel" id="contact-whatsapp" name="whatsapp" required placeholder="08xxxxxxxxxx" class="contact-input" pattern="[0-9+\s-]{9,20}">
                            </div>

                            <div class="contact-field">
                                <label for="contact-topic" class="contact-label">Topik Pesan</label>
                                <select id="contact-topic" name="topic" required class="contact-select">
                                    <option value="Tanya Buku">Pemesanan / Isi Buku</option>
                                    <option value="Jadwal Kajian">Undangan / Jadwal Kajian</option>
                                    <option value="Infaq & Donasi">Infaq / Wakaf Dakwah</option>
                                    <option value="Lainnya">Pertanyaan Umum</option>
                                </select>
                            </div>

                            <div class="contact-field">
                                <label for="contact-message" class="contact-label">Isi Pesan</label>
                                <textarea id="contact-message" name="message" rows="4" required placeholder="Tuliskan pesan atau pertanyaan Anda di sini..." class="contact-textarea"></textarea>
                            </div>

                            <button type="submit" class="contact-submit-btn">
                                <span>Kirim Pesan Sekarang</span>
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>

    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
