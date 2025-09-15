<?php
include('db.php');
session_start();
if(isset($_POST['Submit']))
{
 $Email=$_POST['Email'];
 $Password=$_POST['Password'];
 $Type=$_POST['Type'];
 if($Type == 'admin')
 {
	 if($Email == 'admin@gmail.com' && $Password =='admin')
	 {
		 header("Location:admindashboard.php");
	 }	 
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Admin</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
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

      <h1 class="logo me-auto"><a href="index.html">Webdoctor</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

     <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="admindashboard.php">Dashboard</a></li>
          <li class="dropdown"><a href="#"><span>Users</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="Activate.php">Activate</a></li>
              <li><a href="Deactivate.php">Deactivate</a></li>             
            </ul>
          </li> 
		  <li class="dropdown"><a href="addclinics.php"><span>Clinics</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="AddClinics.php">Add Clinics</a></li>
              <li><a href="DeleteClinic.php">Delete Clinics</a></li>             
            </ul>
          </li>  
		  <li class="dropdown"><a href="addhospitals.php"><span>Hospitals</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="addhospitals.php">Add Hospitals</a></li>
              <li><a href="DeleteHospital.php">Delete Hospitals</a></li>             
            </ul>
          </li> 
		  <li class="dropdown"><a href="adddoctors.php"><span>Doctor</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="adddoctors.php">Add Doctor</a></li>
              <li><a href="DeleteDoctor.php">Delete Doctor</a></li>             
            </ul>
          </li>
          <li><a class="nav-link scrollto" href="logout.php">logout</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
	  </div>

     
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
      <div class="container">
	  <div class="row align-items-center">
	  <div class="col-lg-4">
	    <div class="section-title">
		<h2>User Activatations Details</h2>
		<div class = "panel panel-default">
					
					 <table class = "table table-bordered">
					 <thead>
						<th>Name</th>
						<th>Email</th>
						<th>Phone</th>
						<th>Address</th>
						<th>Age</th>
						<th>Gender</th>
						<th>Pic</th>
						<th></th>
						
					 </thead>
					   <?php 
							
							include("db.php");
							$q="SELECT * FROM register";
							$r=$conn->query($q);
							if($r->num_rows > 0)
							{
								while($row = $r->fetch_assoc())
								{
									$Key=$row['Email'];
									echo "<tr>";
									echo"<td>".$row['Name']."</td>";
									echo"<td>".$row['Email']."</td>";
									echo"<td>".$row['Phone']."</td>";
									echo"<td>".$row['Address']."</td>";
									echo"<td>".$row['Age']."</td>";
									echo"<td>".$row['Gender']."</td>";
									echo"<td><img src='".$row['Pic']."' height='100' width='100'></td>";
									$status=$row['Status'];
									if($status=='Not Activated')
									{			
										echo"<td><a class='btn btn-success' href='confirm.php?q=".$Key."'>Activate</a></td>";
									}
									echo "</tr>";
								}
							}
							else
							{
								echo"<tr><td>Users yet to register</td></tr>";
							}
					   
					   ?>
					 </table>
				  </div>
	   </div>
      </div>
      </div>
      </div>
    </section><!-- End Appointment Section -->

				
   </body>
</html>
    

   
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