<?php
session_start();
require_once "./connect.php";
$db=new Database();
$conn=$db->conn;

$sql = "SELECT product_id, name, price, image FROM products WHERE status = 'active'"; 
$result = $conn->query($sql);




?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 20px;
      /* تم إزالة display: flex من هنا لترتيب العناصر عمودياً */
    }

    /* إضافة تنسيق حاوية المنتجات */
    .products-container {
      display: grid;
      /* هذا السطر يجعل الصف يحتوي على أكثر من منتج حسب عرض الشاشة */
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
      gap: 25px; /* المسافة بين البطاقات */
      max-width: 1200px;
      margin: 0 auto; /* لتوسيط الحاوية في منتصف الصفحة */
      padding: 20px 0;
    }

    .card {
      /* حذفنا العرض الثابت width: 320px ليكون متجاوباً مع الـ Grid */
      width: 100%; 
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      transition: transform 0.2s ease;
    }

    /* ... باقي كود التنسيق الخاص بك (الـ hover، الأزرار، الألوان) يبقى كما هو دون تغيير ... */
    .card:hover { transform: translateY(-8px); }
    .card img { width: 100%; height: 220px; object-fit: cover; }
    .card-content { padding: 16px; }
    .card-title { font-size: 1.25rem; margin: 0 0 8px 0; color: #1a1a1a; }
    .card-price { font-size: 1.3rem; font-weight: bold; color: #e44d26; margin-bottom: 16px; }
    .card-actions { display: flex; gap: 12px; }
    .btn { flex: 1; padding: 10px; border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; }
    .btn-cart { background-color: #28a745; color: white; }
    .btn-favorite { background-color: #dc3545; color: white; }
</style>
<body>
<header style="width: 100%; max-width: 1200px; margin: 0 auto 30px auto;">
  <div style="background: #007bff; color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
     
      <h1 style="margin: 0; font-size: 28px;"> our products</h1>

      <div style="font-size: 20px; display: flex; gap: 20px;">
        <a href="add_to_cart.php" style="color: white; text-decoration: none; font-weight: bold;">
          cart  (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)
        </a>
        <a href="add_to_favorites.php" style="color: white; text-decoration: none; font-weight: bold;">
           Fav (<?= isset($_SESSION['favorites']) ? count($_SESSION['favorites']) : 0 ?>)
        </a>
      </div>
    </div>

   </header>

<main style="padding: 20px; text-align: center;">

  <!--Search using name or price-->

    <?php
    if(isset($_GET['btn-search'])) {
        $search_input = $_GET['search'];
        
        $sql = "SELECT * FROM products WHERE name LIKE ? OR price LIKE ?";
        $stmt = $conn->prepare($sql);
        $search_value = "%" . $search_input . "%";
        $stmt->bind_param("ss", $search_value, $search_value);
        $stmt->execute();
        $result = $stmt->get_result();

        echo "<h2>Results for: " . htmlspecialchars($search_input) . "</h2>";

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    echo "<img src='" . $product['image'] . "' style='width:300px; border-radius:10px;'><br>";
        
    
        echo "<b>Price:</b> " . $product['price'] . " JD<br>";
        echo "<b>Date:</b> " . $product['created_at'] . "<br>";


    } else
    {
      echo "Not Found";
    }

    }
    echo "<br><a href='products.php'>Back</a>"

 
    ?>
  <!--Search using name or price-->
    </main> 


    <!-- شريط البحث -->
    <form method="GET" action="products.php" style="margin-top: 15px;">
      <div style="display: flex; max-width: 500px; margin: 0 auto;">
        <input type="text" name="search" placeholder=" Search in products ..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" 
               style="flex: 1; padding: 12px; border: none; border-radius: 8px 0 0 8px; font-size: 16px;">
        <button type="submit" name="btn-search" style="padding: 12px 20px; background: #ffc107; border: none; border-radius: 0 8px 8px 0; cursor: pointer;">
          <strong> search</strong>
        </button>
      </div>
    </form>
  </div>
</header>


  <div class="products-container">
    <?php
    if ($result && $result->num_rows > 0):

      while ($row = $result->fetch_assoc()):
    ?>
        <div class="card">
          <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
          <div class="card-content">
            <h2 class="card-title"><?= htmlspecialchars($row['name']) ?></h2>
            <div class="card-price"><?= $row['price'] ?> JD</div>
            <a href="productDetails.php?id=<?= $row['product_id']?>">View Details</a>
            <div class="card-actions">
  <!--Search using name or price-->
<!--Add to DB-->

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_POST['add_now'])) {
   // $p_id = $_POST['product_id']; 
    $qty = $_POST['quantity'];
    //$u_id = $_SESSION['user_id']; 

  

    $sql = "INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $c_id, $p_id, $qty); 

    if($stmt->execute()) {
        echo "<script>alert('Succfully'); window.location.href='products.php';</script>";
    } else {
        echo "  Error: " . $conn->error;
    }
}
?>


<!--Add to DB-->
<form method="POST" action="">
    <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>"> 
    <button type="submit" name="add_now" class="btn btn-cart">Add To Cart</button>

            <button class="btn btn-favorite">Fav </button>
            <div style="display: flex; gap: 5px; align-items: center; margin-bottom: 10px;">
            <label style="font-size: 14px; color: #555;">quantity:</label>
            <input type="number" name="quantity" value="1" min="1" max="10" 
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px; text-align: center;">
        </div>
        </form>
            </div>
          </div>
        </div>
    <?php
      endwhile;
    else:
    ?>
    <?php endif; ?>
  </div>

</body>
</html>

<script>
function saveToLocal(product) {
    // جلب السلة الحالية أو إنشاء واحدة جديدة
    let cart = JSON.parse(localStorage.getItem('temp_cart')) || [];

    // التحقق إذا كان المنتج موجود لزيادة الكمية فقط
    let itemIndex = cart.findIndex(item => item.p_id === product.p_id);
    
    if (itemIndex > -1) {
        cart[itemIndex].qty = parseInt(cart[itemIndex].qty) + parseInt(product.qty);
    } else {
        cart.push(product);
    }

    localStorage.setItem('temp_cart', JSON.stringify(cart));
}
</script>