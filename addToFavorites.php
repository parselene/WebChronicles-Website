<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

if ($book_id > 0) {
    $date_added = date('Y-m-d H:i:s'); 

    // Insert the favorite into the favorites table
    $favorites_query = "
        INSERT INTO favorites (user_id, book_id, date_added)
        VALUES ('$user_id', '$book_id', '$date_added')
        ON DUPLICATE KEY UPDATE date_added = '$date_added';
    ";
    
    if (mysqli_query($connection, $favorites_query)) {
        $update_count_query = "UPDATE books SET fave_count = fave_count + 1 WHERE book_id = $book_id";
        mysqli_query($connection, $update_count_query);

        header("Location: bookDetailsInList.php?book_id=$book_id&status=added_to_favorites");
        exit();
    } else {
        header("Location: bookDetailsInList.php?book_id=$book_id&status=failed_to_add");
        exit();
    }
} else {
    header("Location: bookDetailsInList.php?status=invalid_book_id");
    exit();
}
?>
