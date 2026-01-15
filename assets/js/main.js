// Main JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    // Mobile navigation toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Load services on homepage
    loadServices();

    // Admin sidebar toggle for mobile
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
});

// Load services for homepage
function loadServices() {
    const servicesGrid = document.getElementById('servicesGrid');
    if (!servicesGrid) return;

    fetch('api/get_services.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                servicesGrid.innerHTML = '';
                data.services.forEach(service => {
                    const serviceCard = createServiceCard(service);
                    servicesGrid.appendChild(serviceCard);
                });
            }
        })
        .catch(error => {
            console.error('Error loading services:', error);
        });
}

// Utility function to format price with proper currency
function formatPrice(price) {
    if (!price || price <= 0) return null;
    return `Rs. ${price}`;
}

// Utility function to format duration
function formatDuration(duration) {
    if (!duration || duration <= 0) return null;
    return `${duration} min`;
}

// Create service card element
function createServiceCard(service) {
    const card = document.createElement('div');
    card.className = 'service-card';
    
    let priceHTML = '';
    let durationHTML = '';
    
    // Only show price if it exists and is greater than 0
    const formattedPrice = formatPrice(service.price);
    if (formattedPrice) {
        priceHTML = `<div class="service-price">${formattedPrice}</div>`;
    }
    
    // Only show duration if it exists and is greater than 0
    const formattedDuration = formatDuration(service.duration);
    if (formattedDuration) {
        durationHTML = `<div class="service-duration">${formattedDuration}</div>`;
    }
    
    card.innerHTML = `
        <i class="fas fa-pray"></i>
        <h3>${service.name}</h3>
        <p>${service.description || ''}</p>
        ${priceHTML}
        ${durationHTML}
    `;
    
    return card;
}

// Booking form functionality
class BookingForm {
    constructor() {
        this.currentStep = 1;
        this.totalSteps = 5;
        this.selectedService = null;
        this.selectedPandit = null;
        
        this.init();
    }
    
    init() {
        this.updateStepDisplay();
        this.loadServices();
        this.bindEvents();
        this.updateButtons();
    }
    
    bindEvents() {
        // Next/Previous buttons
        document.querySelectorAll('.btn-next').forEach(btn => {
            btn.addEventListener('click', () => this.nextStep());
        });
        
        document.querySelectorAll('.btn-prev').forEach(btn => {
            btn.addEventListener('click', () => this.prevStep());
        });
        
        // Form submission
        const finalForm = document.getElementById('personalDetailsForm');
        if (finalForm) {
            finalForm.addEventListener('submit', (e) => this.submitBooking(e));
        }
        
        // Date/time validation and constraints
        const dateInput = document.getElementById('booking_date');
        const timeInput = document.getElementById('booking_time');
        
        // Set date input constraints (prevent past dates)
        if (dateInput) {
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            dateInput.min = tomorrow.toISOString().split('T')[0];
            
            // Set max date to 3 months from today
            const maxDate = new Date(today);
            maxDate.setMonth(maxDate.getMonth() + 3);
            dateInput.max = maxDate.toISOString().split('T')[0];
            
            dateInput.addEventListener('change', () => {
                // Add visual feedback for date selection
                if (dateInput.value) {
                    dateInput.style.background = 'linear-gradient(145deg, #ffffff 0%, #f0fff4 100%)';
                    dateInput.style.borderColor = 'rgba(46, 204, 113, 0.3)';
                } else {
                    dateInput.style.background = '';
                    dateInput.style.borderColor = '';
                }
                this.updateButtons();
            });
        }
        
        // Time input event listener (no time restrictions)
        if (timeInput) {
            timeInput.addEventListener('change', () => {
                const selectedTime = timeInput.value;
                if (selectedTime) {
                    // Add visual feedback for valid time selection
                    timeInput.style.background = 'linear-gradient(145deg, #ffffff 0%, #f0fff4 100%)';
                    timeInput.style.borderColor = 'rgba(46, 204, 113, 0.3)';
                } else {
                    timeInput.style.background = '';
                    timeInput.style.borderColor = '';
                }
                this.updateButtons();
            });
        }
        
        // Personal details form enhancements
        const nameInput = document.getElementById('user_name');
        const phoneInput = document.getElementById('user_phone');
        const addressInput = document.getElementById('user_address');
        
        if (nameInput) {
            nameInput.addEventListener('input', () => {
                // Capitalize first letter of each word
                nameInput.value = nameInput.value.replace(/\b\w/g, char => char.toUpperCase());
                this.updateButtons();
            });
        }
        
        if (phoneInput) {
            phoneInput.addEventListener('input', () => {
                // Format phone number and validate
                let value = phoneInput.value.replace(/\D/g, '');
                if (value.length > 10) value = value.slice(0, 10);
                
                if (value.length >= 6) {
                    const formatted = value.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
                    phoneInput.value = formatted;
                } else {
                    phoneInput.value = value;
                }
                
                // Visual feedback for valid phone number
                if (value.length === 10) {
                    phoneInput.style.background = 'linear-gradient(145deg, #ffffff 0%, #f0fff4 100%)';
                    phoneInput.style.borderColor = 'rgba(46, 204, 113, 0.3)';
                } else {
                    phoneInput.style.background = '';
                    phoneInput.style.borderColor = '';
                }
                
                this.updateButtons();
            });
        }
        
        if (addressInput) {
            addressInput.addEventListener('input', () => {
                this.updateButtons();
            });
        }
    }
    
