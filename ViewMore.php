<?php
include("db.php");
session_start();
$key= $_GET['r'];
$Type=$_GET['q'];
if($Type == 'doctor1')
{
	$Doctor_Name='Doctor_Name';
	$Doctor_Email='Doctor_Email';
	$Doctor_Phone='Doctor_Phone';
	$Doctor_address='Doctor_address';
	$Doctor_photo='Doctor_photo';
	$Doctor_Speciality='Doctor_Speciality';
	$Doctor_working_hospital='Doctor_working_hospital';
	$Year_of_experience='Year_of_experience';
	
}
if($Type == 'hospitals')
{
	$Hospital_Name='Hospital_Name';
	$Hospitals_Email='Hospitals_Email';
	$Address='Address';
	$Phone='Phone';
	$Hospital_Pic='Hospital_Pic';
	$Services='Services';
	$About_Hospitals='About_Hospitals';
}
if($Type == 'clinic')
{
	$Clinic_Name='Clinic_Name	';
	$Clinic_Email='Clinic_Email ';
	$Address='Address';
	$Phone='Phone';
	$Clinic_pic='Clinic_pic	';
	$Services='Services';
	$About_Clinic='About_Clinic';
	$DoctorName='DoctorName';
	$Doctor_Specialization='Doctor_Specialization';
}	

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>vetcare</title>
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

  <!-- ======= Top Bar ======= -->
  

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">

      <h1 class="logo me-auto"><a href="index.html">Vetcare</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
     <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="index.php">Home</a></li>
          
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

</br></hr>
</br></hr>
</br></hr>
</br></br>
  <main id="main">
<?php  
	if($Type =='doctor1')
	{
		$q="SELECT * FROM $Type WHERE $Doctor_Email ='$key'";
			$r=$conn->query($q);
			if($r->num_rows > 0 )
			{
				while($row = $r->fetch_assoc())
				{
						
	?>
    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container-fluid">

        <div class="row">
          <div class="col-xl-5" style="background-image:url(<?php echo $row[$Doctor_photo];?>);background-size:cover;">
            <a href="" class=""></a>
          </div>

          <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
            <h3><?php echo $row[$Doctor_Name];?></h3>
            <p><?php echo $row[$Doctor_Speciality];?></p>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-building"></i></div>
              <h4 class="title"><a href="">Working Hospital</a></h4>
              <p class="description"><?php echo $row[$Doctor_working_hospital];?></p>
            </div>   
			<div class="icon-box">
              <div class="icon"><i class="bx bx-user-pin"></i></div>
              <h4 class="title"><a href="">Year of experience </a></h4>
              <p class="description"><?php echo $row[$Year_of_experience];?></p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-phone"></i></div>
              <h4 class="title"><a href="">Phone:</a></h4>
              <p class="description"><?php echo $row[$Doctor_Phone];?></p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-home"></i></div>
              <h4 class="title"><a href="">Address:</a></h4>
              <p class="description"><?php echo $row[$Doctor_address];?></p>
            </div>

          </div>
        </div>
		<hr>
		<a style="margin-left:40%;" href="Book.php?q=<?php echo $Type;?>&r=<?php echo $key;?>" class="btn btn-lg btn-primary">Make Appointment</a>
		<hr>
<?php 
				}
			}
		}
?>
      </div>
    </section><!-- End About Section -->

   <?php  
	if($Type =='hospitals')
	{
		$q="SELECT * FROM $Type WHERE $Hospitals_Email  ='$key'";
			$r=$conn->query($q);
			if($r->num_rows > 0 )
			{
				while($row = $r->fetch_assoc())
				{
						
	?>
    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container-fluid">

        <div class="row">
          <div class="col-xl-5" style="background-image:url(<?php echo $row[$Hospital_Pic];?>);background-size:cover;">
            <a href="" class=""></a>
          </div>

          <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
            <h3><?php echo $row[$Hospital_Name];?></h3>
            <p><?php echo $row[$About_Hospitals];?></p>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-building"></i></div>
              <h4 class="title"><a href="">Services</a></h4>
              <p class="description"><?php echo $row[$Services];?></p>
            </div>   
            <div class="icon-box">
              <div class="icon"><i class="bx bx-phone"></i></div>
              <h4 class="title"><a href="">Phone:</a></h4>
              <p class="description"><?php echo $row[$Phone];?></p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-home"></i></div>
              <h4 class="title"><a href="">Address:</a></h4>
              <p class="description"><?php echo $row[$Address];?></p>
            </div>
          </div>
		  </br>
		  </br>	  
        </div>
		<hr>
		<a style="margin-left:40%;" href="Book.php?q=<?php echo $Type;?>&r=<?php echo $key;?>" class="btn btn-lg btn-primary">Make Appointment</a>
		<hr>
<?php 
				}
			}
		}
?>
     </div>
     </section><!-- End About Section -->

<?php  
	if($Type =='clinic')
	{
		$q="SELECT * FROM $Type WHERE $Clinic_Email ='$key'";
			$r=$conn->query($q);
			if($r->num_rows > 0 )
			{
				while($row = $r->fetch_assoc())
				{
						
	?>
    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container-fluid">

        <div class="row">
          <div class="col-xl-5" style="background-image:url(<?php echo $row['Clinic_pic'];?>);background-size:cover;">
            <a href="" class=""></a>
          </div>
          <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
            <h3><?php echo $row['Clinic_Name'];?></h3>
			<h3><?php echo $row['DoctorName'];?></h3>
            <p><?php echo $row['About_Clinic'];?></p>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-phone"></i></div>
              <h4 class="title"><a href="">Phone:</a></h4>
              <p class="description"><?php echo $row['Phone'];?></p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-home"></i></div>
              <h4 class="title"><a href="">Address:</a></h4>
              <p class="description"><?php echo $row['Address'];?></p>
            </div> 
			<div class="icon-box">
              <div class="icon"><i class="bx bx-buildings"></i></div>
              <h4 class="title"><a href="">Services:</a></h4>
              <p class="description"><?php echo $row['Services'];?></p>
            </div>
			<div class="icon-box">
              <div class="icon"><i class="bx bx-buildings"></i></div>
              <h4 class="title"><a href="">Doctor_Specialization:</a></h4>
              <p class="description"><?php echo $row['Doctor_Specialization'];?></p>
            </div>

          </div>
        </div>
		<hr>
		<a style="margin-left:40%;" href="Book.php?q=<?php echo $Type;?>&r=<?php echo $key;?>" class="btn btn-lg btn-primary">Make Appointment</a>
		<hr>
<?php 
				}
			}
		}
?>
      </div>
    </section><!-- End About Section -->
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer">

    <div class="footer-top">
      <div class="container">
      
      </div>
    </div>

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

</html