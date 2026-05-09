<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Submit Review
    if (isset($_POST['submit_review'])) {
        $product_id = intval($_POST['product_id']);
        $review_text = mysqli_real_escape_string($con, $_POST['review_text']);
        
        $query = "INSERT INTO reviews (user_id, product_id, review_text) VALUES ($user_id, $product_id, '$review_text')";
        if (mysqli_query($con, $query)) {
            echo "<script>alert('Review submitted successfully'); window.location.href='browse.php';</script>";
        } else {
            echo "<script>alert('Error submitting review'); window.location.href='browse.php';</script>";
        }
    }
    



} else {
    // If accessed directly without POST
    header('Location: browse.php');
}
?>
