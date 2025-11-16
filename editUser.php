<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['user_id'];
    $fname = trim(htmlspecialchars($_POST['fname']));
    $lname = trim(htmlspecialchars($_POST['lname']));
    $username = trim(htmlspecialchars($_POST['username']));
    $bday = $_POST['bday'];
    $email = trim(htmlspecialchars($_POST['email']));
    $password = $_POST['password'];

    // Prepare an update statement
    if (!empty($password)) {
        // Hashes the new password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Include password in the update query
        $stmt = $connection->prepare("UPDATE users SET fname = ?, lname = ?, username = ?, bday = ?, email = ?, password = ? WHERE user_id = ?");
        $stmt->bind_param("ssssssi", $fname, $lname, $username, $bday, $email, $hashedPassword, $userId);
        $stmt->execute();
    } else {
        $stmt = $connection->prepare("UPDATE users SET fname = ?, lname = ?, username = ?, bday = ?, email = ? WHERE user_id = ?");
        $stmt->bind_param("ssssi", $fname, $lname, $username, $bday, $email, $userId);
        $stmt->execute();
    }

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('User updated successfully.'); window.location.href = 'userManagement.php';</script>";

    } else {
        echo "<script>alert('Error updating the user.'); window.location.href = 'userManagement.php';</script>";

    }

    $stmt->close();
}
?>
