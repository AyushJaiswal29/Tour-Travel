<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>APS Travels</title>

   <!-- swiper css link  -->
   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
   <script>
      $(document).ready(function(){
          $(".scroll-top").click(function() {
              $("html, body").animate({ 
                  scrollTop: 0 
              }, "slow");
              return false;
          });
      });
   </script>

</head>
<body>
   
<!-- header section starts  -->

<section class="header">

   <a href="home.php" class="logo"><img src="img\logo-removebg-preview.png" alt=""></a>

   <nav class="navbar">
      <a href="home.php">home</a>
      <a href="about.php">about</a>
      <a href="package.php" class="active">package</a>
      <a href="book.php">book</a>
   </nav>

   <div id="menu-btn" class="fas fa-bars"></div>

</section>

<!-- header section ends -->

<div class="heading" style="background:url(https://miraclebook.net/wp-content/uploads/2016/02/painted-hills-in-oregon.jpg) no-repeat">
   <h1>packages</h1>
</div>

<!-- packages section starts  -->

<section class="packages">

   <h1 class="heading-title">top destinations</h1>

   <div class="box-container">

      <div class="box">
         <div class="image">
            <img src="https://static.toiimg.com/photo/msid-89002436,width-96,height-65.cms" alt="">
         </div>
         <div class="content">
            <h3>Rishikesk Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Rishikesk top selling packages!</p>
            <h2>Rs 25,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqVRJvJKp29CTRSnntDgDetsr6ZQdVFzy9KA&s" alt="">
         </div>
         <div class="content">
            <h3>Agra Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Agra top selling packages!</p>
            <h2>Rs 20,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/04/b1/33/f8/banaras-ghats.jpg?w=1200&h=1200&s=1" alt="">
         </div>
         <div class="content">
            <h3>Banaras Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Banaras top selling packages!</p>
            <h2>Rs 35,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWhi2nzlF4aTaa7JgcTXBZgCSEYZJrgRQtLQ&s" alt="">
         </div>
         <div class="content">
            <h3>Shimla Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Shimla top selling packages!</p>
            <h2>RS 50,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRksxAXIWN8tP3g9YUThnYMjnVjl64nzeb1LQ&s" alt="">
         </div>
         <div class="content">
            <h3>Nainital Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our nainital top selling packages!</p>
            <h2>Rs 30,000 </h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="data:image/jpeg;base64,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" alt="">
         </div>
         <div class="content">
            <h3>Jammu & Kashmir Tour Packeges</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Kashmir top selling packages!</p>
            <h2>Rs 60,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQRJCWoKhb5bHgf_TzBogJ9YZu1uQB39uPEwg&s" alt="">
         </div>
         <div class="content">
            <h3>Vrindavan Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Vrindavan top selling packages!</p>
            <h2>Rs 3 lakh</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRtNW-OXHYg9iVMgbP6TY9GDjyU68Gg640jw&s" alt="">
         </div>
         <div class="content">
            <h3>Nepal Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Nepal top selling packages!</p>
            <h2>Rs 50,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRZP47fZpNqzenHet8mz_zcm77RqBDas97mXQ&s" alt="">
         </div>
         <div class="content">
            <h3>bali Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our bali top selling packages!</p>
            <h2>Rs 1 lakh</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRcfHMs6iD3mqV15Qb-AWn7UVoWiOiMTuWhEA&s" alt="">
         </div>
         <div class="content">
            <h3>Goa Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Goa top selling packages!</p>
            <h2>Rs 45,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSGPKuU_By3cTOYs6NsCesOsO2PW_duze4wkg&s" alt="">
         </div>
         <div class="content">
            <h3>bangladesh Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our bangladesh top selling packages!</p>
            <h2>Rs 50,000</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR0RtvT8lKAiNU5LMGs26ybBHorpQao3lvXqA&s" alt="">
         </div>
         <div class="content">
            <h3>Hydrabad Tour Packages</h3>
            <p>Enjoy the Emirates with unforgettable fun with our Hydrabad top selling packages!</p>
            <h2>Rs 3 lakh</h2>
            <a href="book.php" class="btn">book now</a>
         </div>
      </div>

   </div>

   <div class="load-more"><span class="btn">see more</span></div>
<button type="button" class="scroll-top"><i class="fa fa-angle-double-up" aria-hidden="true"></i></button>

</section>

<!-- packages section ends -->
<!-- footer section starts  -->

<section class="footer">
   <div class="box-container">
      <div class="box">
         <h3>quick links</h3>
         <a href="home.php"> <i class="fas fa-angle-right"></i> home</a>
         <a href="about.php"> <i class="fas fa-angle-right"></i> about</a>
         <a href="package.php"> <i class="fas fa-angle-right"></i> package</a>
         <a href="book.php"> <i class="fas fa-angle-right"></i> book</a>
      </div>
      <div class="box">
         <h3>extra links</h3>
         <a href="#"> <i class="fas fa-angle-right"></i> about us</a>
         <a href="#"> <i class="fas fa-angle-right"></i> ask questions</a>
         <a href="#"> <i class="fas fa-angle-right"></i> terms of use</a>
         <a href="#"> <i class="fas fa-angle-right"></i> privacy policy</a>
      </div>
      <div class="box">
         <h3>contact info</h3>
         <a href="#"> <i class="fas fa-phone"></i> +91 888-755-1959 </a>
         <a href="#"> <i class="fas fa-phone"></i> +91 870-764-1192 </a>
         <a href="#"> <i class="fas fa-envelope"></i> aj904424@gmail.com </a>
         <a href="#"> <i class="fas fa-map"></i> Varanasi, U.P. - 221001  </a>
      </div>
      <div class="box">
         <h3>follow us</h3>
         <a href="#"> <i class="fab fa-linkedin"></i> linkedin </a>
         <a href="#"> <i class="fab fa-facebook-f"></i> facebook </a>
         <a href="#"> <i class="fab fa-instagram"></i> instagram </a>
         <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
      </div>
   </div>
   <div class="credit"> designed by <span>APS Team</span> | all rights reserved! </div>
</section>

<!-- footer section ends -->
<!-- swiper js link  -->
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>