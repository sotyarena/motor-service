<?php
session_start();
require_once 'config/config.php';
requireLogin();

$error = '';
$success = '';

// Ambil data user
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($name)) {
        $error = 'Nama harus diisi!';
    } else {
        // Update profil
        $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $phone, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            
            // Jika ada pengisian password, update password
            if (!empty($current_password)) {
                if (!password_verify($current_password, $user['password'])) {
                    $error = 'Password saat ini salah!';
                } elseif (strlen($new_password) < 6) {
                    $error = 'Password baru minimal 6 karakter!';
                } elseif ($new_password !== $confirm_password) {
                    $error = 'Konfirmasi password tidak cocok!';
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->bind_param("si", $hashed_password, $_SESSION['user_id']);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            
            if (empty($error)) {
                setFlashMessage('success', 'Profil berhasil diperbarui!');
                // Refresh data user
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->bind_param("i", $_SESSION['user_id']);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                $stmt->close();
            }
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Motor Service</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <h1>👤 Profil Saya</h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= sanitize($error) ?></div>
            <?php endif; ?>
            
            <?php 
            $flash = getFlashMessage();
            if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'info' ?>"><?= $flash['message'] ?></div>
            <?php endif; ?>
            
            <div class="form-card">
                <form method="POST" class="profile-form">
                    <div class="form-section">
                        <h3>📋 Informasi Profil</h3>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" value="<?= sanitize($user['email']) ?>" disabled>
                            <small>Email tidak dapat diubah</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" 
                                   value="<?= sanitize($user['name']) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?= sanitize($user['phone'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Role</label>
                            <input type="text" value="<?= ucfirst($user['role']) ?>" disabled>
                            <a href="rahasia.php"></a>
                        
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>🔒 Ubah Password (Opsional)</h3>
                        
                        <div class="form-group">
                            <label for="current_password">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" 
                                   placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">Password Baru</label>
                            <input type="password" id="new_password" name="new_password" 
                                   placeholder="Minimal 6 karakter">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Konfirmasi Password Baru</label>
                            <input type="password" id="confirm_password" name="confirm_password" 
                                   placeholder="Ulangi password baru Anda">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
