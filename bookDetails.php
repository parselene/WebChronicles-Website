<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
$user_id = $_SESSION['user_id'];

// Fetches the book details and all genres
if ($book_id > 0) {
    $query = mysqli_query($connection, "
        SELECT b.title, b.author_full, b.summary, b.book_image, b.warning, 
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
        $book_warning = $row['warning'];
        $genres = $row['genres'];
    } else {
        echo "Book not found.";
        exit;
    }
} else {
    echo "Invalid book ID.";
    exit();
}

// Fetch total number of reviews
$total_review_query = mysqli_query($connection, "SELECT COUNT(*) AS total_reviews FROM review_table WHERE book_id = $book_id");
if ($total_review_row = mysqli_fetch_assoc($total_review_query)) {
    $total_review = $total_review_row['total_reviews'];
} else {
    $total_review = 0; // Default to 0 if no reviews found
}

// Fetch the average rating
$rating_query = mysqli_query($connection, "SELECT AVG(user_rating) AS avg_rating FROM review_table WHERE book_id = $book_id");
if ($rating_row = mysqli_fetch_assoc($rating_query)) {
    $average_rating = number_format($rating_row['avg_rating'], 1); // Format to one decimal place
} else {
    $average_rating = "No ratings yet."; // Default message if no ratings exist
}

// Check if the book is already in the reading lists or recently read tables
$exists_query = mysqli_query($connection, "
    SELECT 1 FROM reading_lists WHERE book_id = $book_id AND user_id = $user_id
    UNION
    SELECT 1 FROM recently_read WHERE book_id = $book_id AND user_id = $user_id
");

$is_in_list = mysqli_num_rows($exists_query) > 0;

// bday cheeeeck
$user_query = mysqli_query($connection, "SELECT bday FROM users WHERE user_id = '$user_id'");
$user_row = mysqli_fetch_assoc($user_query);

$showModal = false;
if (!$user_row || $user_row['bday'] === '0000-00-00') {
    if (isset($book_warning) && $book_warning === 'R18') {
        $showModal = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> - WebChronicles</title>
    <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
    <link href="css/bookDetails.css" media="all" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <?php if ($showModal): ?>
        <div class="age-modal" id="ageModal">
            <div class="ageModal-content">
                <p>Please set your birthday by editing your information in the profile page to access all content.</p>
                <button class="modal-back" onclick="window.location.href='userHomepage.php'">Go back</button>
                <button class="modal-goEdit"onclick="window.location.href='editAccount.php'">Go to Edit Profile</button>
            </div>
        </div>
    <?php endif; ?>

    <a href="#" onclick="goBack(); return false;" class="backbttn"><span class="arrow"><</span> Back</a>

    <div class="bookDetails">
        <div class="container1">
            <img class="img" src="photos/<?php echo htmlspecialchars($book_image); ?>" alt="<?php echo htmlspecialchars($title); ?>">
        </div>
        <div class="container2">
            <div class="text">
                <p class="text1"><?php echo htmlspecialchars($title); ?></p>
                <p class="text2"><?php echo htmlspecialchars($author); ?>
                <p class="text2"><?php echo htmlspecialchars($average_rating);?>
                <i class="fa-solid fa-star"></i>
                </p>
                <div class="text3">
                    <p class="text">Summary: <?php echo htmlspecialchars($summary); ?></p>
                    <p class="text">Genre: <?php echo htmlspecialchars($genres); ?></p>
                </div>
            </div>
            <div class="buttons">
                <div class="button">
                    <a href="chapters.php?book_id=<?php echo $book_id;?>" class="read">Read</a>
                </div>
                <div class="button">
                    <?php if ($is_in_list): ?>
                        <a href="#" class="add" style="pointer-events: none; opacity: 0.6;">Already in List</a>
                    <?php else: ?>
                        <a href="addToReadingList.php?book_id=<?php echo $book_id; ?>" class="add">Add to List</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="buttonReview">
                <a href="bookReviews.php?book_id=<?php echo $book_id; ?>" class="bttn">View Reviews ( <?php echo $total_review; ?> )</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="js/bookDetails.js"></script>
</body>
</html>
