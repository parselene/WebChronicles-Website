<?php
require_once 'config/connection.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['user_id'])) {
    $user_id = (int)$_GET['user_id'];

    $stmt = $connection->prepare("SELECT user_id, fname, lname, username, bday, email, password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Set the content type to JSON
        header('Content-Type: application/json');
        echo json_encode($user);
    } else {
        echo json_encode(['error' => 'User not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'User ID not provided']);
}
