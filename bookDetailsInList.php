<?php

require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
$user_id = $_SESSION['user_id']; // 

// Checks if the book is already in reading history
$in_reading_history_query = mysqli_query($connection, "SELECT 1 FROM reading_history WHERE user_id = '$user_id' AND book_id = '$book_id'");
$in_reading_history = mysqli_num_rows($in_reading_history_query) > 0;

// Checks if the book is already in favorites
$in_favorites_query = mysqli_query($connection, "SELECT 1 FROM favorites WHERE user_id = '$user_id' AND book_id = '$book_id'");
$in_favorites = mysqli_num_rows($in_favorites_query) > 0;


// Fetches the book details and all genres
if ($book_id > 0) {
    $query = mysqli_query($connection, "
        SELECT b.title, b.author_full, b.summary, b.book_image, 
               GROUP_CONCAT(g.genre_name SEPARATOR ', ') AS genres 
        FROM books b 
        LEFT JOIN book_genres bg ON b.book_id = bg.book_id 
        LEFT JOIN genres g ON bg.genre_id = g.genre_id 
        WHERE b.book_id = $book_id
        GROUP BY b.book_id
    ");

    if ($row = mysqli_fetch_assoc($query)) {
        $title = $row['title'];
        $author = $row['author_full'];
        $summary = $row['summary'];
        $book_image = $row['book_image'];
        $genres = $row['genres'];
    } else {
        echo "Book not found.";
        exit;
    }
} else {
    echo "Invalid book ID.";
    exit();
}

// Fetch the average rating
$rating_query = mysqli_query($connection, "SELECT AVG(user_rating) AS avg_rating FROM review_table WHERE book_id = $book_id");
if ($rating_row = mysqli_fetch_assoc($rating_query)) {
    $average_rating = number_format($rating_row['avg_rating'], 1); // Format to one decimal place
} else {
    $average_rating = "No ratings yet."; // Default message if no ratings exist
}

// Check if the "Continue" button was clicked
if (isset($_GET['action']) && $_GET['action'] == 'continue') {
    $user_id = $_SESSION['user_id']; // Current logged-in user ID
    $last_read = date('Y-m-d H:i:s'); // Current date and time

    // Insert into the recently read table
    $insert_query = "
        INSERT INTO recently_read (user_id, book_id, date_added)
        VALUES ('$user_id', '$book_id', '$last_read')
        ON DUPLICATE KEY UPDATE date_added = '$last_read';
    ";

    // Execute the insert query
    if (mysqli_query($connection, $insert_query)) {
        // If insertion is successful, remove the book from the reading_lists table
        $delete_query = "
            DELETE FROM reading_lists
            WHERE user_id = '$user_id' AND book_id = '$book_id';
        ";
        mysqli_query($connection, $delete_query);
        
        // Redirect to chapters.php after updating
        header("Location: chapters.php?book_id=" . $book_id);
        exit();
    } else {
        // Handle the error if the insertion fails
        echo "Error inserting into recently_read: " . mysqli_error($connection);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - WebChronicles</title>
    <link href="css/fonts.css" rel="stylesheet" type="text/css">
    <link href="css/bookDetailsInList.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="js/review.js"></script>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <a href="recentlyRead.php" onclick="goBack(); return false;" class="backbttn"><span class="arrow"><</span> Back</a>

    <div class="bookDetails">
        <div class="container1">
            <img class="img" src="photos/<?php echo $book_image; ?>" alt="<?php echo $title; ?>">
        </div>
        <div class="container2">
            <div class="text">
                <p class="text1"><?php echo $title; ?>  <br>
                </p>
                <p class="text2"><?php echo $author; ?>
                <p class="text2"><?php echo htmlspecialchars($average_rating);?>
                <i class="fa-solid fa-star"></i>
                </p>
                <div class="text3">
                    <p class="text">Summary: <?php echo $summary; ?></p>
                    <p class="text">Genre: <?php echo htmlspecialchars($genres); ?></p>
                </div>
            </div>
            <div class="buttons">
                <a href="bookDetailsInList.php?book_id=<?php echo $book_id; ?>&action=continue" class="read">Continue</a>
                
                <form action="removeFromList.php" method="POST" style="display: inline;">
                    <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                    <button type="submit" class="btn">Remove</button>
                </form>
        
                <form action="markAsCompleted.php" method="POST" style="display: inline;">
                    <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                    <?php if ($in_reading_history): ?>
                        <button type="button" class="bttn" disabled>Already Marked as Completed</button> <!-- Disabled if already in favorites -->
                    <?php else: ?>
                    <button type="submit" class="btn">Mark as Completed</button>
                    <?php endif; ?>
                </form>
            </div>
            <div class="buttons2">
                <?php if ($in_favorites): ?>
                    <button type="button" class="bttn" disabled>Already in Favorites</button> <!-- Disabled if already in favorites -->
                <?php else: ?>
                    <a href="addToFavorites.php?book_id=<?php echo $book_id; ?>" class="bttn">Add to Favorites</a> <!-- Active if not in favorites -->
                <?php endif; ?>
                <button type="button" name="add_review" id="add_review" class="leave-review-btn">Leave a Review</button>
            </div>
        </div>
    </div>

    <div id="review_modal" class="modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Submit Review</h5>
                    <p class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </p>
                </div>
                <div class="modal-body">
                    <h4 class="stars">
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                        <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
                    </h4>
                    <div class="comments">
                        <textarea name="user_review" id="user_review" class="form-control" placeholder="Type Review Here"></textarea>
                    </div>
                    <div class="submit">
                        <button type="button" class="leave-review-btn" id="save_review">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bookDetails.js"></script>
    <?php include 'footer.php'; ?>
</body>
</html>
