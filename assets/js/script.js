// ===================================
// Kigali Wildlife - Enhanced Frontend
// ===================================

// ===================================
// Core Utility Functions
// ===================================

class WildlifeApp {
    constructor() {
        this.sightings = [];
        this.currentUser = null;
        this.init();
    }

    init() {
        this.loadData();
        this.setupEventListeners();
        this.checkAuth();
        feather.replace();
    }

    // Data Management
    loadData() {
        this.sightings = this.getStorage('sightings') || this.getSampleData();
        this.currentUser = this.getStorage('currentUser');
        this.updateUI();
    }

    saveData() {
        this.setStorage('sightings', this.sightings);
    }

    getStorage(key) {
        try {
            return JSON.parse(localStorage.getItem(key));
        } catch {
            return null;
        }
    }

    setStorage(key, value) {
        localStorage.setItem(key, JSON.stringify(value));
    }

    // Sample data for demo
    getSampleData() {
        return [
            {
                id: 1,
                location: 'Volcanoes National Park',
                species: 'Mountain Gorilla',
                details: 'Family of 8 gorillas observed near bamboo forest. Silverback leading group, peaceful feeding behavior.',
                images: [],
                observer: 'Park Ranger John',
                date: new Date(Date.now() - 2 * 60 * 60 * 1000).toISOString(),
                status: 'verified'
            },
            {
                id: 2,
                location: 'Akagera National Park',
                species: 'Lion',
                details: 'Pride of 5 lions resting under acacia trees. 2 males, 2 females, 1 cub observed.',
                images: [],
                observer: 'Sarah Wildlife Monitor',
                date: new Date(Date.now() - 5 * 60 * 60 * 1000).toISOString(),
                status: 'pending'
            }
        ];
    }

    // UI Updates
    updateUI() {
        this.updateStatistics();
        this.updateRecentSightings();
        this.updateDashboard();
    }

    updateStatistics() {
        const totalEl = document.getElementById('totalSightingsCount');
        const parksEl = document.getElementById('activeParksCount');
        const speciesEl = document.getElementById('speciesCount');
        const rangersEl = document.getElementById('rangersCount');

        if (totalEl) totalEl.textContent = this.sightings.length.toLocaleString();
        if (parksEl) parksEl.textContent = '3';
        if (speciesEl) speciesEl.textContent = '42';
        if (rangersEl) rangersEl.textContent = '156';
    }

    setupEventListeners() {
        // Global event listeners
        document.addEventListener('click', this.handleGlobalClick.bind(this));
        
        // Form submissions
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', this.handleFormSubmit.bind(this));
        });

        // Image upload handling
        this.setupImageUpload();
    }

    handleGlobalClick(e) {
        // Handle dynamic element clicks
        if (e.target.matches('[data-action="view-sighting"]')) {
            this.viewSighting(e.target.dataset.id);
        }
        
        if (e.target.matches('[data-action="delete-sighting"]')) {
            this.deleteSighting(e.target.dataset.id);
        }
    }
}

// ===================================
// Form Handling & Validation
// ===================================

class FormManager {
    constructor() {
        this.currentImages = [];
    }

