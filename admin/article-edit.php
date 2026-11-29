<?php
// admin/article-edit.php - Tambah & Edit Artikel Khusyuk Itu Mudah
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/docx_parser.php';
$activePage = 'articles';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = [
    'id' => 0,
    'title' => '',
    'slug' => '',
    'excerpt' => '',
    'content' => '',
    'cover_image' => '',
    'author' => 'Ustadz Arifin Jayadiningrat',
    'is_published' => 1
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) {
        $article = $found;
    }
}

$pageTitle = $id > 0 ? 'Edit Artikel' : 'Tulis Artikel Baru';
$error = '';
$success_msg = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Sesi keamanan kedaluwarsa. Silakan muat ulang halaman.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $author = trim($_POST['author'] ?? 'Ustadz Arifin Jayadiningrat');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $cover_image = trim($_POST['cover_image'] ?? '');
        $is_published = isset($_POST['is_published']) ? 1 : 0;

        // Auto-generate slug if empty
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        }

        // Handle File Upload if provided
        if (isset($_FILES['cover_file']) && $_FILES['cover_file']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['cover_file']['tmp_name'];
            $fileSize = $_FILES['cover_file']['size'];
            $ext = strtolower(pathinfo($_FILES['cover_file']['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmpName);
            finfo_close($finfo);
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($ext, $allowedExts) || !in_array($mime, $allowedMimes)) {
                $error = 'Format file gambar tidak valid. Gunakan format JPG, PNG, atau WEBP.';
            } elseif ($fileSize > 3 * 1024 * 1024) {
                $error = 'Ukuran file gambar maksimal 3MB.';
            } else {
                $uploadDir = __DIR__ . '/../assets/images/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $newFileName = 'art_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($tmpName, $uploadDir . $newFileName)) {
                    $cover_image = 'assets/images/uploads/' . $newFileName;
                } else {
                    $error = 'Gagal menyimpan file gambar ke server.';
                }
            }
        }

        if (empty($error)) {
            if (empty($title) || empty($content)) {
                $error = 'Judul dan isi artikel wajib diisi.';
            } else {
                try {
                    if ($id > 0) {
                        // Update
                        $up = $pdo->prepare("UPDATE articles SET title = ?, slug = ?, excerpt = ?, content = ?, cover_image = ?, author = ?, is_published = ? WHERE id = ?");
                        $up->execute([$title, $slug, $excerpt, $content, $cover_image ?: null, $author, $is_published, $id]);
                        header('Location: articles.php?msg=updated');
                        exit;
                    } else {
                        // Insert
                        $ins = $pdo->prepare("INSERT INTO articles (title, slug, excerpt, content, cover_image, author, is_published, views, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())");
                        $ins->execute([$title, $slug, $excerpt, $content, $cover_image ?: null, $author, $is_published]);
                        header('Location: articles.php?msg=created');
                        exit;
                    }
                } catch (Exception $e) {
                    error_log("Article save error: " . $e->getMessage());
                    $error = 'Gagal menyimpan artikel. Periksa apakah slug sudah pernah digunakan.';
                }
            }
        }
    }
}

require_once __DIR__ . '/inc_header.php';
?>

<!-- Header & Navigation Link -->
<div class="admin-header-row">
    <div>
        <h2 class="admin-page-heading"><?= htmlspecialchars($pageTitle) ?></h2>
        <p class="admin-page-desc">Lengkapi naskah dakwah, impor dari dokumen Word (.docx), dan pantau preview canvas secara langsung.</p>
    </div>
    <div>
        <a href="articles.php" class="admin-btn admin-btn-secondary">
            &larr; Kembali ke Daftar Artikel
        </a>
    </div>
</div>

<!-- Alert Error Message -->
<?php if (!empty($error)): ?>
    <div class="admin-alert admin-alert-danger" style="margin-bottom: 1.5rem;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<style>
