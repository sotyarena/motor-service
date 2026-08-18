<header class="site-header">
    <div class="header-content">
        <div class="header-logo">
            <span class="logo-icon">🏍️</span>
            <span class="logo-text">Motor Service</span>
        </div>
        
        <div class="header-user">
            <span class="user-name"><?= sanitize($_SESSION['user_name']) ?></span>
            <div class="user-dropdown">
                <button class="dropdown-toggle" onclick="toggleDropdown()">⚙️</button>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="<?= BASE_URL ?>profile.php">👤 Profil Saya</a>
                    <a href="<?= BASE_URL ?>auth/logout.php" class="logout-link">🚪 Keluar</a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
function toggleDropdown() {
    document.getElementById('userDropdown').classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.user-dropdown')) {
        document.getElementById('userDropdown').classList.remove('show');
    }
});
</script>
