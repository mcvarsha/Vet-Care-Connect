<?php 
include("db.php");
if(isset($_POST['Submit'])) 
{ 
  $Doctor_Name =$_POST['Doctor_Name']; 
  $Doctor_Email =$_POST['Doctor_Email'];
  $Doctor_Phone =$_POST['Doctor_Phone'];  
  $Doctor_address =$_POST['Doctor_address']; 
  $Doctor_Speciality= $_POST['Doctor_Speciality']; 
  $Doctor_working_hospital= $_POST['Doctor_working_hospital'];  
  $Year_of_experience= $_POST['Year_of_experience'];
  $Gender =$_POST['Gender'];
 
  	$Pic = basename($_FILES['Doctor_photo']['name']);
  	$Pic1 = basename($_FILES['Doctor_Certificate']['name']);
	
	$dir_path="Uploads/Doctors/$Doctor_Email";
		if(is_dir($dir_path))
		{
			$Path1=$dir_path."/".$Pic;
			$Path2=$dir_path."/".$Pic1;
		}
		else
		{
			mkdir($dir_path);
			$Path1=$dir_path."/".$Pic;
			$Path2=$dir_path."/".$Pic1;
		}
		move_uploaded_file($_FILES['Doctor_photo']['tmp_name'],$Path1);
		move_uploaded_file($_FILES['Doctor_Certificate']['tmp_name'],$Path2);
     $qry=" INSERT INTO `doctor1`(`Doctor_Name`, `Doctor_Email`, `Doctor_Phone`, `Doctor_address`, `Doctor_Speciality`, `Doctor_working_hospital`, `Year_of_experience`, `Gender`, `Doctor_Certificate`, `Doctor_photo`) VALUES ('$Doctor_Name','$Doctor_Email','$Doctor_Phone','$Doctor_address','$Doctor_Speciality','$Doctor_working_hospital','$Year_of_experience','$Gender','$Path2','$Path1')";
		$result=$conn->query($qry); 
		if($result == true) 
		{ 
		print"<script> alert('Data Saved Successfuly')</script>"; 
		} 
		else 
		{ 
		print"<script> alert('Data failed');</script>"; 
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
              <li><a href="DeleteHospitals.php">Delete Hospitals</a></li>             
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
		
    <section class="appointment section-bg">
      <div class="container">
	  <div class="row align-items-center">
	  <div class="col-lg-12">
	    <div class="section-title">
		<h2>Doctor Form</h2>
        </div>
      <form action="Adddoctors.php" method='POST' enctype="multipart/form-data">
			<div class="form-group">
				<input type="text" class="form-control" Name="Doctor_Name" placeholder ="Doctor_Name"required>
			  </div>
			  </br>
			   <div class="form-group">
				<input type="Email" class="form-control" Name="Doctor_Email" placeholder ="Doctor_Email"required>
			  </div>
			  </br>
			  <div class="form-group">
				<input type="tel" class="form-control" Name="Doctor_Phone" placeholder ="Doctor_Phone"required>
			  </div>
			  </br>
			  <div class="form-group">
				<input type="text" class="form-control" Name="Doctor_address"required placeholder ="Doctor_address"></textarea>
			  </div>
			  </br>
			  <div class="col-lag-12 form-group">
				<input type="text" class="form-control" placeholder ="Doctor_Speciality"required  Name="Doctor_Speciality"></textarea>
			  </div> 
			  </br>
			  <div class="col-lag-12 form-group">
				<input type="text" class="form-control" placeholder ="Doctor_working_hospital"required Name="Doctor_working_hospital"></textarea>
			  </div>  
			  </br>
			  <div class="col-lag-12 form-group">
				<input type="text" class="form-control" placeholder ="Year_of_experience"required  Name="Year_of_experience"></textarea>
			  </div> 
			  </br>
			  <div class="form-group">
				Male<input type="radio"  id="Name" Name="Gender" Value="Male">Female<input type="radio" required id="Name" Name="Gender" Value="Female">
			  </div>
			  </br>
			   <div class="form-group">
			   Doctor_Certificate:<input type="file" class="form-control" Name="Doctor_Certificate" required>
			  </div>  
			  </br>
			 <div class="form-group">
			   Doctor_photo:<input type="file" class="form-control" Name="Doctor_photo" required>
			  </div>   
			  </br>
			  <div class="col-lag-12 form-group">    
				<input type="submit" class="btn btn-success" name="Submit" value="Submit">
			  </div>
			  </br>
			</form>
      </div>
      </div>
      </div>
 </section><!-- End Appointment Section -->
	
   <section class="appointment section-bg">
      <div class="container">
	  <div class="row align-items-center">
	  <div class="col-lg-6">
	    <div class="section-title">
		<h2>Doctor Details</h2>
		<div class = "panel panel-default">
					
					 <table class = "table table-bordered">
					 <thead>
						<th>Doctor_Name</th>
						<th>Doctor_Email</th>
						<th>Doctor_Phone</th>
						<th>Doctor_Address</th>
						<th>Doctor_Speciality</th>
						<th>Doctor_working_hospital</th>
						<th>Year_of_experience</th>
						<th>Doctor_Certificate</th>
						<th>Doctor_photo</th>
						
						<th></th>
						
					 </thead>
					   <?php 
							
							include("db.php");
							$q="SELECT * FROM doctor1";
							$r=$conn->query($q);
							if($r->num_rows > 0)
							{
								while($row=$r->fetch_assoc())
								{
									$Key=$row['Doctor_Email'];
									echo "<tr>";
									echo"<td>".$row['Doctor_Name']."</td>";
									echo"<td>".$row['Doctor_Email']."</td>";
									echo"<td>".$row['Doctor_Phone']."</td>";
									echo"<td>".$row['Doctor_address']."</td>";
									echo"<td>".$row['Doctor_Speciality']."</td>";
									echo"<td>".$row['Doctor_working_hospital']."</td>";
									echo"<td>".$row['Year_of_experience']."</td>";
									echo"<td>".$row['Doctor_Certificate']."</td>";
									echo"<td><img src='".$row['Doctor_photo']."' height='100' width='100'></td>";
									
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
    </section><!-- End Appointment Section -->			
   </body>
</html>    
   </main>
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