.admin-article-editor-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(320px, 1fr);
    gap: 1.75rem;
    align-items: start;
}
.admin-article-preview-col {
    position: sticky;
    top: 90px;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
@media (max-width: 1024px) {
    .admin-article-editor-layout {
        grid-template-columns: 1fr !important;
        gap: 1.5rem;
    }
    .admin-article-preview-col {
        position: static !important;
    }
}
</style>

<!-- 2-COLUMN RESPONSIVE LAYOUT: FORM (LEFT 60%) + LIVE CANVAS PREVIEW (RIGHT 40%) -->
<div class="admin-article-editor-layout">

    <!-- LEFT COLUMN: FORM & DOCX IMPORTER -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">

        <!-- DOCX IMPORTER CARD -->
        <div class="admin-form-card" style="border-left: 4px solid var(--admin-rose); background: #FFFDF9;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(20, 43, 77, 0.08); display: flex; align-items: center; justify-content: center; color: var(--admin-navy);">
                        <!-- Word / Document Icon -->
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <polyline points="10 9 9 9 8 9"/>
                        </svg>
                    </div>
                    <div>
                        <h4 style="font-family: var(--admin-font-serif); font-size: 1rem; font-weight: 700; color: var(--admin-navy); margin: 0;">
                            Impor dari Dokumen Word (.docx)
                        </h4>
                        <p style="font-size: 0.75rem; color: var(--admin-muted); margin: 0;">
                            Ekstrak otomatis judul, ringkasan, dan paragraf naskah langsung ke editor.
                        </p>
                    </div>
                </div>

                <div>
                    <input type="file" id="docx-file-input" accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display: none;" onchange="handleDocxUpload(this)">
                    <button type="button" onclick="document.getElementById('docx-file-input').click()" id="btn-import-docx" class="admin-btn admin-btn-secondary" style="font-size: 0.75rem; padding: 0.5rem 0.875rem; gap: 0.5rem;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                        <span id="docx-btn-label">Pilih Berkas Word (.docx)</span>
                    </button>
                </div>
            </div>

            <!-- Import Status Feedback -->
            <div id="docx-status" style="display: none; margin-top: 0.875rem; padding: 0.625rem 0.875rem; border-radius: 8px; font-size: 0.75rem;"></div>
        </div>

        <!-- MAIN ARTICLE EDIT FORM -->
        <form method="POST" enctype="multipart/form-data" id="article-form" class="admin-form-card" style="margin: 0;">
            <input type="hidden" name="csrf_token" id="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">

            <!-- 1. Metadata Artikel -->
            <div class="admin-form-section">
                <h3 class="admin-form-section-title">Informasi Dasar Artikel</h3>
                
                <div class="admin-form-group">
                    <label class="admin-form-label">Judul Artikel <span style="color: var(--admin-danger); font-size: 0.6875rem;">*</span></label>
                    <input type="text" id="article-title" name="title" required value="<?= htmlspecialchars($article['title']) ?>" placeholder="Contoh: Kiat Menjaga Pikiran Tetap Khusyuk dalam Salat" class="admin-form-input" oninput="onTitleChange(this.value)">
                </div>

                <div class="admin-form-grid-2">
                    <div class="admin-form-group">
                        <label class="admin-form-label">Slug URL (Opsional)</label>
                        <input type="text" id="article-slug" name="slug" value="<?= htmlspecialchars($article['slug']) ?>" placeholder="kiat-menjaga-khusyuk" class="admin-form-input">
                        <span class="admin-form-hint">Biarkan kosong untuk generate otomatis dari judul.</span>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label">Nama Penulis</label>
                        <input type="text" id="article-author" name="author" value="<?= htmlspecialchars($article['author']) ?>" placeholder="Ustadz Arifin Jayadiningrat" class="admin-form-input" oninput="drawPreviewCanvas()">
                    </div>
                </div>

                <div class="admin-form-group">
                    <label class="admin-form-label">Ringkasan Singkat (Excerpt)</label>
                    <textarea id="article-excerpt" name="excerpt" rows="2" placeholder="Satu atau dua kalimat pengantar untuk ditampilkan di kartu halaman depan..." class="admin-form-textarea" style="min-height: 75px;" oninput="onExcerptChange(this.value)"><?= htmlspecialchars($article['excerpt']) ?></textarea>
                </div>
            </div>

            <!-- 2. Isi Naskah -->
            <div class="admin-form-section">
                <h3 class="admin-form-section-title">Naskah Konten Lengkap</h3>
                
                <div class="admin-form-group">
                    <label class="admin-form-label">Isi Konten Artikel <span style="color: var(--admin-danger); font-size: 0.6875rem;">*</span></label>
                    <textarea id="article-content" name="content" rows="12" required placeholder="Tuliskan naskah lengkap artikel di sini..." class="admin-form-textarea" style="min-height: 260px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace;" oninput="onContentChange(this.value)"><?= htmlspecialchars($article['content']) ?></textarea>
                    <span class="admin-form-hint">Mendukung paragraf teks, pemisah baris ganda, dan kutipan dalil.</span>
                </div>
            </div>

            <!-- 3. Gambar Sampul & Status -->
            <div class="admin-form-section">
                <h3 class="admin-form-section-title">Media &amp; Publikasi</h3>

                <?php if (!empty($article['cover_image'])): ?>
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 0.875rem 1rem; border-radius: 12px; background-color: var(--admin-ivory); border: 1px solid var(--admin-border); margin-bottom: 1rem;">
                        <img src="../<?= htmlspecialchars($article['cover_image']) ?>" alt="Thumbnail" style="width: 54px; height: 54px; object-fit: cover; border-radius: 8px; border: 1px solid var(--admin-border);">
                        <div style="font-size: 0.75rem; color: var(--admin-muted); min-width: 0;">
                            <strong style="color: var(--admin-navy); display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($article['cover_image']) ?></strong>
                            <span>Unggah berkas baru untuk mengganti gambar sampul.</span>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="admin-form-grid-2">
                    <div class="admin-form-group">
                        <label class="admin-form-label">Unggah dari Komputer (Maks 3MB)</label>
                        <input type="file" id="cover-file-input" name="cover_file" accept="image/jpeg,image/png,image/webp" class="admin-form-input" style="padding: 0.5rem 0.75rem; font-size: 0.75rem;" onchange="previewCoverFile(this)">
                        <span class="admin-form-hint">Format didukung: JPG, PNG, WEBP.</span>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label">Atau Path / URL Gambar</label>
                        <input type="text" id="cover-image-url" name="cover_image" value="<?= htmlspecialchars($article['cover_image'] ?? '') ?>" placeholder="assets/images/... atau https://..." class="admin-form-input" oninput="onCoverUrlChange(this.value)">
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 0.75rem; padding-top: 0.5rem;">
                    <input type="checkbox" id="is_published" name="is_published" value="1" <?= $article['is_published'] ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--admin-rose); cursor: pointer;" onchange="onPublishToggle(this)">
                    <label for="is_published" style="font-size: 0.8125rem; font-weight: 600; color: var(--admin-navy); cursor: pointer;">
                        Publikasikan Sekarang (Status: Tayang di Website)
                    </label>
                </div>
            </div>

            <!-- Actions -->
            <div class="admin-form-actions">
                <button type="submit" class="admin-btn admin-btn-primary">
                    <?= $id > 0 ? 'Simpan Perubahan' : 'Publikasikan Artikel' ?>
                </button>
                <a href="articles.php" class="admin-btn admin-btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

    <!-- RIGHT COLUMN: LIVE CANVAS PREVIEW PANEL (Sticky) -->
    <div class="admin-article-preview-col">

        <!-- 1. LIVE CANVAS BANNER PREVIEW -->
        <div class="admin-form-card" style="padding: 1.25rem; background: #FFFFFF;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.875rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div style="width: 10px; height: 10px; border-radius: 50%; background: #347A62; box-shadow: 0 0 0 3px rgba(52, 122, 98, 0.2);"></div>
                    <h4 style="font-family: var(--admin-font-serif); font-size: 0.9375rem; font-weight: 700; color: var(--admin-navy); margin: 0;">
                        Live Canvas Banner (1200×630)
                    </h4>
                </div>
                <span id="canvas-status-badge" class="admin-badge admin-badge-success" style="font-size: 0.625rem;">
                    <?= $article['is_published'] ? '● Tayang' : '○ Draft' ?>
                </span>
            </div>

            <!-- The HTML5 Canvas -->
            <div style="position: relative; border-radius: 10px; overflow: hidden; background: #0D1E36; box-shadow: 0 4px 20px rgba(13, 30, 54, 0.15); border: 1px solid var(--admin-border);">
                <canvas id="article-canvas" width="1200" height="630" style="width: 100%; height: auto; display: block;"></canvas>
            </div>

            <!-- Canvas Action Toolbar -->
            <div style="margin-top: 0.875rem; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;">
                <button type="button" onclick="downloadCanvasBanner()" class="admin-btn admin-btn-secondary admin-btn-sm" style="flex: 1; justify-content: center; font-size: 0.6875rem; padding: 0.45rem 0.75rem;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    <span>Unduh Banner Canvas (PNG)</span>
                </button>

                <button type="button" onclick="drawPreviewCanvas()" class="admin-btn admin-btn-sm" style="color: var(--admin-muted); font-size: 0.6875rem; padding: 0.45rem 0.65rem;" title="Refresh Canvas">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 4v6h-6"/>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- 2. BLOG CARD LIST PREVIEW (How it appears on website) -->
        <div class="admin-form-card" style="padding: 1.25rem; background: #FFFFFF;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.875rem;">
                <h4 style="font-family: var(--admin-font-serif); font-size: 0.875rem; font-weight: 700; color: var(--admin-navy); margin: 0;">
                    Mockup Kartu Blog (Website View)
                </h4>
                <span style="font-size: 0.6875rem; color: var(--admin-muted);">Tampilan Publik</span>
            </div>

            <!-- Card Mockup -->
            <div style="background: #FFFDF9; border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(20, 43, 77, 0.04);">
                <div id="mockup-img-wrap" style="aspect-ratio: 16/9; width: 100%; background: #0D1E36; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <img id="mockup-img" src="<?= !empty($article['cover_image']) ? '../' . htmlspecialchars($article['cover_image']) : '' ?>" alt="Cover" style="width: 100%; height: 100%; object-fit: cover; <?= empty($article['cover_image']) ? 'display: none;' : '' ?>">
                    <div id="mockup-img-placeholder" style="color: rgba(250, 245, 237, 0.6); font-size: 0.6875rem; <?= !empty($article['cover_image']) ? 'display: none;' : '' ?>">
                        [ Gambar Sampul Artikel ]
                    </div>
                </div>
                <div style="padding: 1rem; display: flex; flex-direction: column; gap: 0.5rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.6875rem; color: var(--admin-rose); font-weight: 700; text-transform: uppercase;">
                        <span>✦ HIKMAH SALAT</span>
                        <span style="color: var(--admin-muted);">&bull;</span>
                        <span style="color: var(--admin-muted);"><?= date('d M Y') ?></span>
                    </div>
                    <h5 id="mockup-title" style="font-family: var(--admin-font-serif); font-size: 1rem; font-weight: 700; color: var(--admin-navy); margin: 0; line-height: 1.35;">
                        <?= htmlspecialchars($article['title']) ?: 'Judul Artikel Naskah Dakwah' ?>
                    </h5>
                    <p id="mockup-excerpt" style="font-size: 0.75rem; color: var(--admin-text-sub); margin: 0; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        <?= htmlspecialchars($article['excerpt']) ?: 'Ringkasan artikel akan tampil di sini saat Anda mengisi field naskah...' ?>
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- SCRIPT FOR DOCX PARSER & REAL-TIME CANVAS PREVIEW -->
<script>
let currentCoverImageObj = null;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadInitialCover();
    drawPreviewCanvas();
});

