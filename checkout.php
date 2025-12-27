

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        .checkout-container { max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; font-family: Arial; }
        .btn { background: #333; color: #fff; padding: 10px 20px; border: none; cursor: pointer; width: 100%; }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h2>Complete Your Order</h2>
        <p>Total Amount: <strong><?php echo number_format($cart_total, 2); ?> JD</strong></p>
        
        <form method="POST">
            <label>Payment Method:</label><br><br>
            <input type="radio" name="payment_method" value="Cash" checked> Cash on Delivery<br>
            <input type="radio" name="payment_method" value="Credit Card"> Credit Card<br><br>
            
            <button type="submit" name="place_order" class="btn">Confirm Order</button>
        </form>
    </div>
</body>
</html>