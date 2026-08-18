<?php
session_start();
require_once '../config/config.php';

$error = '';
$success = '';
$step = isset($_GET['token']) ? 'reset' : 'request';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 'request') {
        // Langkah 1: Request reset password
        $email = trim($_POST['email']);
        
        if (empty($email)) {
            $error = 'Email harus diisi!';
        } else {
            $conn = getDBConnection();
            
            // Cek apakah email terdaftar
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                // Generate token reset
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Hapus token lama jika ada
                $stmt = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                
                // Simpan token baru
                $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $email, $token, $expires);
                $stmt->execute();
                
                // Dalam implementasi nyata, kirim email dengan link reset
                // Untuk demo, tampilkan link langsung
                $reset_link = BASE_URL . "auth/reset-password.php?token=" . $token;
                $success = "Link reset password telah dibuat. Klik link berikut untuk mereset password Anda (berlaku 1 jam): <br><a href='" . $reset_link . "'>" . $reset_link . "</a>";
            } else {
                // Pesan sukses umum untuk keamanan (tidak mengungkapkan apakah email terdaftar)
                $success = "Jika email Anda terdaftar, link reset password akan dikirimkan.";
            }
            $stmt->close();
            $conn->close();
        }
    } else {
        // Langkah 2: Proses reset password dengan token
        $token = trim($_POST['token']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (empty($password) || empty($confirm_password)) {
            $error = 'Password dan konfirmasi password harus diisi!';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter!';
        } elseif ($password !== $confirm_password) {
            $error = 'Password dan konfirmasi password tidak cocok!';
        } else {
            $conn = getDBConnection();
            
            // Validasi token
            $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $email = $row['email'];
                
                // Update password user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                $stmt->bind_param("ss", $hashed_password, $email);
                
                if ($stmt->execute()) {
                    // Hapus token yang sudah digunakan
                    $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                    $stmt->bind_param("s", $token);
                    $stmt->execute();
                    
                    setFlashMessage('success', 'Password berhasil direset! Silakan login dengan password baru.');
                    redirect('auth/login.php');
                } else {
                    $error = 'Terjadi kesalahan. Silakan coba lagi.';
                }
            } else {
                $error = 'Link reset password tidak valid atau sudah kadaluarsa!';
            }
            $stmt->close();
            $conn->close();
        }
        $token = $_POST['token'] ?? $_GET['token'] ?? '';
    }
}

$token = $_GET['token'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Motor Service</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">🔑</div>
                <h1>Reset Password</h1>
                <p><?= $step === 'reset' ? 'Masukkan password baru Anda' : 'Masukkan email Anda' ?></p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <?php if ($step === 'request'): ?>
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               placeholder="Masukkan email terdaftar Anda" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Kirim Link Reset</button>
                </form>
            <?php else: ?>
                <form method="POST" class="auth-form">
                    <input type="hidden" name="token" value="<?= sanitize($token) ?>">
                    
                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password" 
                               placeholder="Minimal 6 karakter" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password Baru</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               placeholder="Ulangi password baru Anda" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                </form>
            <?php endif; ?>
            
            <div class="auth-links">
                <a href="login.php">← Kembali ke halaman login</a>
            </div>
        </div>
    </div>
</body>
</html>
