<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index</title>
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

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.php" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">GNE</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Home<br></a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="courses.php">Courses</a></li>
          <li><a href="teachers.php">Teachers</a></li>
          <li><a href="fees.php">Fees Structure</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="courses.php">Get Started</a>

    </div>
  </header>

  <main class="main">
<!-- hero section -->
<section id="hero" class="hero section dark-background">

  <?php 
    $bqry = "SELECT * FROM banner ORDER BY id DESC LIMIT 1";
    $bresult = $conn->query($bqry);
    $banner = $bresult->fetch_assoc();
  ?>

  <!-- Background Image -->
  <?php if (!empty($banner['banner_image']) && file_exists("uploads/banner/".$banner['banner_image'])) { ?>
      <img src="uploads/banner/<?= $banner['banner_image']; ?>" alt="" data-aos="fade-in">
  <?php } else { ?>
      <img src="assets/img/hero-bg.jpg" alt="" data-aos="fade-in">
  <?php } ?>

  <div class="container">

    <!-- Banner Title -->
    <h2 data-aos="fade-up" data-aos-delay="100">
      <?= !empty($banner['banner_text']) ? $banner['banner_text'] : "Welcome to Our Website"; ?>
    </h2>

    <!-- Banner Description -->
    <?php if (!empty($banner['banner_description'])) { ?>
      <p data-aos="fade-up" data-aos-delay="200" class="mt-3">
        <?= $banner['banner_description']; ?>
      </p>
    <?php } ?>

    <!-- Button -->
    <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
      <a href="<?= !empty($banner['button_click']) ? $banner['button_click'] : '#'; ?>" 
         class="btn-get-started">

        <?= !empty($banner['button_text']) ? $banner['button_text'] : "Get Started"; ?>

      </a>
    </div>

  </div>

</section>



<!-- Latest Notice Section -->
<section class="section" id="latest-notice">
  <div class="container">
  <div class="row gy-4">
  <?php
  $notice_q = "SELECT * FROM notices ORDER BY id DESC LIMIT 1";
  $notice_res = $conn->query($notice_q);
  $notice = $notice_res->fetch_assoc();
?>

    <?php if(!empty($notice)) { ?>
    
      <div class="alert alert-info shadow-sm p-4" 
           style="border-left:6px solid #0d6efd; border-radius:6px;"
           data-aos="fade-up" data-aos-delay="100">

        <h4 class="mb-1" style="font-weight:700; color:#0d6efd;">
          📢 Latest Notice
        </h4>

        <h5 class="mt-2" style="font-weight:600;">
          <?= $notice['title']; ?>
        </h5>

        <p class="mb-1">
          <?= $notice['notice_text']; ?>
        </p>

        <p class="text-muted mb-0" style="font-size:14px;">
          <i class="bi bi-calendar2-week"></i>
          <?= $notice['notice_date']; ?>
        </p>

      </div>
    </div>

    <?php } else { ?>

      <div class="alert alert-warning text-center">
        No Notice Available
      </div>

    <?php } ?>

  </div>
</section>
 <!-- end notice-->

    <!-- About Section -->
<section id="about" class="about section">
  <div class="container">
    <div class="row gy-4">

      <?php 
        $qry = "SELECT * FROM aboutus ORDER BY id DESC";
        $result = $conn->query($qry);

        while($rows = $result->fetch_assoc()){ 
      ?>

      <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">

        <?php 
          // CHECK IMAGE EXISTS
          if(!empty($rows['page_image']) && file_exists("uploads/aboutus/" . $rows['page_image'])) { 
        ?>
            <img src="uploads/aboutus/<?= $rows['page_image']; ?>" class="img-fluid w-100" 
                 style="max-height:400px; object-fit:cover;">
        <?php 
          } else { 
        ?>
            <img src="assets/img/placeholder.png" class="img-fluid w-100" 
                 style="max-height:400px; object-fit:cover;">
        <?php 
          } 
        ?>

      </div>

      <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">

        <h3><?= $rows['page_title']; ?></h3>

        <p class="fst-italic">
          <?= $rows['page_description']; ?>
        </p>

       

        <a href="about.php" class="read-more">
          <span>Read More</span>
          <i class="bi bi-arrow-right"></i>
        </a>

      </div>

      <?php } ?>

    </div>
  </div>
</section>



   <!-- Counts Section -->
