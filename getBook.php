<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

header('Content-Type: application/json');

// Check if the user is logged in as an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

// Handle GET request for book details
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['book_id'])) {
    $book_id = intval($_GET['book_id']);

    // Prepare statement to prevent SQL injection
    $stmt = $connection->prepare("
        SELECT b.*, 
               GROUP_CONCAT(g.genre_name SEPARATOR ', ') AS genres,
               GROUP_CONCAT(c.category_name SEPARATOR ', ') AS categories
        FROM books b
        LEFT JOIN book_genres bg ON b.book_id = bg.book_id
        LEFT JOIN genres g ON bg.genre_id = g.genre_id
        LEFT JOIN book_category bc ON b.book_id = bc.book_id
        LEFT JOIN categories c ON bc.category_id = c.category_id
        WHERE b.book_id = ?
        GROUP BY b.book_id
    ");
    
    if ($stmt === false) {
        echo json_encode(['success' => false, 'message' => 'Database preparation error.']);
        error_log("Error preparing statement: " . $connection->error);
        exit();
    }

    $stmt->bind_param("i", $book_id);
    
    // Execute the statement
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $book = $result->fetch_assoc();
        
        // Check if the book exists
        if ($book) {
            $book['genres'] = $book['genres'] ? explode(', ', $book['genres']) : [];
            $book['genres_display'] = $book['genres'] ? implode(', ', $book['genres']) : 'N/A';
            $book['categories'] = $book['categories'] ? explode(', ', $book['categories']) : [];
            $book['categories_display'] = $book['categories'] ? implode(', ', $book['categories']) : 'N/A'; 
            echo json_encode(['success' => true, 'book' => $book]);
            error_log("Book details fetched successfully for book_id: " . $book_id);
        } else {
            echo json_encode(['success' => false, 'message' => 'Book not found.']);
            error_log("Book not found for book_id: " . $book_id);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Database query error: ' . $stmt->error]);
        error_log("Error executing query: " . $stmt->error);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}

$connection->close();

error_log("Debug: Request handled successfully.");
?>


