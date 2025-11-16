<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

if ($book_id <= 0) {
    echo "Invalid book ID.";
    exit;
}

// Checks if the book is already in the reading list
$check_query = mysqli_query($connection, "SELECT * FROM reading_lists WHERE user_id = '$user_id' AND book_id = '$book_id'");
if (mysqli_num_rows($check_query) > 0) {
    echo "This book is already in your reading list.";
} else {

    $insert_query = mysqli_query($connection, "INSERT INTO reading_lists (user_id, book_id) VALUES ('$user_id', '$book_id')");
    if ($insert_query) {
        echo "Book successfully added to your reading list!";
    } else {
        echo "Error adding book to the reading list. Please try again.";
    }
}

header("Location: bookDetails.php?book_id=$book_id");
exit();
?>