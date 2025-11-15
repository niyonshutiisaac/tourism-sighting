<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<style>
              .sidebar {
                width: 280px;
                background: var(--color-white);
                border-right: 1px solid var(--color-gray-200);
                height: 100vh;
                position: fixed;
                left: 0;
                top: 0;
                z-index: 1000;
                transform: translateX(0);
                transition: transform var(--transition-base);
                display: flex;
                flex-direction: column;
                box-shadow: var(--shadow-sm);
            }
            
            .sidebar-content {
                flex: 1;
                display: flex;
                flex-direction: column;
                overflow-y: auto;
            }
            
            /* Sidebar Header */
            .sidebar-header {
                padding: var(--spacing-lg);
                border-bottom: 1px solid var(--color-gray-200);
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: linear-gradient(135deg, var(--color-canopy-green) 0%, var(--color-forest-emerald) 100%);
            }
            
            .sidebar-brand {
                display: flex;
                align-items: center;
                gap: var(--spacing-sm);
                color: var(--color-white);
                font-weight: 700;
                font-size: 1.25rem;
            }
            
            .brand-icon {
                width: 24px;
                height: 24px;
            }
            
            .sidebar-close {
                display: none;
                background: none;
                border: none;
                cursor: pointer;
                color: var(--color-white);
                padding: var(--spacing-sm);
                border-radius: var(--radius-sm);
            }
            
            .sidebar-close:hover {
                background: rgba(255, 255, 255, 0.1);
            }
            
            /* User Profile */
            .sidebar-profile {
                padding: var(--spacing-xl);
                border-bottom: 1px solid var(--color-gray-200);
                display: flex;
                align-items: center;
                gap: var(--spacing-md);
                background: var(--color-gray-50);
            }
            
            .profile-avatar {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                overflow: hidden;
                border: 3px solid var(--color-white);
                box-shadow: var(--shadow-sm);
            }
            
            .profile-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            
            .profile-info {
                flex: 1;
            }
            
            .profile-name {
                margin: 0 0 var(--spacing-xs) 0;
                color: var(--color-gray-900);
                font-size: 1rem;
            }
            
            .profile-role {
                margin: 0 0 var(--spacing-xs) 0;
                color: var(--color-gray-600);
                font-size: var(--font-size-sm);
            }
            
            .profile-status {
                display: flex;
                align-items: center;
                gap: var(--spacing-xs);
                margin: 0;
                font-size: var(--font-size-xs);
                color: var(--color-gray-500);
            }
            
            .status-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: var(--color-success);
            }
            
            .profile-status.online .status-dot {
                background: var(--color-success);
            }
            
            .profile-status.offline .status-dot {
                background: var(--color-gray-400);
            }
            
            /* Navigation */
            .sidebar-nav {
                flex: 1;
                padding: var(--spacing-lg) 0;
                overflow-y: auto;
            }
            
            .nav-section {
                margin-bottom: var(--spacing-xl);
            }
            
            .section-title {
                font-size: var(--font-size-xs);
                font-weight: 600;
                color: var(--color-gray-500);
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin: 0 0 var(--spacing-md) 0;
                padding: 0 var(--spacing-lg);
            }
            
            .nav-item {
                display: flex;
                align-items: center;
                gap: var(--spacing-md);
                padding: var(--spacing-md) var(--spacing-lg);
                text-decoration: none;
                color: var(--color-gray-700);
                border-radius: 0;
                transition: all var(--transition-fast);
                margin-bottom: 2px;
                position: relative;
                border-left: 3px solid transparent;
            }
            
            .nav-item:hover {
                background: var(--color-gray-50);
                color: var(--color-gray-900);
                border-left-color: var(--color-gray-300);
            }
            
            .nav-item.active {
                background: rgba(0, 166, 81, 0.1);
                color: var(--color-canopy-green);
                font-weight: 500;
                border-left-color: var(--color-canopy-green);
            }
            
            .nav-item i {
                width: 18px;
                height: 18px;
                flex-shrink: 0;
            }
            
            .nav-text {
                flex: 1;
                font-size: var(--font-size-sm);
            }
            
            .nav-badge {
                background: var(--color-gray-200);
                color: var(--color-gray-700);
                border-radius: var(--radius-sm);
                padding: 2px 8px;
                font-size: var(--font-size-xs);
                font-weight: 600;
                min-width: 20px;
                text-align: center;
            }
            
            .nav-badge.warning {
                background: var(--color-warning);
                color: var(--color-white);
            }
            
            /* Logout Item */
            .logout-item {
                color: var(--color-error);
            }
            
            .logout-item:hover {
                background: rgba(239, 68, 68, 0.1);
                color: var(--color-error);
                border-left-color: var(--color-error);
            }
            
            /* Sidebar Footer */
            .sidebar-footer {
                padding: var(--spacing-lg);
                border-top: 1px solid var(--color-gray-200);
                background: var(--color-gray-50);
            }
            
            .system-status {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: var(--spacing-sm);
            }
            
            .status-info {
                display: flex;
                align-items: center;
                gap: var(--spacing-sm);
                font-size: var(--font-size-sm);
                color: var(--color-gray-600);
            }
            
            .status-time {
                font-size: var(--font-size-xs);
                color: var(--color-gray-500);
                font-family: monospace;
            }
            
            .sidebar-version {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: var(--font-size-xs);
                color: var(--color-gray-500);
            }
            
            .version-badge {
                background: var(--color-success);
                color: var(--color-white);
                border-radius: var(--radius-sm);
                padding: 2px 6px;
                font-size: 10px;
                font-weight: 600;
            }
            
            /* Mobile Overlay */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }
            
            /* Mobile Styles */
            @media (max-width: 768px) {
                .sidebar {
                    transform: translateX(-100%);
                    box-shadow: var(--shadow-xl);
                }
                
                .sidebar.mobile-open {
                    transform: translateX(0);
                }
                
                .sidebar-close {
                    display: block;
                }
                
                .sidebar-overlay.mobile-open {
                    display: block;
                }
            }
            
            /* Scrollbar Styling */
            .sidebar-nav::-webkit-scrollbar {
                width: 4px;
            }
            
            .sidebar-nav::-webkit-scrollbar-track {
                background: var(--color-gray-100);
            }
            
            .sidebar-nav::-webkit-scrollbar-thumb {
                background: var(--color-gray-300);
                border-radius: 2px;
            }
            
            .sidebar-nav::-webkit-scrollbar-thumb:hover {
                background: var(--color-gray-400);
            }
    </style>
