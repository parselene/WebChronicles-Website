<?php
require_once 'config/connection.php';
session_start();
$bookId = isset($_POST['book_id']) ? $_POST['book_id'] : '';

// Check if the user is logged in and authorized
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

// Handles form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if form data is provided
    if (empty($_POST['book_id']) || empty($_POST['chapter_num']) || empty($_POST['chapter_title']) || empty($_FILES['chapter_file'])) {
        echo "Form data is missing. Please fill in all fields.";
        exit();
    }

    //To get form data
    $book_id = filter_var($_POST['book_id'], FILTER_SANITIZE_NUMBER_INT);
    $chapter_num = filter_var($_POST['chapter_num'], FILTER_SANITIZE_NUMBER_INT);
    $chapter_title = filter_var($_POST['chapter_title'], FILTER_SANITIZE_STRING);
    $chapter_file = $_FILES['chapter_file'];

    // Pang debug lng ahaha
    echo "Book ID: " . $book_id . "<br>"; 
    echo "Chapter Number: " . $chapter_num . "<br>"; 
    echo "Chapter Title: " . $chapter_title . "<br>"; 

    // Validate and sanitize inputs
    $allowed_types = ['application/pdf'];
    $file_type = mime_content_type($chapter_file['tmp_name']);
    $file_size = $chapter_file['size'];

    if (!in_array($file_type, $allowed_types) || $file_size > 90 * 1024 * 1024) { // Limit to 90MB
        echo "Invalid file type or size. Please upload a PDF file under 90MB.";
        exit();
    }
    
    $query = "SELECT title FROM books WHERE book_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $stmt->bind_result($book_title);
    $stmt->fetch();
    $stmt->close();

    // Checks if a valid book title is in the db
    if (empty($book_title)) {
        echo "Error: Book ID does not exist in the database.";
        exit();
    }

// Sanitization
$book_title = preg_replace('/[^A-Za-z0-9_\-]+/', '_', $book_title);

// Declares the directory
$target_dir = "book_files/" . $book_title . "/"; 
    
    // Create the directory if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Set the target file path
    $target_file = $target_dir . basename($chapter_file["name"]);

    // Move uploaded file to target directory
    if (move_uploaded_file($chapter_file["tmp_name"], $target_file)) {
        $checkBookQuery = "SELECT COUNT(*) FROM books WHERE book_id = ?";
        $checkStmt = $connection->prepare($checkBookQuery);
        $checkStmt->bind_param("i", $book_id);
        $checkStmt->execute();
        $checkStmt->bind_result($count);
        $checkStmt->fetch();
        $checkStmt->close();

        echo "Checked Book ID: " . $book_id . " Count: " . $count . "<br>"; 

        if ($count > 0) {
            // Insert chapter data into the database
            $query = "INSERT INTO chapters (book_id, chapter_num, chapter_title, chapter_file) VALUES (?, ?, ?, ?)";
            $stmt = $connection->prepare($query);
            $stmt->bind_param("iiss", $book_id, $chapter_num, $chapter_title, $target_file);

            if ($stmt->execute()) {
                header("Location: chapterManagement.php?book_id=" . urlencode($book_id));
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
            
            $stmt->close();
        } else {
            echo "Error: Book ID does not exist.";
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>
