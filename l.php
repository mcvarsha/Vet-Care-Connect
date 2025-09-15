 <?php 
include("db.php");
session_start();
if(isset($_POST['Login'])) 
{ 
	$LoginEmail =$_POST['Email']; 
	$LoginPassword =$_POST['Password']; 
	$Type = $_POST['Type'];
	if($LoginEmail == 'admin@gmail.com' && $LoginPassword ='admin')
	{
		$_SESSION['Admin']= $LoginEmail;
		header("location:admindashboard.php");	
	}
	if($Type== 'Users')
	{
		$q="SELECT Email,Password,Pic FROM register WHERE Email='$LoginEmail' AND Password='$LoginPassword'";
		$r=$conn->query($q);
		if($r == true)
		{
			while($row = $r->fetch_assoc())
			{
				$Pic = $row['Pic'];
			}
			$_SESSION['User']=$LoginEmail;
			$_SESSION['Pic']=$Pic;
			header("location:index.php");
		}
	}
	if($Type== 'Doctors')
	{
		$q="SELECT Doctor_Email ,Doctor_Phone,Doctor_photo FROM doctor1 WHERE Doctor_Email='$LoginEmail' AND Doctor_Phone='$LoginPassword'";
		$r=$conn->query($q);
		if($r == true)
		{
			while($row = $r->fetch_assoc())
			{
				$Pic = $row['Doctor_photo'];
			}
			$_SESSION['Doctors']=$LoginEmail;
			$_SESSION['Pic']=$Pic;
			header("location:Doctordashboard.php");
		}
	}
	
	if($Type== 'Clinic')
	{
		$q="SELECT Clinic_Email,Phone,Clinic_pic FROM clinic WHERE Clinic_Email='$LoginEmail' AND Phone='$LoginPassword'";
		$r=$conn->query($q);
		if($r == true)
		{
			while($row = $r->fetch_assoc())
			{
				$Pic = $row['Clinic_pic'];
			}
			$_SESSION['Clinic']=$LoginEmail;
			$_SESSION['Clinic_pic']=$Pic;
			header("location:clinicdashboard.php");
		}
	}

	if($Type== 'Hospitals')
	{
	
		echo"sk";
		$q="SELECT Hospitals_Email,Phone,Hospital_Pic FROM hospitals WHERE Hospitals_Email='$LoginEmail' AND Phone='$LoginPassword'";
		$r=$conn->query($q);
		if($r == true)
		{
			while($row = $r->fetch_assoc())
			{
				$Pic = $row['Hospital_Pic'];
			}
			$_SESSION['Hospital']=$LoginEmail;
			$_SESSION['Hospital_Pic']=$Pic;
			header("location:hospitaldashboard.php");
		}
	}
	}	
?> 