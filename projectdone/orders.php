<?php

include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Orders</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="orders">
   <h1 class="heading">Đơn hàng của bạn</h1>

   <!-- Form tìm kiếm -->
   <form method="post" class="search-form" style="text-align: center; margin-bottom: 2rem;">
      <input type="text" name="search_order" placeholder="Tìm theo mã đơn, tên người nhận, trạng thái, tên sản phẩm..." maxlength="100" class="box" style="width: 350px; padding: 1rem;">
      <input type="submit" value="Tìm kiếm" class="btn">
   </form>

   <div class="box-container">
   <?php
      if($user_id == ''){
         echo '<p class="empty">Vui lòng đăng nhập để xem đơn hàng của bạn</p>';
      } else {
         $keyword = isset($_POST['search_order']) ? trim($_POST['search_order']) : '';

         if($keyword != ''){
            // Truy vấn tìm theo LIKE toàn phần (có chứa từ khóa)
            $sql = "SELECT * FROM `orders` WHERE user_id = ? AND (
                        CAST(id AS CHAR) LIKE ? OR 
                        LOWER(name) LIKE LOWER(?) OR 
                        LOWER(payment_status) LIKE LOWER(?) OR 
                        LOWER(total_products) LIKE LOWER(?)
                    )";
            $stmt = $conn->prepare($sql);
            $search_term = '%' . $keyword . '%';
            $stmt->execute([$user_id, $search_term, $search_term, $search_term, $search_term]);
         } else {
            $stmt = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
            $stmt->execute([$user_id]);
         }

         if($stmt->rowCount() > 0){
            while($fetch_orders = $stmt->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <p>Mã đơn : <span>#<?= $fetch_orders['id']; ?></span></p>
      <p>Thời gian : <span><?= $fetch_orders['placed_on']; ?></span></p>
      <p>Họ tên : <span><?= $fetch_orders['name']; ?></span></p>
      <p>Email : <span><?= $fetch_orders['email']; ?></span></p>
      <p>Số điện thoại : <span><?= $fetch_orders['number']; ?></span></p>
      <p>Địa chỉ : <span><?= $fetch_orders['address']; ?></span></p>
      <p>Phương thức thanh toán : <span><?= $fetch_orders['method']; ?></span></p>
      <p>Sản phẩm : <span><?= $fetch_orders['total_products']; ?></span></p>
      <p>Thành tiền : <span><?= number_format($fetch_orders['total_price']); ?> VND</span></p>
      <p>Tình trạng thanh toán : 
         <span style="color:<?= $fetch_orders['payment_status'] == 'Đang chờ xử lý' ? 'red' : 'green'; ?>">
            <?= $fetch_orders['payment_status']; ?>
         </span>
      </p>
   </div>
   <?php
            }
         } else {
            echo '<p class="empty">Không tìm thấy đơn hàng phù hợp</p>';
         }
      }
   ?>
   </div>
</section>

<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>

</body>
</html>
