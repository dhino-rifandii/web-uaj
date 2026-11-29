<?php
// includes/header.php
if (!isset($pageTitle)) {
    $pageTitle = 'Khusyuk Itu Mudah | Ustadz Arifin Jayadiningrat';
}
if (!isset($basePath)) {
    $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="Sebuah Renungan & Panduan Praktis Meraih Kekhusyukan dalam Salat karya Ustadz Arifin Jayadiningrat.">
    <link rel="icon" type="image/png" href="<?= $basePath ?>assets/images/logo.png">

    <!-- Google Fonts: Playfair Display, Plus Jakarta Sans, Amiri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Compiled Tailwind CSS -->
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css?v=<?= time() ?>">

    <style>
        :root {
            --font-serif: 'Playfair Display', Georgia, serif;
            --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-arabic: 'Amiri', serif;
        }
        body {
            font-family: var(--font-sans);
            background-color: #FAF5ED;
            color: #252A32;
        }
        .font-serif {
            font-family: var(--font-serif);
        }
        .font-arabic {
            font-family: var(--font-arabic);
        }
    </style>
</head>
<body class="min-h-screen antialiased flex flex-col selection:bg-[#C98283]/20 selection:text-[#142B4D] w-full">

    <!-- Sticky Navigation Header -->
    <header class="navbar-custom">
        <div class="navbar-inner">
            
            <!-- Logo & Brand -->
            <a href="<?= $basePath ?>index.php" class="navbar-brand-wrap group">
                <div class="navbar-logo-container">
                    <img src="<?= $basePath ?>assets/images/logo.png?v=<?= filemtime(__DIR__ . '/../assets/images/logo.png') ?>" alt="Logo Khusyuk Itu Mudah" class="navbar-logo" onerror="this.style.display='none'">
                </div>
                <div class="navbar-brand">
                    <span class="navbar-brand-title group-hover:text-[#C98283] transition">
                        Khusyuk Itu Mudah
                    </span>
                    <span class="navbar-brand-subtitle">
                        Ustadz Arifin Jayadiningrat
                    </span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="navbar-links" aria-label="Navigasi Utama">
                <a href="<?= $basePath ?>index.php#sinopsis">Sinopsis</a>
                <a href="<?= $basePath ?>index.php#penulis">Profil Penulis</a>
                <a href="<?= $basePath ?>index.php#doa">Doa Harian</a>
                <a href="<?= $basePath ?>blog.php">Artikel &amp; Hikmah</a>
                <a href="<?= $basePath ?>index.php#donasi">Infaq &amp; Sedekah</a>
                <a href="<?= $basePath ?>index.php#kontak">Kontak</a>
            </nav>

            <!-- Right Action (CTA) -->
            <div class="navbar-cta-wrap">
                <a href="<?= $basePath ?>index.php#bulk-order" class="navbar-cta">
                    Pesan Buku
                </a>
            </div>

            <!-- Mobile / Tablet Hamburger Button -->
            <button type="button" id="mobile-menu-btn" class="navbar-hamburger" aria-label="Buka Menu" aria-expanded="false">
                <svg width="24" height="24" fill="none" stroke="#142B4D" stroke-width="2" viewBox="0 0 24 24" style="width:24px;height:24px;display:block;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu" class="navbar-mobile-drawer">
            <nav class="navbar-mobile-links">
                <a href="<?= $basePath ?>index.php#sinopsis">Sinopsis</a>
                <a href="<?= $basePath ?>index.php#penulis">Profil Penulis</a>
                <a href="<?= $basePath ?>index.php#doa">Doa Harian</a>
                <a href="<?= $basePath ?>blog.php">Artikel &amp; Hikmah</a>
                <a href="<?= $basePath ?>index.php#donasi">Infaq &amp; Sedekah</a>
                <a href="<?= $basePath ?>index.php#kontak">Kontak</a>
                <div class="pt-2">
                    <a href="<?= $basePath ?>index.php#bulk-order" class="navbar-cta block w-full text-center">
                        Pesan Buku Sekarang
                    </a>
                </div>
            </nav>
        </div>
    </header>
