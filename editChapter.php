<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();
$bookId = isset($_POST['book_id']) ? $_POST['book_id'] : '';


if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

if (!isset($_POST['chapter_id'])) {
    die("Error: No chapter ID specified.");
}

$chapterId = mysqli_real_escape_string($connection, $_POST['chapter_id']);

$bookId = isset($_POST['book_id']) ? mysqli_real_escape_string($connection, $_POST['book_id']) : '';
$queryTitle = "SELECT title FROM books WHERE book_id = ?";
$stmtTitle = mysqli_prepare($connection, $queryTitle);
mysqli_stmt_bind_param($stmtTitle, 'i', $bookId);
mysqli_stmt_execute($stmtTitle);
mysqli_stmt_bind_result($stmtTitle, $bookTitle);
mysqli_stmt_fetch($stmtTitle);
mysqli_stmt_close($stmtTitle);

$folderName = preg_replace('/[^A-Za-z0-9_\-]+/', '_', $bookTitle); 
$uploadDir = "book_files/$folderName/"; // Directory path

echo "Editing in folder: $uploadDir<br>";

// For creating the directory if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$chapterNum = mysqli_real_escape_string($connection, $_POST['chapter_num']);
$chapterTitle = mysqli_real_escape_string($connection, $_POST['chapter_title']);
$chapterFile = $_FILES['chapter_file'];

// select statement to get file path
$sqlSelect = "SELECT chapter_file FROM chapters WHERE chapter_id = ?";
$stmtSelect = mysqli_prepare($connection, $sqlSelect);
mysqli_stmt_bind_param($stmtSelect, 'i', $chapterId);
mysqli_stmt_execute($stmtSelect);
mysqli_stmt_bind_result($stmtSelect, $currentFilePath);
mysqli_stmt_fetch($stmtSelect);
mysqli_stmt_close($stmtSelect);

// update statement
$sql = "UPDATE chapters SET chapter_num = ?, chapter_title = ?";

if ($chapterFile['error'] == UPLOAD_ERR_OK) {
    
    $fileName = basename($chapterFile['name']);
    $targetFilePath = $uploadDir . $fileName;

    // Deletes the previous file
    if (!empty($currentFilePath) && file_exists($currentFilePath)) {
        unlink($currentFilePath); 
    }

    // Moves the uploaded file to the target directory
    if (move_uploaded_file($chapterFile['tmp_name'], $targetFilePath)) {
        // Updates the chapter file path in the database
        $sql .= ", chapter_file = ?";
    } else {
        die("Error: Could not upload the file.");
    }
}


$sql .= " WHERE chapter_id = ?";

$stmt = mysqli_prepare($connection, $sql);

if ($chapterFile['error'] == UPLOAD_ERR_OK) {
    mysqli_stmt_bind_param($stmt, 'issi', $chapterNum, $chapterTitle, $targetFilePath, $chapterId);
} else {
    mysqli_stmt_bind_param($stmt, 'isi', $chapterNum, $chapterTitle, $chapterId);
}

if (mysqli_stmt_execute($stmt)) {
    header("Location: chapterManagement.php");
    exit();
} else {
    echo "Error: " . mysqli_error($connection);
}

mysqli_stmt_close($stmt);
mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Chapter</title>
    <link href="css/adminDashboard.css" media="all" rel="stylesheet" type="text/css">
    <link href="css/addChapter.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h2>Edit Chapter</h2>
        
        <form method="POST" enctype="multipart/form-data">
            <label for="chapter_num">Chapter Number:</label>
            <input type="number" name="chapter_num" value="<?php echo htmlspecialchars($chapter['chapter_num']); ?>" required>

            <label for="chapter_title">Chapter Title:</label>
            <input type="text" name="chapter_title" value="<?php echo htmlspecialchars($chapter['chapter_title']); ?>" required>

            <label for="chapter_file">Upload New Chapter (PDF):</label>
            <input type="file" name="chapter_file" accept="application/pdf">
            <p>Current File: <a href="<?php echo htmlspecialchars($chapter['chapter_file']); ?>">View Current File</a></p>

            <input type="hidden" name="chapter_id" value="<?php echo htmlspecialchars($chapterId); ?>">
            <button type="submit">Save Changes</button>
        </form>
    </div>
</body>
</html>
