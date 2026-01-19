# Shallwin Graphics - Printing Service Website

A complete Flask-based web application for a printing and graphic design service business. This project includes customer portal, admin dashboard, booking system, and comprehensive printing service management.

## Features

### Customer Features
- 🔐 User Registration & Login
- 🛒 Service Browsing & Booking
- 📦 Order Management & Tracking
- ⭐ Service Rating & Reviews
- 💬 WhatsApp Integration for Quick Booking
- 📱 Responsive Mobile Design

### Admin Features
- 📊 Dashboard with Analytics
- 📋 Order Management System
- 🔧 Service Management
- 👥 Customer Management
- ⭐ Rating & Review Monitoring
- 📊 Revenue Tracking

### Services Offered
- Printing Services
- Shop & Event Banners
- Flex Printing
- Lighting Boards
- Barcode Labels (for textiles)
- Sticker Printing
- Price Tags

## Project Structure

```
shallwin_graphics/
├── app.py                     # Main Flask application
├── config.py                  # Configuration settings
├── requirements.txt           # Python dependencies
│
├── static/
│   ├── css/
│   │   ├── style.css          # Main website styles
│   │   └── admin.css          # Admin panel styles
│   ├── js/
│   │   ├── main.js            # Frontend functionality
│   │   └── booking.js         # Booking logic
│   ├── images/
│   │   ├── banners/
│   │   ├── portfolio/
│   │   ├── services/
│   │   └── logo.png
│   └── uploads/
│       └── designs/           # Customer uploads
│
├── templates/
│   ├── common/
│   │   ├── base.html          # Base template
│   │   ├── navbar.html        # Navigation
│   │   ├── footer.html        # Footer
│   │   ├── 404.html           # 404 error
│   │   └── 500.html           # 500 error
│   │
│   ├── public/
│   │   ├── home.html          # Homepage
│   │   ├── about.html         # About page
│   │   ├── services.html      # Services listing
│   │   ├── portfolio.html     # Portfolio gallery
│   │   ├── why-us.html        # Why choose us
│   │   └── contact.html       # Contact page
│   │
│   ├── customer/
│   │   ├── login.html         # Customer login
│   │   ├── register.html      # Registration
│   │   ├── dashboard.html     # Customer dashboard
│   │   ├── book_service.html  # Booking form
│   │   ├── my_orders.html     # Orders list
│   │   ├── order_details.html # Order details
│   │   └── rate_service.html  # Rating form
│   │
│   └── admin/
│       ├── login.html         # Admin login
│       ├── dashboard.html     # Admin dashboard
│       ├── orders.html        # Order management
│       ├── services.html      # Service management
│       ├── add_service.html   # Add new service
│       ├── customers.html     # Customer list
│       └── ratings.html       # Ratings view
│
├── database/
│   └── schema.sql             # MySQL database schema
│
└── utils/
    ├── db.py                  # Database connection
    ├── auth.py                # Authentication
    └── helpers.py             # Helper functions
```

## Installation & Setup

### Prerequisites
- Python 3.8+
- MySQL Server
- pip (Python package manager)

### Step 1: Clone/Setup Project

```bash
cd shallwin_graphics
```

### Step 2: Install Dependencies

```bash
pip install -r requirements.txt
```

### Step 3: Setup MySQL Database

1. Create a database:
```sql
CREATE DATABASE shallwin_graphics;
```

2. Import the schema:
```bash
mysql -u root -p shallwin_graphics < database/schema.sql
```

### Step 4: Configure Database

Edit `config.py`:
```python
MYSQL_HOST = 'localhost'
MYSQL_USER = 'root'
MYSQL_PASSWORD = 'your_password'
MYSQL_DB = 'shallwin_graphics'
```

### Step 5: Add Sample Admin

```sql
INSERT INTO admin (name, email, password, role) VALUES 
('Admin User', 'admin@shallwin.com', 'hashed_password', 'super_admin');
```

### Step 6: Run the Application

```bash
python app.py
```

Visit: `http://localhost:5000`

## Database Schema

### users
- User account information
- Personal details
- Address information

### admin
- Admin credentials
- Role management
- Access control

### services
- Service catalog
- Pricing information
- Turnaround time
- Availability status

