<?php
$host='localhost';
$username='root';
$password='';
$db_name='web_doctor';

$conn = new mysqli($host,$username,$password,$db_name);
if($conn -> connect_error)
   die("Connection Error : ".$conn->connect_error);
   
?>   