    initializeFormValidation() {
        const forms = document.querySelectorAll('form[novalidate]');
        forms.forEach(form => {
            form.addEventListener('submit', this.handleFormSubmit.bind(this));
            
            // Real-time validation
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', this.validateField.bind(this));
                input.addEventListener('input', this.clearFieldError.bind(this));
            });

            // Character counting
            const textareas = form.querySelectorAll('textarea[maxlength]');
            textareas.forEach(textarea => {
                textarea.addEventListener('input', this.updateCharCount.bind(this));
            });
        });
    }

    handleFormSubmit(e) {
        e.preventDefault();
        const form = e.target;
        
        if (this.validateForm(form)) {
            this.submitForm(form);
        } else {
            this.showFormError('Please correct the errors in the form.');
        }
    }

    validateForm(form) {
        let isValid = true;
        const fields = form.querySelectorAll('input, select, textarea');
        
        fields.forEach(field => {
            if (!this.validateField({ target: field })) {
                isValid = false;
            }
        });

        return isValid;
    }

    validateField(e) {
        const field = e.target;
        const value = field.value.trim();
        const isRequired = field.hasAttribute('required');
        const errorElement = document.getElementById(field.id + 'Error');

        this.clearFieldError(field);

        // Required field validation
        if (isRequired && !value) {
            this.showFieldError(field, 'This field is required');
            return false;
        }

        // Email validation
        if (field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                this.showFieldError(field, 'Please enter a valid email address');
                return false;
            }
        }

        // Minimum length validation
        if (field.hasAttribute('minlength')) {
            const minLength = parseInt(field.getAttribute('minlength'));
            if (value.length < minLength) {
                this.showFieldError(field, `Minimum ${minLength} characters required`);
                return false;
            }
        }

        // Custom validation for specific fields
        if (field.id === 'animalDetails' && value.length < 20) {
            this.showFieldError(field, 'Please provide more detailed observations (minimum 20 characters)');
            return false;
        }

        return true;
    }

    showFieldError(field, message) {
        field.classList.add('error');
        const errorElement = document.getElementById(field.id + 'Error');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }
    }

    clearFieldError(e) {
        const field = e.target || e;
        field.classList.remove('error');
        const errorElement = document.getElementById(field.id + 'Error');
        if (errorElement) {
            errorElement.classList.remove('show');
        }
    }

    updateCharCount(e) {
        const textarea = e.target;
        const count = textarea.value.length;
        const maxLength = textarea.getAttribute('maxlength');
        const counter = document.getElementById('charCount') || document.getElementById('modalCharCount');
        
        if (counter) {
            counter.textContent = count;
            
            // Visual feedback
            if (count >= 20) {
                textarea.classList.remove('error');
                textarea.classList.add('success');
            } else {
                textarea.classList.remove('success');
            }
        }
    }

    async submitForm(form) {
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Show loading state
        this.setButtonLoading(submitBtn, true);

        try {
            // Simulate API call
            await this.simulateAPICall(formData);
            
            // Show success
            this.showAlert('success', 'Form submitted successfully!');
            
            // Reset form
            form.reset();
            this.currentImages = [];
            this.updateImagePreview();
            
            // Update UI
            if (typeof app !== 'undefined') {
                app.loadData();
            }
            
        } catch (error) {
            this.showAlert('error', 'Submission failed. Please try again.');
        } finally {
            this.setButtonLoading(submitBtn, false);
        }
    }

    setButtonLoading(button, isLoading) {
        if (isLoading) {
            button.disabled = true;
            button.classList.add('btn-loading');
            button.innerHTML = '<div class="loading-spinner"></div> Processing...';
        } else {
            button.disabled = false;
            button.classList.remove('btn-loading');
            button.innerHTML = button.getAttribute('data-original-text') || button.innerHTML;
        }
    }

    simulateAPICall(formData) {
        return new Promise((resolve, reject) => {
            setTimeout(() => {
                // Simulate random success/failure
                Math.random() > 0.1 ? resolve() : reject();
            }, 2000);
        });
    }
}

// ===================================
// Image Upload Management
// ===================================

class ImageManager {
    constructor() {
        this.images = [];
        this.maxFiles = 5;
        this.maxFileSize = 5 * 1024 * 1024; // 5MB
        this.supportedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    }

    initializeImageUpload() {
        const uploadArea = document.getElementById('imageUploadArea');
        const fileInput = document.getElementById('sightingImages');

        if (uploadArea && fileInput) {
            // Click to upload
            uploadArea.addEventListener('click', () => fileInput.click());

            // Drag and drop
            uploadArea.addEventListener('dragover', this.handleDragOver.bind(this));
            uploadArea.addEventListener('dragleave', this.handleDragLeave.bind(this));
            uploadArea.addEventListener('drop', this.handleDrop.bind(this));

            // File input change
            fileInput.addEventListener('change', this.handleFileSelect.bind(this));
        }
    }

