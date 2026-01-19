import pymysql
from config import Config

class Database:
    """Database connection handler"""
    
    def __init__(self):
        self.connection = None
    
    def connect(self):
        """Establish database connection"""
        try:
            self.connection = pymysql.connect(
                host=Config.MYSQL_HOST,
                user=Config.MYSQL_USER,
                password=Config.MYSQL_PASSWORD,
                database=Config.MYSQL_DB,
                charset='utf8mb4',
                cursorclass=pymysql.cursors.DictCursor
            )
            return self.connection
        except pymysql.Error as e:
            print(f"Error connecting to MySQL: {e}")
            return None
    
    def get_connection(self):
        """Get or create database connection"""
        if self.connection is None:
            self.connect()
        return self.connection
    
    def close(self):
        """Close database connection"""
        if self.connection:
            self.connection.close()
            self.connection = None
    
    def execute_query(self, query, params=None):
        """Execute a query and return results"""
        try:
            connection = self.get_connection()
            if connection is None:
                return []
            
            with connection.cursor() as cursor:
                if params:
                    cursor.execute(query, params)
                else:
                    cursor.execute(query)
                connection.commit()
                result = cursor.fetchall()
                return result if result else []
        except pymysql.Error as e:
            print(f"Error executing query: {e}")
            return []
    
    def execute_single(self, query, params=None):
        """Execute a query and return single result"""
        try:
            connection = self.get_connection()
            if connection is None:
                return None
            
            with connection.cursor() as cursor:
                if params:
                    cursor.execute(query, params)
                else:
                    cursor.execute(query)
                connection.commit()
                return cursor.fetchone()
        except pymysql.Error as e:
            print(f"Error executing query: {e}")
            return None
    
    def insert(self, query, params=None):
        """Insert data and return last insert id"""
        try:
            connection = self.get_connection()
            if connection is None:
                return None
            
            with connection.cursor() as cursor:
                if params:
                    cursor.execute(query, params)
                else:
                    cursor.execute(query)
                connection.commit()
                return cursor.lastrowid
        except pymysql.Error as e:
            print(f"Error inserting data: {e}")
            return None
    
    def update(self, query, params=None):
        """Update data and return affected rows"""
        try:
            connection = self.get_connection()
            if connection is None:
                return 0
            
            with connection.cursor() as cursor:
                if params:
                    cursor.execute(query, params)
                else:
                    cursor.execute(query)
                connection.commit()
                return cursor.rowcount
        except pymysql.Error as e:
            print(f"Error updating data: {e}")
            return 0

# Global database instance
db = Database()
