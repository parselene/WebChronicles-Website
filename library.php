<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

function getBookImages($listName, $limit = 2) {
    global $connection; 
    $images = [];
    $userId = $_SESSION['user_id']; 

    $query = "SELECT book_id FROM $listName WHERE user_id = ? ORDER BY date_added DESC LIMIT ?"; // Use the list name to specify the table
    $stmt = $connection->prepare($query);
    $stmt->bind_param("ii", $userId, $limit); // Bind user ID and limit as integers
    $stmt->execute();
    $result = $stmt->get_result();

    $bookIds = [];
    while ($row = $result->fetch_assoc()) {
        $bookIds[] = $row['book_id'];
    }

    if (!empty($bookIds)) {
        $ids = implode(',', $bookIds); 
        $queryImages = "SELECT book_image FROM books WHERE book_id IN ($ids)";
        $stmtImages = $connection->prepare($queryImages);
        $stmtImages->execute();
        $resultImages = $stmtImages->get_result();

        while ($row = $resultImages->fetch_assoc()) {
            $images[] = $row['book_image'];
        }
    }

    return $images;
}

// Fetch images for different reading lists with limited results
$recently_read_images = getBookImages('recently_read'); 
$to_read_images = getBookImages('reading_lists'); 
$favorites_images = getBookImages('favorites'); 
$reading_history_images = getBookImages('reading_history', 10); 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebChronicles</title>
    <link href="css/library.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="library">
    <p class="yourLibrary">Your Library</p>

    <div class="rectangle1">
        <div class="recent">
            <a href="recently_read.php?current_list=recently_read" class="border">
                <p class="text">Recently Read</p>
                <div class="box">
                    <?php foreach ($recently_read_images as $image): ?>
                        <img class="book" src="photos/<?php echo $image; ?>" alt="Book">
                    <?php endforeach; ?>
                    <p class="arrow">></p>
                </div>
            </a>
        </div>

        <div class="to-read">
            <a href="reading_lists.php?current_list=reading_lists" class="border">
                <p class="text">To - Read</p>
                <div class="box">
                    <?php foreach ($to_read_images as $image): ?>
                        <img class="book" src="photos/<?php echo $image; ?>" alt="Book">
                    <?php endforeach; ?>
                    <p class="arrow">></p>
                </div>
            </a>
        </div>

        <div class="favorites">
            <a href="favorites.php?current_list=favorites" class="border">
                <p class="text">Favorites</p>
                <div class="box">
                    <?php foreach ($favorites_images as $image): ?>
                        <img class="book" src="photos/<?php echo $image; ?>" alt="Book">
                    <?php endforeach; ?>
                    <p class="arrow">></p>
                </div>
            </a>
        </div>
    </div>

    <div class="rectangle2">
        <div class="border2">
            <a href="reading_history.php?current_list=reading_history" class="border">
                <p class="text">Reading History</p>
                <div class="box2">
                    <?php foreach ($reading_history_images as $image): ?>
                        <img class="book2" src="photos/<?php echo $image; ?>" alt="Book">
                    <?php endforeach; ?>
                    <p class="arrow2">></p>
                </div>
            </a>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
