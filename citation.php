<?php
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

// Initialization
$title = '';
$author_first = '';
$author_last = '';
$author_full = '';
$edition = '';
$volume = '';
$publisher = '';
$doi = '';
$errorMessage = ''; 

// If form is submitted:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['search_title'])) {
        $searchTitle = $_POST['search_title'];
        
        // Fetch book details by title
        $query = "SELECT * FROM books WHERE title = ?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('s', $searchTitle);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $book = $result->fetch_assoc();
            // Pre-fill the form fields with retrieved data
            $title = $book['title'];
            $author_full = $book['author_full'];
            $author_first = $book['author_first']; 
            $author_last = $book['author_last'];
            $edition = $book['edition'];
            $volume = $book['volume'];
            $publisher = $book['publisher'];
            $doi = $book['doi'];
        } else {
            $errorMessage = "Book not found!"; // Store the error message
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citation</title>
    <link href="css/citation.css" media="all" rel="Stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="citation-generator">
        <h1>Citation Generator</h1>
        <form method="POST">
            <div class="form-group">
                <label for="search-title">Search for a book by title</label>
                <input type="text" id="search-title" name="search_title" placeholder="Search..." required>
                <button type="submit" class="search-button">Search</button>
            </div>
            <!-- Display error message if exists -->
        <?php if ($errorMessage): ?>
            <div class="error-message" style="color: red;">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>
            <div class="form-group">
                <label for="citation-style">Citation Style *</label>
                <select id="citation-style" required>
                    <option>APA 7th Edition</option>
                </select>
            </div>

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>">
            </div>

            <div class="form-group" id="author-container">
                <label>Author *</label>
                <div class="author-group">
                    <input type="text" placeholder="First Name" name="author_first" value="<?php echo htmlspecialchars($author_first); ?>" >
                    <input type="text" placeholder="Last Name" name="author_last" value="<?php echo htmlspecialchars($author_last); ?>" >
                    <i class="bi bi-plus-circle" id="addAuthor" onclick="addAuthor()"></i>
                    <p class="note">Note: If author uses a pen name and it does not display correctly, you can add their pen name on either name fields.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="edition">Edition</label>
                <input type="text" id="edition" name="edition" value="<?php echo htmlspecialchars($edition); ?>" >
            </div>

            <div class="form-group">
                <label for="volume">Volume Number</label>
                <input type="text" id="volume" name="volume" value="<?php echo htmlspecialchars($volume); ?>" >
            </div>

            <div class="form-group">
                <label for="publisher">Publisher</label>
                <input type="text" id="publisher" name="publisher" value="<?php echo htmlspecialchars($publisher); ?> " >
            </div>

            <div class="form-group">
                <label for="doi">DOI</label>
                <input type="text" id="doi" name="doi" value="<?php echo htmlspecialchars($doi); ?>" >
            </div>

            <div class="button-container">
                <button type="button" class="cite-button" onclick="showCitation()">Cite Source</button>
                <button type="button" class="cite-button" onclick="clearForm()">Clear</button>
            </div>
        </form>
    </section>

    <!-- Citation Popup -->
    <div id="citation-popup" class="citation-popup hidden">
        <div class="popup-content">
            <p><span class="close" onclick="closeCitation()" >&times;</span></p>
            <p class="label">Book</p>
            <h2 class="citation-title"><?php echo htmlspecialchars($title); ?></h2><br>
            <div class="citation-details">
                <p class="label">Citation</p>
                <p class="text" id="citation-output">
                    <?php 
                        // Set the author's name
                        $author_name = '';
                        // Determine author name based on input
                        if (empty($author_first || $author_last)) {
                            $author_name = $author_full;
                        } else{
                            // Extract the first letter of the first name
                            $author_first_initial = substr($author_first, 0, 1);
                            $author_name = "{$author_last}, {$author_first_initial}.";
                        }
                        // Output citation
                        echo htmlspecialchars("{$author_name} (" . date("Y") . "). {$title}. {$publisher}" . ($doi ? ". https://doi.org/{$doi}" : ""));
                    ?>
                </p>
                </p>
                <div class="popupbutton">
                    <button class="popup-button" onclick="editCitation()">Edit</button>
                    <button class="popup-button" onclick="copyCitation()">Copy</button><br>
                </div><br>

                <p class="label">Parenthetical</p>
                <div class="parenthetical-group">
                    <p id="popup-parenthetical">
                        <?php 
                        echo htmlspecialchars("({$author_name}, " . date("Y") . ")"); 
                        ?>
                    </p>
                    <i onclick="copyCitationParenthetical()" class="bi bi-copy"></i>
                </div><br>

                <p class="label">Narrative</p>
                <div class="narrative-group">
                    <p id="popup-narrative">
                        <?php 
                        echo htmlspecialchars("{$author_name} (" . date("Y") . ")"); 
                        ?>
                    </p>
                    <i onclick="copyCitationNarrative()" class="bi bi-copy"></i>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="js/citation.js"></script>
</body>
</html>
