<?php
include('db.php');
 $key = $_GET['q'];
$q="Update register SET Status='Activated' WHERE Email='$key'";
$r=$conn->query($q);
if($r == true)
{
	echo"<script>alert('Activations Process completed');window.location.href='Activate.php'</script>";
	
}
else
{
	
	echo"<script>alert('Activations Process Failed');window.location.href='Activate.php'</script>";
}


	
?>