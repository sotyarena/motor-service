<?php
session_start();
require_once '../config/config.php';
requireLogin();

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM service_registrations WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$services = $stmt->get_result();
$stmt->close();
$conn->close();

$status_labels = [
    'pending' => 'Menunggu',
    'in_progress' => 'Sedang Dikerjakan',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan'
];

$status_classes = [
    'pending' => 'status-pending',
    'in_progress' => 'status-progress',
    'completed' => 'status-completed',
    'cancelled' => 'status-cancelled'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Saya - Motor Service</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <h1>📋 Riwayat Service Saya</h1>
                <a href="register.php" class="btn btn-primary">+ Daftar Service Baru</a>
            </div>
            
            <?php 
            $flash = getFlashMessage();
            if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'info' ?>"><?= $flash['message'] ?></div>
            <?php endif; ?>
            
            <?php if ($services->num_rows === 0): ?>
                <div class="empty-state">
                    <div class="empty-icon">🔧</div>
                    <h3>Belum Ada Service</h3>
                    <p>Anda belum pernah mendaftarkan service motor.</p>
                    <a href="register.php" class="btn btn-primary">Daftar Service Sekarang</a>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Booking</th>
                                <th>Motor</th>
                                <th>Nomor Plat</th>
                                <th>Tanggal & Waktu</th>
                                <th>Jenis Service</th>
                                <th>Status</th>
                                <th>Tgl Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $services->fetch_assoc()): ?>
                            <tr>
                                <td>#SR<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></td>
                                <td><?= sanitize($row['motor_brand']) ?> <?= sanitize($row['motor_model']) ?></td>
                                <td><?= sanitize($row['plate_number']) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['service_date'])) ?> - <?= date('H:i', strtotime($row['service_time'])) ?></td>
                                <td>
                                    <?php
                                    $type_labels = ['regular' => 'Regular', 'warranty' => 'Garansi', 'repair' => 'Perbaikan'];
                                    echo $type_labels[$row['service_type']] ?? $row['service_type'];
                                    ?>
                                </td>
                                <td>
                                    <span class="status-badge <?= $status_classes[$row['status']] ?>">
                                        <?= $status_labels[$row['status']] ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
