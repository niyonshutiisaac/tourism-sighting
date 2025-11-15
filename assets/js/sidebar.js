class CustomSidebar extends HTMLElement {
    constructor() {
        super();
        this.isMobile = window.innerWidth < 768;
    }

    connectedCallback() {
        this.render();
        this.setupEventListeners();
        this.updateActiveNav();
    }

    render() {
        this.innerHTML = `
            <style>
                ${this.getStyles()}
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
                            <h4 class="profile-name" id="sidebarUserName">Ranger</h4>
                            <p class="profile-role">Wildlife Ranger</p>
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
                            <a href="dashboard.html" class="nav-item" data-page="dashboard">
                                <i data-feather="home"></i>
                                <span class="nav-text">Dashboard</span>
                                <span class="nav-badge" id="dashboardBadge"></span>
                            </a>
                            <a href="map.html" class="nav-item" data-page="map">
                                <i data-feather="map"></i>
                                <span class="nav-text">Sightings Map</span>
                            </a>
                            <a href="sightings.html" class="nav-item" data-page="sightings">
                                <i data-feather="list"></i>
                                <span class="nav-text">All Reports</span>
                                <span class="nav-badge" id="reportsBadge">1,248</span>
                            </a>
                            <a href="logger.html" class="nav-item" data-page="logger">
                                <i data-feather="plus-circle"></i>
                                <span class="nav-text">Report Sighting</span>
                            </a>
                        </div>

                        <!-- Analysis Section -->
                        <div class="nav-section">
                            <h4 class="section-title">Analysis & Data</h4>
                            <a href="analytics.html" class="nav-item" data-page="analytics">
                                <i data-feather="bar-chart-2"></i>
                                <span class="nav-text">Analytics</span>
                            </a>
                            <a href="species.html" class="nav-item" data-page="species">
                                <i data-feather="git-branch"></i>
                                <span class="nav-text">Species Database</span>
                                <span class="nav-badge">42</span>
                            </a>
                            <a href="reports.html" class="nav-item" data-page="reports">
                                <i data-feather="file-text"></i>
                                <span class="nav-text">Reports</span>
                            </a>
                            <a href="export.html" class="nav-item" data-page="export">
                                <i data-feather="download"></i>
                                <span class="nav-text">Data Export</span>
                            </a>
                        </div>

                        <!-- Management Section -->
                        <div class="nav-section">
                            <h4 class="section-title">Management</h4>
                            <a href="rangers.html" class="nav-item" data-page="rangers">
                                <i data-feather="users"></i>
                                <span class="nav-text">Ranger Management</span>
                                <span class="nav-badge">156</span>
                            </a>
                            <a href="parks.html" class="nav-item" data-page="parks">
                                <i data-feather="map-pin"></i>
                                <span class="nav-text">Park Management</span>
                                <span class="nav-badge">4</span>
                            </a>
                            <a href="equipment.html" class="nav-item" data-page="equipment">
                                <i data-feather="tool"></i>
                                <span class="nav-text">Equipment</span>
                            </a>
                            <a href="alerts.html" class="nav-item" data-page="alerts">
                                <i data-feather="alert-triangle"></i>
                                <span class="nav-text">Alert System</span>
                                <span class="nav-badge warning">3</span>
                            </a>
                        </div>

                        <!-- Account Section -->
                        <div class="nav-section">
                            <h4 class="section-title">Account</h4>
                            <a href="profile.html" class="nav-item" data-page="profile">
                                <i data-feather="user"></i>
                                <span class="nav-text">My Profile</span>
                            </a>
                            <a href="settings.html" class="nav-item" data-page="settings">
                                <i data-feather="settings"></i>
                                <span class="nav-text">Settings</span>
                            </a>
                            <a href="help.html" class="nav-item" data-page="help">
                                <i data-feather="help-circle"></i>
                                <span class="nav-text">Help & Support</span>
                            </a>
                            <a href="#" class="nav-item logout-item" id="sidebarLogout">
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
        `;
        
        feather.replace();
        this.startClock();
    }

    getStyles() {
        return `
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
        `;
    }

    setupEventListeners() {
        // Close sidebar on mobile
        const closeBtn = this.querySelector('#sidebarClose');
        const overlay = this.querySelector('#sidebarOverlay');
        
        if (closeBtn) {
            closeBtn.addEventListener('click', () => this.closeSidebar());
        }
        
        if (overlay) {
            overlay.addEventListener('click', () => this.closeSidebar());
        }

        // Logout button
        const logoutBtn = this.querySelector('#sidebarLogout');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.handleLogout();
            });
        }

        // Navigation items
        const navItems = this.querySelectorAll('.nav-item[data-page]');
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                if (this.isMobile) {
                    this.closeSidebar();
                }
            });
        });

        // Update user info
        this.updateUserInfo();
    }

    updateActiveNav() {
        const currentPage = this.getCurrentPage();
        const navItems = this.querySelectorAll('.nav-item[data-page]');
        
        navItems.forEach(item => {
            const page = item.getAttribute('data-page');
            item.classList.remove('active');
            
            if (page === currentPage) {
                item.classList.add('active');
            }
        });
    }

    getCurrentPage() {
        const path = window.location.pathname;
        const page = path.split('/').pop().replace('.html', '');
        return page || 'dashboard';
    }

    updateUserInfo() {
        const user = this.getCurrentUser();
        const userNameEl = this.querySelector('#sidebarUserName');
        
        if (userNameEl && user) {
            userNameEl.textContent = user.name || 'Ranger';
        }
    }

    getCurrentUser() {
        try {
            return JSON.parse(localStorage.getItem('currentUser')) || { name: 'Ranger' };
        } catch {
            return { name: 'Ranger' };
        }
    }

    handleLogout() {
        if (confirm('Are you sure you want to logout?')) {
            localStorage.removeItem('currentUser');
            localStorage.removeItem('isLoggedIn');
            window.location.href = 'login.html';
        }
    }

    startClock() {
        const updateTime = () => {
            const timeEl = this.querySelector('#currentTime');
            if (timeEl) {
                const now = new Date();
                timeEl.textContent = now.toLocaleTimeString('en-US', { 
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        };

        updateTime();
        setInterval(updateTime, 1000);
    }

    // Public methods to control sidebar
    openSidebar() {
        if (this.isMobile) {
            this.classList.add('mobile-open');
            this.querySelector('.sidebar-overlay').classList.add('mobile-open');
            document.body.style.overflow = 'hidden';
        }
    }

    closeSidebar() {
        if (this.isMobile) {
            this.classList.remove('mobile-open');
            this.querySelector('.sidebar-overlay').classList.remove('mobile-open');
            document.body.style.overflow = '';
        }
    }

    toggleSidebar() {
        if (this.classList.contains('mobile-open')) {
            this.closeSidebar();
        } else {
            this.openSidebar();
        }
    }

    // Update badge counts
    updateBadge(badgeId, count) {
        const badge = this.querySelector(`#${badgeId}`);
        if (badge) {
            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }
    }

    // Update system status
    updateSystemStatus(online) {
        const statusIndicator = this.querySelector('.status-indicator');
        const statusInfo = this.querySelector('.status-info span');
        
        if (statusIndicator && statusInfo) {
            if (online) {
                statusIndicator.classList.remove('offline');
                statusIndicator.classList.add('online');
                statusInfo.textContent = 'System Online';
            } else {
                statusIndicator.classList.remove('online');
                statusIndicator.classList.add('offline');
                statusInfo.textContent = 'System Offline';
            }
        }
    }
}

// Register the custom element
customElements.define('custom-sidebar', CustomSidebar);

// Global sidebar controller
window.sidebarController = {
    open: function() {
        const sidebar = document.querySelector('custom-sidebar');
        if (sidebar) sidebar.openSidebar();
    },
    close: function() {
        const sidebar = document.querySelector('custom-sidebar');
        if (sidebar) sidebar.closeSidebar();
    },
    toggle: function() {
        const sidebar = document.querySelector('custom-sidebar');
        if (sidebar) sidebar.toggleSidebar();
    }
};