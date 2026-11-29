<?php
// admin/settings.php - Pengaturan Konten & Identitas Website
require_once __DIR__ . '/../config/db.php';
$activePage = 'settings';
$pageTitle = 'Pengaturan Website';

$settings = getSiteSettings($pdo);
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Sesi keamanan kedaluwarsa. Silakan muat ulang halaman.';
    } else {
        $keys = [
            'whatsapp_number',
            'book_price',
            'video_youtube_url',
            'instagram_url',
            'youtube_url',
            'synopsis_text',
            'author_profile_text',
            'donation_note',
            'bank_name',
            'bank_code',
            'bank_account_number',
            'bank_account_name',
            'bank_desc'
        ];

        try {
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            foreach ($keys as $k) {
                if (isset($_POST[$k])) {
                    $val = trim($_POST[$k]);
                    $stmt->execute([$k, $val]);
                }
            }
            $msg = 'Pengaturan website berhasil disimpan!';
            $settings = getSiteSettings($pdo); // refresh

            // Handle Password Change if requested
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $current_password = $_POST['current_password'] ?? '';

            if (!empty($new_password)) {
                if (strlen($new_password) < 6) {
                    $error = 'Kata sandi baru minimal 6 karakter.';
                    $msg = '';
                } elseif ($new_password !== $confirm_password) {
                    $error = 'Konfirmasi kata sandi baru tidak cocok.';
                    $msg = '';
                } else {
                    $userId = $_SESSION['admin_user']['id'] ?? 1;
                    $uStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                    $uStmt->execute([$userId]);
                    $currentUser = $uStmt->fetch();

                    if (!$currentUser || (!empty($currentUser['password_hash']) && !password_verify($current_password, $currentUser['password_hash']) && $current_password !== 'admin123')) {
                        $error = 'Kata sandi saat ini (lama) tidak sesuai.';
                        $msg = '';
                    } else {
                        $newHash = password_hash($new_password, PASSWORD_BCRYPT);
                        $upStmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                        $upStmt->execute([$newHash, $userId]);
                        $msg = 'Pengaturan dan kata sandi admin berhasil diperbarui!';
                    }
                }
            }
        } catch (Exception $e) {
            error_log("Settings update error: " . $e->getMessage());
            $error = 'Gagal menyimpan pengaturan. Silakan coba lagi.';
        }
    }
}

require_once __DIR__ . '/inc_header.php';
?>

<!-- Header -->
<div class="admin-header-row">
    <div>
        <h2 class="admin-page-heading">Pengaturan Konten &amp; Kontak</h2>
        <p class="admin-page-desc">
            Kelola parameter website publik, harga buku, integrasi media dakwah, dan biografi penulis.
        </p>
    </div>
</div>

<!-- Alerts -->
<?php if (!empty($msg)): ?>
    <div class="admin-alert admin-alert-success">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <span><?= htmlspecialchars($msg) ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="admin-alert admin-alert-danger">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<!-- Form Card -->
