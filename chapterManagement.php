<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

$bookId = isset($_GET['book_id']) ? $_GET['book_id'] : '';

// Saves book_id in the session if it's available in the URL
if ($bookId) {
    $_SESSION['book_id'] = $bookId;
}

// Uses the book_id from the session if it’s not present in the URL
$selectedBookId = isset($_GET['book_id']) ? $_GET['book_id'] : (isset($_SESSION['book_id']) ? $_SESSION['book_id'] : '');

// Fetches the chapter data for the selected book_id
$chapters = [];
$query = "
    SELECT c.chapter_id, c.book_id, c.chapter_num, c.chapter_title, c.chapter_file, b.title 
    FROM chapters c 
    JOIN books b ON c.book_id = b.book_id";

if ($selectedBookId) {
    $query .= " WHERE c.book_id = '" . mysqli_real_escape_string($connection, $selectedBookId) . "'";
}
$result = mysqli_query($connection, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $chapters[] = $row;
    }
} else {
    echo "Error: " . mysqli_error($connection);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebChronicles</title>
    <link href="css/fonts.css" media="all" rel="stylesheet" type="text/css">
    <link href="css/chapterManagement.css" media="all" rel="stylesheet" type="text/css">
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
                    <p class="text1">Chapter Management</p>
                    <div class="box1">
                        <div class="box2">
                        <button class="bttn-add" onclick="window.location.href='adminDashboard.php';">Go back</button>
                            <button class="bttn-add" onclick="openAddModal()">Add</button>
                        </div>
                    </div>
                </div>

                <div class="container2">
                    <table>
                        <thead>
                            <tr>
                                <th>Chapter ID</th>
                                <th>Book ID</th>
                                <th>Book Title</th>
                                <th>Chapter Number</th>
                                <th>Chapter Title</th>
                                <th>Chapter File</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($chapters)): ?>
                                <tr>
                                    <td colspan="8">No chapters available for this book.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($chapters as $chapter): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($chapter['chapter_id']); ?></td>
                                        <td><?php echo htmlspecialchars($chapter['book_id']); ?></td>
                                        <td><?php echo htmlspecialchars($chapter['title']); ?></td>
                                        <td><?php echo htmlspecialchars($chapter['chapter_num']); ?></td>
                                        <td><?php echo htmlspecialchars($chapter['chapter_title']); ?></td>
                                        <td>
                                            <?php
                                            $filePath = 'book_files/' . preg_replace('/[ ,]+/', '_', $chapter['title']) . '/' . basename($chapter['chapter_file']);
                                            ?>
                                            <button><a href="<?php echo htmlspecialchars($filePath); ?>" class="action">View</a></button>
                                        </td>
                                        <td>
                                        <button onclick="openEditModal(<?php echo htmlspecialchars($chapter['book_id']); ?>, <?php echo htmlspecialchars($chapter['chapter_id']); ?>, '<?php echo htmlspecialchars($chapter['chapter_num']); ?>', '<?php echo htmlspecialchars($chapter['chapter_title']); ?>')">Edit</button>
                                            <button onclick="openDeleteModal(<?php echo htmlspecialchars($chapter['chapter_id']); ?>)">Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Add Chapter Modal -->
        <div id="addModal" class="modal">
            <div class="modalContent">
                <h2>Add New Chapter</h2>
                <form id="addChapterForm" action="addChapter.php?book_id=<?php echo htmlspecialchars($selectedBookId); ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($selectedBookId); ?>">
                    <label for="chapter_num">Chapter Number:</label>
                    <input type="number" name="chapter_num" required>
                    
                    <label for="chapter_title">Chapter Title:</label>
                    <input type="text" name="chapter_title" required>
                    
                    <label for="chapter_file">Upload Chapter File (PDF only):</label>
                    <input type="file" name="chapter_file" accept="application/pdf" required>
                    
                    <button type="submit">Add Chapter</button>
                </form>
                <button class="close" onclick="closeAddModal()">Close</button>
            </div>
        </div>

        <!-- Edit Chapter Modal -->
        <div id="editModal" class="modal">
            <div class="modalContent">
                <h2>Edit a Chapter</h2>
                <form id="editChapterForm" method="POST" action="editChapter.php" enctype="multipart/form-data">
                    <input type="hidden" id="edit_book_id" name="book_id">
                    <input type="hidden" id="edit_chapter_id" name="chapter_id">
                    <label for="chapter_num">Chapter Number:</label>
                    <input type="number" id="edit_chapter_num" name="chapter_num" required>

                    <label for="chapter_title">Chapter Title:</label>
                    <input type="text" id="edit_chapter_title" name="chapter_title" required>

                    <label for="chapter_file">Upload Chapter (PDF):</label>
                    <input type="file" name="chapter_file" accept="application/pdf" required>

                    <button type="submit">Save Changes</button>
                    <button class="close" onclick="closeEditModal()">Close</button>
                </form>
            </div>
        </div>


        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="modal">
                <div class="modalContent">
                    <h2>Confirm Deletion</h2>
                    <p>Are you sure you want to delete this chapter?</p>
                    <div class="div-btn">
                        <button id="confirmDelete" class="confirm-btn">Yes, Delete</button>
                        <button onclick="closeDeleteModal()" class="confirm-btn">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

    <script>
    var selectedBookId = "<?php echo $selectedBookId; ?>";
    </script>

    <script src="js/chapterManagement.js"></script>
    
</body>
</html>
