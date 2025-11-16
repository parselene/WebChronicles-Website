<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the user is authorized
    if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
        exit();
    }

    // Get the book ID from POST data
    $book_id = intval($_POST['book_id']);

    // Fetch the current data for the book
    $current_query = "SELECT * FROM books WHERE book_id = ?";
    $stmt = mysqli_prepare($connection, $current_query);
    mysqli_stmt_bind_param($stmt, 'i', $book_id);
    mysqli_stmt_execute($stmt);
    $current_result = mysqli_stmt_get_result($stmt);
    $current_book = mysqli_fetch_assoc($current_result);

    // Check if the book exists
    if (!$current_book) {
        echo json_encode(['success' => false, 'message' => 'Book not found.']);
        exit();
    }

    // Prepare updated fields
    $title = mysqli_real_escape_string($connection, $_POST['title'] ?? $current_book['title']);
    $author_full = mysqli_real_escape_string($connection, $_POST['author_full'] ?? $current_book['author_full']);
    $author_first = mysqli_real_escape_string($connection, $_POST['author_first'] ?? $current_book['author_first']);
    $author_last = mysqli_real_escape_string($connection, $_POST['author_last'] ?? $current_book['author_last']);
    $summary = mysqli_real_escape_string($connection, $_POST['summary'] ?? $current_book['summary']);
    $publication_date = mysqli_real_escape_string($connection, $_POST['publication_date'] ?? $current_book['publication_date']);
    $edition = mysqli_real_escape_string($connection, $_POST['edition'] ?? $current_book['edition']);
    $volume = mysqli_real_escape_string($connection, $_POST['volume'] ?? $current_book['volume']);
    $publisher = mysqli_real_escape_string($connection, $_POST['publisher'] ?? $current_book['publisher']);
    $doi = mysqli_real_escape_string($connection, $_POST['doi'] ?? $current_book['doi']);
    $warning = mysqli_real_escape_string($connection, $_POST['warning'] ?? $current_book['warning']);

    // Retrieve selected category
    $selected_category = isset($_POST['category']) ? intval($_POST['category']) : null;

    // Handle file uploads if a new image is uploaded
    $book_image = $_FILES['book_image']['name'] ?? '';
    $upload_success = true;
    $error_messages = [];
    $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif'];

    if ($book_image) {
        $image_type = $_FILES['book_image']['type'];
        if (in_array($image_type, $allowed_image_types)) {
            move_uploaded_file($_FILES['book_image']['tmp_name'], 'photos/' . $book_image);
            $current_book['book_image'] = $book_image; 
        } else {
            $upload_success = false;
            $error_messages[] = 'Invalid image file type. Allowed types: JPEG, PNG, GIF.';
        }
    } else {
        $current_book['book_image'] = $current_book['book_image'];
    }

    if ($upload_success) {
        // Update book query
        $query = "UPDATE books SET 
                  title = ?, 
                  author_full = ?, 
                  author_first = NULLIF(?, ''), 
                  author_last = NULLIF(?, ''), 
                  summary = ?, 
                  publication_date = ?, 
                  edition = ?, 
                  volume = ?, 
                  publisher = ?, 
                  doi = ?, 
                  warning = ?, 
                  book_image = ? 
                  WHERE book_id = ?";

        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, 'ssssssssssssi', $title, $author_full, $author_first, $author_last, $summary, $publication_date, $edition, $volume, $publisher, $doi, $warning, $current_book['book_image'], $book_id);

        // Clear existing genres
        if (mysqli_stmt_execute($stmt)) {
            $delete_genres_query = "DELETE FROM book_genres WHERE book_id = ?";
            $delete_stmt = mysqli_prepare($connection, $delete_genres_query);
            mysqli_stmt_bind_param($delete_stmt, 'i', $book_id);
            mysqli_stmt_execute($delete_stmt);
            mysqli_stmt_close($delete_stmt);

            // Add updated genres
            if (isset($_POST['genres'])) {
                foreach ($_POST['genres'] as $genre_id) {
                    $insert_genre_query = "INSERT INTO book_genres (book_id, genre_id) VALUES (?, ?)";
                    $insert_stmt = mysqli_prepare($connection, $insert_genre_query);
                    mysqli_stmt_bind_param($insert_stmt, 'ii', $book_id, $genre_id);
                    mysqli_stmt_execute($insert_stmt);
                    mysqli_stmt_close($insert_stmt);
                }
            }

            // Update category
            $delete_category_query = "DELETE FROM book_category WHERE book_id = ?";
            $delete_category_stmt = mysqli_prepare($connection, $delete_category_query);
            mysqli_stmt_bind_param($delete_category_stmt, 'i', $book_id);
            mysqli_stmt_execute($delete_category_stmt);
            mysqli_stmt_close($delete_category_stmt);

            if ($selected_category) {
                $insert_category_query = "INSERT INTO book_category (book_id, category_id) VALUES (?, ?)";
                $insert_category_stmt = mysqli_prepare($connection, $insert_category_query);
                mysqli_stmt_bind_param($insert_category_stmt, 'ii', $book_id, $selected_category);
                mysqli_stmt_execute($insert_category_stmt);
                mysqli_stmt_close($insert_category_stmt);
            }

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database update failed.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => implode(' ', $error_messages)]);
    }

    mysqli_stmt_close($stmt);
}
?>
