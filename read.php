<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
$chapter_id = isset($_GET['chapter_id']) ? intval($_GET['chapter_id']) : 0; 

if ($book_id > 0 && $chapter_id > 0) {
    $query = mysqli_query($connection, "SELECT title FROM books WHERE book_id = $book_id");

    if ($row = mysqli_fetch_assoc($query)) {
        $title = $row['title'];
        $folder_name = preg_replace('/[\s,]+/', '_', $title); 

    } else {
        echo "Book not found.";
        exit;
    }

    // Get chapter_file and chapter_title based on chapter_id
    $chapter_query = mysqli_query($connection, "SELECT chapter_file, chapter_title FROM chapters WHERE chapter_id = $chapter_id AND book_id = $book_id");

    if ($chapter_row = mysqli_fetch_assoc($chapter_query)) {
        $chapter_file = $chapter_row['chapter_file'];
        $chapter_title = $chapter_row['chapter_title'];
    } else {
        echo "Chapter not found.";
        exit;
    }
} else {
    echo "Invalid book or chapter ID.";
    exit;
}

// Check if the file exists
$file_path = "book_files/" . $folder_name . "/" . basename($chapter_file);

// Debugging for the file path
echo "<!-- Debug: Folder Name - $folder_name -->";
echo "<!-- Debug: Chapter File - " . htmlspecialchars($chapter_file) . " -->";
echo "<!-- Debug: File Path - $file_path -->";

// Check if the file exists
if (!file_exists($file_path)) {
    echo "The requested chapter file does not exist: " . htmlspecialchars($file_path); 
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> - WebChronicles</title>
    <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
    <link href="css/read.css" media="all" rel="stylesheet" type="text/css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.min.js"></script>
    <script>
        const pdfUrl = 'book_files/<?php echo htmlspecialchars($folder_name); ?>/<?php echo htmlspecialchars(basename($chapter_file)); ?>'; // Use the formatted folder name
    </script>
    <script src="js/read.js" defer></script>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <a href="chapters.php?book_id=<?php echo $book_id; ?>" class="backbttn"><span class="arrow"><</span> Back</a>
    <div class="bookRead">
        <h1><?php echo htmlspecialchars($title); ?></h1>
        <h3><i><?php echo htmlspecialchars($chapter_title); ?></i></h3>
        <canvas id="pdf-render"></canvas>
        <div class="controls">
            <button id="prev-page">Previous</button>
            <span id="page-num">1</span> / <span id="page-count">0</span>
            <button id="next-page">Next</button>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
