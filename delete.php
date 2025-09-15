<?php
include('db.php');
$key = $_GET['q'];
$Type = $_GET['r'];
if($Type=='User')
{
	$q="DELETE FROM `register` WHERE  Email='$key'";
	$r=$conn->query($q);
	if($r == true)
	{
		echo"<script>alert('Delete succussfully');window.location.href='Deactivate.php'</script>";
		
	}
	else
	{
		
		echo"<script>alert('Delete Failed');window.location.href='Deactivate.php'</script>";
	}
}
if($Type =='Clinic')
{
	$q="DELETE FROM `clinic` WHERE  Clinic_Email='$key'";
			$r=$conn->query($q);
			if($r == true)
			{
				echo"<script>alert('Delete succussfully');window.location.href='DeleteClinic.php'</script>";
				
			}
			else
			{
				
				echo"<script>alert('Delete Failed');window.location.href='DeleteClinic.php'</script>";
			}
}

if($Type =='Doctor')
{
	$q="DELETE FROM `doctor1` WHERE  Doctor_Email='$key'";
			$r=$conn->query($q);
			if($r == true)
			{
				echo"<script>alert('Delete succussfully');window.location.href='DeleteDoctor.php'</script>";
				
			}
			else
			{
				
				echo"<script>alert('Delete Failed');window.location.href='DeleteDoctor.php'</script>";
			}
}

if($Type =='Hospital')
{
	$q="DELETE FROM `hospitals` WHERE  Hospital_Email='$key'";
			$r=$conn->query($q);
			if($r == true)
			{
				echo"<script>alert('Delete succussfully');window.location.href='DeleteHospital.php'</script>";
				
			}
			else
			{
				
				echo"<script>alert('Delete Failed');window.location.href='DeleteHospital.php'</script>";
			}
}

	
?>