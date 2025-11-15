class CustomNavbar extends HTMLElement {
    constructor() {
        super();
        this.isDashboard = this.hasAttribute('dashboard');
    }

    connectedCallback() {
        this.render();
        this.setupEventListeners();
    }

    render() {
        this.innerHTML = `
            <style>
                ${this.getStyles()}
            </style>
            <nav class="navbar">
                <div class="nav-container">
                    <div class="nav-brand">
                        <a href="${this.isDashboard ? 'dashboard.html' : 'index.html'}" class="brand-link">
                            <i data-feather="compass" class="brand-icon"></i>
                            <span class="brand-text">Kigali Wildlife</span>
                        </a>
                    </div>

                    <div class="nav-menu" id="navMenu">
                        <a href="${this.isDashboard ? 'dashboard.html' : 'index.html'}" class="nav-link ${!this.isDashboard ? 'active' : ''}">
                            <i data-feather="home"></i>
                            Home
                        </a>
                        <a href="logger.html" class="nav-link">
                            <i data-feather="plus-circle"></i>
                            Report
                        </a>
                        ${this.isDashboard ? `
                            <a href="#" class="nav-link">
                                <i data-feather="map"></i>
                                Maps
                            </a>
                            <a href="#" class="nav-link">
                                <i data-feather="bar-chart-2"></i>
                                Analytics
                            </a>
                        ` : ''}
                        ${this.isDashboard ? `
                            <div class="nav-user">
                                <i data-feather="user"></i>
                                <span>Ranger</span>
                            </div>
                            <a href="#" class="nav-link" id="logoutBtn">
                                <i data-feather="log-out"></i>
                                Logout
                            </a>
                        ` : `
                            <a href="login.html" class="btn btn-primary nav-login">
                                <i data-feather="lock"></i>
                                Ranger Login
                            </a>
                        `}
                    </div>

                    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                        <i data-feather="menu"></i>
                    </button>
                </div>
            </nav>
        `;
        
        feather.replace();
    }

    getStyles() {
        return `
            .navbar {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
                position: sticky;
                top: 0;
                z-index: 1000;
            }
            
            .nav-container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 var(--spacing-lg);
                display: flex;
                justify-content: space-between;
                align-items: center;
                height: 70px;
            }
            
            .nav-brand {
                display: flex;
                align-items: center;
            }
            
            .brand-link {
                display: flex;
                align-items: center;
                gap: var(--spacing-sm);
                text-decoration: none;
                font-weight: 700;
                font-size: 1.25rem;
                color: var(--color-gray-900);
            }
            
            .brand-icon {
                width: 24px;
                height: 24px;
                color: var(--color-canopy-green);
            }
            
            .nav-menu {
                display: flex;
                align-items: center;
                gap: var(--spacing-lg);
                list-style: none;
            }
            
            .nav-link {
                display: flex;
                align-items: center;
                gap: var(--spacing-sm);
                padding: var(--spacing-md) var(--spacing-lg);
                text-decoration: none;
                color: var(--color-gray-700);
                border-radius: var(--radius-lg);
                transition: all var(--transition-fast);
                font-weight: 500;
            }
            
            .nav-link:hover,
            .nav-link.active {
                background: rgba(0, 166, 81, 0.1);
                color: var(--color-canopy-green);
            }
            
            .nav-link i {
                width: 18px;
                height: 18px;
            }
            
            .nav-user {
                display: flex;
                align-items: center;
                gap: var(--spacing-sm);
                padding: var(--spacing-md) var(--spacing-lg);
                background: var(--color-gray-100);
                border-radius: var(--radius-lg);
                font-weight: 500;
            }
            
            .nav-login {
                margin-left: var(--spacing-md);
            }
            
            .nav-toggle {
                display: none;
                background: none;
                border: none;
                cursor: pointer;
                padding: var(--spacing-sm);
            }
            
            @media (max-width: 768px) {
                .nav-toggle {
                    display: block;
                }
                
                .nav-menu {
                    position: absolute;
                    top: 100%;
                    left: 0;
                    right: 0;
                    background: var(--color-white);
                    flex-direction: column;
                    padding: var(--spacing-lg);
                    box-shadow: var(--shadow-lg);
                    display: none;
                }
                
                .nav-menu.active {
                    display: flex;
                }
            }
        `;
    }

    setupEventListeners() {
        const toggle = this.querySelector('#navToggle');
        const menu = this.querySelector('#navMenu');
        const logoutBtn = this.querySelector('#logoutBtn');

        if (toggle && menu) {
            toggle.addEventListener('click', () => {
                menu.classList.toggle('active');
                const icon = toggle.querySelector('i');
                icon.setAttribute('data-feather', menu.classList.contains('active') ? 'x' : 'menu');
                feather.replace();
            });
        }

        if (logoutBtn) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                authManager.logout();
            });
        }
    }
}

customElements.define('custom-navbar', CustomNavbar);