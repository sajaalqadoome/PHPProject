<?php
include "./connect.php";


?>
<?php
if(isset($_GET['search-btn']))
{
$search=$_GET['search'];
$query="SELECT *FROM products WHERE description LIKE'%$search%' or name	LIKE '%$search%' or price LIKE '%$search%'";
$result=mysqli_query($conn ,$query);
if(mysqli_num_rows($result)>0)
{
while($row=mysqli_fetch_assoc($result))
{
    echo'
    
    
    <div class="product-container">

 <img src ="uplodes/img//'.$row['proimg'].';">


      <div class="container">

    ';
}
}
}
else {
    echo ',<div class="notification">Not Found</div>';
}

?>
