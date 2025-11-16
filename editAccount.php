<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($connection, "SELECT * FROM webchronicles.users WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="css/editAccount.css" media="all" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <h1> Profile </h1>
    <div class="credentials-container">
        <div class="pfp">
            <img src="photos/pfp.png" alt="Profile Picture">
        </div>
        <div class="profile-info">
            <div class="labels">
                <h4>Name:</h4>
                <h4>Username:</h4>
                <h4>Birthday:</h4>
                <h4>Email Address:</h4>
                <h4>Password:</h4> 
            </div>
            <div class="data">
                <?php
                if (mysqli_num_rows($query) > 0) {
                    $user = mysqli_fetch_assoc($query);
                    echo '<h4>' . htmlspecialchars($user['fname']) . ' ' . htmlspecialchars($user['lname']) . '</h4>';
                    echo '<h4>' . htmlspecialchars($user['username']) . '</h4>';
                    echo '<h4>' . htmlspecialchars($user['bday']) . '</h4>';
                    echo '<h4>' . htmlspecialchars($user['email']) . '</h4>';
                    echo '<h4>********</h4>';
                }
                ?>
            </div>
        </div>
        <a href="saveInfo.php"><button>Edit Profile</button></a>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
