<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] == '1') {
    header("Location: userLogIn.php");
    exit();
}


// Include database connection
// require_once 'config/connection.php';
try {
    $host = '127.0.0.1';
    $db = 'webchronicles';
    $user = 'root';
    $pass = '';

    $connect = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the database connection was successful
if (!isset($connect)) {
    die("Database connection failed.");
}

// Check if the form has been submitted with rating data
if (isset($_POST["rating_data"])) {
    // Debugging output
    error_log("Rating data: " . $_POST["rating_data"]);
    error_log("User review: " . $_POST["user_review"]);
    error_log("Book ID: " . $_POST["book_id"]);

    // Ensure user_id is set in the session
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["error" => "User not logged in."]);
        exit;
    }

    // Prepare data for insertion
    $data = [
        ':user_id'      => $_SESSION['user_id'],
        ':user_rating'  => $_POST["rating_data"],
        ':user_review'  => $_POST["user_review"],
        ':review_date'  => date('Y-m-d H:i:s'),
        ':book_id'      => $_POST["book_id"]
    ];

    // Insert query
    $query = "
    INSERT INTO review_table 
    (user_id, user_rating, user_review, review_date, book_id) 
    VALUES (:user_id, :user_rating, :user_review, :review_date, :book_id)
    ";

    // Prepare and execute the statement
    $statement = $connect->prepare($query);
    
    $statement->execute($data);

    // Always return a success message
    echo json_encode(["success" => "Your Review & Rating Successfully Submitted"]);
}

// Check if the action to get reviews and ratings is set
if (isset($_POST["action"]) && isset($_POST["book_id"])) {
    $book_id = $_POST["book_id"];

    $average_rating = 0;
    $total_review = 0;
    $five_star_review = 0;
    $four_star_review = 0;
    $three_star_review = 0;
    $two_star_review = 0;
    $one_star_review = 0;
    $total_user_rating = 0;
    $review_content = [];

    // Fetch reviews for the specific book
    $query = "
    SELECT * FROM review_table 
    WHERE book_id = :book_id 
    ORDER BY review_id DESC
    ";

    // Prepare and execute the statement
    $statement = $connect->prepare($query);
    $statement->execute([':book_id' => $book_id]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    foreach ($result as $row) {
        $review_content[] = [
            'user_id'      => $row["user_id"],
            'user_review'  => $row["user_review"],
            'user_rating'  => $row["user_rating"],
            'review_date'  => date('l jS, F Y h:i:s A', $row["review_date"])
        ];
        
        $total_review++;
        $total_user_rating += $row["user_rating"];
    }

    // Calculate average rating
    if ($total_review > 0) {
        $average_rating = $total_user_rating / $total_review;
    }
}
?>
