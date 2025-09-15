<?php
include('db.php');
session_start();
$r=$_SESSION['Type'];
$id=$_SESSION['id'];
$Email=$_SESSION['User_Email'];
if(isset($_POST['Prescribe']))
{
	$Prescriptions=$_POST['Prescriptions'];
	
	$Q="Update appointment SET Prescriptions='$Prescriptions' WHERE id='$id' AND User_Booked='$Email'";
	$R = $conn->query($Q);
	if($R == true)
	{
			echo"<script>alert('Prescription Details Sent Successfully');window.location.href='ViewMoreDetails.php?q=".$Email."&r=".$r."';</script>";
	}
	else
	{
		
			echo"<script>alert('Failed to Send Prescription Details');window.location.href='ViewMoreDetails.php?q=".$Email."&r=".$r."';</script>";
	}
}
?>