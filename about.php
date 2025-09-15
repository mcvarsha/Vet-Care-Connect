<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Vetcare</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/vet1.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Medilab - v4.7.1
  * Template URL: https://bootstrapmade.com/medilab-free-medical-bootstrap-theme/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

  <!-- Add CSS for background image -->
  <style>
    body {
      background-image: url('assets/img/about2.jpg');
      /* Replace 'assets/img/background.jpg' with your actual image path */
      background-size: cover;
      background-position: center;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      padding-top: 70px; /* Add padding to the top to prevent header from hiding behind the top navigation bar */
    }

    /* Center the text vertically in the middle of the header */
    #about-us {
      text-align: left;
      padding: 0 20px; /* Add padding to the left and right */
    }

    /* Style adjustments */
    #about-us .container {
      max-width: 600px; /* Adjust container width as needed */
    }

    #about-us .section-title {
      margin-bottom: 30px;
    }

    #about-us p {
    font-size: 18px;
    line-height: 1.6; /* Adjust line height as needed */
    color: rgb(0,0,0); /* Set text color to white */
}
  </style>
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">

      <h1 class="logo me-auto"><a href="index.html">Vetcare</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="index.php">Home</a></li>
          
          <li><a class="nav-link scrollto active" href="about.php">About</a></li>
           <li><a class="nav-link scrollto" href="doctors.php">Doctors</a></li>
		   <li><a class="nav-link scrollto" href="Hospital.php">Hospital</a></li>
		   <?php
				if(!isset($_SESSION['User']))
				{
		   ?>
           <li><a class="nav-link scrollto" href="register.php">Register</a></li>
           <li><a class="nav-link scrollto" href="login.php">Login</a></li>
			<?php	
				}
				else
				{?>
			<li class="dropdown"><a href="adddoctors.php"><img src="<?php echo $_SESSION['Pic']; ?>" style="border-radius:50%;" height="70" width="70"> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="UserViewAppoint.php">View Appointment Booked</a></li>
              <li><a href="UserViewPrecriptions.php">View Precriptions</a></li>
              <li><a href="UserUploadTestReport.php">Upload Test Reports</a></li>
              <li><a href="Logout.php">Logout</a></li>
                <?php }?>        
            </ul>
          </li>
          </li>
          
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->


  <!-- ======= About Us Section ======= -->
  <section id="about" class="about">
    <div class="container" data-aos="fade-up">

      <div class="section-title">
        <h2>About Us</h2>
        <p>
            At Vet Care Connect, we're dedicated to making a positive impact in rural communities by providing essential veterinary services to their beloved animals. Our mission is to ensure the health and well-being of pets and livestock, empowering villagers to lead healthier lives alongside their animal companions.

            Through our compassionate and experienced team of veterinarians and support staff, we strive to deliver accessible and high-quality veterinary care to underserved areas. We believe that every animal deserves love, care, and attention, regardless of their location or circumstances.
            
            By offering preventative care, medical treatment, and educational outreach programs, we aim to foster a deeper understanding of animal welfare and promote responsible pet ownership within these communities. Our commitment extends beyond veterinary services; we also work to address the root causes of animal health issues and implement sustainable solutions for long-term impact.
            
            At Vet Care Connect, we're not just caring for animals; we're building healthier, happier communities one paw, hoof, and feather at a time. Join us in our mission to create a world where every animal receives the care and compassion they deserve. Together, we can make a difference in the lives of both humans and animals alike.
            
            
            
            
            
            
        </p>
      </div>

    </div>
  </section>
  <!-- End About Us Section -->
  
  
    <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>