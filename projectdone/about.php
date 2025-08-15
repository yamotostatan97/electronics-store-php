<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="about">

   <div class="row">

      <div class="image">
         <img src="images/23.png" alt="">
      </div>

      <div class="content">
         <h3>Sứ mệnh & Giá trị</h3>
         <p>Cam kết của chúng tôi là hoạt động có trách nhiệm
với tư cách là một công ty hàng đầu trên toàn thế giới.</p>

         <p>Samsik cam kết tuân thủ luật pháp và quy định địa phương cũng như áp dụng bộ quy tắc ứng xử toàn cầu nghiêm ngặt đối với tất cả nhân viên. 
            Công ty tin rằng việc quản lý có đạo đức không chỉ là một công cụ để đáp ứng những thay đổi nhanh chóng trong môi trường kinh doanh toàn cầu,
             mà còn là một phương tiện để xây dựng lòng tin với nhiều đối tượng khác nhau, bao gồm khách hàng, cổ đông, nhân viên,
              đối tác kinh doanh và cộng đồng địa phương. Với mục tiêu trở thành một trong những công ty kinh doanh có đạo đức nhất trên thế giới, 
            Samsik tiếp tục đào tạo nhân viên và vận hành hệ thống giám sát, đồng thời thực hành quản lý doanh nghiệp minh bạch và công bằng. </p>
         <a href="contact.php" class="btn">Liên hệ</a>
      </div>

   </div>

</section>

<section class="reviews">
   
   <h1 class="heading">Đánh giá từ khách hàng</h1>

   <div class="swiper reviews-slider">

   <div class="swiper-wrapper">

      <div class="swiper-slide slide">
         <img src="images/pic-5.jpg?v=<?php echo time(); ?>" alt="">
         <p>Đã sử dụng dịch vụ của Samsik khá nhiều và chưa bao giờ gặp vấn đề gì với chất lượng sản phẩm của Samsik. 
Các sản phẩm điện tử trực tuyến cũng hoạt động tuyệt vời. Vấn đề duy nhất tôi gặp phải là họ thường giao hàng khi tôi đang bận, 
Mặc dù tôi đã đặt thời gian giao hàng ưa thích. Mọi thứ khác không vấn đề gì.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3> <a href="https://www.facebook.com/MTP.Fan" target="_blank">Sơn Tùng</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/pic-1.jpg?v=<?php echo time(); ?>" alt="">
         <p>Đây là dịch vụ trực tuyến đầu tiên ở Hà Nội mà chúng ta có thể tin tưởng hoàn toàn. 
Tôi luôn luôn làm một video và phàn nàn ngay lập tức nếu có gì sai. 
Đôi khi thậm chí không cần phải trả lại vật phẩm và Samsik đã xử lý hoàn lại tiền. 
Samsik làm rất tốt cho những người bán gửi sai sản phẩm, đó là lý do tại sao nền tảng của họ trở nên tốt hơn từng ngày.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/soobin.109" target="_blank">Soobin Hoàng Sơn</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/pic-3.jpg?v=<?php echo time(); ?>" alt="">
         <p>Samsik là một doanh nghiệp điện tử tuyệt vời. 
Một loạt các mặt hàng cần thiết có sẵn. 
Khách hàng có thể trả lại và hoàn lại số tiền đầy đủ trong vòng 7 ngày một cách dễ dàng. 
Samsik đang thúc đẩy kinh doanh thương mại điện tử ở Việt Nam và đang cung cấp cơ hội tuyệt vời để bán các mặt hàng trực tuyến một cách dễ dàng.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/sooyJisoo" target="_blank">Kim Jisoo</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/pic-7.jpg?v=<?php echo time(); ?>" alt="">
         <p>Tôi đã mua hàng tại Samsik trong vòng 3 năm qua.
             Trải nghiệm rất tuyệt vời và nổi bật hơn hẳn các trang bán hàng điện tử khác. Không phải lo lắng về hàng kém chất lượng. 
             Tôi còn được nhận thêm các phiếu ưu đãi game yêu thích khi mua hàng điện tử tại đây</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/chipupu93" target="_blank">Chi Pu</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/pic-2.jpg?v=<?php echo time(); ?>" alt="">
         <p>Tôi đã sử dụng dịch vụ của Samsik trong 2 năm qua và tôi đã thấy họ vô cùng đáng tin cậy. 
Chính sách hoàn tiền của Samsik là những gì mang lại cho bạn sự an tâm. 
Trong trường hợp sản phẩm không đáp ứng mong đợi của bạn hoặc nếu có bất kỳ lỗi nào trong đó. 
Sau đó, bạn có thể trả lại sản phẩm trong vòng bảy ngày kể từ ngày giao hàng. </p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/casihongocha" target="_blank">Hồ Ngọc Hà</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/pic-6.jpg?v=<?php echo time(); ?>" alt="">
         <p>Samsik thật tuyệt! Tôi đã đặt hàng hàng trăm sản phẩm ở đây và không bao giờ có bất kỳ trò lừa đảo nào. 
Samsik cung cấp sản phẩm kịp thời mà không chậm trễ. Bao bì sản phẩm là mạnh mà tỉ lệ đơn đặt hàng lại quá thấp. 
Chỉ cần trang web thêm nhiều tính năng tuyệt vời hơn tôi sẽ sẽ tiếp tục mua sắm từ Samsik.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/fromninhduonglanngoc"  target="_blank">Ninh Dương Lan Ngọc</a></h3>
      </div>

   </div>

   <div class="swiper-pagination"></div>

   </div>

</section>









<?php include 'components/footer.php'; ?>

<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".reviews-slider", {
   loop:true,
   spaceBetween: 20,
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
   breakpoints: {
      0: {
        slidesPerView:1,
      },
      768: {
        slidesPerView: 2,
      },
      991: {
        slidesPerView: 3,
      },
   },
});

</script>

</body>
</html>