<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}


if (isset($_GET['chapter_id'])) {
    $chapterId = mysqli_real_escape_string($connection, $_GET['chapter_id']);
    
    // Prepare the select query to get the current file path
    $selectQuery = "SELECT chapter_file FROM chapters WHERE chapter_id = '$chapterId'";
    $result = mysqli_query($connection, $selectQuery);

    if ($result && mysqli_num_rows($result) > 0) {

        $chapter = mysqli_fetch_assoc($result);
        $currentFilePath = $chapter['chapter_file'];

        $deleteQuery = "DELETE FROM chapters WHERE chapter_id = '$chapterId'";

        if (mysqli_query($connection, $deleteQuery)) {
            // Deletes the associated PDF file from the server
            if (!empty($currentFilePath) && file_exists($currentFilePath)) {
                unlink($currentFilePath); // Deletes the old file
            }
            echo "<script>alert('Chapter deleted successfully!'); window.location.href='chapterManagement.php';</script>";
            exit();
        } else {
            header("Location: chapterManagement.php?error=" . urlencode("Error deleting chapter: " . mysqli_error($connection)));
            exit();
        }
    } else {
        header("Location: chapterManagement.php?error=" . urlencode("Chapter not found."));
        exit();
    }
} else {
    header("Location: chapterManagement.php?error=" . urlencode("Invalid chapter ID."));
    exit();
}
?>
