<?php 
include("db.php");
if(isset($_POST['Submit'])) 
{ 
  $Clinic_Name =$_POST['Clinic_Name']; 
  $Clinic_Email =$_POST['Clinic_Email'];
  $Clinic_id =$_POST['Clinic_id'];  
  $Address =$_POST['Address']; 
  $Phone= $_POST['Phone']; 
  $Services= $_POST['Services'];
  $About_Clinic =$_POST['About_Clinic']; 
  $Pic = basename($_FILES['Clinic_pic']['name']);
  $DoctorName =$_POST['DoctorName'];
  $Doctor_Specialization =$_POST['Doctor_Specialization'];
	$dir_path="Uploads/Clinics/$Clinic_Email";
		if(is_dir($dir_path))
		{
			$Path=$dir_path."/".$Pic;
		}
		else
		{
			mkdir($dir_path);
			$Path=$dir_path."/".$Pic;
		}
		move_uploaded_file($_FILES['Clinic_pic']['tmp_name'],$Path);


     $qry=" INSERT INTO `clinic`(`Clinic_Name`, `Clinic_Email`, `Clinic_id`, `Address`, `Phone`, `Clinic_pic`, `Services`, `About_Clinic`,`DoctorName`,`Doctor_Specialization`) VALUES ('$Clinic_Name','$Clinic_Email','$Clinic_id','$Address','$Phone','$Path','$Services','$About_Clinic','$DoctorName','$Doctor_Specialization')";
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
		<h2>Clinic Form</h2>
        </div>
			<form action="AddClinics.php" method='POST' enctype="multipart/form-data">
				  <div class="form-group">
				<input type="text" class="form-control" Name="Clinic_Name" placeholder ="Clinic_Name"required>
			  </div>
			  </br>
			   <div class="form-group">
				<input type="Email" class="form-control" Name="Clinic_Email" placeholder ="Clinic_Email"required>
			  </div>
			  </br>
			  <div class="form-group">
				<input type="text" class="form-control" Name="Clinic_id" placeholder ="Clinic_id"required>
			  </div>
			  </br>
			  <div class="form-group">
				<textarea input type="text" class="form-control" Name="Address"required placeholder ="Address"></textarea>
			  </div>
			  </br>
			  <div class="col-lag-12 form-group">
				<input type="tel" class="form-control" placeholder ="Phone"required rows=5 Name="Phone"></textarea>
			  </div> 
			  </br>
			 <div class="form-group">
			   Clinic_pic:<input type="file" class="form-control" Name="Clinic_pic"required >
			  </div>   
			  </br>
			  </br>
			  <div class="col-lag-12 form-group">
				<textarea type="text" class="form-control" placeholder ="Services"required rows=5 Name="Services"></textarea>
			  </div> 
			  </br>
			  <div class="col-lag-12 form-group">
				<textarea type="text" class="form-control" placeholder ="About_Clinic"required rows=5 Name="About_Clinic"></textarea>
			  </div> 
			  </br> 
			  <div class="col-lag-6 form-group">
				<textarea type="text" class="form-control" placeholder ="DoctorName"required rows=5 Name="DoctorName"></textarea>
			  </div> 
			  </br>
			  <div class="col-lag-6 form-group">
				<textarea type="text" class="form-control" placeholder ="Doctor_Specialization"required rows=5 Name="Doctor_Specialization"></textarea>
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
	</section>
	<section class="appointment section-bg">
      <div class="container">
	  <div class="row align-items-center">
	  <div class="col-lg-6">
	    <div class="section-title">
		<h2>Clinics Details</h2>
		<div class = "panel panel-default">
					
					 <table class = "table table-bordered">
					 <thead>
						<th>Clinic_Name</th>
						<th>Clinic_Email</th>
						<th>Clinic_id</th>
						<th>Address</th>
						<th>Phone</th>
						<th>Services</th>
						<th>About_Clinic</th>
						<th>Clinic_Pic</th>
						<th>DoctorName</th>
						<th>Doctor_Specialization</th>
						
						<th></th>
						
					 </thead>
					 
					   <?php 
							
							include("db.php");
							$q="SELECT * FROM clinic";
							$r=$conn->query($q);
							if($r->num_rows > 0)
							{
								while($row=$r->fetch_assoc())
								{
									$Key=$row['Clinic_Email'];
									echo "<tr>";
									echo"<td>".$row['Clinic_Name']."</td>";
									echo"<td>".$row['Clinic_Email']."</td>";
									echo"<td>".$row['Clinic_id']."</td>";
									echo"<td>".$row['Address']."</td>";
									echo"<td>".$row['Phone']."</td>";
									echo"<td>".$row['Services']."</td>";
									echo"<td>".$row['About_Clinic']."</td>";
									echo"<td><img src='".$row['Clinic_pic']."' height='100' width='100'></td>";
									echo"<td>".$row['DoctorName']."</td>";
									echo"<td>".$row['Doctor_Specialization']."</td>";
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
    
    