### orders
- Customer orders
- Service details
- Order status tracking
- Payment information

### ratings
- Customer reviews
- Star ratings
- Verified purchases

### payments
- Payment records
- Transaction details
- Payment status
- Payment methods

## Key Features Explained

### WhatsApp Integration
- One-click WhatsApp chat button
- Pre-filled messages with service details
- Available on homepage and service pages

### Responsive Design
- Mobile-first approach
- Works on all screen sizes
- Touch-friendly interface

### Order Tracking
- Real-time status updates
- Estimated delivery dates
- Order timeline visualization

### Admin Dashboard
- Analytics and statistics
- Quick order management
- Service CRUD operations
- Customer insights

## API Endpoints

### Public Routes
- `GET /` - Homepage
- `GET /about` - About page
- `GET /services` - Services listing
- `GET /portfolio` - Portfolio gallery
- `GET /contact` - Contact page
- `POST /contact` - Contact form submission

### Customer Routes
- `GET/POST /register` - User registration
- `GET/POST /login` - User login
- `GET /dashboard` - Customer dashboard
- `GET /my-orders` - Orders list
- `GET /order/<id>` - Order details
- `GET/POST /book-service/<id>` - Booking form
- `GET/POST /rate-service/<id>` - Rating form
- `GET /logout` - Logout

### Admin Routes
- `GET/POST /admin/login` - Admin login
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/orders` - Orders management
- `POST /admin/order/<id>/update-status` - Update order status
- `GET /admin/services` - Services management
- `GET/POST /admin/service/add` - Add new service
- `GET /admin/customers` - Customer list
- `GET /admin/ratings` - Ratings view
- `GET /admin/logout` - Admin logout

### API Routes
- `POST /api/whatsapp-link` - Generate WhatsApp link

## Security Features

- Password hashing using Werkzeug
- Session management with Flask
- Authentication decorators
- CSRF protection ready
- SQL injection prevention
- File upload validation

## Customization

### Update Business Details
Edit `config.py`:
```python
BUSINESS_NAME = 'Your Company Name'
BUSINESS_PHONE = '+91XXXXXXXXXX'
BUSINESS_EMAIL = 'your@email.com'
WHATSAPP_NUMBER = '+91XXXXXXXXXX'
```

### Add More Services
1. Go to Admin Dashboard
2. Click "Add Service"
3. Fill in service details
4. Set pricing and turnaround time

### Customize Colors
Edit `style.css` and `admin.css`:
```css
--primary-color: #FF6B35;
--secondary-color: #004E89;
```

## Payment Integration (Future)

The system is ready for payment gateway integration:
1. Razorpay
2. PayPal
3. Stripe
4. UPI

## File Upload

Supported file formats:
- PDF
- PNG, JPG, JPEG
- AI (Adobe Illustrator)
- PSD (Photoshop)
- CDR (CorelDRAW)
- Maximum size: 50MB

## Deployment

### Using Gunicorn:
```bash
pip install gunicorn
gunicorn -w 4 -b 0.0.0.0:5000 app:app
```

### Using Docker:
```dockerfile
FROM python:3.9
WORKDIR /app
COPY requirements.txt .
RUN pip install -r requirements.txt
COPY . .
CMD ["python", "app.py"]
```

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in config.py
- Ensure database exists

### File Upload Issues
- Check uploads folder permissions
- Verify file size limit
- Check allowed file types

### WhatsApp Link Not Working
- Update phone number with country code
- Check internet connection
- Ensure WhatsApp installed on device

## Future Enhancements

- [ ] Payment gateway integration
- [ ] Email notifications
- [ ] SMS alerts
- [ ] Advanced analytics
- [ ] Invoice generation
- [ ] Customer communication portal
- [ ] Mobile app
- [ ] Multi-language support
- [ ] Inventory management
- [ ] Coupon/Discount system

## Support

For support, contact:
- Phone: {{ BUSINESS_PHONE }}
- Email: {{ BUSINESS_EMAIL }}
- Location: {{ BUSINESS_CITY }}

## License

This project is proprietary. All rights reserved to Shallwin Graphics.

## Version

v1.0.0 - Initial Release (2026)

---

Made with ❤️ for Shallwin Graphics
