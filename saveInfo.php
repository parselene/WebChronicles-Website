<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($connection, "SELECT * FROM webchronicles.users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($query);

// Retrieve the user's birthdate
$birthdate = $user['bday']; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = mysqli_real_escape_string($connection, $_POST['fname']);
    $lname = mysqli_real_escape_string($connection, $_POST['lname']);
    $username = mysqli_real_escape_string($connection, $_POST['username']);
    $bday = mysqli_real_escape_string($connection, $_POST['birthdate']); 
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = $_POST['password']; 

    $updateQuery = "UPDATE webchronicles.users SET fname='$fname', lname='$lname', username='$username', email='$email'";

    // Includes birthdate in the update only if it is empty
    if ($birthdate === '0000-00-00' || empty($birthdate)) {
        $updateQuery .= ", bday='$bday'";
    }

    // Updates password only if a new password is entered
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $updateQuery .= ", password='$hashedPassword'";
    }

    $updateQuery .= " WHERE user_id='$user_id'";

    if (mysqli_query($connection, $updateQuery)) {
        echo "Your profile information has been updated successfully!";
        header('Location: editAccount.php');
        exit();
    } else {
        echo '<h4>' . 'There was an error updating your profile: ' . mysqli_error($connection) . '</h4>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save Profile</title>
    <link href="css/saveInfo.css" media="all" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<h1>Edit Profile</h1>
    <div class="edit-container">
        <div class="pfp">
            <img src="photos/pfp.png" alt="">
        </div>
        <form method="POST" action="">
            <div class="form-group">
                <label for="fname">First Name:</label>
                <input type="text" id="fname" name="fname" value="<?php echo htmlspecialchars($user['fname']); ?>" required>
            </div>
            <div class="form-group">
                <label for="lname">Last Name:</label>
                <input type="text" id="lname" name="lname" value="<?php echo htmlspecialchars($user['lname']); ?>" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <?php if ($birthdate === '0000-00-00' || empty($birthdate)): ?>
                <p class="bday-note">Note: After setting/saving your birthday once, you cannot change it again.</p>
            <?php endif; ?>
            <div class="form-group">
                <label for="birthdate">Birthday:</label>
                <input type="date" name="birthdate" id="birthdate" 
                    value="<?php echo htmlspecialchars($birthdate); ?>" 
                    <?php echo ($birthdate !== '0000-00-00' && !empty($birthdate)) ? 'disabled' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter new password if changing">
            </div>

        <div class="button-container">
            <button type="submit">Save Profile</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