    handleDragOver(e) {
        e.preventDefault();
        e.currentTarget.classList.add('dragover');
    }

    handleDragLeave(e) {
        e.preventDefault();
        e.currentTarget.classList.remove('dragover');
    }

    handleDrop(e) {
        e.preventDefault();
        e.currentTarget.classList.remove('dragover');
        
        const files = Array.from(e.dataTransfer.files);
        this.processFiles(files);
    }

    handleFileSelect(e) {
        const files = Array.from(e.target.files);
        this.processFiles(files);
    }

    processFiles(files) {
        if (this.images.length + files.length > this.maxFiles) {
            this.showToast(`Maximum ${this.maxFiles} images allowed`, 'error');
            return;
        }

        files.forEach(file => {
            if (!this.validateFile(file)) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                const imageData = {
                    id: Date.now() + Math.random(),
                    name: file.name,
                    data: e.target.result,
                    file: file,
                    size: file.size
                };
                
                this.images.push(imageData);
                this.updateImagePreview();
            };
            reader.readAsDataURL(file);
        });
    }

    validateFile(file) {
        if (!this.supportedTypes.includes(file.type)) {
            this.showToast(`Unsupported file type: ${file.type}`, 'error');
            return false;
        }

        if (file.size > this.maxFileSize) {
            this.showToast(`File too large: ${this.formatFileSize(file.size)} (max 5MB)`, 'error');
            return false;
        }

        return true;
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    updateImagePreview() {
        const container = document.getElementById('imagePreview');
        if (!container) return;

        container.innerHTML = this.images.map(image => `
            <div class="image-preview">
                <img src="${image.data}" alt="${image.name}">
                <button type="button" class="image-preview-remove" onclick="imageManager.removeImage('${image.id}')">
                    <i data-feather="x"></i>
                </button>
            </div>
        `).join('');

        feather.replace();
    }

    removeImage(imageId) {
        this.images = this.images.filter(img => img.id !== imageId);
        this.updateImagePreview();
    }

    getImageData() {
        return this.images;
    }

    clearImages() {
        this.images = [];
        this.updateImagePreview();
    }
}

// ===================================
// Alert & Notification System
// ===================================

class NotificationManager {
    showAlert(type, message) {
        const alertId = type === 'success' ? 'alertSuccess' : 'alertError';
        const alert = document.getElementById(alertId);
        
        if (!alert) {
            this.showToast(message, type);
            return;
        }
        
        if (type === 'error') {
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) errorMessage.textContent = message;
        }
        
        alert.classList.add('show');
        
        setTimeout(() => {
            alert.classList.remove('show');
        }, 5000);
    }

    showToast(message, type = 'info') {
        const toast = document.createElement('custom-toast');
        document.body.appendChild(toast);
        toast.show(message, type);
    }

    hideAlerts() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => alert.classList.remove('show'));
    }
}

// ===================================
// Dashboard & Data Visualization
// ===================================

class DashboardManager {
    loadRecentSightings() {
        const container = document.getElementById('recentSightings');
        if (!container) return;

        const recentSightings = app.sightings.slice(0, 6);
        
        container.innerHTML = recentSightings.map(sighting => `
            <div class="sighting-card">
                <div class="sighting-header">
                    <h4>${sighting.species}</h4>
                    <span class="badge badge-${sighting.status === 'verified' ? 'success' : 'warning'}">
                        ${sighting.status}
                    </span>
                </div>
                <p class="sighting-location">${sighting.location}</p>
                <p class="sighting-details">${sighting.details.substring(0, 100)}...</p>
                <div class="sighting-footer">
                    <span class="sighting-observer">By ${sighting.observer}</span>
                    <span class="sighting-date">${this.formatDate(sighting.date)}</span>
                </div>
            </div>
        `).join('');
    }

