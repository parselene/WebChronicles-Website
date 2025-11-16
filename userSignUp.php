<?php
require 'config/connection.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username exists
        $stmt = $connection->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Username already exists. Please choose another one.';
        } else {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user with hashed password
            $stmt = $connection->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashedPassword);

            if ($stmt->execute()) {
                echo "<script>alert('User registered successfully!');</script>";
                header("Location: userLogIn.php");
                exit();
            } else {
                $error = 'Error: ' . $stmt->error;
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WebChronicles - Sign Up</title>
  <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
  <link href="css/userSignUp.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
    <!-- container -->
    <div class="container">
      <div class="x">
        <a href="index.php"><span class="close">&times;</span></a>
      </div>
      <div class="box1">
        <form id="signUpForm" method="POST" action="userSignUp.php">
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" required>
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required>
          <label for="confirm_password">Confirm Password:</label>
          <input type="password" id="confirm_password" name="confirm_password" required>

          <?php if (!empty($error)): ?>
              <p class="error" id="errorMessage"><?php echo $error; ?></p>
          <?php endif; ?>
          
          <div class="box2">
            <button type="submit" class="bttn">Sign Up</button>
          </div>  
        </form>
      </div>
    </div>
</body>
</html>