    nextStep() {
        if (this.validateCurrentStep()) {
            if (this.currentStep < this.totalSteps) {
                this.currentStep++;
                this.updateStepDisplay();
                this.updateButtons();
                
                // Load data for next step
                if (this.currentStep === 2) {
                    this.loadPandits();
                }
            }
        } else {
            this.showValidationError();
        }
    }
    
    prevStep() {
        if (this.currentStep > 1) {
            this.currentStep--;
            this.updateStepDisplay();
            this.updateButtons();
        }
    }
    
    updateStepDisplay() {
        // Hide all forms
        document.querySelectorAll('.booking-form').forEach(form => {
            form.classList.remove('active');
        });
        
        // Show current form
        const currentForm = document.getElementById(`step${this.currentStep}`);
        if (currentForm) {
            currentForm.classList.add('active');
        }
        
        // Update progress indicators
        document.querySelectorAll('.step').forEach((step, index) => {
            const stepNum = index + 1;
            step.classList.remove('active', 'completed');
            
            if (stepNum === this.currentStep) {
                step.classList.add('active');
            } else if (stepNum < this.currentStep) {
                step.classList.add('completed');
            }
        });
        
        // Update progress line
        const progressLine = document.querySelector('.progress-line');
        if (progressLine) {
            const progress = ((this.currentStep - 1) / (this.totalSteps - 1)) * 100;
            progressLine.style.width = `${progress}%`;
        }
    }
    
    updateButtons() {
        const nextBtn = document.querySelector('.btn-next');
        if (nextBtn) {
            nextBtn.disabled = !this.validateCurrentStep();
        }
    }
    
    validateCurrentStep() {
        switch (this.currentStep) {
            case 1:
                return this.selectedService !== null;
            case 2:
                return this.selectedPandit !== null;
            case 3:
                const date = document.getElementById('booking_date')?.value;
                const time = document.getElementById('booking_time')?.value;
                return date && time;
            case 4:
                const form = document.getElementById('personalDetailsForm');
                const name = document.getElementById('user_name')?.value;
                const phone = document.getElementById('user_phone')?.value;
                const address = document.getElementById('user_address')?.value;
                return name && phone && address;
            default:
                return true;
        }
    }
    
