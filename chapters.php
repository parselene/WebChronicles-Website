<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
  header("Location: userLogIn.php");
  exit();
}

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

if ($book_id > 0) {
  // Fetches the book details
  $book_query = mysqli_query($connection, "SELECT title, author_full FROM books WHERE book_id = $book_id");
  if ($book_row = mysqli_fetch_assoc($book_query)) {
    $title = $book_row['title'];
    $author = $book_row['author_full'];

    // Sanitazation ng folder name
    $folder_name = preg_replace('/[\s,]+/', '_', $title);
  } else {
    echo "Book not found.";
    exit;
  }

  // Query the chapters for the chosen book
  $chapters_query = mysqli_query($connection, "SELECT chapter_id, chapter_num, chapter_title, chapter_file FROM chapters WHERE book_id = $book_id ORDER BY chapter_num ASC");
} else {
  echo "Invalid book ID.";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($title); ?> - Chapters</title>
  <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
  <link href="css/chapters.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <a href="#" onclick="history.back(); return false;" class="backbttn"><span class="arrow"><</span> Back</a>
  <div class="chapters">
    <h1><?php echo htmlspecialchars($title); ?> - Chapters</h1>
    <h2>Author: <?php echo htmlspecialchars($author); ?></h2>
    <div class="chapter-list">
      <?php if (mysqli_num_rows($chapters_query) == 0): ?>
        <div class="no-chapters">
          No chapters found for this book.
        </div>
      <?php else: ?>
        <?php while ($chapter = mysqli_fetch_assoc($chapters_query)) { 
          // Creates the full file path using the sanitized folder name and chapter file
          $filePath = "book_files/" . htmlspecialchars($folder_name) . "/" . htmlspecialchars(basename($chapter['chapter_file']));
        ?>
          <div class="chapter-item">
            <a class="title" href="read.php?book_id=<?php echo $book_id; ?>&chapter_id=<?php echo $chapter['chapter_id']; ?>&file=<?php echo $filePath; ?>" class="read">
                Chapter <?php echo $chapter['chapter_num']; ?>: <?php echo htmlspecialchars($chapter['chapter_title']); ?>
            </a>

            <a class="download" href="<?php echo $filePath; ?>" download>Download</a>
          </div>
        <?php } ?>
      <?php endif; ?>
    </div>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
