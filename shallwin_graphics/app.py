import os
import secrets
from flask import Flask, render_template, request, redirect, url_for, session, flash, jsonify
from werkzeug.utils import secure_filename
from config import DevelopmentConfig, ProductionConfig
from utils.db import db
from utils.auth import AuthManager, login_required, admin_required, guest_only
from utils.helpers import Helper
from datetime import datetime, timedelta

# Initialize Flask app
app = Flask(__name__)
app.config.from_object(DevelopmentConfig)  # Change to ProductionConfig in production

# Ensure upload folder exists
os.makedirs(app.config['UPLOAD_FOLDER'], exist_ok=True)

# ============== PUBLIC ROUTES ==============

@app.route('/')
def home():
    """Homepage"""
    services = db.execute_query("SELECT * FROM services WHERE is_active = TRUE LIMIT 6")
    ratings = db.execute_query("""
        SELECT r.rating, r.review_text, u.name, r.created_at
        FROM ratings r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC
        LIMIT 5
    """)
    return render_template('public/home.html', services=services, ratings=ratings)

@app.route('/about')
def about():
    """About page"""
    return render_template('public/about.html')

@app.route('/services')
def services():
    """Services listing page"""
    all_services = db.execute_query("SELECT * FROM services WHERE is_active = TRUE")
    return render_template('public/services.html', services=all_services)

@app.route('/portfolio')
def portfolio():
    """Portfolio gallery page"""
    return render_template('public/portfolio.html')

@app.route('/why-us')
def why_us():
    """Why choose us page"""
    return render_template('public/why-us.html')

@app.route('/contact', methods=['GET', 'POST'])
def contact():
    """Contact page"""
    if request.method == 'POST':
        # Handle contact form submission
        name = request.form.get('name')
        email = request.form.get('email')
        phone = request.form.get('phone')
        message = request.form.get('message')
        
        # TODO: Send email or save to database
        flash('Thank you! We will contact you soon.', 'success')
        return redirect(url_for('contact'))
    
    return render_template('public/contact.html')

@app.route('/api/whatsapp-link', methods=['POST'])
def get_whatsapp_link():
    """Get WhatsApp link for booking"""
    data = request.get_json()
    service_name = data.get('service_name', 'Printing Service')
    message = f"Hi! I want to book {service_name} from Shallwin Graphics. Can you help me?"
    
    whatsapp_link = Helper.get_whatsapp_link(app.config['BUSINESS_PHONE'], message)
    return jsonify({'link': whatsapp_link})

# ============== CUSTOMER ROUTES ==============

@app.route('/register', methods=['GET', 'POST'])
@guest_only
def customer_register():
    """Customer registration"""
    if request.method == 'POST':
        name = request.form.get('name')
        email = request.form.get('email')
        phone = request.form.get('phone')
        password = request.form.get('password')
        confirm_password = request.form.get('confirm_password')
        
        # Validation
        if not all([name, email, phone, password]):
            flash('All fields are required', 'danger')
            return redirect(url_for('customer_register'))
        
        if password != confirm_password:
            flash('Passwords do not match', 'danger')
            return redirect(url_for('customer_register'))
        
        # Check if email already exists
        existing_user = AuthManager.get_user_by_email(email)
        if existing_user:
            flash('Email already registered', 'danger')
            return redirect(url_for('customer_register'))
        
        # Register user
        user_id = AuthManager.register_user(name, email, phone, password)
        if user_id:
            flash('Registration successful! Please login.', 'success')
            return redirect(url_for('customer_login'))
        else:
            flash('Registration failed. Please try again.', 'danger')
    
    return render_template('customer/register.html')

@app.route('/login', methods=['GET', 'POST'])
@guest_only
def customer_login():
    """Customer login"""
    if request.method == 'POST':
        email = request.form.get('email')
        password = request.form.get('password')
        
        user = AuthManager.login_user(email, password)
        if user:
            session['user_id'] = user['id']
            session['user_name'] = user['name']
            session['user_email'] = user['email']
            session.permanent = True
            app.permanent_session_lifetime = timedelta(days=7)
            
            flash(f'Welcome {user["name"]}!', 'success')
            return redirect(url_for('customer_dashboard'))
        else:
            flash('Invalid email or password', 'danger')
    
    return render_template('customer/login.html')

@app.route('/dashboard')
@login_required
def customer_dashboard():
    """Customer dashboard"""
    user_id = session['user_id']
    user = AuthManager.get_user_by_id(user_id)
    orders = db.execute_query("""
        SELECT o.*, s.name as service_name
        FROM orders o
        JOIN services s ON o.service_id = s.id
        WHERE o.user_id = %s
        ORDER BY o.created_at DESC
    """, (user_id,))
    
    return render_template('customer/dashboard.html', user=user, orders=orders)

