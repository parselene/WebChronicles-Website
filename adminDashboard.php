<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/connection.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != '1') {
    header("Location: userLogIn.php");
    exit();
}

// Initialize variables
$search_query = isset($_GET['search']) ? mysqli_real_escape_string($connection, $_GET['search']) : '';
$books = [];
$genres = [];
$categories = [];
$action = null; 

// Reset the search if reset parameter is set
if (isset($_GET['reset'])) {
    $search_query = '';
}

// Fetch genres
$genre_query = "SELECT * FROM genres";
$genre_result = mysqli_query($connection, $genre_query);
if (!$genre_result) {
    error_log("Error fetching genres: " . mysqli_error($connection));
    die("Error fetching genres");
}
while ($genre_row = mysqli_fetch_assoc($genre_result)) {
    $genres[] = $genre_row;
}

// Fetch categories
$category_query = "SELECT * FROM categories";
$category_result = mysqli_query($connection, $category_query);
if (!$category_result) {
    error_log("Error fetching categories: " . mysqli_error($connection));
    die("Error fetching categories");
}
while ($category_row = mysqli_fetch_assoc($category_result)) {
    $categories[] = $category_row; 
}

// Fetch Books
$query = $search_query ? "
    SELECT * FROM books 
    WHERE title LIKE '%$search_query%' 
    OR author_first LIKE '%$search_query%' 
    OR author_last LIKE '%$search_query%' 
    OR author_full LIKE '%$search_query%'" : "SELECT * FROM books";

$result = mysqli_query($connection, $query);
if (!$result) {
    error_log("Error fetching books: " . mysqli_error($connection));
    die("Error fetching books");
}
while ($row = mysqli_fetch_assoc($result)) {
    $books[] = $row; 
}