function loadInitialCover() {
    const existingSrc = '<?= !empty($article['cover_image']) ? '../' . htmlspecialchars($article['cover_image']) : '' ?>';
    if (existingSrc) {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = function() {
            currentCoverImageObj = img;
            drawPreviewCanvas();
        };
        img.src = existingSrc;
    }
}

// 1. DOCX AJAX UPLOAD HANDLER
function handleDocxUpload(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const statusDiv = document.getElementById('docx-status');
    const btnLabel = document.getElementById('docx-btn-label');

    // Show loading state
    statusDiv.style.display = 'block';
    statusDiv.style.backgroundColor = 'rgba(20, 43, 77, 0.06)';
    statusDiv.style.border = '1px solid rgba(20, 43, 77, 0.15)';
    statusDiv.style.color = 'var(--admin-navy)';
    statusDiv.innerHTML = '<span style="display:inline-block; animation: spin 1s linear infinite;">⏳</span> Membaca dan mengekstrak dokumen Word: <strong>' + escapeHtml(file.name) + '</strong>...';
    btnLabel.textContent = 'Mengekstrak...';

    const formData = new FormData();
    formData.append('docx_file', file);
    formData.append('csrf_token', document.getElementById('csrf_token').value);

    fetch('api-parse-docx.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        btnLabel.textContent = 'Pilih Berkas Word (.docx)';
        if (data.success) {
            statusDiv.style.backgroundColor = 'rgba(52, 122, 98, 0.12)';
            statusDiv.style.border = '1px solid rgba(52, 122, 98, 0.3)';
            statusDiv.style.color = 'var(--admin-success)';
            statusDiv.innerHTML = '✓ Berhasil mengimpor <strong>' + escapeHtml(data.filename) + '</strong> (' + data.paragraph_count + ' paragraf diekstrak ke dalam editor)!';

            // Populate form fields
            if (data.title) {
                document.getElementById('article-title').value = data.title;
                onTitleChange(data.title);
            }
            if (data.excerpt) {
                document.getElementById('article-excerpt').value = data.excerpt;
                onExcerptChange(data.excerpt);
            }
            if (data.content) {
                document.getElementById('article-content').value = data.content;
                onContentChange(data.content);
            }

            // Redraw canvas
            drawPreviewCanvas();
        } else {
            statusDiv.style.backgroundColor = 'rgba(185, 95, 100, 0.12)';
            statusDiv.style.border = '1px solid rgba(185, 95, 100, 0.3)';
            statusDiv.style.color = 'var(--admin-danger)';
            statusDiv.innerHTML = '⚠ Gagal impor: ' + escapeHtml(data.error || 'Terjadi kesalahan sistem.');
        }
    })
    .catch(err => {
        btnLabel.textContent = 'Pilih Berkas Word (.docx)';
        statusDiv.style.backgroundColor = 'rgba(185, 95, 100, 0.12)';
        statusDiv.style.border = '1px solid rgba(185, 95, 100, 0.3)';
        statusDiv.style.color = 'var(--admin-danger)';
        statusDiv.innerHTML = '⚠ Koneksi gagal saat mengunggah berkas .docx.';
    });
}