@app.route('/book-service/<int:service_id>', methods=['GET', 'POST'])
@login_required
def book_service(service_id):
    """Booking form"""
    service = db.execute_single("SELECT * FROM services WHERE id = %s", (service_id,))
    
    if not service:
        flash('Service not found', 'danger')
        return redirect(url_for('services'))
    
    if request.method == 'POST':
        product_size = request.form.get('product_size')
        quantity = request.form.get('quantity', 1)
        notes = request.form.get('notes')
        design_file = request.files.get('design_file')
        
        # Validate required fields
        if not all([product_size, quantity]):
            flash('Please fill all required fields', 'danger')
            return redirect(url_for('book_service', service_id=service_id))
        
        # Save design file
        design_file_url = None
        if design_file:
            design_file_url = Helper.save_upload_file(design_file)
        
        # Calculate total price and delivery date
        total_price = float(service['base_price']) * int(quantity)
        delivery_date = Helper.calculate_delivery_date(service['turnaround_days'])
        order_number = Helper.generate_order_number()
        
        # Insert order
        query = """
            INSERT INTO orders (
                order_number, user_id, service_id, product_size, quantity,
                design_file_url, notes, total_price, delivery_date
            ) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)
        """
        params = (
            order_number, session['user_id'], service_id, product_size, quantity,
            design_file_url, notes, total_price, delivery_date
        )
        
        order_id = db.insert(query, params)
        if order_id:
            flash(f'Order created successfully! Order #: {order_number}', 'success')
            return redirect(url_for('order_details', order_id=order_id))
        else:
            flash('Error creating order. Please try again.', 'danger')
    
    return render_template('customer/book_service.html', service=service)

@app.route('/order/<int:order_id>')
@login_required
def order_details(order_id):
    """Order details"""
    order = db.execute_single("""
        SELECT o.*, s.name as service_name, s.turnaround_days
        FROM orders o
        JOIN services s ON o.service_id = s.id
        WHERE o.id = %s AND o.user_id = %s
    """, (order_id, session['user_id']))
    
    if not order:
        flash('Order not found', 'danger')
        return redirect(url_for('customer_dashboard'))
    
    return render_template('customer/order_details.html', order=order)

@app.route('/my-orders')
@login_required
def my_orders():
    """My orders page"""
    user_id = session['user_id']
    orders = db.execute_query("""
        SELECT o.*, s.name as service_name
        FROM orders o
        JOIN services s ON o.service_id = s.id
        WHERE o.user_id = %s
        ORDER BY o.created_at DESC
    """, (user_id,))
    
    return render_template('customer/my_orders.html', orders=orders)

@app.route('/rate-service/<int:order_id>', methods=['GET', 'POST'])
@login_required
def rate_service(order_id):
    """Rate a service"""
    order = db.execute_single("""
        SELECT o.*, s.name as service_name, s.id as service_id
        FROM orders o
        JOIN services s ON o.service_id = s.id
        WHERE o.id = %s AND o.user_id = %s
    """, (order_id, session['user_id']))
    
    if not order:
        flash('Order not found', 'danger')
        return redirect(url_for('my_orders'))
    
    if request.method == 'POST':
        rating = request.form.get('rating')
        review_text = request.form.get('review_text')
        
        query = """
            INSERT INTO ratings (order_id, user_id, service_id, rating, review_text)
            VALUES (%s, %s, %s, %s, %s)
        """
        params = (order_id, session['user_id'], order['service_id'], rating, review_text)
        
        if db.insert(query, params):
            flash('Thank you for your rating!', 'success')
            return redirect(url_for('my_orders'))
        else:
            flash('Error submitting rating', 'danger')
    
    return render_template('customer/rate_service.html', order=order)

@app.route('/logout')
def logout():
    """Logout user"""
    session.clear()
    flash('Logged out successfully', 'success')
    return redirect(url_for('home'))

# ============== ADMIN ROUTES ==============

@app.route('/admin/login', methods=['GET', 'POST'])
def admin_login():
    """Admin login"""
    if 'admin_id' in session:
        return redirect(url_for('admin_dashboard'))
    
    if request.method == 'POST':
        email = request.form.get('email')
        password = request.form.get('password')
        
        query = "SELECT * FROM admin WHERE email = %s"
        admin = db.execute_single(query, (email,))
        
        if admin and AuthManager.verify_password(admin['password'], password):
            session['admin_id'] = admin['id']
            session['admin_name'] = admin['name']
            session['admin_role'] = admin['role']
            session.permanent = True
            
            flash(f'Welcome {admin["name"]}!', 'success')
            return redirect(url_for('admin_dashboard'))
        else:
            flash('Invalid credentials', 'danger')
    
    return render_template('admin/login.html')

