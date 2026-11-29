<?php
// admin/api-parse-docx.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../includes/docx_parser.php';

if (empty($_SESSION['admin_user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Akses ditolak. Sesi tidak valid.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Metode request tidak diizinkan.']);
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!verifyCsrfToken($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Sesi keamanan kedaluwarsa. Silakan refresh halaman.']);
    exit;
}

if (!isset($_FILES['docx_file']) || $_FILES['docx_file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Berkas .docx tidak ditemukan atau gagal diunggah.']);
    exit;
}

$tmpName = $_FILES['docx_file']['tmp_name'];
$fileName = $_FILES['docx_file']['name'];
$fileSize = $_FILES['docx_file']['size'];
$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if ($ext !== 'docx') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Format berkas harus .docx (Microsoft Word).']);
    exit;
}

if ($fileSize > 8 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Ukuran berkas Word maksimal 8MB.']);
    exit;
}

$result = extractDocxText($tmpName);
if (isset($result['error'])) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => $result['error']]);
    exit;
}

echo json_encode([
    'success' => true,
    'title' => $result['title'],
    'excerpt' => $result['excerpt'],
    'content' => $result['content'],
    'paragraph_count' => $result['paragraph_count'],
    'filename' => $fileName
]);
exit;
