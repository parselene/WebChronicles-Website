<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

$users = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['search'])) {
    $searchUser = '%' . trim(htmlspecialchars($_POST['search'])) . '%';

    // Search by fname, lname, or username
    $stmt = $connection->prepare("SELECT * FROM users WHERE (fname LIKE ? OR lname LIKE ? OR username LIKE ?) AND user_type = 0");
    $stmt->bind_param("sss", $searchUser, $searchUser, $searchUser);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Retrieve all users if no search term is provided
    $stmt = $connection->prepare("SELECT * FROM users WHERE user_type = 0");
    $stmt->execute();
    $result = $stmt->get_result();
}

// Fetch the results
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebChronicles</title>
    <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
    <link href="css/userManagement.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="page1" id="home">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbarContainer1">
                <img src="photos/logo.png" alt="WebChronicles Logo">
                <p class="admindb">ADMIN DASHBOARD</p>
            </div>
            <div class="navbarContainer2">
                <ul class="navLinks">
                    <li><a href="adminDashboard.php">Home</a></li>
                    <li><a href="userManagement.php">User Management</a></li>
                    <li><a href="logOut.php">Log Out</a></li>
                </ul>
                <div class="hamburger" onclick="toggleMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>

        <section>
            <div class="rectangle">
                <div class="container1">
                    <div class="box1">
                      <p class="text1">User Management</p>
                      <div class="searchBar">
                        <form method="POST" action="userManagement.php">
                          <input type="text" name="search" placeholder="Search...">
                          <button class="search-btn" type="submit">Search</button>
                        </form>
                      </div>
                    </div>
                </div>

                <div class="container2">
                    <table>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Bday</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th colspan="2">Actions</th>
                        </tr>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['fname']); ?></td>
                                    <td><?php echo htmlspecialchars($user['lname']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['bday']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>********</td> 
                                    <td>
                                        <button onclick="openEditModal(<?php echo htmlspecialchars($user['user_id']); ?>)">Edit</button>
                                        <button onclick="openDeleteModal(<?php echo htmlspecialchars($user['user_id']); ?>)">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">No users found</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="modal">
            <div class="modalContent">
                <h2>Confirm Deletion</h2>
                <p>Are you sure you want to delete this user?</p>
                <div class="modal-btn">
                    <button id="confirmDelete" class="confirm-btn">Yes, Delete</button>
                    <button onclick="closeDeleteModal()" class="confirm-btn">Cancel</button>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="editModal" class="modal">
            <div class="modalContent">
                <h2>Edit User Information</h2>
                <form id="editUserForm" method="POST" action="editUser.php">
                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['user_id']); ?>">
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="fname" value="<?php echo htmlspecialchars($user['fname']); ?>">

                    <label for="lname">Last Name</label>
                    <input type="text" id="lname" name="lname" value="<?php echo htmlspecialchars($user['lname']); ?>">

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">

                    <label for="bday">Birthday</label>
                    <input type="date" id="bday" name="bday" value="<?php echo htmlspecialchars($user['bday']); ?>">

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" value="">
                    
                    <div class="modal-btn">
                        <button type="submit">Save Changes</button>
                        <button type="button" onclick="closeEditModal()">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/userManagement.js"></script>
</body>
</html>
