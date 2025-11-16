<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
  <link href="css/navbar.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
    
<div class="page1" id="home">
    <!-- Navbar -->
    <nav class="navbar">
    <div class="navbarContainer1">
      <!-- Logo -->
      <img src="photos/logo.png" alt="WebChronicles Logo">
      <!-- Search Bar -->
      <form action="userHomePage.php" method="GET">
        <div class="searchBar">
          <input type="text" name="search_query" placeholder="Search...">
        </div>
      </form>
    </div>
    <div class="navbarContainer2">
      <!-- Navigation Links -->
      <ul class="navLinks">
        <li><a href="userHomepage.php">Home</a></li>
        <li><a href="library.php">Library</a></li>
        <li><a href="category.php">Category</a></li>
        <li><a href="citation.php">Citation</a></li>
      </ul>
      
      <!-- Hamburger Icon -->
      <div class="hamburger" id="openModalBtn">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </div>
    </div>
    </nav>

    <!-- The Modal -->
    <div id="authModal" class="modal">
      <div class="modalContent">
          <div class="container1">
          <img class="userProfile" src="photos/profile.png" alt="User Profile">
          <p class="userName"><?php echo htmlspecialchars($username); ?></p> 
        </div>
        <div>
          <li class="nav-functions"><a href="userHomepage.php">Home</a></li>
          <li class="nav-functions"><a href="library.php">Library</a></li>
          <li class="nav-functions"><a href="category.php">Category</a></li>
          <li class="nav-functions"><a href="citation.php">Citation</a></li>
          <li class="edit" ><a href="editAccount.php">Edit Profile</a></li>
          <ul class="settings">
            <li class="dropdown">
              <a href="#" class="dropdown-toggle">Settings<span class="arrow">▼</span></a>
              <ul class="dropdownMenu">
                <div class="toggle-container">
                  <li class="darkMode">DARK MODE</li>
                  <li>
                    <label class="switch">
                      <input type="checkbox" id="toggleSwitch">
                      <span class="slider round"></span>
                    </label>
                  </li>
                </div>
              </ul>
            </li>
          </ul>
          <li class="logOut" ><a href="logOut.php">Log Out</a></li>
        </div>
      </div>
    </div>
  <script src="js/navbar.js"></script>
</body>
</html>
