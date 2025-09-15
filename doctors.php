<?php
include("db.php");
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
          <li><a class="nav-link scrollto" href="about.php">About</a></li>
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
			<li class="dropdown"><a href="adddoctors.php">View <i class="bi bi-chevron-down"></i></a>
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
  <!-- ======= Hero Section ======= -->
  <main id="main">
    <!-- ======= Doctors Section ======= -->
<section id="hero" class="d-flex align-items-center">
    <div class="container">
      
    </div>
  </section>

        <div class="row">
	<?php  
	$Type='doctor1';
			$q="SELECT * FROM doctor1";
			$r=$conn->query($q);
			if($r->num_rows > 0 )
			{
				while($row = $r->fetch_assoc())
				{
					$key = $row['Doctor_Email'];
	?>
          <div class="col-lg-5" style="border:solid 5px #1a8cff;border-radius:30px;margin-left:30px;margin-top:10px">
            <div class="member d-flex align-items-start">
              <div class="pic"><img src="<?php echo $row['Doctor_photo'];?>" class="img-fluid" alt=""></div>
			  <hr>
              <div class="member-info">
                <h4><?php echo $row['Doctor_Name'];?></h4>
				<hr>
                Specilaity:<strong> <?php echo $row['Doctor_Speciality'];?></strong>	
				<hr>
                <p>Working Hosptial:<strong> <?php echo $row['Doctor_working_hospital'];?></strong></p>
				</br>
				<hr>
				</br>
                  <a href="ViewMore.php?q=<?php echo $Type;?>&r=<?php echo $key;?>" class="appointment-btn scrollto">View Doctor Details</a>

              </div>
			  
            </div>
          </div>
<?php 
				}			
			}?>
         

         

        </div>

      </div>
    </section><!-- End Doctors Section -->


  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer">

    <div class="footer-top">
      <div class="container">
        <div class="row">

    <div class="container d-md-flex py-4">

      <div class="me-md-auto text-center text-md-start">
       
        <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/medilab-free-medical-bootstrap-theme/ -->
          <a href="https://bootstrapmade.com/"></a>
        </div>
      </div>
      <div class="social-links text-center text-md-right pt-3 pt-md-0">
        <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
        <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
        <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
        <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
        <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
      </div>
    </div>
  </footer><!-- End Footer -->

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