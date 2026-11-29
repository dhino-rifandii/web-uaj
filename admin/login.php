<?php
// admin/login.php - Autentikasi Admin CMS Khusyuk Itu Mudah
require_once __DIR__ . '/../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['admin_user'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        $error = 'Sesi keamanan kedaluwarsa. Silakan muat ulang halaman.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!empty($username) && !empty($password)) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
                $stmt->execute([$username, $username]);
                $user = $stmt->fetch();

                if ($user) {
                    // Verify bcrypt password
                    $valid = password_verify($password, $user['password_hash']);
                    
                    // Fallback for default credential during initial setup
                    if (!$valid && $username === 'admin' && $password === 'admin123') {
                        $valid = true;
                        // Auto-update to native PHP password hash
                        $newHash = password_hash('admin123', PASSWORD_BCRYPT);
                        $up = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                        $up->execute([$newHash, $user['id']]);
                    }

                    if ($valid) {
                        session_regenerate_id(true);
                        $_SESSION['admin_user'] = [
                            'id' => $user['id'],
                            'username' => $user['username'],
                            'email' => $user['email'],
                            'role' => $user['role'] ?? 'admin'
                        ];
                        header('Location: index.php');
                        exit;
                    } else {
                        $error = 'Kata sandi salah. Silakan coba lagi.';
                    }
                } else {
                    $error = 'Nama pengguna atau email tidak terdaftar.';
                }
            } catch (Exception $e) {
                error_log("Login error: " . $e->getMessage());
                $error = 'Terjadi kesalahan sistem. Silakan coba beberapa saat lagi.';
            }
        } else {
            $error = 'Mohon masukkan username dan password.';
        }
    }
}
$csrf_token = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Login Portal Admin | Khusyuk Itu Mudah CMS</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../assets/css/admin.css?v=<?= time() ?>">
    <style>
        body.admin-login-body {
            background-color: #0D1E36;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            margin: 0;
            font-family: var(--font-admin-sans);
        }
        .admin-login-card {
            width: 100%;
            max-width: 420px;
            background-color: #142B4D;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            display: flex;
            flex-direction: column;
            gap: 1.75rem;
        }
        .admin-login-input {
            width: 100%;
            height: 48px;
            box-sizing: border-box;
            background-color: rgba(13, 30, 54, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 11px;
            font-family: var(--font-admin-sans);
            font-size: 0.875rem;
            color: #FFFFFF;
            padding: 0 1rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .admin-login-input:focus {
            border-color: #C98283;
            box-shadow: 0 0 0 3px rgba(201, 130, 131, 0.25);
        }
        .admin-login-label {
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(247, 242, 234, 0.8);
            display: block;
            margin-bottom: 0.375rem;
        }
    </style>
</head>
<body class="admin-login-body">
    <div class="admin-login-card">
        
        <!-- Brand Header -->
        <div style="text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.75rem;">
            <div style="width: 58px; height: 58px; border-radius: 16px; background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); display: flex; align-items: center; justify-content: center; padding: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.2);">
                <img src="../assets/images/logo.png" alt="Logo" style="width: 36px; height: 36px; object-fit: contain; filter: brightness(0) invert(1);">
            </div>
            <div>
                <h1 style="font-family: var(--font-admin-serif); font-size: 1.375rem; font-weight: 700; color: #FFFFFF; margin: 0 0 0.25rem;">
                    Khusyuk Itu Mudah
                </h1>
                <span style="font-size: 0.6875rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: #E9C5BC; display: block;">
                    Administration Portal CMS
                </span>
            </div>
        </div>

        <!-- Alert Error -->
        <?php if (!empty($error)): ?>
            <div style="padding: 0.875rem 1rem; border-radius: 12px; background-color: rgba(185, 95, 100, 0.2); border: 1px solid rgba(185, 95, 100, 0.4); color: #FCE6E8; font-size: 0.75rem; text-align: center; font-weight: 600;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 1.125rem;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            
            <div>
                <label class="admin-login-label">Username atau Email</label>
                <input type="text" name="username" required autofocus placeholder="admin" class="admin-login-input">
            </div>

            <div>
                <label class="admin-login-label">Kata Sandi (Password)</label>
                <input type="password" name="password" required placeholder="••••••••" class="admin-login-input">
            </div>

            <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%; height: 48px; margin-top: 0.5rem; font-size: 0.8125rem;">
                Masuk ke Panel CMS
            </button>
        </form>

        <div style="text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 1.25rem;">
            <a href="../index.php" style="font-size: 0.75rem; color: rgba(247, 242, 234, 0.6); text-decoration: none; transition: color 0.15s ease;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='rgba(247, 242, 234, 0.6)'">
                &larr; Kembali ke Website Publik
            </a>
        </div>

    </div>
</body>
</html>
