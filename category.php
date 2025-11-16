<?php
require_once 'config/connection.php';

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($connection, "SELECT bday FROM users WHERE user_id = '$user_id'");
$user_row = mysqli_fetch_assoc($user_query);
if (!$user_row || empty($user_row['bday'])) {
    echo "Error fetching birthdate.";
    exit();
}

$bday = new DateTime($user_row['bday']);
$currentDate = new DateTime();
$age = $currentDate->diff($bday)->y;


$category_query = mysqli_query($connection, "SELECT * FROM categories");
$genres_query = mysqli_query($connection, "SELECT * FROM genres");
$author_query = mysqli_query($connection, "SELECT DISTINCT author_full FROM books WHERE author_full IS NOT NULL");
$year_query = mysqli_query($connection, "SELECT DISTINCT YEAR(date_added) AS year FROM books ORDER BY year DESC");

$selected_author = isset($_POST['author']) ? $_POST['author'] : '';
$selected_category = isset($_POST['category']) ? $_POST['category'] : '';
$selected_genre = isset($_POST['genre']) ? $_POST['genre'] : '';
$selected_year = isset($_POST['year']) ? $_POST['year'] : '';

$filter_query = "SELECT * FROM books WHERE 1=1";

$filter_result = mysqli_query($connection, $filter_query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Category</title>
    <link href="css/fonts.css" rel="stylesheet" type="text/css">
    <link href="css/category.css" rel="stylesheet" type="text/css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section>
        <div class="quick-filter">
            <h6>Quick Filter:</h6>
            <form method="POST" action="">
                <div class="filter-items">
                    <select name="author" class="filter-dropdown">
                        <option value="">Author</option>
                        <?php while ($author = mysqli_fetch_assoc($author_query)): ?>
                            <option value="<?php echo htmlspecialchars($author['author_full']); ?>" <?php echo ($selected_author == htmlspecialchars($author['author_full'])) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($author['author_full']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <select name="category" class="filter-dropdown">
                        <option value="">Category</option>
                        <?php while ($category = mysqli_fetch_assoc($category_query)): ?>
                            <option value="<?php echo $category['category_id']; ?>" <?php echo ($selected_category == $category['category_id']) ? 'selected' : ''; ?>>
                                <?php echo $category['category_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <select name="genre" class="filter-dropdown">
                        <option value="">Genre</option>
                        <?php while ($genre = mysqli_fetch_assoc($genres_query)): ?>
                            <option value="<?php echo $genre['genre_id']; ?>" <?php echo ($selected_genre == $genre['genre_id']) ? 'selected' : ''; ?>>
                                <?php echo $genre['genre_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <select name="year" class="filter-dropdown">
                        <option value="">Date of Addition</option>
                        <?php while ($year = mysqli_fetch_assoc($year_query)): ?>
                            <option value="<?php echo $year['year']; ?>" <?php echo ($selected_year == $year['year']) ? 'selected' : ''; ?>>
                                <?php echo $year['year']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <button type="submit" class="filter-button">Filter</button>
                    <button type="button" id="clear-button" style="display: none;">Clear Filters</button>

                </div>
            </form>
        </div>
    </section>

    <section>
        <div id="filter-result" class="books-section" style="display: <?php echo (mysqli_num_rows($filter_result) > 0) ? 'block' : 'none'; ?>;">
            <h1>Filter Result</h1>
            <div class="rectangle"></div>
            <div class="books-container" id="books-container">
                <?php 

                if (mysqli_num_rows($filter_result) > 0) {
                    while ($row = mysqli_fetch_assoc($filter_result)) {
                        echo '<div class="book-item">';
                        echo '<a href="bookDetails.php?book_id=' . $row['book_id'] . '">';
                        echo '<img class="img" src="photos/' . $row['book_image'] . '" alt="' . htmlspecialchars($row['title']) . ' cover">';
                        echo '<h2 class="title">' . htmlspecialchars($row['title']) . '</h2>';
                        echo '<h3 class="author">' . htmlspecialchars($row['author_full']) . '</h3>';
                        echo '</a>';            
                        echo '</div>';
                    }
                } else {
                    echo "<p>No books available based on the selected filters.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <section>
        <h1> New Arrivals </h1>
        <div class="books-section">
            <div class="rectangle"></div>
            <div class="books-container">
                <?php 
                    // query for age restriction
                    if ($age >= 18) {
                        $recent_query = mysqli_query($connection, "SELECT * FROM books ORDER BY date_added DESC");
                    } else {
                        $recent_query = mysqli_query($connection, "SELECT * FROM books WHERE warning != 'R18' ORDER BY date_added DESC");
                    }
                    // display
                    if (mysqli_num_rows($recent_query) > 0) {
                        while ($row = mysqli_fetch_assoc($recent_query)) {
                            echo '<div class="book-item">';
                            echo '<a href="bookDetails.php?book_id=' . $row['book_id'] . '">';
                            echo '<img class="img" src="photos/' . $row['book_image'] . '" alt="' . $row['title'] . ' cover">';
                            echo '<h2 class="title">' . $row['title'] . '</h2>';
                            echo '<h3 class="author">' . $row['author_full'] . '</h3>';
                            echo '</a>';            
                            echo '</div>';
                        }
                    } else {
                        echo "<p>No books available.</p>";
                    }
                ?>
            </div>
        </div>
    </section>

   

    <?php include 'footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
    <script src="js/category.js"></script>
</body>
</html>