    updateDashboard() {
        this.updateStatistics();
        this.loadSightingsTable();
    }

    loadSightingsTable() {
        const tbody = document.getElementById('sightingsTableBody');
        if (!tbody) return;

        tbody.innerHTML = app.sightings.map(sighting => `
            <tr>
                <td>
                    <span class="badge badge-info">${sighting.location}</span>
                </td>
                <td>
                    <strong>${sighting.species}</strong><br>
                    <small>${sighting.details.substring(0, 80)}...</small>
                </td>
                <td>
                    ${sighting.images && sighting.images.length > 0 ? 
                        `<span class="image-count">${sighting.images.length} images</span>` : 
                        '<span class="no-images">No images</span>'
                    }
                </td>
                <td>${sighting.observer}</td>
                <td>${this.formatDate(sighting.date)}</td>
                <td>
                    <button class="btn-action view-btn" data-action="view-sighting" data-id="${sighting.id}">
                        <i data-feather="eye"></i>
                    </button>
                    <button class="btn-action delete-btn" data-action="delete-sighting" data-id="${sighting.id}">
                        <i data-feather="trash-2"></i>
                    </button>
                </td>
            </tr>
        `).join('');

        feather.replace();
    }

    formatDate(dateString) {
        const options = { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        return new Date(dateString).toLocaleDateString('en-US', options);
    }

    exportToCSV() {
        const headers = ['Location', 'Species', 'Details', 'Observer', 'Date', 'Status'];
        const rows = app.sightings.map(s => [
            s.location,
            s.species,
            `"${s.details.replace(/"/g, '""')}"`,
            s.observer,
            this.formatDate(s.date),
            s.status
        ]);

        const csvContent = [
            headers.join(','),
            ...rows.map(row => row.join(','))
        ].join('\n');

        this.downloadFile(csvContent, 'kigali-wildlife-sightings.csv', 'text/csv');
    }

    downloadFile(content, filename, type) {
        const blob = new Blob([content], { type });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }
}

// ===================================
// Authentication & User Management
// ===================================

class AuthManager {
    checkAuth() {
        const currentUser = app.getStorage('currentUser');
        const isAuthPage = window.location.pathname.includes('login.html');
        const isDashboard = window.location.pathname.includes('dashboard.html');

        if (currentUser && isAuthPage) {
            window.location.href = 'dashboard.html';
        } else if (!currentUser && isDashboard) {
            window.location.href = 'login.html';
        }
    }

    login(email, password) {
        // Simulate authentication
        return new Promise((resolve, reject) => {
            setTimeout(() => {
                if (email && password.length >= 6) {
                    const user = { email, name: email.split('@')[0], role: 'ranger' };
                    app.setStorage('currentUser', user);
                    app.currentUser = user;
                    resolve(user);
                } else {
                    reject(new Error('Invalid credentials'));
                }
            }, 1500);
        });
    }

    logout() {
        app.setStorage('currentUser', null);
        app.currentUser = null;
        window.location.href = 'index.html';
    }
}

// ===================================
// Initialize Application
// ===================================

// Global instances
const app = new WildlifeApp();
const formManager = new FormManager();
const imageManager = new ImageManager();
const notificationManager = new NotificationManager();
const dashboardManager = new DashboardManager();
const authManager = new AuthManager();

// Global functions for HTML event handlers
function initializeImageUpload() {
    imageManager.initializeImageUpload();
}

function initializeFormValidation() {
    formManager.initializeFormValidation();
}

function loadRecentSightings() {
    dashboardManager.loadRecentSightings();
}

function updateStatistics() {
    app.updateStatistics();
}

// Export functions for global access
window.imageManager = imageManager;
window.formManager = formManager;
window.notificationManager = notificationManager;
window.dashboardManager = dashboardManager;
window.authManager = authManager;
window.app = app;

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    feather.replace();
    
    // Re-initialize feather icons when dynamic content is added
    const observer = new MutationObserver(() => {
        feather.replace();
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
});