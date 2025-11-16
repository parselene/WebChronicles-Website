<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']);

    // Fetch book details
    $book_query = "SELECT * FROM books WHERE book_id = ?";
    $stmt = mysqli_prepare($connection, $book_query);
    mysqli_stmt_bind_param($stmt, 'i', $book_id);
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $book = mysqli_fetch_assoc($result);

        // Fetch genres for the book
        $genre_query = "SELECT genre_id FROM book_genres WHERE book_id = ?";
        $genre_stmt = mysqli_prepare($connection, $genre_query);
        mysqli_stmt_bind_param($genre_stmt, 'i', $book_id);
        
        mysqli_stmt_execute($genre_stmt);
        $genre_result = mysqli_stmt_get_result($genre_stmt);
        $book['genres'] = mysqli_fetch_all($genre_result, MYSQLI_ASSOC);

        // Fetch category for the book
        $category_query = "SELECT category_id FROM book_category WHERE book_id = ?";
        $category_stmt = mysqli_prepare($connection, $category_query);
        mysqli_stmt_bind_param($category_stmt, 'i', $book_id);
        
        mysqli_stmt_execute($category_stmt);
        $category_result = mysqli_stmt_get_result($category_stmt);

        echo json_encode(['status' => 'success', 'data' => $book]);

    } else {
        echo json_encode(['status' => 'error', 'message' => 'Book not found.']);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($genre_stmt);
    mysqli_stmt_close($category_stmt);
    exit();

}
?>


