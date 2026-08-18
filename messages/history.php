<?php
session_start();
require_once '../config/config.php';
requireLogin();

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM messages WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$messages = $stmt->get_result();
$stmt->close();
$conn->close();

$category_labels = [
    'complaint' => '📢 Keluhan',
    'suggestion' => '💡 Saran',
    'question' => '❓ Pertanyaan',
    'praise' => '👍 Pujian'
];

$status_labels = [
    'unread' => 'Belum Dibaca',
    'read' => 'Sudah Dibaca',
    'replied' => 'Sudah Dijawab'
];

$status_classes = [
    'unread' => 'status-unread',
    'read' => 'status-read',
    'replied' => 'status-replied'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesan - Motor Service</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <h1>📨 Riwayat Pesan</h1>
                <a href="send.php" class="btn btn-primary">+ Kirim Pesan Baru</a>
            </div>
            
            <?php 
            $flash = getFlashMessage();
            if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'info' ?>"><?= $flash['message'] ?></div>
            <?php endif; ?>
            
            <?php if ($messages->num_rows === 0): ?>
                <div class="empty-state">
                    <div class="empty-icon">💬</div>
                    <h3>Belum Ada Pesan</h3>
                    <p>Anda belum pernah mengirim pesan, kritik, atau saran.</p>
                    <a href="send.php" class="btn btn-primary">Kirim Pesan Sekarang</a>
                </div>
            <?php else: ?>
                <div class="messages-list">
                    <?php while ($row = $messages->fetch_assoc()): ?>
                    <div class="message-card <?= $row['status'] === 'replied' ? 'has-reply' : '' ?>">
                        <div class="message-header">
                            <div class="message-meta">
                                <span class="message-category"><?= $category_labels[$row['category']] ?></span>
                                <span class="message-subject"><?= sanitize($row['subject']) ?></span>
                            </div>
                            <span class="status-badge <?= $status_classes[$row['status']] ?>">
                                <?= $status_labels[$row['status']] ?>
                            </span>
                        </div>
                        <div class="message-body">
                            <?= nl2br(sanitize($row['message'])) ?>
                        </div>
                        <div class="message-footer">
                            <span class="message-date">📅 <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></span>
                        </div>
                        
                        <?php if (!empty($row['reply'])): ?>
                        <div class="reply-section">
                            <h4>💬 Balasan dari Admin:</h4>
                            <div class="reply-content">
                                <?= nl2br(sanitize($row['reply'])) ?>
                            </div>
                            <span class="reply-date">📅 <?= date('d/m/Y H:i', strtotime($row['replied_at'])) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
