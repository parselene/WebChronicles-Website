<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config/connection.php';
ob_start();

header('Content-Type: application/json'); 

// Function to validate JSON response
function sendJsonResponse($data) {
    $json = json_encode($data);

    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log('JSON encoding error: ' . json_last_error_msg());
        echo json_encode(['success' => false, 'message' => 'Internal server error']);
        exit;
    }

    echo $json;
    exit;
}

// Function to handle file uploads
function handleFileUpload($file, $allowedTypes, $uploadDir) {
    if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
        if (in_array($file['type'], $allowedTypes) && $file['size'] <= 2 * 1024 * 1024) { 
            $tmpPath = $file['tmp_name'];
            $fileName = uniqid() . '_' . basename($file['name']);
            $uploadPath = rtrim($uploadDir, '/') . '/' . $fileName;

            if (move_uploaded_file($tmpPath, $uploadPath)) {
                return $fileName; 
            } else {
                return ['success' => false, 'message' => 'Error uploading file.'];
            }
        } else {
            return ['success' => false, 'message' => 'Invalid file type or file too large. Allowed types: JPEG, PNG, GIF.'];
        }
    }
    return null; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $author_full = $_POST['author_full'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $publication_date = $_POST['publication_date'] ?? '';
    $edition = $_POST['edition'] ?? '';
    $volume = $_POST['volume'] ?? '';
    $publisher = $_POST['publisher'] ?? '';
    $doi = $_POST['doi'] ?? '';
    $warning = $_POST['warning'] ?? '';
    $genres = isset($_POST['genres']) ? array_map('intval', $_POST['genres']) : [];
    $category_id = isset($_POST['category']) ? intval($_POST['category']) : null;

    // Validate and handle book_image upload
    $book_image_response = handleFileUpload($_FILES['book_image'], ['image/jpeg', 'image/png', 'image/gif'], 'photos/');
    if ($book_image_response && !is_string($book_image_response)) {
        sendJsonResponse($book_image_response); // Return if there's an upload error
    }
    $book_image = $book_image_response;

    // Prepare an SQL statement for execution
    $stmt = $connection->prepare("INSERT INTO books 
        (title, author_full, summary, publication_date, edition, volume, publisher, doi, warning, book_image) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Bind parameters to the SQL query
    $stmt->bind_param("ssssssssss", 
        $title, 
        $author_full, 
        $summary, 
        $publication_date, 
        $edition, 
        $volume, 
        $publisher, 
        $doi, 
        $warning, 
        $book_image
    );

    // Execute the statement and handle the response
    if ($stmt->execute()) {
        $book_id = $stmt->insert_id;
        
        foreach ($genres as $genre_id) {
            if ($genre_id > 0) {
                $genre_stmt = $connection->prepare("INSERT INTO book_genres (book_id, genre_id) VALUES (?, ?)");
                $genre_stmt->bind_param("ii", $book_id, $genre_id);
                $genre_stmt->execute();
                $genre_stmt->close();
            }
        }

        if ($category_id > 0) { 
            $category_stmt = $connection->prepare("INSERT INTO book_category (book_id, category_id) VALUES (?, ?)");
            $category_stmt->bind_param("ii", $book_id, $category_id); 
            $category_stmt->execute();
            $category_stmt->close();
        }

        sendJsonResponse(['success' => true]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
    }

    $stmt->close();
} else {

    sendJsonResponse(['success' => false, 'message' => 'Invalid request method']);
}


$response = ob_get_clean(); 
if ($response) {
    error_log("Response before JSON: " . $response); 
}
?>



