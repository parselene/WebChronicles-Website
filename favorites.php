<?php
require_once 'config/connection.php';
session_start(); 
$_SESSION['current_list'] = 'favorites';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Query to get favorited books for the logged-in user
$query = mysqli_query($connection, "
    SELECT books.*
    FROM books
    INNER JOIN favorites ON books.book_id = favorites.book_id
    WHERE favorites.user_id = '$user_id'
    ORDER BY favorites.date_added DESC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WebChronicles - Favorites</title>
  <link href="css/fonts.css" media="all" rel="Stylesheet" type="text/css">
  <link href="css/userHomepage.css" media="all" rel="Stylesheet" type="text/css">
</head>
<body>
  <?php include 'navbar.php'; ?>
    <section>
      <h1>Favorites</h1>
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
              echo "<p>No books in your favorites list.</p>";
            }
            ?>
        </div>
      </div>
    </section>

  <?php include 'footer.php'; ?>
</body>
</html>
