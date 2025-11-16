<?php
require_once 'config/connection.php';
session_start();

$_SESSION['current_list'] = 'reading_lists';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($connection, "
    SELECT books.*
    FROM books
    LEFT JOIN reading_lists ON books.book_id = reading_lists.book_id
    LEFT JOIN recently_read ON books.book_id = recently_read.book_id
    WHERE reading_lists.user_id = '$user_id'
    AND recently_read.user_id IS NULL
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WebChronicles</title>
  <link href="css/fonts.css" media="all" rel="Stylesheet" type="text/css">
  <link href="css/userHomepage.css" media="all" rel="Stylesheet" type="text/css">
</head>
<body>
  <?php include 'navbar.php'; ?>
    <section>
      <h1>To Read</h1>
      <div class="books-section">
        <div class="rectangle"></div>
          <div class="books-container">
            <?php 
            if (mysqli_num_rows($query) > 0) {
              while ($row = mysqli_fetch_assoc($query)) {
                echo '<div class="book-item">';
                echo '<a href="bookDetailsInList.php?book_id=' . htmlspecialchars($row['book_id']) . '">';
                echo '<img class="img" src="photos/' . htmlspecialchars($row['book_image']) . '" alt="' . htmlspecialchars($row['title']) . ' cover">';
                echo '<h2 class="title">' . htmlspecialchars($row['title']) . '</h2>';
                echo '<h3 class="author">' . htmlspecialchars($row['author_full']) . '</h3>';
                echo '</a>';            
                echo '</div>';
              }
            } else {
              echo "<p>No books in your To Read list.</p>";
            }
            ?>
        </div>
      </div>
    </section>

  <?php include 'footer.php'; ?>
</body>
</html>
