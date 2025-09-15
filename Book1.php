<?php
include("db.php");
session_start();
if(!isset($_SESSION['User']))
{
	header("location:login.php");
}
include("sendingMail.php");
if(isset($_POST['Submit']))
{

		$Type=$_GET['q'];
		if($Type=='doctor1')
		{
			$DoctorName='Doctor';
			$DoctorDepartment='Doctor';
		}		
		else
		{
			$DoctorName=$_POST['DoctorName'];
			$DoctorDepartment=$_POST['DoctorDepartment'];
		}
		$User_Email=$_SESSION['User'];
		$booked_on=date('Y.m.d H.m.s');
		$Date=$_POST['Date'];
		$Time=$_POST['Time'];
		$Reason=$_POST['Reason'];
		$BookedEmail=$_SESSION['BookedId'];
		$Type = $_SESSION['Type'];
		
		$check = "SELECT Booked_Date,Booked_Time,Id FROM appointment WHERE Booked_Date='$Date' AND Booked_Time='$Time' AND Id='$BookedEmail'";
		$rs=$conn->query($check);
		if($rs->num_rows > 0 )
		{
			echo "<script>alert('Appointment Not Available for Selected Data and Time');window.location.href='index.php';</script>";
		}
		else
		{
				$qry="INSERT INTO appointment(`Type`, `User_Booked`, `Booked_Date`, `Booked_Time`, `Booked_On`, `Id`,`DepartmentBooked`,`DoctorName`,`Reason`) VALUES
				('$Type','$User_Email','$Date','$Time','$booked_on','$BookedEmail','$DoctorDepartment','$DoctorName','$Reason')";
				$result = $conn->query($qry);		
				if($result == true) 
					{ 
						$recipient=$_SESSION['User'];
						$subject = 'Appointment Booked';
						$message = "Your Appointment has been Booked with Doctor on $Date at $Time";
						send_mail($recipient,$subject,$message);
						print"<script> alert('Appointment Requested Successfuly');window.location.href='index.php';</script>"; 
					} 
					else 
					{ 
						print"<script> alert('Failed To Book Appointment');window.location.href='index.php';</script>"; 
					} 
		}
}
?>