// Handle Add/Edit Book
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }

    // Basic validation
    $requiredFields = ['title', 'author_full', 'summary', 'publication_date'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            die("Error: Missing required field: $field");
        }
    }

    // Escape and assign variables
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $author_full = mysqli_real_escape_string($connection, $_POST['author_full']);
    $author_first = mysqli_real_escape_string($connection, $_POST['author_first']);
    $author_last = mysqli_real_escape_string($connection, $_POST['author_last']);
    $summary = mysqli_real_escape_string($connection, $_POST['summary']);
    $publication_date = mysqli_real_escape_string($connection, $_POST['publication_date']);
    $edition = mysqli_real_escape_string($connection, $_POST['edition']);
    $volume = mysqli_real_escape_string($connection, $_POST['volume']);
    $publisher = mysqli_real_escape_string($connection, $_POST['publisher']);
    $doi = mysqli_real_escape_string($connection, $_POST['doi']);
    $warning = mysqli_real_escape_string($connection, $_POST['warning']);
    
    $book_image = $_FILES['book_image']['name'] ?? '';
    $selected_genres = $_POST['genres'] ?? [];
    $selected_category = isset($_POST['category']) ? intval($_POST['category']) : null;

    // Log incoming data
    error_log("Action: $action, Title: $title, Author: $author_full");

    if ($action === 'add') {
        // Handle file uploads
        if ($_FILES['book_image']['error'] === UPLOAD_ERR_OK) {
            $book_image = $_FILES['book_image']['name'];
            if (!move_uploaded_file($_FILES['book_image']['tmp_name'], 'photos/' . $book_image)) {
                error_log("File upload error: " . $_FILES['book_image']['error']);
                die("File upload error");
            }
        } else {
            die("No file uploaded or upload error");
        }
    
        // Prepare insert statement
        $stmt = $connection->prepare("INSERT INTO books (title, author_full, author_first, author_last, summary, publication_date, edition, volume, publisher, doi, warning, book_image) VALUES (?, ?, NULLIF(?, ''), NULLIF(?, ''), ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Bind parameters
        $stmt->bind_param("ssssssssssss", $title, $author_full, $author_first, $author_last, $summary, $publication_date, $edition, $volume, $publisher, $doi, $warning, $book_image);
        
        // Execute
        if (!$stmt->execute()) {
            error_log("Error adding book: " . $stmt->error);
            die("Error adding book");
        }
    
        $stmt->close();
        
        $book_id = mysqli_insert_id($connection); 

        // Insert genres into the junction table
        foreach ($selected_genres as $genre_id) {
            $genre_id = intval($genre_id);
            $genre_query = "INSERT INTO book_genres (book_id, genre_id) VALUES ($book_id, $genre_id)";
            if (!mysqli_query($connection, $genre_query)) {
                error_log("Error inserting genre: " . mysqli_error($connection));
                die("Error inserting genre");
            }
        }

        // Insert the selected category into the junction table
        if ($selected_category) {
            $category_query = "INSERT INTO book_category (book_id, category_id) VALUES ($book_id, $selected_category)";
            if (!mysqli_query($connection, $category_query)) {
                error_log("Error inserting category: " . mysqli_error($connection));
                die("Error inserting category");
            }
        }
    } elseif ($action === 'edit') {
        $book_id = intval($_POST['book_id']);

        // Move uploaded files to the designated directory if applicable
        if ($book_image && $_FILES['book_image']['error'] === UPLOAD_ERR_OK) {
            if (!move_uploaded_file($_FILES['book_image']['tmp_name'], 'photos/' . $book_image)) {
                error_log("File upload error: " . $_FILES['book_image']['error']);
                die("File upload error");
            }
        }

        // Prepare update statement
        $stmt = $connection->prepare("UPDATE books SET title=?, author_full=?, author_first=NULLIF(?, ''), author_last=NULLIF(?, ''), summary=?, publication_date=?, edition=?, volume=?, publisher=?, doi=?, warning=?, book_image=? WHERE book_id=?");
        $stmt->bind_param("ssssssssssssi", $title, $author_full, $author_first, $author_last, $summary, $publication_date, $edition, $volume, $publisher, $doi, $warning, $book_image, $book_id);

        // Execute update
        if (!$stmt->execute()) {
            error_log("Error updating book: " . $stmt->error);
            die("Error updating book");
        }

        // Clear existing genres and categories for the book
        $clear_genres_query = "DELETE FROM book_genres WHERE book_id = $book_id";
        if (!mysqli_query($connection, $clear_genres_query)) {
            error_log("Error clearing genres: " . mysqli_error($connection));
            die("Error clearing genres");
        }

        $clear_categories_query = "DELETE FROM book_category WHERE book_id = $book_id";
        if (!mysqli_query($connection, $clear_categories_query)) {
            error_log("Error clearing categories: " . mysqli_error($connection));
            die("Error clearing categories");
        }

        // Insert updated genres into the junction table
        foreach ($selected_genres as $genre_id) {
            $genre_id = intval($genre_id);
            $genre_query = "INSERT INTO book_genres (book_id, genre_id) VALUES ($book_id, $genre_id)";
            if (!mysqli_query($connection, $genre_query)) {
                error_log("Error inserting updated genre: " . mysqli_error($connection));
                die("Error inserting updated genre: " . mysqli_error($connection));
            }
        }

        // Insert the selected category into the junction table
        if ($selected_category) {
            $category_query = "INSERT INTO book_category (book_id, category_id) VALUES (?, ?)";
            $category_stmt = $connection->prepare($category_query);
            $category_stmt->bind_param("ii", $book_id, $selected_category);
            if (!$category_stmt->execute()) {
                error_log("Error inserting updated category: " . $category_stmt->error);
                die("Error inserting updated category: " . $category_stmt->error);
            }
            $category_stmt->close();
        }
    
    header("Location: adminDashboard.php");
    exit();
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
    <link href="css/adminDashboard.css" media="all" rel="stylesheet" type="text/css">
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
                        <p class="text1">Book Library</p>
                        <div class="searchBar">
                            <form method="GET" action="">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search..." />
                                <button class="submit" type="submit">Search</button>
                                <?php if ($search_query): ?>
                                    <a href="adminDashboard.php" style="text-decoration: none;">
                                        <button type="button">Reset</button>
                                    </a>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                    <div class="box2">
                        <button class="bttn add" onclick="openAddModal()">Add</button>
                    </div>
                </div>

                <div id="loadingIndicator" style="display: none;">Loading...</div>

                <div class="container2">
                    <?php 
                    if (!empty($books)) {
                        foreach ($books as $row) {
                            echo '<div class="box1">';
                            echo '<p class="text1">' . htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8') . '</p>';
                            echo '<p class="text2">by <span class="author-name">' . htmlspecialchars($row['author_full'] ?? '', ENT_QUOTES, 'UTF-8') . ' ' . '</span></p>';                          
                            echo '<button class="bttn view" data-id="' . $row['book_id'] . '" onclick="openDetailsModal(this)">View Details</button>';
                            echo '<button class="bttn edit" data-id="' . $row['book_id'] . '" onclick="openEditModal(this)">Edit</button>';
                            echo '<button class="bttn delete" data-id="' . $row['book_id'] . '" onclick="openDeleteModal(this)">Delete</button>';
                            echo '<button class="bttn chapters" data-id="' . $row['book_id'] . '" onclick="window.location.href=\'chapterManagement.php?book_id=' . $row['book_id'] . '\'">Chapters</button>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>No books found.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- Add Book Modal -->
        <div id="addModal" class="modal">
            <div class="modalContentAdd">
                <h2>Add New Book</h2>
                <div class="rectangle">
                    <form id="addBookForm" method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="<?php echo htmlspecialchars($book_id); ?>">
                        <label for="addTitle">Title:</label>
                        <input type="text" name="title" id="addTitle" required>
                        <br>
                        <label for="addAuthorFull">Author (Full Name):</label>
                        <input type="text" name="author_full" id="addAuthorFull" required>
                        <br>
                        <label for="addAuthorFirst">Author First Name:</label>
                        <input type="text" name="author_first" id="addAuthorFirst">
                        <br>
                        <label for="addAuthorLast">Author Last Name:</label>
                        <input type="text" name="author_last" id="addAuthorLast">
                        <br>
                        <label for="addSummary">Summary:</label>
                        <br>
                        <textarea name="summary" id="addSummary"></textarea>
                        <br>
                        <label for="addPublicationDate">Publication Date:</label>
                        <input type="date" name="publication_date" id="addPublicationDate">
                        <br>
                        <p>Categories:</p>
                        <select id="addCategory" name="category">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                        <?php endforeach; ?>
                        </select>
                        <br>
                        <p>Genres:</p><br>
                        <?php foreach ($genres as $genre): ?>
                            <input type="checkbox" name="genres[]" value="<?php echo $genre['genre_id']; ?>" id="genre_<?php echo $genre['genre_id']; ?>">
                            <label for="genre_<?php echo $genre['genre_id']; ?>"><?php echo htmlspecialchars($genre['genre_name']); ?></label><br>
                        <?php endforeach; ?>
                        <br>
                        <label for="addEdition">Edition:</label>
                        <input type="text" name="edition" id="addEdition">
                        <br>
                        <label for="addVolume">Volume:</label>
                        <input type="text" name="volume" id="addVolume">
                        <br>
                        <label for="addPublisher">Publisher:</label>
                        <input type="text" name="publisher" id="addPublisher">
                        <br>
                        <label for="addDoi">DOI:</label>
                        <input type="text" name="doi" id="addDoi">
                        <br>
                        <label for="addWarning">Warning:</label>
                        <input type="text" name="warning" id="addWarning">
                        <br>
                        <label for="addBookImage">Book Image:</label>
                        <input type="file" name="book_image" id="addBookImage" required>
                        <br>

                        <div class="button">
                            <button type="submit">Add Book</button>
                            <button type="button" onclick="closeAddModal()">Cancel</button>
                        </div>
                    </form>
                </div>
                
            </div>
        </div>

        <!-- Edit Book Modal -->
        <div id="editModal" class="modal">
            <div class="modalContentEdit">
                <h2>Edit Book</h2>
                <div class="rectangle">
                    <form id="editBookForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="book_id" id="editBookId">
                        
                        <label for="editTitle">Title:</label>
                        <input type="text" name="title" id="editTitle" required>
                        <br>
                        
                        <label for="editAuthorFull">Author (Full Name):</label>
                        <input type="text" name="author_full" id="editAuthorFull" required>
                        <br>
                        
                        <label for="editAuthorFirst">Author First Name:</label>
                        <input type="text" name="author_first" id="editAuthorFirst">
                        <br>
                        
                        <label for="editAuthorLast">Author Last Name:</label>
                        <input type="text" name="author_last" id="editAuthorLast">
                        <br>
                        
                        <label for="editSummary">Summary:</label>
                        <br>
                        <textarea name="summary" id="editSummary"></textarea>
                        <br>
                        
                        <label for="editPublicationDate">Publication Date:</label>
                        <input type="date" name="publication_date" id="editPublicationDate">
                        <br>
                        
                        <p>Categories:</p>
                        <select id="editCategory" name="category">
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <br>

                        <p>Genres:</p>
                        <?php foreach ($genres as $genre): ?>
                            <input type="checkbox" name="genres[]" value="<?php echo $genre['genre_id']; ?>" id="edit_genre_<?php echo $genre['genre_id']; ?>">
                            <label for="edit_genre_<?php echo $genre['genre_id']; ?>"><?php echo htmlspecialchars($genre['genre_name']); ?></label><br>
                        <?php endforeach; ?>
                        <br>
                        
                        <label for="editEdition">Edition:</label>
                        <input type="text" name="edition" id="editEdition">
                        <br>
                        
                        <label for="editVolume">Volume:</label>
                        <input type="text" name="volume" id="editVolume">
                        <br>
                        
                        <label for="editPublisher">Publisher:</label>
                        <input type="text" name="publisher" id="editPublisher">
                        <br>
                        
                        <label for="editDoi">DOI:</label>
                        <input type="text" name="doi" id="editDoi">
                        <br>
                        
                        <label for="editWarning">Warning:</label>
                        <input type="text" name="warning" id="editWarning">
                        <br> 
                        
                        <p>Current Book Image:</p>
                        <img id="editBookImageDisplay" src="" alt="Book Image" style="max-width: 100%; height: auto;">
                        <br>
                        
                        <label for="editBookImageUpload">Upload New Book Image:</label>
                        <input type="file" name="book_image" id="editBookImageUpload">
                        <br>
                        
                        <div class="button">
                            <button type="submit">Update Book</button>
                            <button type="button" onclick="closeEditModal()">Cancel</button>
                        </div>
                    </form> 
                </div>
            </div>
        </div>

        <!-- Book Details Modal -->
        <div id="detailsModal" class="modal">
            <div class="details">
                <div class="box1">
                    <span class="close" onclick="closeDetailsModal()">&times;</span>
                </div>
                <div class="box3">
                    <img id="viewBookImage" class="img" src="" alt="Book Cover" style="max-width: 100%; height: auto;">
                </div>
                <div class="box2">
                    <p><strong>Title:</strong> <span id="viewTitle"></span></p>
                    <p><strong>Author:</strong> <span id="viewAuthor"></span></p>
                    <p><strong>Summary:</strong> <span id="viewSummary"></span></p>
                    <p><strong>Publication Date:</strong> <span id="viewPublicationDate"></span></p>
                    <p><strong>Edition:</strong> <span id="viewEdition"></span></p>
                    <p><strong>Volume:</strong> <span id="viewVolume"></span></p>
                    <p><strong>Publisher:</strong> <span id="viewPublisher"></span></p>
                    <p><strong>DOI:</strong> <span id="viewDoi"></span></p>
                    <p><strong>Category:</strong> <span id="viewCategory"></span></p>
                    <p><strong>Genre:</strong> <span id="viewGenre"></span></p>
                    <p><strong>Warning:</strong> <span id="viewWarning"></span></p>
                </div>
                
                <div class="box4">
                    <button onclick="closeDetailsModal()">Close</button>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="modal">
            <div class="modalContent">
                <h2>Are you sure you want to delete this book?</h2>
                <div class="container">
                    <button id="confirmDelete">Yes, Delete Book</button>
                    <button type="button" onclick="closeDeleteModal()">Cancel</button>
                </div>
                
            </div>
        </div>
    </div>
    
    <script src="js/addBook_modal.js"></script>
    <script src="js/editBook_modal.js"></script>
    <script src="js/viewBook.js"></script>
    <script src="js/deleteBook.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</body>
</html>
