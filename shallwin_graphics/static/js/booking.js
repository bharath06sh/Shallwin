// =============== BOOKING PAGE JAVASCRIPT ===============

document.addEventListener('DOMContentLoaded', function() {
    initializeBookingForm();
});

function initializeBookingForm() {
    // Price calculator
    const quantityInput = document.getElementById('quantity');
    const basePriceInput = document.getElementById('base-price');
    const totalPriceDisplay = document.getElementById('total-price');
    
    if (quantityInput && basePriceInput && totalPriceDisplay) {
        quantityInput.addEventListener('input', updateTotalPrice);
        updateTotalPrice();
    }
    
    // File upload preview
    handleFileUpload('design-file', 'file-preview');
    
    // Form submission
    const bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', handleBookingSubmit);
    }
    
    // Size suggestions
    initializeSizeSuggestions();
}

function updateTotalPrice() {
    const quantityInput = document.getElementById('quantity');
    const basePriceInput = document.getElementById('base-price');
    const totalPriceDisplay = document.getElementById('total-price');
    
    if (!quantityInput || !basePriceInput || !totalPriceDisplay) return;
    
    const quantity = parseInt(quantityInput.value) || 0;
    const basePrice = parseFloat(basePriceInput.value) || 0;
    const totalPrice = quantity * basePrice;
    
    totalPriceDisplay.textContent = formatCurrency(totalPrice);
    totalPriceDisplay.style.color = '#FF6B35';
    totalPriceDisplay.style.fontWeight = 'bold';
}

function handleBookingSubmit(e) {
    e.preventDefault();
    
    // Validate form
    const productSize = document.getElementById('product-size').value.trim();
    const quantity = document.getElementById('quantity').value;
    
    if (!productSize) {
        showNotification('Please enter product size', 'warning');
        return;
    }
    
    if (!quantity || parseInt(quantity) <= 0) {
        showNotification('Please enter a valid quantity', 'warning');
        return;
    }
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading"></span> Processing...';
    
    // Submit form
    setTimeout(() => {
        this.submit();
    }, 500);
}

function initializeSizeSuggestions() {
    const serviceName = document.getElementById('service-name');
    const sizeInput = document.getElementById('product-size');
    
    if (!serviceName || !sizeInput) return;
    
    const sizeMap = {
        'printing': ['A4 (210x297mm)', 'A3 (297x420mm)', 'A2 (420x594mm)', 'Custom'],
        'banners': ['2x3 feet', '3x5 feet', '4x6 feet', '6x10 feet', 'Custom'],
        'flex': ['2x3 feet', '3x5 feet', '4x6 feet', '6x10 feet', 'Custom'],
        'lighting': ['1x2 feet', '2x3 feet', '3x4 feet', 'Custom'],
        'labels': ['1 inch x 1 inch', '2 inch x 2 inch', '3 inch x 3 inch', 'Custom']
    };
    
    const service = serviceName.textContent.toLowerCase();
    
    // Find matching size suggestions
    let suggestions = [];
    for (const [key, sizes] of Object.entries(sizeMap)) {
        if (service.includes(key)) {
            suggestions = sizes;
            break;
        }
    }
    
    // Add datalist if suggestions found
    if (suggestions.length > 0 && !document.getElementById('size-suggestions')) {
        const datalist = document.createElement('datalist');
        datalist.id = 'size-suggestions';
        
        suggestions.forEach(suggestion => {
            const option = document.createElement('option');
            option.value = suggestion;
            datalist.appendChild(option);
        });
        
        document.body.appendChild(datalist);
        sizeInput.setAttribute('list', 'size-suggestions');
    }
}

// Format currency helper
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR'
    }).format(amount);
}

// Show notification helper
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        max-width: 400px;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Handle file upload with validation
function handleFileUpload(inputId, previewId) {
    const fileInput = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    
    if (!fileInput) return;
    
    fileInput.addEventListener('change', function(e) {
        const file = this.files[0];
        
        if (file) {
            // Validate file size
            if (file.size > 50 * 1024 * 1024) {
                showNotification('File size must be less than 50MB', 'danger');
                this.value = '';
                return;
            }
            
            // Validate file type
            const allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg', 'ai', 'psd', 'cdr'];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            
            if (!allowedExtensions.includes(fileExtension)) {
                showNotification('Please upload a valid file type', 'danger');
                this.value = '';
                return;
            }
            
            // Show file info
            if (preview) {
                const fileInfo = document.createElement('div');
                fileInfo.style.cssText = 'color: #1abc9c; font-weight: bold; margin-top: 10px;';
                fileInfo.innerHTML = `
                    <p>✓ File selected: ${file.name}</p>
                    <p>Size: ${(file.size / 1024).toFixed(2)} KB</p>
                `;
                preview.innerHTML = '';
                preview.appendChild(fileInfo);
            }
        }
    });
}

// Auto-calculate delivery date
function calculateDeliveryDate(turnaroundDays) {
    const today = new Date();
    const deliveryDate = new Date(today.getTime() + turnaroundDays * 24 * 60 * 60 * 1000);
    
    return deliveryDate.toLocaleDateString('en-IN', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Show delivery estimate
function updateDeliveryEstimate() {
    const turnaroundInput = document.getElementById('turnaround-days');
    const deliveryDisplay = document.getElementById('delivery-estimate');
    
    if (turnaroundInput && deliveryDisplay) {
        const days = parseInt(turnaroundInput.value) || 3;
        const deliveryDate = calculateDeliveryDate(days);
        deliveryDisplay.textContent = `Estimated Delivery: ${deliveryDate}`;
    }
}

// Initialize quantity validation
function validateQuantity() {
    const quantityInput = document.getElementById('quantity');
    
    if (quantityInput) {
        quantityInput.addEventListener('change', function() {
            let value = parseInt(this.value);
            
            if (isNaN(value) || value < 1) {
                this.value = 1;
            } else if (value > 99999) {
                this.value = 99999;
            }
            
            updateTotalPrice();
        });
    }
}

// Initialize all on load
document.addEventListener('DOMContentLoaded', function() {
    validateQuantity();
    updateDeliveryEstimate();
});