<section id="counts" class="section counts light-background">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      
      <?php
      // Get total students count
      $result = $conn->query("SELECT COUNT(*) AS total_students FROM students");
      $row = $result->fetch_assoc();
      $total_students = $row['total_students'];
      ?>
      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span 
            data-purecounter-start="0" 
            data-purecounter-end="<?php echo $total_students; ?>" 
            data-purecounter-duration="1" 
            class="purecounter">
          </span>
          <p>Students</p>
        </div>
      </div>

      <?php
      // Get total classes count
      $result = $conn->query("SELECT COUNT(*) AS total_classes FROM classes");
      $row = $result->fetch_assoc();
      $total_classes = $row['total_classes'];
      ?>
      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span 
            data-purecounter-start="0" 
            data-purecounter-end="<?php echo $total_classes; ?>" 
            data-purecounter-duration="1" 
            class="purecounter">
          </span>
          <p>Classes</p>
        </div>
      </div><!-- End Stats Item -->

      <?php
      // Get total teachers count
      $result = $conn->query("SELECT COUNT(*) AS total_teachers FROM teachers");
      $row = $result->fetch_assoc();
      $total_teachers = $row['total_teachers'];
      ?>
      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span 
            data-purecounter-start="0" 
            data-purecounter-end="<?php echo $total_teachers; ?>" 
            data-purecounter-duration="1" 
            class="purecounter">
          </span>
          <p>Teachers</p>
        </div>
      </div><!-- End Stats Item -->

      <?php
      // Get total notices count
      $result = $conn->query("SELECT COUNT(*) AS total_notices FROM notices");
      $row = $result->fetch_assoc();
      $total_notices = $row['total_notices'];
      ?>
      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span 
            data-purecounter-start="0" 
            data-purecounter-end="<?php echo $total_notices; ?>" 
            data-purecounter-duration="1" 
            class="purecounter">
          </span>
          <p>Notices</p>
        </div>
      </div><!-- End Stats Item -->

    </div>
  </div>
</section><!-- /Counts Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us">
  <div class="container">

    <div class="row gy-4">
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="why-box">
          <h3>Why Choose Our College?</h3>
          <p>
            Our college provides quality education with modern facilities,
            experienced faculty, and a student-friendly learning environment.
            We focus on academic excellence, practical skill development, and
            overall personality growth to help students achieve their career goals.
          </p>
          <div class="text-center">
            <a href="#" class="more-btn"><span>Learn More</span> <i class="bi bi-chevron-right"></i></a>
          </div>
        </div>
      </div>
      <!-- End Why Box -->

      <div class="col-lg-8 d-flex align-items-stretch">
        <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

          <!-- Box 1 -->
          <div class="col-xl-4">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-building"></i>
              <h4>Modern Facilities</h4>
              <p>Smart classrooms, labs, library & digital learning tools for effective learning.</p>
            </div>
          </div>

          <!-- Box 2 -->
          <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-person-badge"></i>
              <h4>Experienced Faculty</h4>
              <p>Highly qualified teachers focused on academic & professional growth.</p>
            </div>
          </div>

          <!-- Box 3 -->
          <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-briefcase"></i>
              <h4>100% Placement Support</h4>
              <p>Industry tie-ups, internships & full placement assistance for students.</p>
            </div>
          </div>

        </div>
      </div>

    </div>

  </div>
</section> <!-- end why us section-->



   
    <!-- Courses section-->
     <div class="section-heading text-center my-4">
  <h4 class="section-title-center" 
      style="color:#000; font-size:32px; font-weight:700; letter-spacing:1px;">
      Our Courses
  </h4>
</div>



<section id="courses" class="courses section">
  <div class="container">

    <div class="row gy-4">

      <?php
      $q = "SELECT * FROM courses LIMIT 3";
      $res = $conn->query($q);

      while ($row = $res->fetch_assoc()) {
      ?>

        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">

          <div class="course-item">

            <!-- Course Image -->
            <img src="uploads/course/<?php echo $row['course_image']; ?>" 
                 class="img-fluid" alt="Course Image"style="height:270px; object-fit:cover;">

            <div class="course-content">

              <div class="d-flex justify-content-between align-items-center mb-3">
                <h4><?php echo $row['category']; ?></h4>
                <p class="price">$<?php echo $row['price']; ?></p>
              </div>

              <h3><a href="#"><?php echo $row['title']; ?></a></h3>

              <p><?php echo $row['description']; ?></p>

              <div class="trainer d-flex justify-content-between align-items-center mb-3">
                <div class="trainer-profile d-flex align-items-center">

                  <img src="uploads/trainer/<?php echo $row['trainer_image']; ?>" 
                       class="img-fluid" alt="Trainer" style="height:70px; object-fit:cover;">

                
                <span style="margin-left:12px; font-size:15px; font-weight:500;">
                    <?php echo $row['trainer_name']; ?>
                </span>

                </div>
              </div>

              

            </div>

          </div>

        </div>

      <?php } ?>

    </div>

  </div>
</section>
<!-- end course section-->

<!-- trainer section-->
 <div class="section-heading text-center my-4">
  <h4 class="section-title-center" 
      style="color:#000; font-size:32px; font-weight:700; letter-spacing:1px;">
      Our Teachers
  </h4>
</div>

<section id="trainers-index" class="section trainers-index">
  <div class="container">
    <div class="row">

      <?php
      
        $tqry= "SELECT * FROM trainers LIMIT 3";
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
</section>  <!-- end trainer section-->


  </main>

  <footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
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