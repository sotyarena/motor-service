<aside class="sidebar">
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>dashboard.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <span class="nav-icon">🏠</span>
            <span class="nav-text">Dashboard</span>
        </a>
        
        <a href="<?= BASE_URL ?>service/register.php" class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'register.php') !== false ? 'active' : '' ?>">
            <span class="nav-icon">📝</span>
            <span class="nav-text">Daftar Service</span>
        </a>
        
        <a href="<?= BASE_URL ?>service/my-services.php" class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'my-services.php') !== false ? 'active' : '' ?>">
            <span class="nav-icon">📋</span>
            <span class="nav-text">Riwayat Service</span>
        </a>
        
        <a href="<?= BASE_URL ?>messages/send.php" class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'send.php') !== false ? 'active' : '' ?>">
            <span class="nav-icon">💬</span>
            <span class="nav-text">Kirim Pesan</span>
        </a>
        
        <a href="<?= BASE_URL ?>messages/history.php" class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'history.php') !== false ? 'active' : '' ?>">
            <span class="nav-icon">📨</span>
            <span class="nav-text">Riwayat Pesan</span>
        </a>

        <a href="<?= BASE_URL ?>api/methods.php" class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'methods.php') !== false ? 'active' : '' ?>">
            <span class="nav-icon">🔧</span>
            <span class="nav-text">API Methods</span>
        </a>

        <hr class="sidebar-divider">
        
        <a href="<?= BASE_URL ?>auth/logout.php" class="nav-item logout-item">
            <span class="nav-icon">🚪</span>
            <span class="nav-text">Keluar</span>
        </a>
    </nav>
</aside>
