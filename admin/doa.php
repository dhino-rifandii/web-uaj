<?php
// admin/doa.php - Manajemen Flyer Doa Harian Khusyuk Itu Mudah
require_once __DIR__ . '/../config/db.php';
$activePage = 'doa';
$pageTitle = 'Flyer Doa Harian';

$error = '';
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = [
    'id' => 0,
    'title' => '',
    'flyer_image' => '',
    'caption' => '',
    'prayer_date' => date('Y-m-d'),
    'is_active' => 1
];

// Handle Action Toggle Status
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && !empty($_GET['id'])) {
    if (verifyCsrfToken($_GET['token'] ?? '')) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("UPDATE daily_prayers SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: doa.php?msg=status_updated');
        exit;
    }
}

// Handle Action Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    if (verifyCsrfToken($_GET['token'] ?? '')) {
        $id = (int)$_GET['id'];
        // Optional: delete file from disk if local upload
        $f = $pdo->prepare("SELECT flyer_image FROM daily_prayers WHERE id = ?");
        $f->execute([$id]);
        $row = $f->fetch();
        if ($row && !empty($row['flyer_image']) && strpos($row['flyer_image'], 'assets/images/uploads/') === 0) {
            $filePath = __DIR__ . '/../' . $row['flyer_image'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
        $stmt = $pdo->prepare("DELETE FROM daily_prayers WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: doa.php?msg=deleted');
        exit;
    }
}

// Fetch edit data if in edit mode
if ($edit_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM daily_prayers WHERE id = ?");
    $stmt->execute([$edit_id]);
    $found = $stmt->fetch();
    if ($found) {
        $edit_data = $found;
    }
}

// Handle Form Submission (Create / Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Sesi keamanan kedaluwarsa. Silakan muat ulang halaman.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $caption = trim($_POST['caption'] ?? '');
        $prayer_date = !empty($_POST['prayer_date']) ? $_POST['prayer_date'] : date('Y-m-d');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $flyer_image = trim($_POST['existing_flyer'] ?? '');

        // Handle File Upload if provided
        if (isset($_FILES['flyer_file']) && $_FILES['flyer_file']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['flyer_file']['tmp_name'];
            $fileSize = $_FILES['flyer_file']['size'];
            $ext = strtolower(pathinfo($_FILES['flyer_file']['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmpName);
            finfo_close($finfo);
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($ext, $allowedExts) || !in_array($mime, $allowedMimes)) {
                $error = 'Format file tidak valid. Gunakan format JPG, PNG, atau WEBP.';
            } elseif ($fileSize > 3 * 1024 * 1024) {
                $error = 'Ukuran file gambar maksimal 3MB.';
            } else {
                $uploadDir = __DIR__ . '/../assets/images/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $newFileName = 'doa_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($tmpName, $uploadDir . $newFileName)) {
                    $flyer_image = 'assets/images/uploads/' . $newFileName;
                } else {
                    $error = 'Gagal menyimpan file flyer ke server.';
                }
            }
        }

        if (empty($error)) {
            if (empty($title)) {
                $error = 'Judul flyer doa wajib diisi.';
            } elseif (empty($flyer_image)) {
                $error = 'File flyer gambar wajib diunggah.';
            } else {
                try {
                    if ($id > 0) {
                        $up = $pdo->prepare("UPDATE daily_prayers SET title = ?, flyer_image = ?, caption = ?, prayer_date = ?, is_active = ? WHERE id = ?");
                        $up->execute([$title, $flyer_image, $caption, $prayer_date, $is_active, $id]);
                        header('Location: doa.php?msg=updated');
                        exit;
                    } else {
                        $ins = $pdo->prepare("INSERT INTO daily_prayers (title, flyer_image, caption, prayer_date, is_active, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                        $ins->execute([$title, $flyer_image, $caption, $prayer_date, $is_active]);
                        header('Location: doa.php?msg=created');
                        exit;
                    }
                } catch (Exception $e) {
                    $error = 'Database error: ' . $e->getMessage();
                }
            }
        }
    }
}

// Fetch all flyers
$prayers = $pdo->query("SELECT * FROM daily_prayers ORDER BY prayer_date DESC, created_at DESC")->fetchAll();

require_once __DIR__ . '/inc_header.php';
?>

<!-- Header & Title -->
<div class="admin-header-row">
    <div>
        <h2 class="admin-page-heading">Flyer Doa Harian</h2>
        <p class="admin-page-desc">Unggah flyer doa harian, quotes dzikir, dan materi renungan untuk landing page utama.</p>
    </div>
    <div>
        <a href="#form-upload" class="admin-btn admin-btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span><?= $edit_id > 0 ? 'Mode Edit Flyer' : 'Unggah Flyer Baru' ?></span>
        </a>
    </div>
</div>

<!-- Feedback Messages -->
<?php if (isset($_GET['msg'])): ?>
    <div class="admin-alert admin-alert-success">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <span>
            <?php
            if ($_GET['msg'] === 'created') echo 'Flyer doa harian berhasil diunggah!';
            elseif ($_GET['msg'] === 'updated') echo 'Perubahan flyer doa berhasil disimpan!';
            elseif ($_GET['msg'] === 'deleted') echo 'Flyer doa berhasil dihapus.';
            elseif ($_GET['msg'] === 'status_updated') echo 'Status tayang flyer berhasil diperbarui.';
            else echo 'Operasi berhasil.';
            ?>
        </span>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="admin-alert" style="background-color: rgba(185, 95, 100, 0.1); border-color: rgba(185, 95, 100, 0.3); color: var(--admin-danger); margin-bottom: 1.5rem;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<style>
.admin-media-layout {
    display: grid;
    grid-template-columns: minmax(320px, 380px) 1fr;
    gap: 1.75rem;
    align-items: start;
}
.admin-media-sidebar {
    position: sticky;
    top: 90px;
}
.admin-gallery-grid {
    padding: 1.25rem;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 1.25rem;
}
@media (max-width: 1024px) {
    .admin-media-layout {
        grid-template-columns: 1fr !important;
        gap: 1.5rem;
    }
    .admin-media-sidebar {
        position: static !important;
    }
}
@media (max-width: 640px) {
    .admin-gallery-grid {
        grid-template-columns: 1fr !important;
        padding: 0.875rem !important;
        gap: 1rem !important;
    }
}
</style>

<!-- 2-Column Responsive Layout: Upload Form (Left/Top) + Gallery List (Right/Bottom) -->
<div class="admin-media-layout">

    <!-- UPLOAD FORM CARD -->
    <div id="form-upload" class="admin-form-card admin-media-sidebar">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--admin-border);">
            <div style="display: flex; align-items: center; gap: 0.625rem;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(201, 130, 131, 0.15); display: flex; align-items: center; justify-content: center; color: var(--admin-rose);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                    </svg>
                </div>
                <h3 style="font-family: var(--admin-font-serif); font-size: 1.125rem; font-weight: 700; color: var(--admin-navy); margin: 0;">
                    <?= $edit_id > 0 ? 'Edit Flyer Doa' : 'Unggah Flyer Doa' ?>
                </h3>
            </div>
            <?php if ($edit_id > 0): ?>
                <a href="doa.php" class="admin-btn admin-btn-sm" style="font-size: 0.6875rem; color: var(--admin-muted);">Batal</a>
            <?php endif; ?>
        </div>

        <form method="POST" action="doa.php" enctype="multipart/form-data" class="admin-form-grid" style="grid-template-columns: 1fr;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int)$edit_data['id'] ?>">
            <input type="hidden" name="existing_flyer" value="<?= htmlspecialchars($edit_data['flyer_image']) ?>">

            <!-- Judul Doa -->
            <div class="admin-form-group">
                <label for="title" class="admin-form-label">Judul Doa / Tema <span style="color: var(--admin-danger); font-size: 0.6875rem;">*</span></label>
                <input type="text" id="title" name="title" required value="<?= htmlspecialchars($edit_data['title']) ?>" placeholder="Misal: Doa Memohon Kekhusyukan Salat" class="admin-form-input">
            </div>

            <!-- Tanggal Flyer -->
            <div class="admin-form-group">
                <label for="prayer_date" class="admin-form-label">Tanggal Tampil</label>
                <input type="date" id="prayer_date" name="prayer_date" value="<?= htmlspecialchars($edit_data['prayer_date'] ?: date('Y-m-d')) ?>" class="admin-form-input">
            </div>

            <!-- Upload File Flyer -->
            <div class="admin-form-group">
                <label class="admin-form-label">File Flyer Gambar <?= $edit_id > 0 ? '(Biarkan kosong jika tidak ganti)' : '<span style="color: var(--admin-danger); font-size: 0.6875rem;">*</span>' ?></label>
                
                <div style="border: 2px dashed var(--admin-border); border-radius: 12px; padding: 1.25rem; text-align: center; background: #FAF5ED; transition: border-color 0.2s;" id="drop-zone">
                    <input type="file" id="flyer_file" name="flyer_file" accept=".jpg,.jpeg,.png,.webp" style="display: none;" onchange="previewFlyer(this)">
                    <label for="flyer_file" style="cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--admin-rose)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                        <span style="font-size: 0.75rem; font-weight: 600; color: var(--admin-navy);">Klik untuk pilih file flyer</span>
                        <span style="font-size: 0.6875rem; color: var(--admin-muted);">Format JPG, PNG, WEBP (Maks. 3MB)</span>
                    </label>

                    <!-- Preview Container -->
                    <div id="flyer-preview-box" style="margin-top: 1rem; <?= empty($edit_data['flyer_image']) ? 'display: none;' : '' ?>">
                        <img id="flyer-preview-img" src="<?= !empty($edit_data['flyer_image']) ? '../' . htmlspecialchars($edit_data['flyer_image']) : '' ?>" alt="Preview" style="max-height: 220px; width: 100%; object-fit: contain; border-radius: 8px; border: 1px solid var(--admin-border); background: #0B1D36;">
                    </div>
                </div>
            </div>

            <!-- Keterangan / Teks Doa -->
            <div class="admin-form-group">
                <label for="caption" class="admin-form-label">Teks Doa / Terjemahan (Opsional)</label>
                <textarea id="caption" name="caption" rows="3" placeholder="Tuliskan lafal doa, arti, atau keutamaan..." class="admin-form-textarea" style="font-size: 0.8125rem;"><?= htmlspecialchars($edit_data['caption']) ?></textarea>
            </div>

            <!-- Status Publikasi Checkbox -->
            <div style="display: flex; align-items: center; gap: 0.625rem; padding: 0.75rem; background: #FFFDF9; border: 1px solid var(--admin-border); border-radius: 10px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" <?= $edit_data['is_active'] ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--admin-rose); cursor: pointer;">
                <label for="is_active" style="font-size: 0.8125rem; font-weight: 600; color: var(--admin-navy); cursor: pointer; user-select: none;">
                    Langsung tampilkan di Landing Page
                </label>
            </div>

            <!-- Submit Button -->
            <div style="margin-top: 0.5rem;">
                <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%; justify-content: center; height: 44px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <span><?= $edit_id > 0 ? 'Simpan Perubahan' : 'Unggah Flyer Sekarang' ?></span>
                </button>
            </div>
        </form>
    </div>

    <!-- FLYER GALLERY & TABLE (Right/Bottom) -->
    <div>
        <div class="admin-table-card">
            <div class="admin-table-toolbar">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <h3 style="font-family: var(--admin-font-serif); font-size: 1.125rem; font-weight: 700; color: var(--admin-navy); margin: 0;">
                        Daftar Flyer Terunggah
                    </h3>
                </div>
                <span style="font-size: 0.75rem; color: var(--admin-muted); font-weight: 600;">
                    Total: <?= count($prayers) ?> flyer
                </span>
            </div>

            <?php if (empty($prayers)): ?>
                <div style="text-align: center; padding: 4rem 1.5rem; color: var(--admin-muted);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem; opacity: 0.6;">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                    </svg>
                    <p style="font-size: 0.875rem; font-weight: 600; color: var(--admin-navy); margin-bottom: 0.25rem;">Belum ada flyer doa</p>
                    <p style="font-size: 0.75rem; margin: 0;">Gunakan formulir di samping untuk mengunggah flyer doa harian pertama.</p>
                </div>
            <?php else: ?>
                <!-- Dynamic Adaptive Gallery Grid -->
                <div class="admin-gallery-grid">
                    <?php foreach ($prayers as $p): ?>
                        <div style="background: #FFFFFF; border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; transition: box-shadow 0.2s, transform 0.2s; position: relative;">
                            
                            <!-- Date & Status Top Badge -->
                            <div style="position: absolute; top: 8px; left: 8px; right: 8px; display: flex; justify-content: space-between; align-items: center; pointer-events: none; z-index: 2;">
                                <span style="font-size: 0.625rem; font-weight: 700; background: rgba(13, 30, 54, 0.85); color: #FFFDF9; padding: 0.2rem 0.5rem; border-radius: 6px; backdrop-filter: blur(4px);">
                                    <?= date('d M Y', strtotime($p['prayer_date'] ?: $p['created_at'])) ?>
                                </span>
                                
                                <a href="doa.php?action=toggle&id=<?= $p['id'] ?>&token=<?= htmlspecialchars(generateCsrfToken()) ?>" style="pointer-events: auto; text-decoration: none;">
                                    <?php if ($p['is_active']): ?>
                                        <span class="admin-badge admin-badge-success" style="box-shadow: 0 2px 6px rgba(0,0,0,0.2);">● Tayang</span>
                                    <?php else: ?>
                                        <span class="admin-badge admin-badge-draft" style="box-shadow: 0 2px 6px rgba(0,0,0,0.2);">○ Draft</span>
                                    <?php endif; ?>
                                </a>
                            </div>

                            <!-- Flyer Image Thumbnail -->
                            <div style="background: #0D1E36; aspect-ratio: 4/5; width: 100%; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                <img src="../<?= htmlspecialchars($p['flyer_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>

                            <!-- Card Body -->
                            <div style="padding: 1rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 0.75rem;">
                                <div>
                                    <h4 style="font-family: var(--admin-font-serif); font-size: 0.9375rem; font-weight: 700; color: var(--admin-navy); margin: 0 0 0.375rem; line-height: 1.35;">
                                        <?= htmlspecialchars($p['title']) ?>
                                    </h4>
                                    <?php if (!empty($p['caption'])): ?>
                                        <p style="font-size: 0.75rem; color: var(--admin-text-sub); margin: 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            <?= htmlspecialchars($p['caption']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <!-- Action Buttons -->
                                <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 0.75rem; border-top: 1px solid rgba(233, 224, 214, 0.6);">
                                    <a href="doa.php?edit=<?= $p['id'] ?>#form-upload" class="admin-btn admin-btn-secondary admin-btn-sm" style="font-size: 0.6875rem; padding: 0.35rem 0.65rem;">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <a href="doa.php?action=delete&id=<?= $p['id'] ?>&token=<?= htmlspecialchars(generateCsrfToken()) ?>" data-confirm="Hapus flyer doa ini dari sistem?" class="admin-btn admin-btn-sm" style="color: var(--admin-danger); font-size: 0.6875rem; padding: 0.35rem 0.65rem;">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                        <span>Hapus</span>
                                    </a>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
function previewFlyer(input) {
    const previewBox = document.getElementById('flyer-preview-box');
    const previewImg = document.getElementById('flyer-preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewBox.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
