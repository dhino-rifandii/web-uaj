<?php
// admin/inc_header.php
require_once __DIR__ . '/auth.php';
checkAdminAuth();

if (!isset($pageTitle)) {
    $pageTitle = 'Dashboard Overview';
}
$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Admin CMS Khusyuk Itu Mudah</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Isolated Admin CMS Stylesheet & Tailwind Baseline -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../assets/css/admin.css?v=<?= time() ?>">
</head>
<body class="admin-body">

    <div class="admin-layout">

        <!-- Mobile Drawer Backdrop Overlay -->
        <div id="admin-backdrop" class="admin-backdrop"></div>

        <!-- Sidebar Navigation (Width 260px) -->
        <aside id="admin-sidebar" class="admin-sidebar">
            <div>
                <!-- Brand Header -->
                <div class="admin-sidebar-brand">
                    <div style="display: flex; align-items: center; gap: 0.875rem; min-width: 0;">
                        <div class="admin-sidebar-logo-box">
                            <img src="../assets/images/logo.png?v=<?= filemtime(__DIR__ . '/../assets/images/logo.png') ?>" alt="Logo" class="admin-sidebar-logo-img" onerror="this.style.display='none'">
                        </div>
                        <div class="admin-brand-info">
                            <span class="admin-brand-title">Khusyuk Itu Mudah</span>
                            <span class="admin-brand-sub">ADMINISTRATION PANEL</span>
                        </div>
                    </div>
                    <button type="button" id="sidebar-close-btn" class="admin-sidebar-close" aria-label="Tutup Menu Sidebar">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="admin-nav" aria-label="Navigasi Menu Admin">
                    <!-- 1. Dashboard -->
                    <a href="index.php" class="admin-nav-item <?= $activePage === 'dashboard' ? 'is-active' : '' ?>">
                        <div class="admin-nav-item-left">
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="9" rx="1"/>
                                <rect x="14" y="3" width="7" height="5" rx="1"/>
                                <rect x="14" y="12" width="7" height="9" rx="1"/>
                                <rect x="3" y="16" width="7" height="5" rx="1"/>
                            </svg>
                            <span>Dashboard</span>
                        </div>
                    </a>

                    <!-- 2. Artikel & Blog -->
                    <a href="articles.php" class="admin-nav-item <?= $activePage === 'articles' ? 'is-active' : '' ?>">
                        <div class="admin-nav-item-left">
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                                <polyline points="10 9 9 9 8 9"/>
                            </svg>
                            <span>Artikel &amp; Blog</span>
                        </div>
                    </a>

                    <!-- 3. Flyer Doa Harian -->
                    <a href="doa.php" class="admin-nav-item <?= $activePage === 'doa' ? 'is-active' : '' ?>">
                        <div class="admin-nav-item-left">
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                            <span>Flyer Doa Harian</span>
                        </div>
                    </a>

                    <!-- 4. Pamflet Fundraising & Infaq -->
                    <a href="fundraising.php" class="admin-nav-item <?= $activePage === 'fundraising' ? 'is-active' : '' ?>">
                        <div class="admin-nav-item-left">
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                            <span>Pamflet Donasi</span>
                        </div>
                    </a>

                    <!-- 5. Pesan Masuk -->
                    <a href="messages.php" class="admin-nav-item <?= $activePage === 'messages' ? 'is-active' : '' ?>">
                        <div class="admin-nav-item-left">
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <span>Pesan Masuk</span>
                        </div>
                    </a>

                    <!-- 4. Pengaturan Website -->
                    <a href="settings.php" class="admin-nav-item <?= $activePage === 'settings' ? 'is-active' : '' ?>">
                        <div class="admin-nav-item-left">
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                            <span>Pengaturan Website</span>
                        </div>
                    </a>
                </nav>
            </div>

            <!-- Sidebar Footer: Admin Profile & Actions -->
            <div class="admin-sidebar-footer">
                <div class="admin-user-pill">
                    <div class="admin-user-avatar">
                        <?= htmlspecialchars(strtoupper(substr($_SESSION['admin_user']['username'] ?? 'A', 0, 1))) ?>
                    </div>
                    <div class="admin-user-details">
                        <span class="admin-user-name"><?= htmlspecialchars($_SESSION['admin_user']['username'] ?? 'Admin') ?></span>
                        <span class="admin-user-role">Administrator</span>
                    </div>
                </div>

                <div class="admin-footer-links">
                    <a href="../index.php" target="_blank" rel="noopener noreferrer" class="admin-footer-link">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15 3 21 3 21 9"/>
                            <line x1="10" y1="14" x2="21" y2="3"/>
                        </svg>
                        <span>Lihat Website</span>
                    </a>
                    <a href="logout.php" class="admin-footer-link is-logout">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Keluar (Logout)</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content Area Wrapper -->
        <div class="admin-main-wrap">
            
            <!-- Topbar (Height 72px desktop / 68px mobile) -->
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button type="button" id="sidebar-toggle-btn" class="admin-mobile-toggle" aria-label="Buka Menu Sidebar">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>

                    <!-- Mobile Brand Identity (Matches Homepage) -->
                    <div class="admin-topbar-mobile-brand">
                        <div class="admin-topbar-logo-box">
                            <img src="../assets/images/logo.png?v=<?= filemtime(__DIR__ . '/../assets/images/logo.png') ?>" alt="Logo Khusyuk Itu Mudah" class="admin-topbar-logo-img" onerror="this.style.display='none'">
                        </div>
                        <div class="admin-topbar-brand-text">
                            <span class="admin-topbar-brand-title">Khusyuk Itu Mudah</span>
                            <span class="admin-topbar-brand-sub">Admin CMS</span>
                        </div>
                    </div>

                    <!-- Desktop Page Title & Badge -->
                    <div class="admin-topbar-heading-wrap">
                        <h1 class="admin-topbar-title"><?= htmlspecialchars($pageTitle) ?></h1>
                        <span class="admin-topbar-page-badge">Panel Administrator</span>
                    </div>
                </div>

                <div class="admin-topbar-right">
                    <a href="../index.php" target="_blank" rel="noopener noreferrer" class="admin-topbar-site-link" title="Buka Website Publik">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15 3 21 3 21 9"/>
                            <line x1="10" y1="14" x2="21" y2="3"/>
                        </svg>
                        <span class="admin-topbar-site-text">Lihat Web</span>
                    </a>

                    <div class="admin-topbar-profile">
                        <div class="admin-topbar-avatar">
                            <?= htmlspecialchars(strtoupper(substr($_SESSION['admin_user']['username'] ?? 'A', 0, 1))) ?>
                        </div>
                        <div class="admin-topbar-meta">
                            <span class="admin-topbar-user"><?= htmlspecialchars($_SESSION['admin_user']['username'] ?? 'Admin') ?></span>
                            <span class="admin-topbar-badge">Administrator</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body Content -->
            <main class="admin-content">
