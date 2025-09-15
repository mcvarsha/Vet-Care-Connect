<?php
include('db.php');
session_start();

if(isset($_SESSION['Doctors']))
{
	$_SESSION['id']=$_SESSION['Doctors'];
	$_SESSION['Type']=$_GET['r'];
}
else if(isset($_SESSION['Hospital']))
{
	$_SESSION['id']=$_SESSION['Hospital'];
	$_SESSION['Type']=$_GET['r'];

}
else if(isset($_SESSION['Clinic']))
{
	$_SESSION['id']=$_SESSION['Clinic'];
	$_SESSION['Type']=$_GET['r'];

}
$id=$_SESSION['id'];
$type=$_SESSION['Type'];
$Email = $_GET['q'];
$_SESSION['User_Email']= $Email;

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

     <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar order-last order-lg-0">
       <ul>
          <li><a class="nav-link scrollto active" href="<?php echo $type;?>dashboard.php">Dashboard</a></li>
          <li><a href="View<?php echo $type;?>Appointment.php"><span>View Appointment</span></i></a>
          </li> 
		  <li><a href="View<?php echo $type;?>Patients.php"><span>View Patients</span></a> 
          </li>  
		  <li><a href="View<?php echo $type;?>Report.php"><span>View Files/Reports</span> </a>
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
	
 <section id="about" class="about">
      <div class="container-fluid">
	<?php  
	$qry1="SELECT * FROM register WHERE Email='$Email'";
	$r1 = $conn->query($qry1);
	if($r1->num_rows > 0 )
	{
		while($row = $r1->fetch_assoc())
		{
	?>
        <div class="row">
          <div class="col-xl-5" style="background-image:url(<?php echo $row['Pic'];?>);background-size:cover;">
            <a href="" class=""></a>
          </div>

          <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
            <h3><?php echo $row['Name'];?></h3>
          
            <div class="icon-box">
              <div class="icon"><i class="bx bx-building"></i></div>
              <h4 class="title"><a href="">Email</a></h4>
              <p class="description"><?php echo $row['Email'];?></p>
            </div>   
			<div class="icon-box">
              <div class="icon"><i class="bx bx-user-pin"></i></div>
              <h4 class="title"><a href="">Phone </a></h4>
              <p class="description"><?php echo $row['Phone'];?></p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-phone"></i></div>
              <h4 class="title"><a href="">Address:</a></h4>
              <p class="description"><?php echo $row['Address'];?></p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-home"></i></div>
              <h4 class="title"><a href="">Gender:</a></h4>
              <p class="description"><?php echo $row['Gender'];?></p>
            </div>
			
          </div>
        </div>
		<hr>
		<?php 
				$sql ="SELECT Prescriptions,Reason FROM appointment WHERE User_Booked='$Email' AND id='$id'";
				$rs=$conn->query($sql);
				if($rs->num_rows > 0)
				{
					while($rw=$rs->fetch_assoc())
					{
			  ?>
		<div class="row">
		<div class="col-lg-6">
				<div class="icon-box">
              <div class="icon"><i class="bx bx-capsule"></i></div>
              <h4 class="title"><a href="">Previous Precriptions:</a></h4>
			 
              <p class="description"><?php echo $rw['Prescriptions'];?></p>
            </div>	
		</div>
			<div class="col-lg-6">
				<div class="icon-box">
              <div class="icon"><i class="bx bx-capsule"></i></div>
              <h4 class="title"><a href="">Reason:</a></h4>
			 
              <p class="description"><?php echo $rw['Reason'];?></p>
            </div>	
		</div>
			<?php		
					}
				}
				?>
		<div class="col-lg-6">
			<form action="Prescribe.php" method="POST">
				<div class="form-group">
					<textarea type="text" rows="5" class="form-control" Name="Prescriptions" placeholder="Medical Prescriptions"></textarea>
				  </div></br></br>
				  <div class="form-group">
					<input type="submit"class="btn btn-success" value="Prescribe" name="Prescribe">
				   </div>
			</form>
			</div>
		</div>
		<hr>
<?php 
				}
			}
?>
      </div>
    </section><!-- End About Section -->
				
 <!-- ======= Footer ======= -->
  <footer id="footer">

    <div class="footer-top">
      <div class="container">
        <div class="row">

    <div class="container d-md-flex py-4">

      <div class="me-md-auto text-center text-md-start">
        <div class="copyright">
          &copy; Copyright <strong><span>Medilab</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/medilab-free-medical-bootstrap-theme/ -->
          Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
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