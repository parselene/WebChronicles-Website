<?php
require_once 'config/connection.php';
session_start();

// Check if user is logged in and is NOT an admin (user_type = 1)
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
  header("Location: userLogIn.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($connection, "SELECT bday FROM users WHERE user_id = '$user_id'");
$user_row = mysqli_fetch_assoc($user_query);

if (!$user_row || empty($user_row['bday'])) {
    echo "Error fetching birthdate.";
    exit();
}

$bday = new DateTime($user_row['bday']);
$currentDate = new DateTime();
$age = $currentDate->diff($bday)->y;

// Fetches the book IDs from the reading_lists for the logged-in user
$reading_list_query = mysqli_query($connection, "SELECT book_id FROM reading_lists WHERE user_id = '$user_id'");
$reading_list_ids = [];
while ($row = mysqli_fetch_assoc($reading_list_query)) {
    $reading_list_ids[] = $row['book_id'];
}

// Fetches the book IDs from the recently_read for the logged-in user
$recently_read_query = mysqli_query($connection, "SELECT book_id FROM recently_read WHERE user_id = '$user_id'");
$recently_read_ids = [];
while ($row = mysqli_fetch_assoc($recently_read_query)) {
    $recently_read_ids[] = $row['book_id'];
}

// Fetches the book IDs from the reading_history for the logged-in user
$completed_books_query = mysqli_query($connection, "SELECT book_id FROM reading_history WHERE user_id = '$user_id'");
$completed_book_ids = [];
while ($row = mysqli_fetch_assoc($completed_books_query)) {
    $completed_book_ids[] = $row['book_id'];
}

// Fetches the book IDs from the favorites for the logged-in user
$favorite_books_query = mysqli_query($connection, "SELECT book_id FROM favorites WHERE user_id = '$user_id'");
$favorite_book_ids = [];
while ($row = mysqli_fetch_assoc($completed_books_query)) {
    $completed_book_ids[] = $row['book_id'];
}


$search_query = isset($_GET['search_query']) ? mysqli_real_escape_string($connection, $_GET['search_query']) : '';

if ($age >= 18) {
    $query_str = "SELECT * FROM books";
} else {
    $query_str = "SELECT * FROM books WHERE warning != 'R18'";
}

if (!empty($search_query)) {
    $query_str .= ($age >= 18) ? " WHERE" : " AND";
    $query_str .= " (title LIKE '%$search_query%' OR author_full LIKE '%$search_query%')";
} else {
    $show_default_content = true;
}

$query = mysqli_query($connection, $query_str);

if (!$query) {
    echo "Error retrieving books: " . mysqli_error($connection);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WebChronicles</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="css/fonts.css" media="all" rel="Stylesheet" type="text/css">
  <link href="css/userHomepage.css" media="all" rel="Stylesheet" type="text/css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  
  <!-- Search Results Section -->
  <section>
    <h1><?php echo !empty($search_query) ? "Search Results" : "For You"; ?></h1>
    <div class="books-section">
      <div class="rectangle"></div>
      <div class="books-container">
        <?php 
        if (!empty($search_query)) {
            if (mysqli_num_rows($query) > 0) {
              while ($row = mysqli_fetch_assoc($query)) {
                echo '<div class="book-item">';
                echo '<a href="bookDetails.php?book_id=' . $row['book_id'] . '">';
                echo '<img class="img" src="photos/' . $row['book_image'] . '" alt="' . $row['title'] . ' cover">';
                echo '<h2 class="title">' . $row['title'] . '</h2>';
                echo '<h3 class="author">' . $row['author_full'] . '</h3>';
                    if (in_array($row['book_id'], $reading_list_ids) || in_array($row['book_id'], $recently_read_ids)) {
                      echo '<i class="bi bi-bookmarks"></i>'; // Bookmarked indicator
                    } elseif (in_array($row['book_id'], $completed_book_ids)){
                      echo '<i class="bi bi-check"></i>'; // Completed indicator
                    } elseif (in_array($row['book_id'], $favorite_book_ids)){
                      echo '<i class="bi bi-heart"></i>'; // Favorited indicator
                    }
                echo '</a>';
                echo '</div>';
              }
            } else {
              echo "<p>No books found matching your search criteria.</p>";
            }
        } else {
            $default_query = mysqli_query($connection, $query_str);
            if (mysqli_num_rows($default_query) > 0) {
                while ($row = mysqli_fetch_assoc($default_query)) {
                    echo '<div class="book-item">';
                    echo '<a href="bookDetails.php?book_id=' . $row['book_id'] . '">';
                    echo '<img class="img" src="photos/' . $row['book_image'] . '" alt="' . $row['title'] . ' cover">';
                    echo '<h2 class="title">' . $row['title'] . '</h2>';
                    echo '<h3 class="author">' . $row['author_full'] . '</h3>';
                      if (in_array($row['book_id'], $reading_list_ids) || in_array($row['book_id'], $recently_read_ids)) {
                        echo '<i class="bi bi-bookmarks"></i>'; // Bookmarked indicator
                      } elseif (in_array($row['book_id'], $completed_book_ids)){
                        echo '<i class="bi bi-check"></i>'; // Completed indicator
                      } elseif (in_array($row['book_id'], $favorite_book_ids)){
                        echo '<i class="bi bi-heart"></i>'; // Favorited indicator
                      }
                    echo '</a>';
                    echo '</div>';
              }
            } else {
                echo "<p>No books available.</p>";
            }
        }
        ?>
      </div>
    </div>
  </section>

  <section>
    <h1> Recently Added </h1>
    <div class="books-section">
      <div class="rectangle"></div>
      <div class="books-container">
        <?php 
        // query for age restriction
        if ($age >= 18) {
            $recent_query = mysqli_query($connection, "SELECT * FROM books ORDER BY date_added DESC");
        } else {
            $recent_query = mysqli_query($connection, "SELECT * FROM books WHERE warning != 'R18' ORDER BY date_added DESC");
        }
        // display
        if (mysqli_num_rows($recent_query) > 0) {
          while ($row = mysqli_fetch_assoc($recent_query)) {
            echo '<div class="book-item">';
            echo '<a href="bookDetails.php?book_id=' . $row['book_id'] . '">';
            echo '<img class="img" src="photos/' . $row['book_image'] . '" alt="' . $row['title'] . ' cover">';
            echo '<h2 class="title">' . $row['title'] . '</h2>';
            echo '<h3 class="author">' . $row['author_full'] . '</h3>';
              if (in_array($row['book_id'], $reading_list_ids) || in_array($row['book_id'], $recently_read_ids)) {
                echo '<i class="bi bi-bookmarks"></i>'; // Bookmarked indicator
              } elseif (in_array($row['book_id'], $completed_book_ids)){
                echo '<i class="bi bi-check"></i>'; // Completed indicator
              } elseif (in_array($row['book_id'], $favorite_book_ids)){
                echo '<i class="bi bi-heart"></i>'; // Favorited indicator
              }
            echo '</a>';            
            echo '</div>';
          }
        } else {
          echo "<p>No books available.</p>";
        }
        ?>
      </div>
    </div>
  </section>

  <section>
    <h1> Trending Now </h1>
    <div class="books-section">
      <div class="rectangle"></div>
      <div class="books-container">
        <?php 
        // query again based on age
        if ($age >= 18) {
            $trending_query = mysqli_query($connection, "SELECT * FROM books ORDER BY fave_count DESC");
        } else {
            $trending_query = mysqli_query($connection, "SELECT * FROM books WHERE warning != 'R18' ORDER BY fave_count DESC");
        }
        // display
        if (mysqli_num_rows($trending_query) > 0) {
          while ($row = mysqli_fetch_assoc($trending_query)) {
            echo '<div class="book-item">';
            echo '<a href="bookDetails.php?book_id=' . $row['book_id'] . '">';
            echo '<img class="img" src="photos/' . $row['book_image'] . '" alt="' . $row['title'] . ' cover">';
            echo '<h2 class="title">' . $row['title'] . '</h2>';
            echo '<h3 class="author">' . $row['author_full'] . '</h3>';
              if (in_array($row['book_id'], $reading_list_ids) || in_array($row['book_id'], $recently_read_ids)) {
                echo '<i class="bi bi-bookmarks"></i>'; // Bookmarked indicator
              } elseif (in_array($row['book_id'], $completed_book_ids)){
                echo '<i class="bi bi-check"></i>'; // Completed indicator
              } elseif (in_array($row['book_id'], $favorite_book_ids)){
                echo '<i class="bi bi-heart"></i>'; // Favorited indicator
              }
            echo '</a>';            
            echo '</div>';
          }
        } else {
          echo "<p>No books available.</p>";
        }
        ?>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>
</body>
</html>