@app.route('/admin/dashboard')
@admin_required
def admin_dashboard():
    """Admin dashboard"""
    total_orders = db.execute_single("SELECT COUNT(*) as count FROM orders")
    total_customers = db.execute_single("SELECT COUNT(*) as count FROM users")
    total_revenue = db.execute_single("SELECT SUM(total_price) as total FROM orders WHERE status IN ('confirmed', 'ready', 'delivered')")
    pending_orders = db.execute_query("SELECT * FROM orders WHERE status = 'pending' LIMIT 5")
    
    stats = {
        'total_orders': total_orders['count'] if total_orders else 0,
        'total_customers': total_customers['count'] if total_customers else 0,
        'total_revenue': total_revenue['total'] if total_revenue and total_revenue['total'] else 0,
        'pending_orders': pending_orders
    }
    
    return render_template('admin/dashboard.html', stats=stats)

@app.route('/admin/orders')
@admin_required
def admin_orders():
    """Admin orders management"""
    status_filter = request.args.get('status', 'all')
    
    if status_filter == 'all':
        orders = db.execute_query("""
            SELECT o.*, u.name as customer_name, s.name as service_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            JOIN services s ON o.service_id = s.id
            ORDER BY o.created_at DESC
        """)
    else:
        orders = db.execute_query("""
            SELECT o.*, u.name as customer_name, s.name as service_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            JOIN services s ON o.service_id = s.id
            WHERE o.status = %s
            ORDER BY o.created_at DESC
        """, (status_filter,))
    
    return render_template('admin/orders.html', orders=orders, current_status=status_filter)

@app.route('/admin/order/<int:order_id>/update-status', methods=['POST'])
@admin_required
def update_order_status(order_id):
    """Update order status"""
    new_status = request.form.get('status')
    
    query = "UPDATE orders SET status = %s WHERE id = %s"
    if db.update(query, (new_status, order_id)):
        flash('Order status updated successfully', 'success')
    else:
        flash('Error updating order status', 'danger')
    
    return redirect(request.referrer or url_for('admin_orders'))

@app.route('/admin/services')
@admin_required
def admin_services():
    """Admin services management"""
    all_services = db.execute_query("SELECT * FROM services ORDER BY created_at DESC")
    return render_template('admin/services.html', services=all_services)

@app.route('/admin/service/add', methods=['GET', 'POST'])
@admin_required
def add_service():
    """Add new service"""
    if request.method == 'POST':
        name = request.form.get('name')
        description = request.form.get('description')
        base_price = request.form.get('base_price')
        turnaround_days = request.form.get('turnaround_days', 3)
        
        query = """
            INSERT INTO services (name, description, base_price, turnaround_days)
            VALUES (%s, %s, %s, %s)
        """
        params = (name, description, base_price, turnaround_days)
        
        if db.insert(query, params):
            flash('Service added successfully', 'success')
            return redirect(url_for('admin_services'))
        else:
            flash('Error adding service', 'danger')
    
    return render_template('admin/add_service.html')

@app.route('/admin/customers')
@admin_required
def admin_customers():
    """Admin customers management"""
    customers = db.execute_query("SELECT * FROM users ORDER BY created_at DESC")
    return render_template('admin/customers.html', customers=customers)

@app.route('/admin/ratings')
@admin_required
def admin_ratings():
    """View customer ratings"""
    ratings = db.execute_query("""
        SELECT r.*, u.name as customer_name, s.name as service_name, o.order_number
        FROM ratings r
        JOIN users u ON r.user_id = u.id
        JOIN services s ON r.service_id = s.id
        JOIN orders o ON r.order_id = o.id
        ORDER BY r.created_at DESC
    """)
    
    return render_template('admin/ratings.html', ratings=ratings)

@app.route('/admin/logout')
def admin_logout():
    """Logout admin"""
    session.clear()
    flash('Logged out successfully', 'success')
    return redirect(url_for('admin_login'))

# ============== ERROR HANDLERS ==============

@app.errorhandler(404)
def not_found(error):
    """Handle 404 errors"""
    return render_template('common/404.html'), 404

@app.errorhandler(500)
def server_error(error):
    """Handle 500 errors"""
    return render_template('common/500.html'), 500

# ============== CONTEXT PROCESSORS ==============

@app.context_processor
def inject_config():
    """Inject config into templates"""
    return {
        'BUSINESS_NAME': app.config['BUSINESS_NAME'],
        'BUSINESS_PHONE': app.config['BUSINESS_PHONE'],
        'BUSINESS_EMAIL': app.config['BUSINESS_EMAIL'],
        'WHATSAPP_NUMBER': app.config['WHATSAPP_NUMBER']
    }

@app.context_processor
def inject_helpers():
    """Inject helper functions into templates"""
    return {
        'Helper': Helper
    }

# ============== APP INITIALIZATION ==============

if __name__ == '__main__':
    # Make sure database is connected
    db.connect()
    
    # Run the app
    app.run(debug=True, host='0.0.0.0', port=5000)
