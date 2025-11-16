<?php
session_start();
require_once 'config/connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}


$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : '';

// Initialize reviews array
$reviews = [];

// Query to fetch user reviews, ratings, usernames, and review dates
$reviews_query = mysqli_query($connection, "
    SELECT r.user_review, r.user_rating, u.username, r.review_date 
    FROM review_table r
    JOIN users u ON r.user_id = u.user_id
    WHERE r.book_id = $book_id AND r.user_review IS NOT NULL AND r.user_review != ''
    ORDER BY r.user_rating DESC
");

if (!$reviews_query) {
    die("Error executing query: " . mysqli_error($connection));
}

while ($review_row = mysqli_fetch_assoc($reviews_query)) {
    $reviews[] = [
        'user_review' => htmlspecialchars($review_row['user_review']),
        'user_rating' => htmlspecialchars($review_row['user_rating']),
        'username'    => htmlspecialchars($review_row['username']),
        'review_date' => htmlspecialchars($review_row['review_date'])
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebChronicles - Reviews and Ratings</title>
    <link href="css/bookReviews.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
  
    <?php include 'navbar.php'; ?>
    <div class="bookReview">
        <a href="#" onclick="history.back(); return false;" class="backbttn"><span class="arrow"><</span> Back</a>
        <div>
            <p class="text">Book Reviews</p>
        </div>
        <div class="boxes">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="box">
                        <div class="border">
                            <img class="q" src="photos/q.png" alt="Quotation Marks">
                            <p class="text2">Rating: <?php echo $review['user_rating']; ?> ★</p>
                            <p class="review_date" style="font-size: 0.7em; color: grey;">
                                Reviewed on: <?php echo date('F j, Y', strtotime($review['review_date'])); ?>
                            </p>
                            <p class="text1 <?php echo strlen($review['user_review']) > 100 ? 'long-review' : ''; ?>">
                                <?php echo $review['user_review']; ?>
                            </p>
                            <div class="box1">
                                <img class="userProfile" src="photos/profile.png" alt="User Profile">
                                <p class="username"><?php echo $review['username']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="box">
                    <div class="border">
                        <p>No reviews or ratings available for this book.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>