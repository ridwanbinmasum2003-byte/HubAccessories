<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_review'])) {
    $review_id = intval($_POST['review_id']);
    
    $query = "DELETE FROM reviews WHERE id=$review_id AND user_id=$user_id";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Review deleted successfully'); window.location.href='browse.php';</script>";
    } else {
        echo "<script>alert('Error deleting review'); window.location.href='browse.php';</script>";
    }
} else {
    // If accessed directly without POST
    header('Location: browse.php');
}
?>
