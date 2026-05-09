<?php
session_start();
include '../includes/config.php';

$category_filter = isset($_GET['category']) ? $_GET['category'] : null;

$query = "SELECT * FROM products";
if ($category_filter) {
    $query .= " WHERE category_id = " . ($category_filter == 'computer' ? 1 : 2);
}
$result = mysqli_query($con, $query);

// Handle rating submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user'])) {
    $product_id = $_POST['product_id'];
    $rating = intval($_POST['rating']);
    $user_id = $_SESSION['user'];

    // Check if the user has already rated the product
    $check = mysqli_query($con, "SELECT * FROM ratings WHERE user_id=$user_id AND product_id=$product_id");
    if (mysqli_num_rows($check) > 0) {
        // If already rated, update the rating
        mysqli_query($con, "UPDATE ratings SET rating=$rating WHERE user_id=$user_id AND product_id=$product_id");
    } else {
        // If not rated before, insert new rating
        mysqli_query($con, "INSERT INTO ratings (user_id, product_id, rating) VALUES ($user_id, $product_id, $rating)");
    }
    echo "<script>alert('Rating submitted successfully');</script>";
}

// Handle review actions logic moved to add review.php
?>

<!DOCTYPE html>

<html>
<head>
    <title>Browse Products</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .nav-links {
            margin-bottom: 20px;
        }

```
    .nav-links a {
        margin-right: 15px;
        font-weight: bold;
    }

    .product-card {
        background: #fff;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .product-card h3 {
        margin-top: 0;
    }

    .product-card a {
        background: #3498db;
        color: white;
        padding: 6px 10px;
        text-decoration: none;
        border-radius: 4px;
    }

    .product-card a:hover {
        background: #2980b9;
    }

    .rating {
        color: #f39c12;
        font-weight: bold;
    }

    .rating-form input {
        width: 30px;
        padding: 5px;
    }

    .review-section {
        margin-top: 15px;
        border-top: 1px solid #eee;
        padding-top: 10px;
    }
    .review-text {
        background: #f9f9f9;
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 10px;
    }
    .review-actions form {
        display: inline;
    }
    .btn-edit {
        background: #f39c12;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
    }
    .btn-delete {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
    }
    textarea {
        width: 100%;
        height: 60px;
        margin-bottom: 10px;
        padding: 5px;
    }
</style>
```

</head>
<body>

<h2>Browse Products</h2>

<div class="nav-links">
    <a href="?category=computer">Computer Parts</a> | 
    <a href="?category=misc">Miscellaneous</a> | 
    <a href="cart.php">View Cart</a> | 
    <a href="logout.php">Logout</a>
</div>

<?php while ($row = mysqli_fetch_assoc($result)) { 
    // Fetch average rating for each product
    $product_id = $row['id'];
    $avg_query = mysqli_query($con, "SELECT AVG(rating) AS avg_rating FROM ratings WHERE product_id = $product_id");
    $avg = mysqli_fetch_assoc($avg_query);
    $avg_rating = round($avg['avg_rating'], 1); // rounded to 1 decimal place
?>

```
<div class="product-card">
    <h3><?= htmlspecialchars($row['name']) ?> - $<?= $row['price'] ?></h3>
    <p><?= htmlspecialchars($row['description']) ?></p>

    <!-- Display the average rating -->
    <p class="rating">Average Rating: <?= $avg_rating ?> / 5</p>

    <!-- Rating Form -->
    <?php if (isset($_SESSION['user'])): ?>
        <form class="rating-form" method="POST">
            <label for="rating">Rate this product:</label>
            <input type="number" name="rating" min="1" max="5" required>
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <button type="submit">Submit Rating</button>
        </form>
    <?php else: ?>
        <p><a href="user/login.php">Login</a> to rate this product.</p>
    <?php endif; ?>

    <!-- Review Section -->
    <div class="review-section">
        <h4>My Review</h4>
        <?php
        if (isset($_SESSION['user'])) {
            $user_id = $_SESSION['user'];
            $review_query = mysqli_query($con, "SELECT * FROM reviews WHERE user_id=$user_id AND product_id=$product_id");
            $review = mysqli_fetch_assoc($review_query);

            if ($review) {
                // Existing review: Show text and Edit/Delete buttons
                ?>
                <div class="review-text">
                    <?= nl2br(htmlspecialchars($review['review_text'])) ?>
                    <br><small>Posted on: <?= $review['created_at'] ?></small>
                </div>
                
                <!-- Edit Form (Hidden by default, simplistic approach: verify requirement 'Edit review') -->
                <!-- For simplicity in this single-page app, we will show a form pre-filled to edit -->
                <form method="POST" action="edit review.php" style="margin-bottom: 10px;">
                    <textarea name="review_text" required><?= htmlspecialchars($review['review_text']) ?></textarea>
                    <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                    <button type="submit" name="edit_review" class="btn-edit">Update Review</button>
                </form>
                <form method="POST" action="delete review.php" style="display:inline;">
                    <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                    <button type="submit" name="delete_review" class="btn-delete" onclick="return confirm('Are you sure?')">Delete Review</button>
                </form>
                <?php
            } else {
                // No review: Show Submit form
                ?>
                <form method="POST" action="add review.php">
                    <textarea name="review_text" placeholder="Write your review here..." required></textarea>
                    <input type="hidden" name="product_id" value="<?= $product_id ?>">
                    <button type="submit" name="submit_review">Submit Review</button>
                </form>
                <?php
            }
        } else {
            echo "<p><a href='login.php'>Login</a> to write a review.</p>";
        }
        ?>
    </div>

    <a href="cart.php?action=add&id=<?= $row['id'] ?>">Add to Cart</a>
    
</div>
```

<?php } ?>

</body>
</html> 
