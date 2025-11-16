<?php
session_start();
require 'config/connection.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = $_POST['username'];
  $password = $_POST['password'];

  $stmt = $connection->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  
  if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();
      
      // Use password_verify to check if the entered password matches the hashed password
      if (password_verify($password, $user['password'])) {
          $_SESSION['user_id'] = $user['user_id'];
          $_SESSION['username'] = $user['username']; 
          $_SESSION['user_type'] = $user['user_type'];
          
          if ($user['user_type'] == 1) {
              header("Location: adminDashboard.php"); 
          } else {
              header("Location: userHomePage.php");
          }
          exit();
      } else {
          $error = 'Invalid username or password.';
      }
  } else {
      $error = 'Invalid username or password.';
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WebChronicles</title>
  <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
  <link href="css/userLogIn.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
      <div class="x">
        <a href="index.php"><span class="close">&times;</span></a>
      </div>
      <div class="box1">
        <form id="signInForm" method="POST" action="userLogIn.php">
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" required>
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required>

          <?php if (!empty($error)): ?>
              <p class="error" id="errorMessage"><?php echo $error; ?></p>
          <?php endif; ?>

          <div class="box2">
            <button type="submit" class="bttn">Log In</button>
          </div>  
        </form>
      </div>
      <div class="alternative">
        <p>Don't have an account? <a href="userSignUp.php">Sign Up</a></p>
      </div>
    </div>
    <script src="js/userLogIn.js"></script>
</body>
</html>
