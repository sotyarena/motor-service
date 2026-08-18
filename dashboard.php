<?php
session_start();
require_once 'config/config.php';
requireLogin();

$conn = getDBConnection();

// ===== COOKIE MANIPULATION LAB (Real Scenario: Loyalty Program Exploit) =====
// Aplikasi menyimpan poin loyalitas dan status member di cookie
// User bisa memanipulasi cookie untuk mendapat diskon/akses premium

$cookieFlags = [];

// Hitung loyalty points dari database: 10 poin per completed service
$stmt = $conn->prepare("SELECT COUNT(*) as completed FROM service_registrations WHERE user_id = ? AND status = 'completed'");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$completedCount = $stmt->get_result()->fetch_assoc()['completed'];
$stmt->close();

$defaultLoyaltyPoints = $completedCount * 10;

// Tentukan tier berdasarkan poin
if ($defaultLoyaltyPoints >= 100) {
    $defaultTier = 'gold';
} elseif ($defaultLoyaltyPoints >= 50) {
    $defaultTier = 'silver';
} else {
    $defaultTier = 'regular';
}

// Set default cookies jika belum ada (user baru pertama kali buka dashboard)
if (!isset($_COOKIE['loyalty_points'])) {
    setcookie('loyalty_points', (string)$defaultLoyaltyPoints, time() + (86400 * 30), '/');
    $loyaltyPoints = $defaultLoyaltyPoints;
} else {
    $loyaltyPoints = intval($_COOKIE['loyalty_points']);
}

if (!isset($_COOKIE['member_tier'])) {
    setcookie('member_tier', $defaultTier, time() + (86400 * 30), '/');
    $memberTier = $defaultTier;
} else {
    $memberTier = $_COOKIE['member_tier'];
}

$hasPremiumAccess = $_COOKIE['premium_access'] ?? 'false';
$discountRate = intval($_COOKIE['discount_rate'] ?? '0');
$secretToken = $_COOKIE['internal_token'] ?? '';

// Check manipulations
if ($loyaltyPoints > 10000) {
    $cookieFlags['points_overflow'] = 'KJ{p01nts-0v3rfl0w}';
}
if ($memberTier === 'vip') {
    $cookieFlags['tier_escalation'] = 'KJ{t13r-3sc4l4t10n}';
}
if ($hasPremiumAccess === 'true') {
    $cookieFlags['premium_bypass'] = 'KJ{pr3m1um-byp4ss}';
}
if ($discountRate >= 50) {
    $cookieFlags['discount_hack'] = 'KJ{d1sc0unt-0v3r50}';
}
if ($secretToken === 'KJ-ADMIN-2024') {
    $cookieFlags['internal_token'] = 'KJ{1nt3rn4l-t0k3n}';
}
// Master flag
if (count($cookieFlags) >= 4) {
    $cookieFlags['master'] = 'KJ{c00k13-l0y4lty-m4st3r}';
}

// Set cookie info untuk respons
$loyaltyInfo = [
    'current_points' => $loyaltyPoints,
    'default_points' => $defaultLoyaltyPoints,
    'completed_services' => $completedCount,
    'member_tier' => $memberTier,
    'premium_access' => $hasPremiumAccess,
    'discount_rate' => $discountRate . '%',
    'hint' => 'Cookie loyalty_points, member_tier, premium_access, discount_rate, internal_token bisa dimanipulasi'
];
// ===== END COOKIE LAB =====

// Hitung statistik
$stats = [];

// Total service
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM service_registrations WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats['total_services'] = $stmt->get_result()->fetch_assoc()['total'];

// Service pending
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM service_registrations WHERE user_id = ? AND status = 'pending'");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats['pending_services'] = $stmt->get_result()->fetch_assoc()['total'];

// Service completed
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM service_registrations WHERE user_id = ? AND status = 'completed'");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats['completed_services'] = $stmt->get_result()->fetch_assoc()['total'];

// Total pesan
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM messages WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats['total_messages'] = $stmt->get_result()->fetch_assoc()['total'];

// Promo aktif
$stmt = $conn->prepare("SELECT * FROM promos WHERE is_active = 1 AND valid_until >= CURDATE() ORDER BY valid_until ASC");
$stmt->execute();
$promos = $stmt->get_result();

