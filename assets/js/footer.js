class CustomFooter extends HTMLElement {
    connectedCallback() {
        this.render();
    }

    render() {
        this.innerHTML = `
            <style>
                ${this.getStyles()}
            </style>
            <footer class="footer">
                <div class="footer-container">
                    <div class="footer-content">
                        <div class="footer-section">
                            <h3>Kigali Wildlife</h3>
                            <p>Protecting Rwanda's precious wildlife through community engagement and conservation efforts.</p>
                            <div class="social-links">
                                <a href="#" class="social-link">
                                    <i data-feather="facebook"></i>
                                </a>
                                <a href="#" class="social-link">
                                    <i data-feather="twitter"></i>
                                </a>
                                <a href="#" class="social-link">
                                    <i data-feather="instagram"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="footer-section">
                            <h4>Quick Links</h4>
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li><a href="logger.html">Report Sighting</a></li>
                                <li><a href="login.html">Ranger Login</a></li>
                                <li><a href="#">Conservation</a></li>
                            </ul>
                        </div>
                        
                        <div class="footer-section">
                            <h4>National Parks</h4>
                            <ul>
                                <li><a href="#">Akagera National Park</a></li>
                                <li><a href="#">Volcanoes National Park</a></li>
                                <li><a href="#">Nyungwe National Park</a></li>
                                <li><a href="#">Gishwati-Mukura</a></li>
                            </ul>
                        </div>
                        
                        <div class="footer-section">
                            <h4>Contact Info</h4>
                            <div class="contact-info">
                                <div class="contact-item">
                                    <i data-feather="map-pin"></i>
                                    <span>Kigali, Rwanda</span>
                                </div>
                                <div class="contact-item">
                                    <i data-feather="mail"></i>
                                    <span>info@kigalwildlife.gov.rw</span>
                                </div>
                                <div class="contact-item">
                                    <i data-feather="phone"></i>
                                    <span>+250 788 123 456</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="footer-bottom">
                        <p>&copy; 2024 Kigali Wildlife Conservation. All rights reserved.</p>
                        <div class="footer-links">
                            <a href="#">Privacy Policy</a>
                            <a href="#">Terms of Service</a>
                            <a href="#">Contact Us</a>
                        </div>
                    </div>
                </div>
            </footer>
        `;
        
        feather.replace();
    }

    getStyles() {
        return `
            .footer {
                background: var(--color-gray-900);
                color: var(--color-white);
                margin-top: var(--spacing-xxxl);
            }
            
            .footer-container {
                max-width: 1400px;
                margin: 0 auto;
                padding: var(--spacing-xxxl) var(--spacing-lg);
            }
            
            .footer-content {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr 1fr;
                gap: var(--spacing-xxl);
                margin-bottom: var(--spacing-xxl);
            }
            
            .footer-section h3 {
                color: var(--color-white);
                margin-bottom: var(--spacing-lg);
                font-size: 1.5rem;
            }
            
            .footer-section h4 {
                color: var(--color-white);
                margin-bottom: var(--spacing-lg);
                font-size: 1.125rem;
            }
            
            .footer-section p {
                color: var(--color-gray-400);
                line-height: 1.6;
                margin-bottom: var(--spacing-lg);
            }
            
            .footer-section ul {
                list-style: none;
            }
            
            .footer-section li {
                margin-bottom: var(--spacing-sm);
            }
            
            .footer-section a {
                color: var(--color-gray-400);
                text-decoration: none;
                transition: color var(--transition-fast);
            }
            
            .footer-section a:hover {
                color: var(--color-canopy-green);
            }
            
            .social-links {
                display: flex;
                gap: var(--spacing-md);
            }
            
            .social-link {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                background: var(--color-gray-800);
                border-radius: 50%;
                transition: all var(--transition-fast);
            }
            
            .social-link:hover {
                background: var(--color-canopy-green);
                transform: translateY(-2px);
            }
            
            .contact-item {
                display: flex;
                align-items: center;
                gap: var(--spacing-sm);
                margin-bottom: var(--spacing-md);
                color: var(--color-gray-400);
            }
            
            .contact-item i {
                width: 16px;
                height: 16px;
            }
            
            .footer-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-top: var(--spacing-xl);
                border-top: 1px solid var(--color-gray-800);
                color: var(--color-gray-400);
            }
            
            .footer-links {
                display: flex;
                gap: var(--spacing-xl);
            }
            
            .footer-links a {
                color: var(--color-gray-400);
                text-decoration: none;
                transition: color var(--transition-fast);
            }
            
            .footer-links a:hover {
                color: var(--color-canopy-green);
            }
            
            @media (max-width: 768px) {
                .footer-content {
                    grid-template-columns: 1fr;
                    gap: var(--spacing-xl);
                }
                
                .footer-bottom {
                    flex-direction: column;
                    gap: var(--spacing-lg);
                    text-align: center;
                }
            }
        `;
    }
}

customElements.define('custom-footer', CustomFooter);