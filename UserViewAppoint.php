<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Webdoctor Bootstrap Template - Index</title>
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
			<li class="dropdown"><a href="adddoctors.php">View<i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="UserViewAppointment.php">View Appointment Booked</a></li>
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


<main id="main">
  <section id="count" class="counts">
  <div class="container">
    <div class="row">
	</div>
	</div>
	</section>
    <!-- ======= Appointment Section ======= -->
	
    <section class="appointment section-bg">
      <div class="container">
	  <div class="row align-items-center">
	  <div class="col-lg-12">
	    <div class="section-title">
		<h2>Appointment Details</h2>
		<div class = "panel panel-default">
					
					 <table class = "table table-bordered">
					 <thead>
						<th>Appointment Date</th>
						<th>Appointmen Time</th>
						<th>Booked On</th>
						<th>Doctor Booked</th>
						<th>Reason</th>
						<th>Status</th>
						<th>Booked Type</th>
						
						
					 </thead>
					   <?php 
							include("db.php");
							$UserEmail=$_SESSION['User'];
							$q="SELECT * FROM appointment WHERE User_Booked='$UserEmail'";
							$r=$conn->query($q);
							if($r->num_rows > 0)
							{
								while($row = $r->fetch_assoc())
								{
									$Type=$row['Type'];
									echo "<tr>";
									echo"<td>".$row['Booked_Date']."</td>";
									echo"<td>".$row['Booked_Time']."</td>";
									echo"<td>".$row['Booked_On']."</td>";
									if($Type == 'clinic' || $Type == 'hospitals')
									{
										echo"<td>".$row['DoctorName']."</td>";
									}
									else
									{		$doct=$row['id'];
											$q1="SELECT Doctor_Name FROM doctor1 WHERE Doctor_Email='$doct'";
											$r1=$conn->query($q1);
											if($r1->num_rows > 0)
											{
												while($row1 = $r1->fetch_assoc())
												{
													echo"<td>".$row1['Doctor_Name']."</td>";
												}
											}
									}
									echo"<td>".$row['Reason']."</td>";
									echo"<td>".$row['Status']."</td>";
									echo"<td>".strtoupper($row['Type'])."</td>";
									echo "</tr>";
								}
							}
							else
							{
								echo"<tr><td>You have not booked any appointment</td></tr>";
							}
					   
					   ?>
					 </table>
				  </div>
	   </div>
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
				
   </body>

</html>