<?php 
include('conn.php'); 
$fname=$_POST['fname']; 
$lname=$_POST['lname']; 
$number=$_POST['number']; 
$sql="insert into ticketdetail (fname, lname , number) values ( '".$fname."' , '".$lname."' , '".$number."')"; 
mysqli_query($conn,$sql); 
header('location:beforepaymentpage.php'); 
?>
<?php
session_start();
$_SESSION['fname'] = $_POST['fname']; 
  
$_SESSION['lname'] = $_POST['lname']; 

$_SESSION['number'] = $_POST['number']; 
?> 