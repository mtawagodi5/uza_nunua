<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
<!DOCTYPE html>
<html>
<head>

    <title>UZA Marketplace</title>
    <a href="index.php">home</a>    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>UZA Marketplace</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="upload_product.php">Sell Product</a>
    </nav>

</header>

<section class="hero">

    <h2>Buy and Sell Products Easily</h2>

</section>

<section class="products">

<?php

$sql = "SELECT * FROM products ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)) {

?>

<div class="card">

    <h3><?php echo $row['title']; ?></h3>

    <p><?php echo $row['price']; ?> TZS</p>

</div>

<?php

    }

} else {

    echo "<h2>No Products Found</h2>";

}

?>

</section>

<script src="js/script.js"></script>

</body>
</html>