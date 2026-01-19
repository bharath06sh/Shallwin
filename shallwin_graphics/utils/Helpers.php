<?php
/**
 * Helper functions for PHP
 */

class Helpers {
    public static function format_date($date) {
        if (!$date) return '';
        return date('d-m-Y', strtotime($date));
    }
    
    public static function format_datetime($datetime) {
        if (!$datetime) return '';
        return date('d-m-Y H:i', strtotime($datetime));
    }
    
    public static function truncate($text, $length = 100) {
        if (strlen($text) > $length) {
            return substr($text, 0, $length) . '...';
        }
        return $text;
    }
    
    public static function format_currency($amount) {
        return '₹' . number_format($amount, 2);
    }
    
    public static function get_status_badge($status) {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'confirmed' => '<span class="badge badge-info">Confirmed</span>',
            'in_progress' => '<span class="badge badge-primary">In Progress</span>',
            'ready' => '<span class="badge badge-success">Ready</span>',
            'delivered' => '<span class="badge badge-success">Delivered</span>',
            'cancelled' => '<span class="badge badge-danger">Cancelled</span>',
        ];
        return $badges[$status] ?? '<span class="badge badge-secondary">' . ucfirst($status) . '</span>';
    }
    
    public static function escape($data) {
        if (is_array($data)) {
            return array_map('self::escape', $data);
        }
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
    
    public static function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
    
    public static function json_response($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}
?>