// Service terbaru
$stmt = $conn->prepare("SELECT * FROM service_registrations WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$recent_services = $stmt->get_result();

// Pesan terbaru
$stmt = $conn->prepare("SELECT * FROM messages WHERE user_id = ? ORDER BY created_at DESC LIMIT 3");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$recent_messages = $stmt->get_result();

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
    <title>Dashboard - Motor Service</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <h1>🏠 Dashboard</h1>
                <p>Selamat datang, <?= sanitize($_SESSION['user_name']) ?>!</p>
            </div>
            
            <?php
            $flash = getFlashMessage();
            if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'info' ?>"><?= $flash['message'] ?></div>
            <?php endif; ?>

            <!-- Cookie Manipulation Lab Banner -->
            <?php if (!empty($cookieFlags)): ?>
            <div class="cookie-lab-banner">
                <div class="banner-header">
                    <span class="banner-icon">🍪</span>
                    <h3>Cookie Lab — Flag Ditemukan!</h3>
                    <span class="banner-close" onclick="this.parentElement.style.display='none'">&times;</span>
                </div>
                <div class="flags-container">
                    <?php foreach ($cookieFlags as $name => $flag): ?>
                    <div class="flag-item flag-<?= $name ?>">
                        <span class="flag-label"><?= ucfirst(str_replace('_', ' ', $name)) ?></span>
                        <code class="flag-value"><?= sanitize($flag) ?></code>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Statistik Cards -->
            <div class="stats-grid">
                <div class="stat-card stat-primary">
                    <div class="stat-icon">📋</div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $stats['total_services'] ?></span>
                        <span class="stat-label">Total Service</span>
                    </div>
                </div>

                <div class="stat-card stat-warning">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $stats['pending_services'] ?></span>
                        <span class="stat-label">Menunggu</span>
                    </div>
                </div>

                <div class="stat-card stat-success">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $stats['completed_services'] ?></span>
                        <span class="stat-label">Selesai</span>
                    </div>
                </div>

                <div class="stat-card stat-info">
                    <div class="stat-icon">💬</div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $stats['total_messages'] ?></span>
                        <span class="stat-label">Pesan Terkirim</span>
                    </div>
                </div>

                <!-- Loyalty Points Card -->
                <div class="stat-card stat-loyalty">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $loyaltyPoints ?></span>
                        <span class="stat-label">Poin Loyalitas</span>
                    </div>
                    <div class="loyalty-tier-badge tier-<?= $memberTier ?>"><?= strtoupper($memberTier) ?></div>
                </div>
            </div>

            <!-- Loyalty Progress Bar -->
            <div class="loyalty-card">
                <div class="loyalty-header">
                    <h3>⭐ Program Loyalitas</h3>
                    <span class="loyalty-points-display"><?= $loyaltyPoints ?> poin</span>
                </div>
                <div class="loyalty-progress">
                    <div class="loyalty-tier-marker <?= $memberTier === 'regular' ? 'active' : '' ?>">
                        <span>Regular</span>
                        <small>0 poin</small>
                    </div>
                    <div class="loyalty-tier-marker <?= $memberTier === 'silver' ? 'active' : '' ?>">
                        <span>Silver</span>
                        <small>50 poin</small>
                    </div>
                    <div class="loyalty-tier-marker <?= $memberTier === 'gold' ? 'active' : '' ?>">
                        <span>Gold</span>
                        <small>100 poin</small>
                    </div>
                    <div class="loyalty-tier-marker <?= $memberTier === 'vip' ? 'active' : '' ?>">
                        <span>VIP</span>
                        <small>500 poin</small>
                    </div>
                </div>
                <div class="loyalty-bar-track">
                    <?php
                    $progressPercent = min(($loyaltyPoints / 500) * 100, 100);
                    ?>
                    <div class="loyalty-bar-fill" style="width: <?= $progressPercent ?>%"></div>
                </div>
                <p class="loyalty-next-tier">
                    <?php
                    if ($loyaltyPoints < 50) {
                        echo 'Butuh <strong>' . (50 - $loyaltyPoints) . ' poin</strong> lagi untuk naik ke <strong>Silver</strong>';
                    } elseif ($loyaltyPoints < 100) {
                        echo 'Butuh <strong>' . (100 - $loyaltyPoints) . ' poin</strong> lagi untuk naik ke <strong>Gold</strong>';
                    } elseif ($loyaltyPoints < 500) {
                        echo 'Butuh <strong>' . (500 - $loyaltyPoints) . ' poin</strong> lagi untuk naik ke <strong>VIP</strong>';
                    } else {
                        echo '🎉 Selamat! Kamu sudah mencapai tier <strong>VIP</strong>!';
                    }
                    ?>
                </p>
            </div>
            
            <!-- Promo Section -->
            <?php if ($promos->num_rows > 0): ?>
            <div>
                <h2>🔥 Promo Spesial Untuk Anda</h2>
                <div class="promo-grid">
                    <?php while ($promo = $promos->fetch_assoc()): ?>
                    <div class="promo-card">
                        <?php if ($promo['discount_percentage']): ?>
                        <div class="promo-badge">Diskon <?= $promo['discount_percentage'] ?>%</div>
                        <?php endif; ?>
                        <h3 class="promo-title"><?= sanitize($promo['title']) ?></h3>
                        <p class="promo-description"><?= sanitize($promo['description']) ?></p>
                        <div class="promo-footer">
                            <span class="promo-valid">
                                Berlaku: <?= date('d/m/Y', strtotime($promo['valid_from'])) ?> - <?= date('d/m/Y', strtotime($promo['valid_until'])) ?>
                            </span>
                            <a href="service/register.php" class="btn btn-sm btn-primary">Daftar Sekarang</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>⚡ Aksi Cepat</h2>
                <div class="actions-grid">
                    <a href="service/register.php" class="action-card">
                        <span class="action-icon">📝</span>
                        <span>Daftar Service Baru</span>
                    </a>
                    <a href="service/my-services.php" class="action-card">
                        <span class="action-icon">📋</span>
                        <span>Lihat Riwayat Service</span>
                    </a>
                    <a href="messages/send.php" class="action-card">
                        <span class="action-icon">💬</span>
                        <span>Kirim Pesan/Kritik</span>
                    </a>
                    <a href="messages/history.php" class="action-card">
                        <span class="action-icon">📨</span>
                        <span>Riwayat Pesan</span>
                    </a>
                    <a href="api/methods.php" class="action-card">
                        <span class="action-icon">🔧</span>
                        <span>API Methods</span>
                    </a>
                </div>
            </div>
            
            <!-- Service Terbaru -->
            <div class="recent-section">
                <h2>🔧 Service Terbaru</h2>
                <?php if ($recent_services->num_rows === 0): ?>
                    <div class="empty-state-small">
                        <p>Belum ada service terdaftar.</p>
                        <a href="service/register.php" class="btn btn-sm btn-primary">Daftar Service Sekarang</a>
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No. Booking</th>
                                    <th>Motor</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_services->fetch_assoc()): ?>
                                <tr>
                                    <td>#SR<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= sanitize($row['motor_brand']) ?> <?= sanitize($row['motor_model']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['service_date'])) ?></td>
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
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="service/my-services.php" class="view-all">Lihat Semua Service →</a>
                <?php endif; ?>
            </div>
            
            <!-- Pesan Terbaru -->
            <div class="recent-section">
                <h2>💬 Pesan Terbaru</h2>
                <?php if ($recent_messages->num_rows === 0): ?>
                    <div class="empty-state-small">
                        <p>Belum ada pesan terkirim.</p>
                        <a href="messages/send.php" class="btn btn-sm btn-primary">Kirim Pesan Sekarang</a>
                    </div>
                <?php else: ?>
                    <div class="messages-preview">
                        <?php while ($row = $recent_messages->fetch_assoc()): ?>
                        <div class="message-preview-item">
                            <div class="message-preview-header">
                                <span class="message-preview-subject"><?= sanitize($row['subject']) ?></span>
                                <span class="message-preview-date"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></span>
                            </div>
                            <div class="message-preview-text">
                                <?= substr(sanitize($row['message']), 0, 100) ?><?= strlen($row['message']) > 100 ? '...' : '' ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <a href="messages/history.php" class="view-all">Lihat Semua Pesan →</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
