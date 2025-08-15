<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $email = $_POST['email'];
   $email = filter_var(value: $email, filter: FILTER_SANITIZE_STRING);
   $pass = sha1(string: $_POST['pass']);
   $pass = filter_var(value: $pass, filter: FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare(query: "SELECT * FROM `users` WHERE email = ? AND password = ?");
   $select_user->execute(params: [$email, $pass]);
   $row = $select_user->fetch(mode: PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
      $_SESSION['user_id'] = $row['id'];
      header(header: 'location:home.php');
   }else{
      $message[] = 'Sai tài khoản hoặc mật khẩu';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="form-container">

   <form action="" method="post">
      <h3>Đăng nhập</h3>
      <input type="email" name="email" required placeholder="Nhập email" maxlength="50"  class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="pass" required placeholder="Nhập mật khẩu" maxlength="20"  class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="submit" value="Đăng nhập ngay" class="btn" name="submit">
      <p>Không có tài khoản?</p>
      <a href="user_register.php" class="option-btn">Đăng ký ngay</a>
   </form>

</section>













<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>