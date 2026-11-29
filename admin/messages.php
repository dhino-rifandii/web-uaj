<?php
// admin/messages.php - Kotak Masuk Pesan & Feedback Jamaah
require_once __DIR__ . '/../config/db.php';
$activePage = 'messages';
$pageTitle = 'Pesan Masuk';

// Action: Tandai sudah dibaca
if (isset($_GET['action']) && $_GET['action'] === 'read' && !empty($_GET['id'])) {
    $token = $_GET['token'] ?? '';
    if (verifyCsrfToken($token)) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("UPDATE feedbacks SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: messages.php?msg=marked_read');
        exit;
    }
}

// Action: Hapus pesan
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    $token = $_GET['token'] ?? '';
    if (verifyCsrfToken($token)) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM feedbacks WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: messages.php?msg=deleted');
        exit;
    }
}

// Search filter
$search = trim($_GET['q'] ?? '');
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM feedbacks WHERE email LIKE ? OR topic LIKE ? OR message LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
    $messages = $stmt->fetchAll();
} else {
    $messages = $pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC")->fetchAll();
}

$unread_count = 0;
foreach ($messages as $m) {
    if (empty($m['is_read'])) $unread_count++;
}

require_once __DIR__ . '/inc_header.php';
?>

<!-- Header -->
<div class="admin-header-row">
    <div>
        <h2 class="admin-page-heading">Pesan &amp; Masukan Jamaah</h2>
        <p class="admin-page-desc">
            Komunikasi masuk dari formulir kontak website publik (pertanyaan buku, jadwal kajian, dan infaq).
        </p>
    </div>
    <div style="font-size: 0.8125rem; font-weight: 600; color: var(--admin-muted);">
        Belum dibaca: <strong style="color: var(--admin-rose);"><?= $unread_count ?></strong> dari <?= count($messages) ?> pesan
    </div>
</div>

<!-- Feedback Alert -->
<?php if (isset($_GET['msg'])): ?>
    <div class="admin-alert admin-alert-success">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <span>
            <?php
            if ($_GET['msg'] === 'marked_read') echo 'Pesan berhasil ditandai sebagai sudah dibaca.';
            elseif ($_GET['msg'] === 'deleted') echo 'Pesan berhasil dihapus dari kotak masuk.';
            else echo 'Data pesan berhasil diperbarui.';
            ?>
        </span>
    </div>
<?php endif; ?>

<!-- Table Card -->
<div class="admin-table-card">
    <div class="admin-table-toolbar">
        <form method="GET" action="messages.php" style="display: flex; align-items: center; gap: 0.5rem; max-width: 320px; width: 100%;">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari email, topik, pesan..." class="admin-form-input" style="height: 38px; font-size: 0.75rem;">
            <button type="submit" class="admin-btn admin-btn-secondary admin-btn-sm" style="height: 38px;">
                Cari
            </button>
            <?php if (!empty($search)): ?>
                <a href="messages.php" class="admin-btn admin-btn-sm" style="color: var(--admin-muted); font-size: 0.6875rem;">Reset</a>
            <?php endif; ?>
        </form>
        <span style="font-size: 0.75rem; color: var(--admin-muted); font-weight: 600;">
            Total: <?= count($messages) ?> pesan
        </span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="admin-th">Pengirim</th>
                    <th class="admin-th">Topik</th>
                    <th class="admin-th">Cuplikan Pesan</th>
                    <th class="admin-th">Tanggal</th>
                    <th class="admin-th">Status</th>
                    <th class="admin-th admin-th-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr class="admin-tr <?= empty($msg['is_read']) ? 'admin-tr-unread' : '' ?>">
                            <td class="admin-td" style="max-width: 200px;">
                                <strong style="color: var(--admin-primary); display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <?= htmlspecialchars($msg['email']) ?>
                                </strong>
                                <?php 
                                $isEmail = filter_var($msg['email'], FILTER_VALIDATE_EMAIL);
                                if ($isEmail): 
                                ?>
                                    <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" style="font-size: 0.6875rem; color: var(--admin-rose); text-decoration: none;">
                                        Balas via Email &rarr;
                                    </a>
                                <?php else: 
                                    $waDigits = preg_replace('/[^0-9]/', '', $msg['email']);
                                    if (str_starts_with($waDigits, '0')) $waDigits = '62' . substr($waDigits, 1);
                                ?>
                                    <a href="https://wa.me/<?= htmlspecialchars($waDigits) ?>" target="_blank" rel="noopener noreferrer" style="font-size: 0.6875rem; color: #25D366; font-weight: 600; text-decoration: none;">
                                        Balas via WhatsApp &rarr;
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td class="admin-td">
                                <span class="admin-topic-tag">
                                    <?= htmlspecialchars($msg['topic']) ?>
                                </span>
                            </td>
                            <td class="admin-td" style="max-width: 380px;">
                                <p style="margin: 0; line-height: 1.5; color: var(--admin-text); font-size: 0.8125rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($msg['message']) ?>
                                </p>
                            </td>
                            <td class="admin-td" style="color: var(--admin-muted); font-size: 0.75rem; white-space: nowrap;">
                                <?= date('d M Y H:i', strtotime($msg['created_at'])) ?>
                            </td>
                            <td class="admin-td">
                                <span class="admin-badge <?= empty($msg['is_read']) ? 'badge-unread' : 'badge-read' ?>">
                                    <?= empty($msg['is_read']) ? '● Baru' : 'Dibaca' ?>
                                </span>
                            </td>
                            <td class="admin-td admin-th-right" style="white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <button type="button" onclick="openMessageDetail(<?= htmlspecialchars(json_encode([
                                        'id' => $msg['id'],
                                        'email' => $msg['email'],
                                        'topic' => $msg['topic'],
                                        'date' => date('d M Y H:i', strtotime($msg['created_at'])),
                                        'message' => $msg['message'],
                                        'is_read' => (bool)$msg['is_read'],
                                        'read_url' => 'messages.php?action=read&id=' . $msg['id'] . '&token=' . urlencode(generateCsrfToken())
                                    ]), ENT_QUOTES, 'UTF-8') ?>)" class="admin-btn admin-btn-secondary admin-btn-sm">
                                        Baca
                                    </button>
                                    <a href="messages.php?action=delete&id=<?= (int)$msg['id'] ?>&token=<?= urlencode(generateCsrfToken()) ?>" data-confirm="Apakah Anda yakin ingin menghapus pesan ini?" class="admin-btn admin-btn-danger-soft admin-btn-sm">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="admin-empty-state">
                            <p style="margin: 0;">
                                <?= !empty($search) ? 'Tidak ditemukan pesan yang cocok dengan kata kunci pencarian.' : 'Kotak masuk kosong. Belum ada pesan dari pengunjung.' ?>
                            </p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail Pesan -->
