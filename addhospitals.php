<?php 
include("db.php");
if(isset($_POST['Submit'])) 
{ 
  $Hospital_Name =$_POST['Hospital_Name']; 
  $Hospital_Email =$_POST['Hospital_Email'];
  $Hospital_id =$_POST['Hospital_id'];  
  $Address =$_POST['Address']; 
  $Phone= $_POST['Phone']; 
  $Services= $_POST['Services'];
  $About_Hospitals =$_POST['About_Hospitals'];
 
  	$Pic = basename($_FILES['Hospital_Pic']['name']);
  	
	$dir_path="Uploads/Hospitals/$Hospital_Email";
		if(is_dir($dir_path))
		{
			$Path=$dir_path."/".$Pic;
			
		}
		else
		{
			mkdir($dir_path);
			$Path=$dir_path."/".$Pic;
			
		}
		move_uploaded_file($_FILES['Hospital_Pic']['tmp_name'],$Path);
     $qry=" INSERT INTO `hospitals`(`Hospital_Name`, `Hospitals_Email`, `Hospital_id`, `Address`, `Phone`, `Hospital_Pic`, `Status`, `Services`, `About_Hospitals`) VALUES ('$Hospital_Name','$Hospital_Email','$Hospital_id','$Address','$Phone','$Path','Not Activated','$Services','$About_Hospitals')";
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
		<h2>Hospital Form</h2>
        </div>
       <form action="addhospitals.php" method='POST' enctype="multipart/form-data">
	 <div class="form-group">
					<input type="text" class="form-control" Name="Hospital_Name" placeholder ="Hospital_Names" required>
				  </div>
				  </br>
				   <div class="form-group">
					<input type="Email" class="form-control" Name="Hospital_Email" placeholder ="Hospital_Email" required>
				  </div>
				  </br>
				  <div class="form-group">
					<input type="text" class="form-control" Name="Hospital_id" placeholder ="Hospital_id" required>
				  </div>
				  </br>
				  <div class="form-group">
					<input type="tel" class="form-control" Name="Address" placeholder ="Address" required> 
				  </div>
				  </br>
				  <div class="col-lag-12 form-group">
					<textarea type="text" class="form-control" placeholder ="Phone" rows=5 Name="Phone" required></textarea>
				  </div> 
				  </br>
				  <div class="form-group">
					Hospital_Pic:<input type="file" class="form-control" Name="Hospital_Pic" required>
				  </div> 
				  </br>
				  </br>
				  <div class="col-lag-12 form-group">
					<textarea type="text" class="form-control" placeholder ="Services" rows=5 Name="Services" required></textarea>
				  </div> 
				  </br>
				  <div class="col-lag-12 form-group">
					<textarea type="text" class="form-control" placeholder ="About_hospitals"  Name="About_Hospitals" required></textarea>
				  </div> 
				  </br>
				    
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
		<h2>Hosptial Details</h2>
		<div class = "panel panel-default">
					
					 <table class = "table table-bordered">
					 <thead>
						<th>Hospital_Name</th>
						<th>Hospital_Email</th>
						<th>Hospital_id</th>
						<th>Address</th>
						<th>Phone</th>
						<th>Hospital_Pic</th>
						<th>Services</th>
						<th>About_hospitals</th>
						
						<th></th>
						
					 </thead>
					   <?php 
							
							include("db.php");
							$q="SELECT * FROM hospitals";
							$r=$conn->query($q);
							if($r->num_rows > 0)
							{
								while($row=$r->fetch_assoc())
								{
									$Key=$row['Hospitals_Email'];
									echo "<tr>";
									echo"<td>".$row['Hospital_Name']."</td>";
									echo"<td>".$row['Hospitals_Email']."</td>";
									echo"<td>".$row['Hospital_id']."</td>";
									echo"<td>".$row['Address']."</td>";
									echo"<td>".$row['Phone']."</td>";
									echo"<td>".$row['Services']."</td>";
									echo"<td>".$row['About_Hospitals']."</td>";
									echo"<td><img src='".$row['Hospital_Pic']."' height='100' width='100'></td>";
									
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