// 2. FORM EVENT LISTENERS & SYNC
function onTitleChange(val) {
    const slugInput = document.getElementById('article-slug');
    if (!slugInput.value || slugInput.dataset.auto !== 'false') {
        const autoSlug = val.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        slugInput.value = autoSlug;
    }
    document.getElementById('mockup-title').textContent = val || 'Judul Artikel Naskah Dakwah';
    drawPreviewCanvas();
}

function onExcerptChange(val) {
    document.getElementById('mockup-excerpt').textContent = val || 'Ringkasan artikel akan tampil di sini saat Anda mengisi field naskah...';
}

function onContentChange(val) {
    // If excerpt is empty, auto-fill first sentence
    const excerptInput = document.getElementById('article-excerpt');
    if (!excerptInput.value && val) {
        const firstSentence = val.split(/[.\n]/)[0].trim();
        if (firstSentence) {
            excerptInput.value = firstSentence.substring(0, 180) + '...';
            onExcerptChange(excerptInput.value);
        }
    }
}

function onPublishToggle(input) {
    const badge = document.getElementById('canvas-status-badge');
    if (input.checked) {
        badge.className = 'admin-badge admin-badge-success';
        badge.textContent = '● Tayang';
    } else {
        badge.className = 'admin-badge admin-badge-draft';
        badge.textContent = '○ Draft';
    }
}

function previewCoverFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                currentCoverImageObj = img;
                // update mockup
                const mockupImg = document.getElementById('mockup-img');
                const placeholder = document.getElementById('mockup-img-placeholder');
                mockupImg.src = e.target.result;
                mockupImg.style.display = 'block';
                placeholder.style.display = 'none';
                drawPreviewCanvas();
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function onCoverUrlChange(url) {
    if (!url) return;
    const img = new Image();
    img.crossOrigin = 'anonymous';
    img.onload = function() {
        currentCoverImageObj = img;
        const mockupImg = document.getElementById('mockup-img');
        const placeholder = document.getElementById('mockup-img-placeholder');
        mockupImg.src = url;
        mockupImg.style.display = 'block';
        placeholder.style.display = 'none';
        drawPreviewCanvas();
    };
    img.src = url.startsWith('http') ? url : '../' + url;
}

// 3. CANVAS DRAWING ENGINE (Editorial Social Share & Banner 1200x630)
function drawPreviewCanvas() {
    const canvas = document.getElementById('article-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const width = 1200;
    const height = 630;

    // A. Draw Background (Image or Deep Navy Gradient)
    if (currentCoverImageObj) {
        // Draw cover image with cover/contain crop
        const img = currentCoverImageObj;
        const imgRatio = img.width / img.height;
        const canvasRatio = width / height;
        let renderW, renderH, renderX, renderY;

        if (imgRatio > canvasRatio) {
            renderH = height;
            renderW = height * imgRatio;
            renderX = (width - renderW) / 2;
            renderY = 0;
        } else {
            renderW = width;
            renderH = width / imgRatio;
            renderX = 0;
            renderY = (height - renderH) / 2;
        }
        ctx.drawImage(img, renderX, renderY, renderW, renderH);

        // Dark gradient overlay for high contrast editorial readability
        const grad = ctx.createLinearGradient(0, 0, 0, height);
        grad.addColorStop(0, 'rgba(13, 30, 54, 0.65)');
        grad.addColorStop(0.5, 'rgba(20, 43, 77, 0.85)');
        grad.addColorStop(1, 'rgba(11, 29, 54, 0.98)');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, width, height);
    } else {
        // Fallback Premium Navy gradient
        const grad = ctx.createLinearGradient(0, 0, width, height);
        grad.addColorStop(0, '#0D1E36');
        grad.addColorStop(0.5, '#142B4D');
        grad.addColorStop(1, '#0B1D36');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, width, height);

        // Geometric Islamic Star / Circle Pattern watermark in background
        ctx.save();
        ctx.strokeStyle = 'rgba(201, 130, 131, 0.08)';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.arc(width - 150, 180, 240, 0, Math.PI * 2);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(width - 150, 180, 320, 0, Math.PI * 2);
        ctx.stroke();
        ctx.restore();
    }

    // B. Outer Border Accent
    ctx.strokeStyle = 'rgba(201, 130, 131, 0.4)';
    ctx.lineWidth = 8;
    ctx.strokeRect(20, 20, width - 40, height - 40);

    // C. Header Tag / Eyebrow Badge
    ctx.fillStyle = '#C98283';
    ctx.font = '700 24px "Plus Jakarta Sans", sans-serif';
    ctx.letterSpacing = '4px';
    ctx.fillText('✦ KHUSYUK ITU MUDAH • ARTIKEL DAKWAH', 70, 95);

    // D. Article Title (Wrapped in Playfair Display serif)
    const titleText = document.getElementById('article-title').value.trim() || 'Judul Artikel Naskah Dakwah';
    ctx.fillStyle = '#FFFDF9';
    ctx.font = 'bold 54px "Playfair Display", Georgia, serif';
    ctx.letterSpacing = '-0.5px';

    const maxTitleWidth = width - 180;
    const titleLines = wrapText(ctx, titleText, maxTitleWidth);
    const startY = 190;
    const lineHeight = 68;

    for (let i = 0; i < Math.min(titleLines.length, 3); i++) {
        let line = titleLines[i];
        if (i === 2 && titleLines.length > 3) {
            line += '...';
        }
        ctx.fillText(line, 70, startY + (i * lineHeight));
    }

    // E. Accent Divider Line
    const dividerY = startY + (Math.min(titleLines.length, 3) * lineHeight) + 20;
    ctx.strokeStyle = '#C98283';
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.moveTo(70, dividerY);
    ctx.lineTo(240, dividerY);
    ctx.stroke();

    // F. Author & Attribution Info
    const authorText = document.getElementById('article-author').value.trim() || 'Ustadz Arifin Jayadiningrat';
    ctx.fillStyle = '#E9C5BC';
    ctx.font = '600 28px "Plus Jakarta Sans", sans-serif';
    ctx.fillText('Karya: ' + authorText, 70, dividerY + 55);

    // G. Bottom Brand Footer & Watermark
    ctx.fillStyle = 'rgba(250, 245, 237, 0.7)';
    ctx.font = '500 22px "Plus Jakarta Sans", sans-serif';
    ctx.fillText('Sebuah Ikhtiar Menghidupkan Ruh Salat • khusyuk.id', 70, height - 55);

    // Brand mark icon on bottom right
    ctx.fillStyle = '#C98283';
    ctx.font = 'bold 24px "Plus Jakarta Sans", sans-serif';
    ctx.textAlign = 'right';
    ctx.fillText('UAJ DAKWAH', width - 70, height - 55);
    ctx.textAlign = 'left'; // reset
}

// Text wrapping utility for HTML5 canvas
function wrapText(ctx, text, maxWidth) {
    const words = text.split(' ');
    const lines = [];
    let currentLine = words[0] || '';

    for (let i = 1; i < words.length; i++) {
        const word = words[i];
        const testLine = currentLine + ' ' + word;
        const metrics = ctx.measureText(testLine);
        if (metrics.width < maxWidth) {
            currentLine = testLine;
        } else {
            lines.push(currentLine);
            currentLine = word;
        }
    }
    if (currentLine) {
        lines.push(currentLine);
    }
    return lines;
}

// 4. DOWNLOAD CANVAS BANNER AS PNG
function downloadCanvasBanner() {
    const canvas = document.getElementById('article-canvas');
    const slug = document.getElementById('article-slug').value || 'artikel';
    const link = document.createElement('a');
    link.download = 'banner-' + slug + '.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}
</script>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