<div id="message-modal-overlay" class="admin-modal-overlay">
    <div class="admin-modal-card">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" id="modal-topic">Detail Pesan</h3>
            <button type="button" class="admin-modal-close" onclick="closeMessageDetail()">&times;</button>
        </div>
        <div class="admin-modal-body">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 0.75rem; border-bottom: 1px solid var(--admin-border-subtle);">
                <div>
                    <span style="font-size: 0.6875rem; text-transform: uppercase; color: var(--admin-muted); font-weight: 700; display: block;">Dari Pengirim</span>
                    <strong style="color: var(--admin-primary); font-size: 0.9375rem;" id="modal-email"></strong>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 0.6875rem; text-transform: uppercase; color: var(--admin-muted); font-weight: 700; display: block;">Tanggal</span>
                    <span style="font-size: 0.75rem; color: var(--admin-text);" id="modal-date"></span>
                </div>
            </div>

            <div>
                <span style="font-size: 0.6875rem; text-transform: uppercase; color: var(--admin-muted); font-weight: 700; display: block; margin-bottom: 0.5rem;">Isi Pesan</span>
                <div id="modal-content" style="background-color: var(--admin-ivory); border: 1px solid var(--admin-border); border-radius: 12px; padding: 1rem; font-size: 0.875rem; line-height: 1.65; color: var(--admin-text); white-space: pre-wrap; max-height: 280px; overflow-y: auto;"></div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; pt-2; border-top: 1px solid var(--admin-border-subtle); margin-top: 0.5rem;">
                <div id="modal-action-read"></div>
                <div style="display: flex; gap: 0.5rem;">
                    <a id="modal-reply-btn" href="#" class="admin-btn admin-btn-primary admin-btn-sm">
                        Balas via Email
                    </a>
                    <button type="button" onclick="closeMessageDetail()" class="admin-btn admin-btn-secondary admin-btn-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openMessageDetail(data) {
        document.getElementById('modal-topic').textContent = data.topic;
        document.getElementById('modal-email').textContent = data.email;
        document.getElementById('modal-date').textContent = data.date;
        document.getElementById('modal-content').textContent = data.message;
        
        const replyBtn = document.getElementById('modal-reply-btn');
        const contact = (data.email || '').trim();
        const isEmail = contact.includes('@');
        if (isEmail) {
            replyBtn.href = 'mailto:' + encodeURIComponent(contact) + '?subject=' + encodeURIComponent('Re: ' + data.topic + ' - Khusyuk Itu Mudah');
            replyBtn.textContent = 'Balas via Email';
            replyBtn.removeAttribute('target');
        } else {
            let digits = contact.replace(/[^0-9]/g, '');
            if (digits.startsWith('0')) digits = '62' + digits.slice(1);
            replyBtn.href = 'https://wa.me/' + digits + '?text=' + encodeURIComponent("Assalamualaikum Warahmatullahi Wabarakatuh,\n\nTerima kasih telah menghubungi kami melalui website Khusyuk Itu Mudah...");
            replyBtn.textContent = 'Balas via WhatsApp';
            replyBtn.target = '_blank';
        }
        
        const readContainer = document.getElementById('modal-action-read');
        if (!data.is_read) {
            readContainer.innerHTML = '<a href="' + data.read_url + '" class="admin-btn admin-btn-secondary admin-btn-sm" style="color: var(--admin-success);">✓ Tandai Sudah Dibaca</a>';
        } else {
            readContainer.innerHTML = '<span style="font-size: 0.75rem; color: var(--admin-muted);">Status: Sudah dibaca</span>';
        }

        document.getElementById('message-modal-overlay').classList.add('is-active');
    }

    function closeMessageDetail() {
        document.getElementById('message-modal-overlay').classList.remove('is-active');
    }

    document.getElementById('message-modal-overlay').addEventListener('click', function(e) {
        if (e.target === this) {
            closeMessageDetail();
        }
    });
</script>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
