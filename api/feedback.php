<?php
// api/feedback.php
require_once __DIR__ . '/../config/db.php';

// ponytail: json support for seamless ajax modal popup, fallback to redirect when js disabled
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
          || (isset($_POST['ajax']) && $_POST['ajax'] === '1');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'csrf']);
            exit;
        }
        header('Location: ../index.php?error=csrf#kontak');
        exit;
    }

    $contact = trim($_POST['whatsapp'] ?? $_POST['phone'] ?? $_POST['email'] ?? '');
    $topic = trim($_POST['topic'] ?? 'Lainnya');
    $message = trim($_POST['message'] ?? '');

    $allowedTopics = ['Tanya Buku', 'Jadwal Kajian', 'Infaq & Donasi', 'Lainnya'];
    if (!in_array($topic, $allowedTopics)) {
        $topic = 'Lainnya';
    }

    $digits = preg_replace('/[^0-9]/', '', $contact);
    $isValid = (strlen($digits) >= 8) || filter_var($contact, FILTER_VALIDATE_EMAIL);

    if ($isValid && !empty($message)) {
        $messageClean = htmlspecialchars(strip_tags($message), ENT_QUOTES, 'UTF-8');
        try {
            $stmt = $pdo->prepare("INSERT INTO feedbacks (email, topic, message, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
            $stmt->execute([$contact, $topic, $messageClean]);
        } catch (Exception $e) {
            error_log("Feedback save error: " . $e->getMessage());
        }
    }

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }

    header('Location: ../index.php?feedback_sent=1#kontak');
    exit;
}

header('Location: ../index.php');
exit;
