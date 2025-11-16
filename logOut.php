<?php
session_start();


$_SESSION = array();

session_destroy();

header("Location: userLogIn.php");
exit();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WebChronicles</title>
  <link href="css/logOut.css" media="all" rel="Stylesheet" type="text/css">

</head>
<body>
<?php include 'navbar.php'; ?>
    <div class="container1">
      <div class="adminOrUser">
      <div class="text">Are you sure you want to log out?</div>
        <a href="index.php" class="bttn" >Log Out</a>
      </div>
    </div>
  </div>
</body>
</html>