<aside class="sidebar">
    <div class="sidebar-content">
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i data-feather="compass" class="brand-icon"></i>
                <span class="brand-text">Kigali Wildlife</span>
            </div>
            <button class="sidebar-close" id="sidebarClose">
                <i data-feather="x"></i>
            </button>
        </div>

        <!-- User Profile -->
        <div class="sidebar-profile">
            <div class="profile-avatar">
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&crop=face" alt="Ranger Profile">
            </div>
            <div class="profile-info">
                <h4 class="profile-name" id="sidebarUserName"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4>
                <p class="profile-role"><?php echo ucfirst($_SESSION['user_role']); ?></p>
                <p class="profile-status online">
                    <span class="status-dot"></span>
                    Online
                </p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="sidebar-nav">
            <!-- Main Section -->
            <div class="nav-section">
                <h4 class="section-title">Main Navigation</h4>
                <a href="dashboard" class="nav-item <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>" data-page="dashboard">
                    <i data-feather="home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="map.php" class="nav-item <?php echo $current_page === 'map' ? 'active' : ''; ?>" data-page="map">
                    <i data-feather="map"></i>
                    <span class="nav-text">Sightings Map</span>
                </a>
                <a href="sightings.php" class="nav-item <?php echo $current_page === 'sightings' ? 'active' : ''; ?>" data-page="sightings">
                    <i data-feather="list"></i>
                    <span class="nav-text">All Reports</span>
                    <span class="nav-badge" id="reportsBadge"></span>
                </a>
                <a href="logger.php" class="nav-item <?php echo $current_page === 'logger' ? 'active' : ''; ?>" data-page="logger">
                    <i data-feather="plus-circle"></i>
                    <span class="nav-text">Report Sighting</span>
                </a>
            </div>
            <?php if (hasRole('admin')): ?>
<div class="nav-section">
    <h4 class="section-title">Administration</h4>
    <a href="admin_sightings.php" class="nav-item <?php echo $current_page === 'admin_sightings' ? 'active' : ''; ?>" data-page="admin_sightings">
        <i data-feather="shield"></i>
        <span class="nav-text">Manage Sightings</span>
    </a>
</div>
<?php endif; ?>

            <!-- Analysis Section -->
        
            <!-- Account Section -->
            <div class="nav-section">
                <h4 class="section-title">Account</h4>
                <a href="profile.php" class="nav-item <?php echo $current_page === 'profile' ? 'active' : ''; ?>" data-page="profile">
                    <i data-feather="user"></i>
                    <span class="nav-text">My Profile</span>
                </a>
                <a href="settings.php" class="nav-item <?php echo $current_page === 'settings' ? 'active' : ''; ?>" data-page="settings">
                    <i data-feather="settings"></i>
                    <span class="nav-text">Settings</span>
                </a>
                <a href="logout.php" class="nav-item logout-item">
                    <i data-feather="log-out"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <div class="system-status">
                <div class="status-info">
                    <div class="status-indicator online"></div>
                    <span>System Online</span>
                </div>
                <div class="status-time" id="currentTime">Loading...</div>
            </div>
            <div class="sidebar-version">
                <span>v2.1.0</span>
                <span class="version-badge">Latest</span>
            </div>
        </div>
    </div>
    
    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update clock
    function updateTime() {
        const timeEl = document.getElementById('currentTime');
        if (timeEl) {
            const now = new Date();
            timeEl.textContent = now.toLocaleTimeString('en-US', { 
                hour12: false,
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    }
    updateTime();
    setInterval(updateTime, 1000);

    // Mobile sidebar controls
    const closeBtn = document.getElementById('sidebarClose');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }
    
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    function closeSidebar() {
        document.querySelector('.sidebar').classList.remove('mobile-open');
        overlay.classList.remove('mobile-open');
        document.body.style.overflow = '';
    }

    // Toggle sidebar for mobile
    window.sidebarController = {
        toggle: function() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isOpen = sidebar.classList.contains('mobile-open');
            
            if (isOpen) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('mobile-open');
                document.body.style.overflow = '';
            } else {
                sidebar.classList.add('mobile-open');
                overlay.classList.add('mobile-open');
                document.body.style.overflow = 'hidden';
            }
        }
    };
});
</script>