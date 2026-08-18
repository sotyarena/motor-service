<?php
session_start();
require_once '../config/config.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $category = $_POST['category'];
    
    if (empty($subject) || empty($message) || empty($category)) {
        $error = 'Semua field wajib diisi!';
    } elseif (strlen($message) < 10) {
        $error = 'Pesan minimal 10 karakter!';
    } else {
        $conn = getDBConnection();
        
        $stmt = $conn->prepare("INSERT INTO messages (user_id, subject, message, category, status) VALUES (?, ?, ?, ?, 'unread')");
        $stmt->bind_param("isss", $_SESSION['user_id'], $subject, $message, $category);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Pesan Anda berhasil dikirim! Kami akan segera merespon.');
            redirect('messages/history.php');
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Pesan - Motor Service</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <h1>💬 Kirim Pesan / Kritik / Saran</h1>
                <p>Sampaikan pesan, kritik, atau saran Anda kepada kami</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= sanitize($error) ?></div>
            <?php endif; ?>
            
            <div class="form-card">
                <form method="POST" class="message-form">
                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <select id="category" name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="complaint">📢 Keluhan</option>
                            <option value="suggestion">💡 Saran</option>
                            <option value="question">❓ Pertanyaan</option>
                            <option value="praise">👍 Pujian</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subjek</label>
                        <input type="text" id="subject" name="subject" 
                               value="<?= isset($_POST['subject']) ? sanitize($_POST['subject']) : '' ?>"
                               placeholder="Tulis subjek pesan Anda" required 
                               maxlength="200">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" rows="8" 
                                  placeholder="Tulis pesan, kritik, atau saran Anda di sini..." 
                                  required><?= isset($_POST['message']) ? sanitize($_POST['message']) : '' ?></textarea>
                        <small>Minimal 10 karakter</small>
                    </div>
                    
                    <div class="form-actions">
                        <a href="history.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