    showValidationError() {
        let message = '';
        switch (this.currentStep) {
            case 1:
                message = 'Please select a service to continue.';
                break;
            case 2:
                message = 'Please select a pandit to continue.';
                break;
            case 3:
                message = 'Please select both date and time.';
                break;
            case 4:
                message = 'Please fill in all required fields.';
                break;
        }
        
        // Show error message
        this.showMessage(message, 'error');
    }
    
    showMessage(message, type = 'info') {
        // Create or update message element
        let messageEl = document.querySelector('.booking-message');
        if (!messageEl) {
            messageEl = document.createElement('div');
            messageEl.className = 'booking-message';
            document.querySelector('.booking-container').insertBefore(messageEl, document.querySelector('.booking-container').firstChild);
        }
        
        messageEl.className = `booking-message ${type}`;
        messageEl.textContent = message;
        messageEl.style.display = 'block';
        
        // Auto hide after 3 seconds
        setTimeout(() => {
            if (messageEl) {
                messageEl.style.display = 'none';
            }
        }, 3000);
    }
    
    loadServices() {
        const container = document.getElementById('servicesContainer');
        if (!container) return;
        
        container.innerHTML = '<div class="loading-placeholder"><i class="fas fa-spinner fa-spin"></i><p>Loading services...</p></div>';
        
        fetch('api/get_services.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    container.innerHTML = '';
                    if (data.services.length === 0) {
                        container.innerHTML = '<p class="no-data">No services available at the moment.</p>';
                        return;
                    }
                    
                    data.services.forEach(service => {
                        const card = this.createSelectionCard(service, 'service');
                        container.appendChild(card);
                    });
                } else {
                    container.innerHTML = '<p class="error">Failed to load services. Please try again.</p>';
                }
            })
            .catch(error => {
                console.error('Error loading services:', error);
                container.innerHTML = '<p class="error">Failed to load services. Please check your connection.</p>';
            });
    }
    
    loadPandits() {
        const container = document.getElementById('panditsContainer');
        if (!container) return;
        
        container.innerHTML = '<div class="loading-placeholder"><i class="fas fa-spinner fa-spin"></i><p>Loading pandits...</p></div>';
        
        fetch('api/get_pandits.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    container.innerHTML = '';
                    if (data.pandits.length === 0) {
                        container.innerHTML = '<p class="no-data">No pandits available at the moment.</p>';
                        return;
                    }
                    
                    data.pandits.forEach(pandit => {
                        const card = this.createSelectionCard(pandit, 'pandit');
                        container.appendChild(card);
                    });
                } else {
                    container.innerHTML = '<p class="error">Failed to load pandits. Please try again.</p>';
                }
            })
            .catch(error => {
                console.error('Error loading pandits:', error);
                container.innerHTML = '<p class="error">Failed to load pandits. Please check your connection.</p>';
            });
    }
    
    createSelectionCard(item, type) {
        const card = document.createElement('div');
        card.className = 'selection-card';
        card.dataset.id = item.id;
        card.dataset.type = type;
        
        // Add checkmark element
        const checkmark = document.createElement('div');
        checkmark.className = 'checkmark';
        checkmark.innerHTML = '✓';
        card.appendChild(checkmark);
        
        if (type === 'service') {
            let priceHTML = '';
            let durationHTML = '';
            
            // Only show price if it exists and is greater than 0
            const formattedPrice = formatPrice(item.price);
            if (formattedPrice) {
                priceHTML = `<div class="price">${formattedPrice}</div>`;
            }
            
            // Only show duration if it exists and is greater than 0
            const formattedDuration = formatDuration(item.duration);
            if (formattedDuration) {
                durationHTML = `<div class="duration">${formattedDuration}</div>`;
            }
            
            card.innerHTML += `
                <div class="card-icon">
                    <i class="fas fa-star-of-david"></i>
                </div>
                <h3>${item.name}</h3>
                <p>${item.description || ''}</p>
                <div class="card-footer">
                    ${priceHTML}
                    ${durationHTML}
                </div>
            `;
        } else if (type === 'pandit') {
            let detailsHTML = '';
            
            // Only show phone if it exists
            if (item.phone && item.phone.trim() !== '') {
                detailsHTML += `<p><i class="fas fa-phone"></i> <span class="pandit-phone">${item.phone}</span></p>`;
            }
            
            // Only show experience if it exists and is greater than 0
            if (item.experience && parseInt(item.experience) > 0) {
                detailsHTML += `<p><i class="fas fa-star"></i> <span class="pandit-experience">${item.experience} years exp</span></p>`;
            }
            
            // Only show specialization if it exists
            if (item.specialization && item.specialization.trim() !== '') {
                detailsHTML += `<p><i class="fas fa-tags"></i> <span class="pandit-specialization">${item.specialization}</span></p>`;
            }
            
            card.innerHTML += `
                <div class="card-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>${item.name}</h3>
                <div class="pandit-details">
                    ${detailsHTML}
                </div>
            `;
        }
        
        card.addEventListener('click', () => this.selectItem(card, type));
        
        return card;
    }
    
    selectItem(card, type) {
        // Remove selection from other cards of same type
        const typeContainer = card.parentElement;
        typeContainer.querySelectorAll('.selection-card').forEach(c => {
            c.classList.remove('selected');
        });
        
        // Select current card
        card.classList.add('selected');
        
        if (type === 'service') {
            this.selectedService = parseInt(card.dataset.id);
        } else if (type === 'pandit') {
            this.selectedPandit = parseInt(card.dataset.id);
        }
        
        // Update buttons
        this.updateButtons();
    }
    
    submitBooking(e) {
        e.preventDefault();
        
        if (!this.validateCurrentStep()) {
            this.showValidationError();
            return;
        }
        
        // Show loading
        this.currentStep = 5;
        this.updateStepDisplay();
        
        const formData = new FormData(e.target);
        
        // Add selected service and pandit
        formData.append('service_id', this.selectedService);
        formData.append('pandit_id', this.selectedPandit);
        
        // Add date and time from step 3
        const bookingDate = document.getElementById('booking_date').value;
        const bookingTime = document.getElementById('booking_time').value;
        formData.append('booking_date', bookingDate);
        formData.append('booking_time', bookingTime);
        
        fetch('api/create_booking.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.displayBookingConfirmation(data.booking);
            } else {
                this.showBookingError(data.error || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Error submitting booking:', error);
            this.showBookingError('Failed to create booking. Please check your connection and try again.');
        });
    }
    
    displayBookingConfirmation(booking) {
        const confirmationDiv = document.getElementById('bookingConfirmation');
        if (confirmationDiv) {
            confirmationDiv.innerHTML = `
                <div class="success-message success-message-compact">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Booking Confirmed!</h2>
                    <p>Your booking has been successfully created and is pending confirmation.</p>
                    
                    <div class="booking-details booking-details-compact">
                        <div class="detail-item">
                            <span>Booking ID:</span>
                            <span><strong>#${booking.id}</strong></span>
                        </div>
                        <div class="detail-item">
                            <span>Service:</span>
                            <span>${booking.service_name || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span>Date & Time:</span>
                            <span>${new Date(booking.booking_date).toLocaleDateString('en-IN', {
                                day: 'numeric',
                                month: 'short'
                            })} at ${new Date('2000-01-01 ' + booking.booking_time).toLocaleTimeString('en-IN', {
                                hour: 'numeric',
                                minute: '2-digit',
                                hour12: true
                            })}</span>
                        </div>
                        <div class="detail-item">
                            <span>Status:</span>
                            <span><span class="status-badge status-pending">Pending</span></span>
                        </div>
                    </div>
                    
                    <div class="confirmation-actions">
                        <a href="index.php" class="btn btn-primary">Back to Home</a>
                    </div>
                </div>
            `;
        }
    }
    
    showBookingError(error) {
        const confirmationDiv = document.getElementById('bookingConfirmation');
        if (confirmationDiv) {
            confirmationDiv.innerHTML = `
                <div class="error-message">
                    <div class="error-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h2>Booking Failed</h2>
                    <p>${error}</p>
                    
                    <div class="error-actions">
                        <button onclick="location.reload()" class="btn btn-primary">Try Again</button>
                        <a href="index.php" class="btn btn-secondary">Back to Home</a>
                    </div>
                </div>
            `;
        }
    }
}

