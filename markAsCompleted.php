<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['book_id']) && intval($_POST['book_id']) > 0) {
    $book_id = intval($_POST['book_id']);
    $time_completed = date('Y-m-d H:i:s'); 

    $insert_query = "
        INSERT IGNORE INTO reading_history (user_id, book_id, date_added)
        VALUES ('$user_id', '$book_id', '$time_completed');
    ";
    mysqli_query($connection, $insert_query);

    // Removes from recently_read table as it is now completed
    $delete_recently_read_query = "
        DELETE FROM recently_read
        WHERE user_id = '$user_id' AND book_id = '$book_id';
    ";
    mysqli_query($connection, $delete_recently_read_query);

    // Remove from reading_lists table as it is completed already
    $delete_reading_list_query = "
        DELETE FROM reading_lists
        WHERE user_id = '$user_id' AND book_id = '$book_id';
    ";
    mysqli_query($connection, $delete_reading_list_query);

    header("Location: reading_history.php");
    exit();
} else {
    echo "Invalid book ID.";
    exit();
}
?>
