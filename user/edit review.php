<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_review'])) {
    $review_id = intval($_POST['review_id']);
    $review_text = mysqli_real_escape_string($con, $_POST['review_text']);
    
    $query = "UPDATE reviews SET review_text='$review_text' WHERE id=$review_id AND user_id=$user_id";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Review updated successfully'); window.location.href='browse.php';</script>";
    } else {
        echo "<script>alert('Error updating review'); window.location.href='browse.php';</script>";
    }
} else {
    // If accessed directly without POST
    header('Location: browse.php');
}
?>
