<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Teachers</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="trainers-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.php" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">GNE</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php">Home<br></a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="courses.php">Courses</a></li>
          <li><a href="teachers.php" class="active">Teachers</a></li>
           <li><a href="fees.php">Fees Structure</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="courses.php">Get Started</a>

    </div>
  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Teachers</h1>
              <p class="mb-0">GNE’s experienced and dedicated faculty provide quality education and practical guidance to help students excel.</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Teachers</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

   <!-- trainer section-->
<section id="trainers-index" class="section trainers-index">
  <div class="container">
    <div class="row">

      <?php
        $tqry = "SELECT * FROM trainers ORDER BY id DESC";
        $tres = $conn->query($tqry);

        while ($trow = $tres->fetch_assoc()) {

          // Image check
          if (!empty($trow['image']) && file_exists("uploads/trainers/".$trow['image'])) {
              $timg = "uploads/trainers/" . $trow['image'];
          } else {
              $timg = "assets/img/trainers/default.png";
          }
      ?>

      <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
        <div class="member text-center p-3" style="border-radius:5px;">

          <!-- Circle Image -->
          <img src="<?= $timg ?>" 
               class="img-fluid mb-3"
               alt="<?= $trow['name']; ?>"
               style="width:130px; height:130px; object-fit:cover; border-radius:50%;">

          <div class="member-content">

            <!-- Trainer Name -->
            <h4 style="font-weight:600;"><?= $trow['name']; ?></h4>

            <!-- Category -->
            <span style="color:#444; font-weight:500;"><?= $trow['category']; ?></span>

            <!-- Full Description -->
            <p class="mt-2" style="font-size:14px; line-height:22px;">
              <?= $trow['description']; ?>
            </p>

            <!-- Join Button -->
            <a href="<?= $trow['join_link']; ?>" 
               class="btn btn-success btn-sm mt-3"
               target="_blank"
               style="padding:7px 22px; font-weight:600;">
               Join Now
            </a>

          </div>
        </div>
      </div>

      <?php } ?>

    </div>
  </div>
</section> <!-- end trainers section-->

  </main>

  
 <footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.php" class="logo d-flex align-items-center">
            <span class="sitename">GNE</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Guru Nanak Dev Engeering College</p>
            <p>Gill Park, Gill Road, Ludhiana 141006, Punjab(India).</p>
            <p class="mt-3"><strong>Phone:</strong> <span>0161 5064501</span></p>
            <p><strong>Email:</strong> <span> principal@gndec.ac.in</span></p>
          </div>
     
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Courses</h4>
          <ul>
            <li><a href="#">BTECH</a></li>
            <li><a href="#">MTECH</a></li>
            <li><a href="#">BBA</a></li>
            <li><a href="#">BCA</a></li>
            <li><a href="#">MBA</a></li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Our Newsletter</h4>
          <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
          <form action="forms/newsletter.php" method="post" class="php-email-form">
            <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Your subscription request has been sent. Thank you!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">GNE</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
      </div>
    </div>

  </footer>
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>



  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>