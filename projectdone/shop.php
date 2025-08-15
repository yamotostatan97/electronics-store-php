<?php

include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/wishlist_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="products">

   <h1 class="heading">Sản phẩm mới nhất</h1>

   <!-- lọc theo giá -->
   <form action="" method="post" class="filter-form" style="text-align: center; margin-bottom: 2rem;">
      <select name="price_range">
         <option value="">-- Lọc theo giá --</option>
         <option value="under_1m" <?= (isset($_POST['price_range']) && $_POST['price_range'] == 'under_1m') ? 'selected' : ''; ?>>Dưới 1.000.000</option>
         <option value="1m_5m" <?= (isset($_POST['price_range']) && $_POST['price_range'] == '1m_5m') ? 'selected' : ''; ?>>1.000.000 - 5.000.000</option>
         <option value="5m_10m" <?= (isset($_POST['price_range']) && $_POST['price_range'] == '5m_10m') ? 'selected' : ''; ?>>5.000.000 - 10.000.000</option>
         <option value="above_10m" <?= (isset($_POST['price_range']) && $_POST['price_range'] == 'above_10m') ? 'selected' : ''; ?>>Trên 10.000.000</option>
      </select>
      <input type="submit" value="Lọc" class="btn">
   </form>

   <div class="box-container">

   <?php
   // tạo câu SQL dựa vào mức giá đã chọn
   $sql = "SELECT * FROM `products`";
   $params = [];

   if(isset($_POST['price_range']) && $_POST['price_range'] != ''){
      $range = $_POST['price_range'];
      if($range == 'under_1m'){
         $sql .= " WHERE price < ?";
         $params[] = 1000000;
      } elseif($range == '1m_5m'){
         $sql .= " WHERE price >= ? AND price <= ?";
         $params[] = 1000000;
         $params[] = 5000000;
      } elseif($range == '5m_10m'){
         $sql .= " WHERE price > ? AND price <= ?";
         $params[] = 5000000;
         $params[] = 10000000;
      } elseif($range == 'above_10m'){
         $sql .= " WHERE price > ?";
         $params[] = 10000000;
      }
   }

   $select_products = $conn->prepare($sql);
   $select_products->execute($params);

   if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="" method="post" class="box">
      <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
      <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
      <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
      <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>
      <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
      <div class="name"><?= $fetch_product['name']; ?></div>
      <div class="flex">
         <div class="price"><?= number_format($fetch_product['price']); ?><span> VND</span></div>
         <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
      </div>
      <input type="submit" value="Thêm vào giỏ" class="btn" name="add_to_cart">
   </form>
   <?php
      }
   } else {
      echo '<p class="empty">Không tìm thấy sản phẩm phù hợp.</p>';
   }
   ?>

   </div>

</section>

<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>

</body>
</html>
