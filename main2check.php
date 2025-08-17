<?php 
  
session_start(); 
       
$_SESSION['tour_1'] = $_POST['tour_1']; 
  
$_SESSION['Date'] = $_POST['Depertur']; 
?>
<?php
include('conn.php');
$tour_1=$_POST['tour_1'];
$Date=$_POST['Depertur'];
$count = count ($tour_1);
for($i = 0; $i< $count; $i++)
{
 $tour=$tour_1[$i];
}
$sql="select * from flight where tour ='$tour' and DATE ='$Date'";

$res=mysqli_query($conn, $sql);

if($result=mysqli_fetch_assoc($res))
{
    header('location:main2.php');
}
else
{ header('location:notavailable.html'); }
?>