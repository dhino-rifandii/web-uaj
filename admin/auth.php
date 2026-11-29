<?php
// admin/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkAdminAuth() {
    if (empty($_SESSION['admin_user'])) {
        header('Location: login.php');
        exit;
    }
}
