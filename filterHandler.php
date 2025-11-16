<?php 
require_once 'config/connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}

// Get the user's birthdate
$user_id = $_SESSION['user_id'];
$stmt = $connection->prepare("SELECT bday FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_query = $stmt->get_result();
$user_row = $user_query->fetch_assoc();

// Ensure the birthdate exists
if (!$user_row || empty($user_row['bday'])) {
    echo json_encode(['error' => 'Error fetching birthdate.']);
    exit();
}

// Calculate the user's age
$bday = new DateTime($user_row['bday']);
$currentDate = new DateTime();
$age = $currentDate->diff($bday)->y;

// Handle filter submission
$selected_author = isset($_POST['author']) ? $_POST['author'] : '';
$selected_category = isset($_POST['category']) ? $_POST['category'] : '';
$selected_genre = isset($_POST['genre']) ? $_POST['genre'] : '';
$selected_year = isset($_POST['year']) ? $_POST['year'] : '';

// Start building the filter query
$filter_query = "SELECT * FROM books WHERE 1=1";
$params = [];
$types = "";

// Add filters only if they are selected
if ($age < 18) {
    $filter_query .= " AND warning != 'R18'";
}

if ($selected_author) {
    $filter_query .= " AND author_full = ?";
    $params[] = $selected_author;
    $types .= "s"; 
}

if ($selected_category) {
    $filter_query .= " AND book_id IN (SELECT book_id FROM book_category WHERE category_id = ?)";
    $params[] = (int)$selected_category;
    $types .= "i"; 
}

if ($selected_genre) {
    $filter_query .= " AND book_id IN (SELECT book_id FROM book_genres WHERE genre_id = ?)";
    $params[] = (int)$selected_genre;
    $types .= "i";
}

if ($selected_year) {
    $filter_query .= " AND YEAR(date_added) = ?";
    $params[] = (int)$selected_year;
    $types .= "i";
}

// Prepare the final statement
$stmt = $connection->prepare($filter_query);

// Bind parameters dynamically if there are any
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$filter_result = $stmt->get_result();

// Return the result as an array
$books = [];
while ($row = $filter_result->fetch_assoc()) {
    $books[] = $row;
}

// Set the header for JSON response
header('Content-Type: application/json');

$jsonResponse = json_encode($books);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['error' => 'JSON encode error: ' . json_last_error_msg()]);
    exit();
}

echo $jsonResponse;
exit();
?>



