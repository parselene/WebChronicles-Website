<?php 
require_once 'config/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'] ?? '';

    if (!empty($book_id)) {
        // Start transaction
        $connection->begin_transaction();

        try {
            // Delete related categories
            $stmt = $connection->prepare("DELETE FROM book_category WHERE book_id = ?");
            $stmt->bind_param("i", $book_id); 
            $stmt->execute();
            $stmt->close();

            // Delete related genres
            $stmt = $connection->prepare("DELETE FROM book_genres WHERE book_id = ?");
            $stmt->bind_param("i", $book_id); 
            $stmt->execute();
            $stmt->close();

            // Delete chapters related to the book
            $stmt = $connection->prepare("DELETE FROM chapters WHERE book_id = ?");
            $stmt->bind_param("i", $book_id); 
            $stmt->execute();
            $stmt->close();

            // Delete the book itself
            $stmt = $connection->prepare("DELETE FROM books WHERE book_id = ?");
            $stmt->bind_param("i", $book_id); 
            $stmt->execute();
            $stmt->close();

            // Commit transaction
            $connection->commit();

            echo json_encode(['success' => true, 'message' => 'Book and related chapters deleted successfully.']);
        } catch (Exception $e) {
            // Rollback transaction on error
            $connection->rollback();
            echo json_encode(['success' => false, 'message' => 'Error deleting book: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid book ID.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$connection->close();
?>


