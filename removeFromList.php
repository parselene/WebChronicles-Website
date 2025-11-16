<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = isset($_POST['book_id']) ? intval($_POST['book_id']) : 0;

// Set the current list from the session to know what list is the user interacting with
$current_list = isset($_SESSION['current_list']) ? $_SESSION['current_list'] : null;

if (!isset($current_list)) {
    echo "Current list is not set in the session.";
    exit();
}

if ($book_id <= 0) {
    echo "Invalid book ID: " . $book_id;
    exit();
}


var_dump($book_id); 
var_dump($current_list); 

if ($book_id > 0 && !empty($current_list)) {
    $query = "";
    if ($current_list == 'reading_lists') {
        $query = "DELETE FROM reading_lists WHERE user_id = ? AND book_id = ?";
    } elseif ($current_list == 'recently_read') {
        $query = "DELETE FROM recently_read WHERE user_id = ? AND book_id = ?";
    } elseif ($current_list == 'favorites') {
        $query = "DELETE FROM favorites WHERE user_id = ? AND book_id = ?";
        // Decrease fave_count in books table
        $update_count_query = "UPDATE books SET fave_count = fave_count - 1 WHERE book_id = $book_id";
        mysqli_query($connection, $update_count_query);
    } elseif ($current_list == 'reading_history') {
        $query = "DELETE FROM reading_history WHERE user_id = ? AND book_id = ?";
    }

    if ($query) {
        if ($stmt = mysqli_prepare($connection, $query)) {
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);
            mysqli_stmt_execute($stmt);
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                header("Location: $current_list.php?message=Book+removed+successfully");
                exit();
            } else {
                header("Location: $current_list.php?error=Failed+to+remove+the+book. Please try again.");
                exit();
            }
            mysqli_stmt_close($stmt);
        }
    }
} else {
    header("Location: library.php?error=Invalid+book+ID+or+list.");
}

mysqli_close($connection);
?>
