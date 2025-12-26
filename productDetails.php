<?php
session_start();
require_once "./connect.php"; 
$db = new Database();
$conn = $db->conn;

if (isset($_GET['id'])) {
    $p_id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE Product_id = $p_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    echo "<img src='" . $product['image'] . "' style='width:300px; border-radius:10px;'><br>";
        
        echo "<b>Description:</b> " . $product['description'] . "<br>";
        echo "<b>Price:</b> " . $product['price'] . " JD<br>";
        echo "<b>Date:</b> " . $product['created_at'] . "<br>";


    } 
} else {
    echo" Not Found";
    exit;
}
?>

<?php
$can_review = false;

if (isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    $p_id = intval($_GET['id']); 

    $check_query = "SELECT order_items.product_id 
                    FROM order_items 
                    JOIN orders ON order_items.order_id = orders.order_id 
                    WHERE orders.user_id = $u_id 
                    AND order_items.product_id = $p_id 
                    AND orders.order_status = 'delivered'"; 
    $check_result = $conn->query($check_query);

    if ($check_result && $check_result->num_rows > 0) {
        $can_review = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <div class="add-feedback-section">
    <?php if ($can_review): ?>
        <h4>Leave a Review</h4>
        <form method="POST" action="productDetails.php?id=<?= $p_id ?>">
            <textarea name="user_comment" placeholder="Share your experience with this product..." required></textarea>
            <button type="submit" name="submit_feedback">Submit Feedback</button>
        </form>
    <?php elseif (isset($_SESSION['user_id'])): ?>
        <div style="background: #fff3cd; padding: 15px; border-radius: 5px;">
            ⚠️ Only customers who have purchased this product can leave a review.
        </div>
    <?php else: ?>
        <p><a href="products.php">product</a> to leave a review.</p>
    <?php endif; ?>
</div>
</div> 
</body>
</html>