<?php
/**
 * Authentication utility for PHP
 */

class Auth {
    public static function login($email, $password, $type = 'customer') {
        $table = ($type === 'admin') ? 'admin' : 'users';
        $user = Database::fetch_one("SELECT * FROM $table WHERE email = '" . Database::getConnection()->real_escape_string($email) . "'");
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['type'] = $type;
            return true;
        }
        return false;
    }
    
    public static function logout() {
        session_destroy();
        header('Location: /');
        exit;
    }
    
    public static function is_logged_in() {
        return isset($_SESSION['user_id']);
    }
    
    public static function require_login($redirect = true) {
        if (!self::is_logged_in()) {
            if ($redirect) {
                header('Location: /customer/login');
                exit;
            }
            return false;
        }
        return true;
    }
    
    public static function require_admin($redirect = true) {
        if (!self::is_logged_in() || $_SESSION['type'] !== 'admin') {
            if ($redirect) {
                header('Location: /admin/login');
                exit;
            }
            return false;
        }
        return true;
    }
    
    public static function get_user_id() {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function get_user_name() {
        return $_SESSION['name'] ?? null;
    }
}
?>
