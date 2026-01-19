from werkzeug.security import generate_password_hash, check_password_hash
from functools import wraps
from flask import session, redirect, url_for, flash
from utils.db import db

class AuthManager:
    """Authentication manager for users and admins"""
    
    @staticmethod
    def hash_password(password):
        """Hash a password"""
        return generate_password_hash(password)
    
    @staticmethod
    def verify_password(password_hash, password):
        """Verify a password against its hash"""
        return check_password_hash(password_hash, password)
    
    @staticmethod
    def register_user(name, email, phone, password, address='', city='', state='', pincode=''):
        """Register a new user"""
        try:
            hashed_password = AuthManager.hash_password(password)
            query = """
                INSERT INTO users (name, email, phone, password, address, city, state, pincode)
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
            """
            params = (name, email, phone, hashed_password, address, city, state, pincode)
            user_id = db.insert(query, params)
            return user_id
        except Exception as e:
            print(f"Error registering user: {e}")
            return None
    
    @staticmethod
    def login_user(email, password):
        """Authenticate user and return user data"""
        try:
            query = "SELECT * FROM users WHERE email = %s"
            user = db.execute_single(query, (email,))
            
            if user and AuthManager.verify_password(user['password'], password):
                return user
            return None
        except Exception as e:
            print(f"Error logging in user: {e}")
            return None
    
    @staticmethod
    def get_user_by_id(user_id):
        """Get user by ID"""
        try:
            query = "SELECT id, name, email, phone, address, city, state, pincode, created_at FROM users WHERE id = %s"
            return db.execute_single(query, (user_id,))
        except Exception as e:
            print(f"Error fetching user: {e}")
            return None
    
    @staticmethod
    def get_user_by_email(email):
        """Get user by email"""
        try:
            query = "SELECT id, name, email, phone FROM users WHERE email = %s"
            return db.execute_single(query, (email,))
        except Exception as e:
            print(f"Error fetching user: {e}")
            return None
    
    @staticmethod
    def update_user(user_id, name, phone, address, city, state, pincode):
        """Update user profile"""
        try:
            query = """
                UPDATE users 
                SET name = %s, phone = %s, address = %s, city = %s, state = %s, pincode = %s
                WHERE id = %s
            """
            params = (name, phone, address, city, state, pincode, user_id)
            return db.update(query, params) > 0
        except Exception as e:
            print(f"Error updating user: {e}")
            return False

def login_required(f):
    """Decorator to require user login"""
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if 'user_id' not in session:
            flash('Please login to continue', 'warning')
            return redirect(url_for('customer_login'))
        return f(*args, **kwargs)
    return decorated_function

def admin_required(f):
    """Decorator to require admin login"""
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if 'admin_id' not in session:
            flash('Admin access required', 'danger')
            return redirect(url_for('admin_login'))
        return f(*args, **kwargs)
    return decorated_function

def guest_only(f):
    """Decorator to restrict access if already logged in"""
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if 'user_id' in session:
            return redirect(url_for('customer_dashboard'))
        return f(*args, **kwargs)
    return decorated_function
