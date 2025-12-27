
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | Anon Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; padding: 40px; }
        .cart-container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .product-img { width: 60px; border-radius: 5px; }
        .total-section { text-align: right; padding: 20px; font-size: 20px; font-weight: bold; }
        .btn-delete { color: #ff4b2b; cursor: pointer; border: none; background: none; }
        .btn-checkout { background: #333; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none; float: right; }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>Shopping Cart</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>

    
    <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
</div>

</body>
</html>