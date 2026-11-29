<?php
// admin/fundraising.php - Manajemen Pamflet Fundraising & Infaq Dakwah
require_once __DIR__ . '/../config/db.php';
ensureFundraisingTable($pdo);

$activePage = 'fundraising';
$pageTitle = 'Pamflet Fundraising & Infaq';

$error = '';
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = [
    'id' => 0,
    'title' => '',
    'pamphlet_image' => '',
    'description' => '',
    'target_amount' => '',
    'is_active' => 1
];

// Handle Action Toggle Status
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && !empty($_GET['id'])) {
    if (verifyCsrfToken($_GET['token'] ?? '')) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("UPDATE fundraising_pamphlets SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: fundraising.php?msg=status_updated');
        exit;
    }
}

// Handle Action Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    if (verifyCsrfToken($_GET['token'] ?? '')) {
        $id = (int)$_GET['id'];
        $f = $pdo->prepare("SELECT pamphlet_image FROM fundraising_pamphlets WHERE id = ?");
        $f->execute([$id]);
        $row = $f->fetch();
        if ($row && !empty($row['pamphlet_image']) && strpos($row['pamphlet_image'], 'assets/images/uploads/') === 0) {
            $filePath = __DIR__ . '/../' . $row['pamphlet_image'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
        $stmt = $pdo->prepare("DELETE FROM fundraising_pamphlets WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: fundraising.php?msg=deleted');
        exit;
    }
}

// Fetch edit data if in edit mode
if ($edit_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM fundraising_pamphlets WHERE id = ?");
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
        $description = trim($_POST['description'] ?? '');
        $target_amount = trim($_POST['target_amount'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $pamphlet_image = trim($_POST['existing_image'] ?? '');

        // Handle File Upload if provided
        if (isset($_FILES['pamphlet_file']) && $_FILES['pamphlet_file']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['pamphlet_file']['tmp_name'];
            $fileSize = $_FILES['pamphlet_file']['size'];
            $ext = strtolower(pathinfo($_FILES['pamphlet_file']['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmpName);
            finfo_close($finfo);
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($ext, $allowedExts) || !in_array($mime, $allowedMimes)) {
                $error = 'Format file tidak valid. Gunakan format JPG, PNG, atau WEBP.';
            } elseif ($fileSize > 5 * 1024 * 1024) {
                $error = 'Ukuran file gambar pamflet maksimal 5MB.';
            } else {
                $uploadDir = __DIR__ . '/../assets/images/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $newFileName = 'fundraising_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($tmpName, $uploadDir . $newFileName)) {
                    $pamphlet_image = 'assets/images/uploads/' . $newFileName;
                } else {
                    $error = 'Gagal menyimpan file pamflet ke server.';
                }
            }
        }

        if (empty($error)) {
            if (empty($title)) {
                $error = 'Judul program fundraising wajib diisi.';
            } elseif (empty($pamphlet_image)) {
                $error = 'File pamflet gambar wajib diunggah.';
            } else {
                try {
                    if ($id > 0) {
                        $up = $pdo->prepare("UPDATE fundraising_pamphlets SET title = ?, pamphlet_image = ?, description = ?, target_amount = ?, is_active = ? WHERE id = ?");
                        $up->execute([$title, $pamphlet_image, $description, $target_amount, $is_active, $id]);
                        header('Location: fundraising.php?msg=updated');
                        exit;
                    } else {
                        $ins = $pdo->prepare("INSERT INTO fundraising_pamphlets (title, pamphlet_image, description, target_amount, is_active, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                        $ins->execute([$title, $pamphlet_image, $description, $target_amount, $is_active]);
                        header('Location: fundraising.php?msg=created');
                        exit;
                    }
                } catch (Exception $e) {
                    $error = 'Database error: ' . $e->getMessage();
                }
            }
        }
    }
}

// Fetch all pamphlets
$pamphlets = $pdo->query("SELECT * FROM fundraising_pamphlets ORDER BY created_at DESC")->fetchAll();

require_once __DIR__ . '/inc_header.php';
?>

<!-- Header & Title -->
<div class="admin-header-row">
    <div>
        <h2 class="admin-page-heading">Pamflet Fundraising &amp; Infaq</h2>
        <p class="admin-page-desc">Kelola dan unggah pamflet program penggalangan dana / infaq dakwah yang ditampilkan pada section Berbagi Kebaikan.</p>
    </div>
    <div>
        <a href="#form-upload" class="admin-btn admin-btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span><?= $edit_id > 0 ? 'Mode Edit Pamflet' : 'Unggah Pamflet Baru' ?></span>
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
            if ($_GET['msg'] === 'created') echo 'Pamflet fundraising berhasil diunggah!';
            elseif ($_GET['msg'] === 'updated') echo 'Perubahan pamflet berhasil disimpan!';
            elseif ($_GET['msg'] === 'deleted') echo 'Pamflet fundraising berhasil dihapus.';
            elseif ($_GET['msg'] === 'status_updated') echo 'Status tayang pamflet berhasil diperbarui.';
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
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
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
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </div>
                <h3 style="font-family: var(--admin-font-serif); font-size: 1.125rem; font-weight: 700; color: var(--admin-navy); margin: 0;">
                    <?= $edit_id > 0 ? 'Edit Pamflet' : 'Unggah Pamflet Donasi' ?>
                </h3>
            </div>
            <?php if ($edit_id > 0): ?>
                <a href="fundraising.php" class="admin-btn admin-btn-sm" style="font-size: 0.6875rem; color: var(--admin-muted);">Batal</a>
            <?php endif; ?>
        </div>

        <form method="POST" action="fundraising.php" enctype="multipart/form-data" class="admin-form-grid" style="grid-template-columns: 1fr;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int)$edit_data['id'] ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_data['pamphlet_image']) ?>">

            <!-- Judul Program -->
            <div class="admin-form-group">
                <label for="title" class="admin-form-label">Judul Program / Pamflet <span style="color: var(--admin-danger); font-size: 0.6875rem;">*</span></label>
                <input type="text" id="title" name="title" required value="<?= htmlspecialchars($edit_data['title']) ?>" placeholder="Misal: Sedekah Mushaf &amp; Pembinaan Shalat" class="admin-form-input">
            </div>

            <!-- Target Dana / Label Program -->
            <div class="admin-form-group">
                <label for="target_amount" class="admin-form-label">Target Dana / Keterangan Singkat (Opsional)</label>
                <input type="text" id="target_amount" name="target_amount" value="<?= htmlspecialchars($edit_data['target_amount']) ?>" placeholder="Misal: Target Rp 50.000.000 atau Wakaf Al-Qur'an" class="admin-form-input">
                <span class="admin-form-hint">Ditampilkan sebagai badge pada pamflet.</span>
            </div>

            <!-- Upload File Pamflet -->
            <div class="admin-form-group">
                <label class="admin-form-label">File Gambar Pamflet <?= $edit_id > 0 ? '(Biarkan kosong jika tidak ganti)' : '<span style="color: var(--admin-danger); font-size: 0.6875rem;">*</span>' ?></label>
                
                <div style="border: 2px dashed var(--admin-border); border-radius: 12px; padding: 1.25rem; text-align: center; background: #FAF5ED; transition: border-color 0.2s;" id="drop-zone">
                    <input type="file" id="pamphlet_file" name="pamphlet_file" accept=".jpg,.jpeg,.png,.webp" style="display: none;" onchange="previewPamphlet(this)">
                    <label for="pamphlet_file" style="cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--admin-rose)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                        <span style="font-size: 0.75rem; font-weight: 600; color: var(--admin-navy);">Klik untuk pilih file pamflet</span>
                        <span style="font-size: 0.6875rem; color: var(--admin-muted);">Format JPG, PNG, WEBP (Maks. 5MB)</span>
                    </label>

                    <!-- Preview Container -->
                    <div id="pamphlet-preview-box" style="margin-top: 1rem; <?= empty($edit_data['pamphlet_image']) ? 'display: none;' : '' ?>">
                        <img id="pamphlet-preview-img" src="<?= !empty($edit_data['pamphlet_image']) ? '../' . htmlspecialchars($edit_data['pamphlet_image']) : '' ?>" alt="Preview" style="max-height: 220px; width: 100%; object-fit: contain; border-radius: 8px; border: 1px solid var(--admin-border); background: #0B1D36;">
                    </div>
                </div>
            </div>

            <!-- Deskripsi Program -->
            <div class="admin-form-group">
                <label for="description" class="admin-form-label">Deskripsi / Penjelasan Program (Opsional)</label>
                <textarea id="description" name="description" rows="3" placeholder="Jelaskan tujuan infaq, sasaran penerima manfaat, atau rincian kegiatan..." class="admin-form-textarea" style="font-size: 0.8125rem;"><?= htmlspecialchars($edit_data['description']) ?></textarea>
            </div>

            <!-- Status Publikasi Checkbox -->
            <div style="display: flex; align-items: center; gap: 0.625rem; padding: 0.75rem; background: #FFFDF9; border: 1px solid var(--admin-border); border-radius: 10px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" <?= $edit_data['is_active'] ? 'checked' : '' ?> style="width: 16px; height: 16px; accent-color: var(--admin-rose); cursor: pointer;">
                <label for="is_active" style="font-size: 0.8125rem; font-weight: 600; color: var(--admin-navy); cursor: pointer; user-select: none;">
                    Tayangkan Pamflet di Website Publik
                </label>
            </div>

            <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%; margin-top: 0.5rem; justify-content: center;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                <span><?= $edit_id > 0 ? 'Simpan Perubahan Pamflet' : 'Unggah &amp; Terbitkan' ?></span>
            </button>
        </form>
    </div>

    <!-- GALLERY / LIST VIEW -->
    <div>
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div style="display: flex; align-items: baseline; gap: 0.5rem;">
                <h3 style="font-family: var(--admin-font-serif); font-size: 1.125rem; font-weight: 700; color: var(--admin-navy); margin: 0;">
                    Daftar Pamflet Fundraising
                </h3>
                <span style="font-size: 0.75rem; color: var(--admin-muted);">
                    (Total: <?= count($pamphlets) ?> pamflet)
                </span>
            </div>
            <span style="font-size: 0.6875rem; color: var(--admin-muted);">Klik status untuk aktifkan / nonaktifkan</span>
        </div>

        <?php if (empty($pamphlets)): ?>
            <div class="admin-card" style="padding: 3rem 1.5rem; text-align: center;">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: #FAF5ED; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; color: var(--admin-muted);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </div>
                <h4 style="font-family: var(--admin-font-serif); font-size: 1.125rem; font-weight: 700; color: var(--admin-navy); margin-bottom: 0.375rem;">
                    Belum Ada Pamflet Fundraising
                </h4>
                <p style="font-size: 0.8125rem; color: var(--admin-muted); max-width: 420px; margin: 0 auto 1.25rem auto;">
                    Gunakan formulir di sebelah kiri untuk mengunggah pamflet program donasi atau infaq dakwah pertama Anda.
                </p>
            </div>
        <?php else: ?>
            <div class="admin-gallery-grid">
                <?php foreach ($pamphlets as $item): ?>
                    <div class="admin-card" style="display: flex; flex-direction: column; overflow: hidden; padding: 0;">
                        <!-- Thumbnail Image -->
                        <div style="position: relative; width: 100%; aspect-ratio: 4/5; background: #0B1D36; overflow: hidden;">
                            <img src="../<?= htmlspecialchars($item['pamphlet_image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
                            
                            <!-- Badges -->
                            <div style="position: absolute; top: 10px; left: 10px; display: flex; gap: 6px; flex-wrap: wrap;">
                                <a href="fundraising.php?action=toggle&id=<?= $item['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                   title="Klik untuk ubah status"
                                   style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 20px; font-size: 0.625rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; background: <?= $item['is_active'] ? '#142B4D' : 'rgba(255,255,255,0.85)' ?>; color: <?= $item['is_active'] ? '#fff' : '#737985' ?>; box-shadow: 0 2px 4px rgba(0,0,0,0.15);">
                                    <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: <?= $item['is_active'] ? '#4ade80' : '#9ca3af' ?>;"></span>
                                    <span><?= $item['is_active'] ? 'Aktif' : 'Draft' ?></span>
                                </a>
                            </div>

                            <?php if (!empty($item['target_amount'])): ?>
                            <span style="position: absolute; top: 10px; right: 10px; padding: 3px 8px; border-radius: 6px; font-size: 0.625rem; font-weight: 700; background: rgba(20,43,77,0.85); color: #fff; backdrop-filter: blur(4px);">
                                <?= htmlspecialchars($item['target_amount']) ?>
                            </span>
                            <?php endif; ?>
                        </div>

                        <!-- Info Content -->
                        <div style="padding: 1rem; display: flex; flex-direction: column; flex-grow: 1; justify-content: space-between;">
                            <div>
                                <h4 style="font-family: var(--admin-font-serif); font-size: 0.9375rem; font-weight: 700; color: var(--admin-navy); margin: 0 0 0.375rem 0; line-height: 1.35;">
                                    <?= htmlspecialchars($item['title']) ?>
                                </h4>
                                <?php if (!empty($item['description'])): ?>
                                    <p style="font-size: 0.75rem; color: var(--admin-muted); line-height: 1.5; margin: 0 0 0.75rem 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?= htmlspecialchars($item['description']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <!-- Actions Row -->
                            <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 0.75rem; border-top: 1px solid var(--admin-border); margin-top: 0.5rem;">
                                <span style="font-size: 0.6875rem; color: var(--admin-muted);">
                                    <?= date('d M Y', strtotime($item['created_at'])) ?>
                                </span>
                                <div style="display: flex; align-items: center; gap: 0.375rem;">
                                    <a href="fundraising.php?edit=<?= $item['id'] ?>" class="admin-btn admin-btn-sm" title="Edit pamflet" style="padding: 0.3125rem 0.625rem; font-size: 0.6875rem;">
                                        Edit
                                    </a>
                                    <a href="fundraising.php?action=delete&id=<?= $item['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                       data-confirm="Apakah Anda yakin ingin menghapus pamflet ini?" 
                                       class="admin-btn admin-btn-sm" 
                                       title="Hapus pamflet" 
                                       style="padding: 0.3125rem 0.625rem; font-size: 0.6875rem; color: var(--admin-danger); border-color: rgba(185, 95, 100, 0.3);">
                                        Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function previewPamphlet(input) {
    const box = document.getElementById('pamphlet-preview-box');
    const img = document.getElementById('pamphlet-preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            box.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
