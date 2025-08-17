<?php
include('conn.php');
$userid=$_POST['userid'];
$pass=$_POST['pass'];
$sql="select * from logincheck where email='$userid' and password='$pass' ";
$res=mysqli_query($conn,$sql);
if($result=mysqli_fetch_assoc($res))
{
$_SESSION['userid']=$result['userid']; 
header('location:mainfile.html');
}
else
{ header('location:login.html'); }
?>