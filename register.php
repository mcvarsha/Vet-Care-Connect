 <?php 
include("db.php");

if(isset($_POST['Register'])) 
{ 
$Name =$_POST['Name']; 
$Age =$_POST['Age']; 
$Gender =$_POST['Gender']; 
$Email = $_POST['Email']; 
$Phone =$_POST['Phone']; 
$Address= $_POST['Address']; 
$Confirm_Password= $_POST['Password']; 
$Password= $_POST['Confirm_Password']; 
$Pic = basename($_FILES['Pic']['name']);

$dir_path="Uploads/Register/$Email";
if($Password == $Confirm_Password)
	{

		if(is_dir($dir_path))
		{
			$Path=$dir_path."/".$Pic;
		}
		else
		{
			mkdir($dir_path);
			$Path=$dir_path."/".$Pic;
		}
		move_uploaded_file($_FILES['Pic']['tmp_name'],$Path);
		$qry ="INSERT INTO `register`(`Name`, `Email`, `Phone`, `Password`, `Address`, `Age`, `Gender`, `Pic`) VALUES ('$Name', '$Email', '$Phone', '$Password','$Address','$Age','$Gender','$Path')";
		$result=$conn->query($qry); 
		if($result == true) 
		{ 
		print"<script> alert('Data Saved Successfuly')</script>"; 
		} 
		else 
		{ 
		print"<script> alert('Failed to save data into database');</script>"; 
		} 
	}
	else
	{
		print"<script> alert('Password and Confirm_Password mismatching');</script>"; 
	}
} 
?> 

<!DrOCTYPE html>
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
			<li class="dropdown"><a href="adddoctors.php"><img src="<?php echo $_SESSION['Pic']; ?>" style="border-radius:50%;" height="70" width="70"> <i class="bi bi-chevron-down"></i></a>
               <ul>
              <li><a href="UserViewPrecriptions.php">View Precriptions</a></li>
              <li><a href="UserUploadTestReport.php">Upload Test Reports</a></li>
              <li><a href="Logout.php">Logout</a></li>
                <?php }?>        
            </ul>				
            </ul>
          </li>
          </li>
          
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
    </div>
  </header><!-- End Header -->
  <main id="main">
  <section id="count" class="counts">
  <div class="container">
    <div class="row">
	</div>
	</div>
	</section>
    <!-- ======= Appointment Section ======= -->
	<section id="hero" class="d-flex align-items-center">
  </section>
  <section class="appointment section-bg">
      <div class="container">
	  <div class="row align-items-center">
	  <div class="col-lg-6">
	    <div class="section-title">
		<h2>Register Form</h2>
        </div>
      <form action="register.php" method='POST' enctype="multipart/form-data">
	  <div class="form-group">
    <input type="text" class="form-control" Name="Name" placeholder ="Name" required>
  </div>
  </br>
   <div class="form-group">
    <input type="number" class="form-control" Name="Age" placeholder ="Age" required>
  </div>
  </br>
   <div class="form-group">
    Male<input type="radio"  id="Name" Name="Gender" Value="Male" required>Female<input type="radio"  id="Name" Name="Gender" Value="Female" required> 
  </div>
  </br>
  <div class="form-group">
    <input type="tel" class="form-control" Name="Phone" placeholder ="Phone" required>
  </div>
  </br>
  <div class="form-group">
    <input type="email" class="form-control" Name="Email" placeholder ="Email" required>
  </div>
  </br>
  <div class="form-group">
    <input type="password" class="form-control" Name="Password" placeholder ="Password" required>
  </div>
  </br>
  <div class="form-group">
    <input type="password" class="form-control" Name="Confirm_Password" required placeholder ="Confirm Password">
  </div>
  </br>
  
  <div class="form-group">
    Profile Pic:<input type="file" class="form-control" Name="Pic"  required>
  </div>
  
  </br>
  <div class="col-lag-12 form-group">
    
    <textarea type="text" class="form-control" placeholder ="Address" required rows=5 Name="Address"></textarea>
  </div> 
  </br>
  </br>
  <div class="col-lag-12 form-group">    
    <input type="submit" class="btn btn-success" name="Register" value="Register">
  </div>
  </br>
</form>
      </div>
      </div>
      </div>
    </section><!-- End Appointment Section --> 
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