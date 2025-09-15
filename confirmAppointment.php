<?php
include('db.php');
session_start();
if($_SESSION['Doctors'])
{
	$key=$_SESSION['Doctors'];
	$Type='Doctor';
}
if($_SESSION['Clinic'])
{
	$key=$_SESSION['Clinic'];
	$Type='Clinic';
}
if($_SESSION['Hospital'])
{
	$key=$_SESSION['Hospital'];
	$Type='Hospital';
}
$user_email = $_GET['q'];

$q="UPDATE appointment SET Status='Booked' WHERE User_Booked='$user_email' AND id='$key'"; 
$r=$conn->query($q);
if($r == true)
{
		echo"<script>alert('Booking Confirmed');window.location.href='View".$Type."Appointment.php';</script>";
}
else
{
	echo"<script>alert('Failed to Book appointment');window.location.href='View".$Type."Appointment.php';</script>";
}
?>