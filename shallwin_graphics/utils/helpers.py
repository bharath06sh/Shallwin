import os
from datetime import datetime
from werkzeug.utils import secure_filename
from config import Config

class Helper:
    """Helper functions for the application"""
    
    @staticmethod
    def allowed_file(filename):
        """Check if file extension is allowed"""
        return '.' in filename and filename.rsplit('.', 1)[1].lower() in Config.ALLOWED_EXTENSIONS
    
    @staticmethod
    def save_upload_file(file):
        """Save uploaded file and return filename"""
        try:
            if file and Helper.allowed_file(file.filename):
                filename = secure_filename(file.filename)
                # Add timestamp to make filename unique
                timestamp = datetime.now().strftime('%Y%m%d_%H%M%S_')
                filename = timestamp + filename
                
                # Create uploads directory if it doesn't exist
                if not os.path.exists(Config.UPLOAD_FOLDER):
                    os.makedirs(Config.UPLOAD_FOLDER)
                
                filepath = os.path.join(Config.UPLOAD_FOLDER, filename)
                file.save(filepath)
                return f"{Config.UPLOAD_FOLDER}/{filename}"
            return None
        except Exception as e:
            print(f"Error saving file: {e}")
            return None
    
    @staticmethod
    def generate_order_number():
        """Generate unique order number"""
        timestamp = datetime.now().strftime('%Y%m%d%H%M%S')
        import random
        random_suffix = random.randint(1000, 9999)
        return f"ORD-{timestamp}-{random_suffix}"
    
    @staticmethod
    def format_phone(phone):
        """Format phone number for WhatsApp"""
        # Remove all non-numeric characters
        phone = ''.join(filter(str.isdigit, phone))
        # Add country code if not present
        if not phone.startswith('91') and len(phone) == 10:
            phone = '91' + phone
        elif len(phone) == 10:
            phone = '91' + phone
        return phone
    
    @staticmethod
    def get_whatsapp_link(phone, message):
        """Generate WhatsApp click-to-chat link"""
        phone = Helper.format_phone(phone)
        message = message.replace(' ', '%20').replace('\n', '%0A')
        return f"https://api.whatsapp.com/send?phone={phone}&text={message}"
    
    @staticmethod
    def calculate_delivery_date(turnaround_days):
        """Calculate delivery date based on turnaround days"""
        from datetime import timedelta
        return (datetime.now() + timedelta(days=turnaround_days)).date()
    
    @staticmethod
    def get_service_category(service_name):
        """Get service category based on service name"""
        service_name_lower = service_name.lower()
        
        categories = {
            'printing': ['printing', 'document', 'brochure', 'flyer'],
            'banners': ['banner', 'shop banner', 'event banner'],
            'flex': ['flex', 'flex printing', 'flex board'],
            'lighting': ['lighting', 'lighting board', 'neon', 'sign'],
            'labels': ['label', 'barcode', 'price tag', 'sticker'],
        }
        
        for category, keywords in categories.items():
            if any(keyword in service_name_lower for keyword in keywords):
                return category
        return 'other'
    
    @staticmethod
    def truncate_text(text, length=100):
        """Truncate text to specified length"""
        if len(text) > length:
            return text[:length] + '...'
        return text
    
    @staticmethod
    def format_price(price):
        """Format price as Indian Rupees"""
        return f"₹{price:,.2f}"
    
    @staticmethod
    def get_status_badge_class(status):
        """Get Bootstrap badge class for order status"""
        status_map = {
            'pending': 'badge-warning',
            'confirmed': 'badge-info',
            'in_progress': 'badge-primary',
            'ready': 'badge-success',
            'delivered': 'badge-success',
            'cancelled': 'badge-danger'
        }
        return status_map.get(status, 'badge-secondary')
    
    @staticmethod
    def get_status_text(status):
        """Get human-readable status text"""
        status_map = {
            'pending': 'Pending Confirmation',
            'confirmed': 'Confirmed',
            'in_progress': 'In Progress',
            'ready': 'Ready for Pickup',
            'delivered': 'Delivered',
            'cancelled': 'Cancelled'
        }
        return status_map.get(status, status)
