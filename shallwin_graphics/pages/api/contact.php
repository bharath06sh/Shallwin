<?php
// API endpoint for contact form
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if ($name && $email && $message) {
        // Here you can add code to send email or save to database
        Helpers::json_response(['success' => true, 'message' => 'Message sent successfully'], 200);
    } else {
        Helpers::json_response(['success' => false, 'message' => 'Please fill in all fields'], 400);
    }
}

Helpers::json_response(['success' => false, 'message' => 'Invalid request'], 400);
?>
