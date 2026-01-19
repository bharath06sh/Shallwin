// =============== MAIN JAVASCRIPT FILE ===============

// Initialize document
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
    initializeAnimations();
    initializeTooltips();
});

// =============== EVENT LISTENERS ===============

function initializeEventListeners() {
    // Close alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
    
    // Handle WhatsApp button clicks
    const whatsappButtons = document.querySelectorAll('[data-whatsapp]');
    whatsappButtons.forEach(btn => {
        btn.addEventListener('click', handleWhatsappClick);
    });
    
    // Handle call buttons
    const callButtons = document.querySelectorAll('[data-call]');
    callButtons.forEach(btn => {
        btn.addEventListener('click', handleCallClick);
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

// =============== WHATSAPP FUNCTIONALITY ===============

function handleWhatsappClick(e) {
    e.preventDefault();
    
    const serviceName = this.dataset.whatsapp || 'Printing Service';
    const message = `Hi! I want to book ${serviceName} from Shallwin Graphics. Can you help me?`;
    
    // Fetch WhatsApp link
    fetch('/api/whatsapp-link', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ service_name: serviceName })
    })
    .then(response => response.json())
    .then(data => {
        window.open(data.link, '_blank');
    })
    .catch(error => {
        console.error('Error getting WhatsApp link:', error);
        alert('Error opening WhatsApp. Please try again.');
    });
}

// =============== CALL FUNCTIONALITY ===============

function handleCallClick(e) {
    e.preventDefault();
    
    const phone = this.dataset.call;
    window.location.href = `tel:${phone}`;
}

// =============== ANIMATIONS ===============

function initializeAnimations() {
    // Observe elements for animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('[data-animate]').forEach(element => {
        observer.observe(element);
    });
}

// =============== FORM VALIDATION ===============

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
        
        // Email validation
        if (input.type === 'email' && input.value.trim()) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(input.value)) {
                input.classList.add('is-invalid');
                isValid = false;
            }
        }
    });
    
    return isValid;
}

// =============== FILE UPLOAD PREVIEW ===============

function handleFileUpload(inputId, previewId) {
    const fileInput = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    
    if (!fileInput) return;
    
    fileInput.addEventListener('change', function(e) {
        const file = this.files[0];
        
        if (file) {
            // Check file size (50MB)
            if (file.size > 50 * 1024 * 1024) {
                alert('File size must be less than 50MB');
                this.value = '';
                return;
            }
            
            // Check file type
            const allowedTypes = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpg'];
            if (!allowedTypes.includes(file.type) && !file.name.match(/\.(ai|psd|cdr)$/i)) {
                alert('Please upload a valid file type (PDF, PNG, JPG, AI, PSD, CDR)');
                this.value = '';
                return;
            }
            
            if (preview) {
                const fileName = document.createElement('p');
                fileName.textContent = `✓ Selected: ${file.name}`;
                fileName.style.color = '#1abc9c';
                fileName.style.fontWeight = 'bold';
                preview.innerHTML = '';
                preview.appendChild(fileName);
            }
        }
    });
}

// =============== QUANTITY CALCULATOR ===============

function updatePrice(quantityId, priceId, basePriceId) {
    const quantityInput = document.getElementById(quantityId);
    const priceDisplay = document.getElementById(priceId);
    const basePriceInput = document.getElementById(basePriceId);
    
    if (!quantityInput || !priceDisplay || !basePriceInput) return;
    
    quantityInput.addEventListener('input', function() {
        const quantity = parseInt(this.value) || 0;
        const basePrice = parseFloat(basePriceInput.value) || 0;
        const totalPrice = quantity * basePrice;
        
        priceDisplay.textContent = `₹${totalPrice.toFixed(2)}`;
    });
}

// =============== TOOLTIPS ===============

function initializeTooltips() {
    // Simple tooltip implementation
    document.querySelectorAll('[data-tooltip]').forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.dataset.tooltip;
            tooltip.style.cssText = `
                position: absolute;
                background: rgba(0, 0, 0, 0.8);
                color: white;
                padding: 8px 12px;
                border-radius: 4px;
                font-size: 0.85rem;
                white-space: nowrap;
                z-index: 9999;
                pointer-events: none;
            `;
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
            tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
}

// =============== LOADING SPINNER ===============

function showLoading(buttonId) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.disabled = true;
        button.innerHTML = '<span class="loading"></span> Loading...';
    }
}

function hideLoading(buttonId, text) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.disabled = false;
        button.textContent = text || 'Submit';
    }
}

// =============== MODAL FUNCTIONS ===============

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
});

// =============== COPY TO CLIPBOARD ===============

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied to clipboard!');
    }).catch(() => {
        alert('Failed to copy to clipboard');
    });
}

// =============== FORMAT CURRENCY ===============

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR'
    }).format(amount);
}

// =============== DATE FORMATTING ===============

function formatDate(date) {
    if (!date) return '';
    
    const options = { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    
    return new Date(date).toLocaleDateString('en-IN', options);
}

// =============== SEARCH FUNCTIONALITY ===============

function filterTable(searchId, tableId) {
    const searchInput = document.getElementById(searchId);
    const table = document.getElementById(tableId);
    
    if (!searchInput || !table) return;
    
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
}

// =============== PRINT FUNCTIONALITY ===============

function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const printWindow = window.open('', '', 'height=400,width=800');
    printWindow.document.write('<pre>');
    printWindow.document.write(element.innerHTML);
    printWindow.document.write('</pre>');
    printWindow.document.close();
    printWindow.print();
}

// =============== NOTIFICATION ===============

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
        animation: slideInDown 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 5000);
}

// =============== EXPORT UTILITIES ===============

function exportTableToCSV(tableId, fileName = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = '';
    
    // Headers
    const headers = table.querySelectorAll('th');
    headers.forEach(header => {
        csv += '"' + header.textContent.trim() + '",';
    });
    csv = csv.slice(0, -1) + '\n';
    
    // Rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (index !== cells.length - 1) { // Skip action column
                csv += '"' + cell.textContent.trim() + '",';
            }
        });
        csv = csv.slice(0, -1) + '\n';
    });
    
    // Download
    const link = document.createElement('a');
    link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    link.download = fileName;
    link.click();
}

// =============== SESSION TIMEOUT WARNING ===============

let sessionTimeout;

function resetSessionTimeout() {
    clearTimeout(sessionTimeout);
    
    sessionTimeout = setTimeout(() => {
        alert('Your session has expired. Please login again.');
        window.location.href = '/login';
    }, 30 * 60 * 1000); // 30 minutes
}

document.addEventListener('click', resetSessionTimeout);
document.addEventListener('keypress', resetSessionTimeout);

// Initialize session timeout on page load
resetSessionTimeout();
