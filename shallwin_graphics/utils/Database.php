<?php
/**
 * Database utility class for PHP
 */

class Database {
    private static $conn = null;
    
    public static function getConnection() {
        if (self::$conn === null) {
            self::$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if (self::$conn->connect_error) {
                die("Connection failed: " . self::$conn->connect_error);
            }
            self::$conn->set_charset("utf8mb4");
        }
        return self::$conn;
    }
    
    public static function query($sql) {
        $conn = self::getConnection();
        $result = $conn->query($sql);
        if (!$result) {
            die("Query failed: " . $conn->error);
        }
        return $result;
    }
    
    public static function fetch_all($sql) {
        $result = self::query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    
    public static function fetch_one($sql) {
        $result = self::query($sql);
        return $result->fetch_assoc();
    }
    
    public static function execute($sql) {
        $conn = self::getConnection();
        return $conn->query($sql);
    }
    
    public static function insert($table, $data) {
        $conn = self::getConnection();
        $columns = implode(", ", array_keys($data));
        $escaped_values = array_map(function($v) use ($conn) {
            return "'" . $conn->real_escape_string($v) . "'";
        }, array_values($data));
        $values = implode(", ", $escaped_values);
        $sql = "INSERT INTO $table ($columns) VALUES ($values)";
        if (!$conn->query($sql)) {
            die("Insert failed: " . $conn->error);
        }
        return true;
    }
    
    public static function update($table, $data, $where) {
        $conn = self::getConnection();
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = '" . $conn->real_escape_string($value) . "'";
        }
        $set_str = implode(", ", $set);
        $where_str = implode(" AND ", array_map(function($k, $v) use ($conn) {
            return "$k = '" . $conn->real_escape_string($v) . "'";
        }, array_keys($where), array_values($where)));
        $sql = "UPDATE $table SET $set_str WHERE $where_str";
        return self::execute($sql);
    }
    
    public static function delete($table, $where) {
        $conn = self::getConnection();
        $where_str = implode(" AND ", array_map(function($k, $v) use ($conn) {
            return "$k = '" . $conn->real_escape_string($v) . "'";
        }, array_keys($where), array_values($where)));
        $sql = "DELETE FROM $table WHERE $where_str";
        return self::execute($sql);
    }
}
?>