// Initialize booking form if on booking page
if (document.querySelector('.booking-container')) {
    new BookingForm();
}

// Admin functionality
class AdminPanel {
    constructor() {
        this.currentModal = null;
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.loadDashboardData();
    }
    
    bindEvents() {
        // Modal controls
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal')) {
                this.closeModal();
            }
            
            if (e.target.classList.contains('close')) {
                this.closeModal();
            }
        });
        
        // CRUD operation buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('.btn-add')) {
                this.openAddModal(e.target.dataset.type);
            }
            
            if (e.target.matches('.btn-edit')) {
                this.openEditModal(e.target.dataset.type, e.target.dataset.id);
            }
            
            if (e.target.matches('.btn-delete')) {
                this.confirmDelete(e.target.dataset.type, e.target.dataset.id);
            }
        });
    }
    
    openAddModal(type) {
        const modal = document.getElementById(`${type}Modal`);
        if (modal) {
            modal.style.display = 'block';
            this.currentModal = modal;
            
            // Reset form
            const form = modal.querySelector('form');
            if (form) {
                form.reset();
                form.dataset.mode = 'add';
            }
        }
    }
    
    openEditModal(type, id) {
        // Determine the correct API path based on current location
        const apiPath = window.location.pathname.includes('/admin/') ? '../api/' : 'api/';
        
        // Load item data first
        fetch(`${apiPath}get_${type}.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const modal = document.getElementById(`${type}Modal`);
                    if (modal) {
                        modal.style.display = 'block';
                        this.currentModal = modal;
                        
                        // Populate form with data
                        const form = modal.querySelector('form');
                        if (form) {
                            form.dataset.mode = 'edit';
                            form.dataset.id = id;
                            
                            // Fill form fields
                            Object.keys(data.item).forEach(key => {
                                const field = form.querySelector(`[name="${key}"]`);
                                if (field) {
                                    // Handle empty or null values
                                    const value = data.item[key];
                                    if (value !== null && value !== undefined && value !== '') {
                                        field.value = value;
                                    } else {
                                        field.value = '';
                                    }
                                }
                            });
                        }
                    }
                } else {
                    alert('Error loading item: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error loading item:', error);
                alert('Error loading item. Please try again.');
            });
    }
    
    closeModal() {
        if (this.currentModal) {
            this.currentModal.style.display = 'none';
            this.currentModal = null;
        }
    }
    
    confirmDelete(type, id) {
        if (confirm('Are you sure you want to delete this item?')) {
            // Determine the correct API path based on current location
            const apiPath = window.location.pathname.includes('/admin/') ? '../api/' : 'api/';
            
            fetch(`${apiPath}delete_${type}.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Refresh page to show updated data
                } else {
                    alert('Error deleting item: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error deleting item:', error);
                alert('Error deleting item. Please try again.');
            });
        }
    }
    
    loadDashboardData() {
        // Load dashboard statistics if on dashboard page
        if (document.querySelector('.dashboard-stats')) {
            this.loadStats();
        }
    }
    
    loadStats() {
        fetch('api/get_stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update stat counters
                    Object.keys(data.stats).forEach(key => {
                        const element = document.getElementById(`${key}Count`);
                        if (element) {
                            element.textContent = data.stats[key];
                        }
                    });
                }
            })
            .catch(error => console.error('Error loading stats:', error));
    }
}

// Initialize admin panel if on admin pages
if (document.querySelector('.admin-container')) {
    new AdminPanel();
}

// Utility functions
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function formatTime(timeString) {
    const time = new Date(`2000-01-01 ${timeString}`);
    return time.toLocaleTimeString('en-IN', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
}
