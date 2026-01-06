<?php
include "config.php";

// Handle form submit
$success = "";
$error = "";

if (isset($_POST['add_contact'])) {

    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($name == "" || $email == "" || $subject == "" || $message == "") {
        $error = "All fields are required!";
    } else {

        $sql = "INSERT INTO contact_messages (name, email, subject, message)
                VALUES ('$name', '$email', '$subject', '$message')";

        if ($conn->query($sql)) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Contact</title>

  <!-- Vendor CSS -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- ✅ CUSTOM GREEN CONTACT FORM DESIGN -->
  <style>
/* Inputs Rounded + Green Focus */
.contact-form .form-control {
    border-radius: 12px;
    padding: 12px 16px;
    border: 2px solid #ddd;
    transition: .3s;
}
.contact-form .form-control:focus {
    border-color: #2ecc71;
    box-shadow: 0 0 5px rgba(46, 204, 113, 0.4);
}

/* Green Rounded Button */
.btn-green {
    background: #2ecc71;
    color: white;
    padding: 12px 32px;
    border: none;
    border-radius: 30px;
    font-size: 16px;
    font-weight: 600;
    transition: .3s;
}
.btn-green:hover {
    background: #27ae60;
    transform: translateY(-2px);
}

/* Remove white background box */
.contact-form {
    padding: 0; 
    background: transparent; 
    box-shadow: none; 
    border-radius: 0;
}
</style>

</head>

<body class="contact-page">

  <!-- HEADER SAME -->
  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">
      <a href="index.php" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">GNE</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="courses.php">Courses</a></li>
          <li><a href="teachers.php">Teachers</a></li>
          <li><a href="fees.php">Fees Structure</a></li>
          <li><a href="contact.php" class="active">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="courses.php">Get Started</a>
    </div>
  </header>

  <main class="main">

      <!-- PAGE TITLE -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Contact</h1>
              <p class="mb-0">
                Connect with GNE's team for any queries on admissions, fees, or campus life – we're ready to assist your engineering path. Reach us via phone, email,
                 or form below; our Ludhiana campus is open Mon-fri with quick response times.
              </p>
            </div>
          </div>
        </div>
      </div>
   
    <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Contact <br></li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <section id="contact" class="contact section">

      <!-- Google Maps -->
      <div class="mb-5">
        <iframe style="border:0; width: 100%; height: 300px;"
        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d13700.023090110406!2d75.86501435!3d30.858513399999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1765021581377!5m2!1sen!2sin"
        loading="lazy"></iframe>
      </div>

      <div class="container">
        <div class="row gy-4">

          <!-- LEFT INFO -->
          <div class="col-lg-4">

            <div class="info-item d-flex">
              <i class="bi bi-geo-alt"></i>
              <div>
                <h3>Address</h3>
                <p>Gill Park, Gill Road, Ludhiana 141006</p>
              </div>
            </div>

            <div class="info-item d-flex">
              <i class="bi bi-telephone"></i>
              <div>
                <h3>Call Us</h3>
                <p>0161 5064501</p>
              </div>
            </div>

            <div class="info-item d-flex">
              <i class="bi bi-envelope"></i>
              <div>
                <h3>Email Us</h3>
                <p>principal@gndec.ac.in</p>
              </div>
            </div>

          </div>

          <!-- RIGHT FORM (GREEN VERSION) -->
          <div class="col-lg-8">
            
            <!-- SUCCESS -->
            <?php if ($success) { ?>
              <div class="alert alert-success"><?= $success ?></div>
            <?php } ?>

            <!-- ERROR -->
            <?php if ($error) { ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <form method="post" class="contact-form">

              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                </div>

                <div class="col-md-6">
                  <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                </div>

                <div class="col-md-12">
                  <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                </div>

                <div class="col-md-12">
                  <textarea name="message" rows="6" class="form-control" placeholder="Message" required></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <button type="submit" name="add_contact" class="btn-green">Send Message</button>
                </div>

              </div>

            </form>

          </div>

        </div>
      </div>

    </section>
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