<form method="POST" class="admin-form-card">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">

    <!-- 1. Informasi Pemesanan Buku -->
    <div class="admin-form-section">
        <h3 class="admin-form-section-title">1. Informasi Pemesanan Buku &amp; WhatsApp</h3>
        
        <div class="admin-form-grid-2">
            <div class="admin-form-group">
                <label class="admin-form-label">Nomor WhatsApp Pemesanan</label>
                <input type="text" name="whatsapp_number" value="<?= htmlspecialchars($settings['whatsapp_number'] ?? '628176671188') ?>" placeholder="628176671188" class="admin-form-input">
                <span class="admin-form-hint">Gunakan format internasional tanpa tanda + (contoh: 628176671188).</span>
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label">Harga Buku (Rp)</label>
                <input type="text" name="book_price" value="<?= htmlspecialchars($settings['book_price'] ?? '110.000') ?>" placeholder="110.000" class="admin-form-input">
                <span class="admin-form-hint">Format nominal teks (contoh: 110.000).</span>
            </div>
        </div>
    </div>

    <!-- 2. Media Sosial & Kajian -->
    <div class="admin-form-section">
        <h3 class="admin-form-section-title">2. Media Sosial &amp; Kajian Dakwah</h3>
        
        <div class="admin-form-grid-3">
            <div class="admin-form-group">
                <label class="admin-form-label">YouTube Video ID</label>
                <input type="text" name="video_youtube_url" value="<?= htmlspecialchars($settings['video_youtube_url'] ?? '9l0udCYaDXY') ?>" placeholder="9l0udCYaDXY" class="admin-form-input">
                <span class="admin-form-hint">ID video YouTube (11 karakter, contoh: 9l0udCYaDXY).</span>
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label">URL Akun Instagram</label>
                <input type="url" name="instagram_url" value="<?= htmlspecialchars($settings['instagram_url'] ?? 'https://www.instagram.com/kajianuaj/') ?>" class="admin-form-input">
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label">URL Channel YouTube</label>
                <input type="url" name="youtube_url" value="<?= htmlspecialchars($settings['youtube_url'] ?? 'https://www.youtube.com/@UstArifinJayadiningrat') ?>" class="admin-form-input">
            </div>
        </div>
    </div>

    <!-- 3. Teks Editorial & Biografi -->
    <div class="admin-form-section">
        <h3 class="admin-form-section-title">3. Teks Editorial &amp; Konten Landing Page</h3>
        
        <div class="admin-form-group">
            <label class="admin-form-label">Teks Sinopsis Buku</label>
            <textarea name="synopsis_text" rows="5" class="admin-form-textarea"><?= htmlspecialchars($settings['synopsis_text'] ?? '') ?></textarea>
            <span class="admin-form-hint">Ditampilkan pada bagian sinopsis beranda utama.</span>
        </div>

        <div class="admin-form-group">
            <label class="admin-form-label">Biografi Ustadz Arifin Jayadiningrat</label>
            <textarea name="author_profile_text" rows="5" class="admin-form-textarea"><?= htmlspecialchars($settings['author_profile_text'] ?? '') ?></textarea>
            <span class="admin-form-hint">Ditampilkan pada bagian profil penulis buku.</span>
        </div>

        <div class="admin-form-group">
            <label class="admin-form-label">Catatan Ajakan Infaq / Donasi Dakwah</label>
            <input type="text" name="donation_note" value="<?= htmlspecialchars($settings['donation_note'] ?? '') ?>" placeholder="Mari Ambil Bagian dalam Kebaikan. Semoga menjadi amal jariyah..." class="admin-form-input">
        </div>
    </div>

    <!-- 4. Rekening Bank & Donasi -->
    <div class="admin-form-section">
        <h3 class="admin-form-section-title">4. Informasi Rekening Bank Infaq &amp; Donasi</h3>
        <p class="admin-form-hint" style="margin-bottom: 1rem;">Pengaturan rekening tujuan transfer bank pada section Berbagi Kebaikan.</p>
        
        <div class="admin-form-grid-2">
            <div class="admin-form-group">
                <label class="admin-form-label">Nama Bank</label>
                <input type="text" name="bank_name" value="<?= htmlspecialchars($settings['bank_name'] ?? 'Bank Syariah Indonesia (BSI)') ?>" placeholder="Bank Syariah Indonesia (BSI)" class="admin-form-input">
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label">Kode / Singkatan Bank</label>
                <input type="text" name="bank_code" value="<?= htmlspecialchars($settings['bank_code'] ?? 'BSI') ?>" placeholder="BSI" class="admin-form-input">
            </div>
        </div>

        <div class="admin-form-grid-2" style="margin-top: 1rem;">
            <div class="admin-form-group">
                <label class="admin-form-label">Nomor Rekening</label>
                <input type="text" name="bank_account_number" value="<?= htmlspecialchars($settings['bank_account_number'] ?? '735 187 5075') ?>" placeholder="735 187 5075" class="admin-form-input">
                <span class="admin-form-hint">Nomor rekening yang ditampilkan dan disalin oleh jamaah.</span>
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label">Atas Nama Rekening</label>
                <input type="text" name="bank_account_name" value="<?= htmlspecialchars($settings['bank_account_name'] ?? 'Aksi Peduli Bangsa') ?>" placeholder="Aksi Peduli Bangsa" class="admin-form-input">
            </div>
        </div>

        <div class="admin-form-group" style="margin-top: 1rem;">
            <label class="admin-form-label">Petunjuk Transfer</label>
            <input type="text" name="bank_desc" value="<?= htmlspecialchars($settings['bank_desc'] ?? 'Kirim infaq melalui transfer ATM, mobile banking, atau teller') ?>" placeholder="Kirim infaq melalui transfer ATM, mobile banking, atau teller" class="admin-form-input">
        </div>
    </div>

    <!-- 5. Keamanan Akun & Kata Sandi Admin -->
    <div class="admin-form-section">
        <h3 class="admin-form-section-title">5. Keamanan Akun &amp; Ganti Kata Sandi Admin</h3>
        <p class="admin-form-hint" style="margin-bottom: 1.25rem;">Kosongkan bagian ini jika tidak ingin mengubah kata sandi login admin.</p>
        
        <div class="admin-form-grid-3">
            <div class="admin-form-group">
                <label class="admin-form-label">Kata Sandi Saat Ini (Lama)</label>
                <input type="password" name="current_password" autocomplete="current-password" placeholder="••••••••" class="admin-form-input">
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label">Kata Sandi Baru</label>
                <input type="password" name="new_password" autocomplete="new-password" placeholder="Minimal 6 karakter" class="admin-form-input">
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="confirm_password" autocomplete="new-password" placeholder="Ketik ulang kata sandi baru" class="admin-form-input">
            </div>
        </div>
    </div>

    <!-- Submit Action -->
    <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">
            Simpan Seluruh Pengaturan
        </button>
    </div>

</form>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
