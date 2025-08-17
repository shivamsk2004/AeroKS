<?php
include('conn.php');
$tour_1=$_POST['tour_1'];
$count = count ($tour_1);
for($i = 0; $i< $count; $i++)
{
 $tour=$tour_1[$i];
}
$Date=$_POST['Depertur'];
$sql="select * from flight where tour='$tour' and DATE='$Date'";

$res=mysqli_query($conn,$sql);
if($result=mysqli_fetch_assoc($res))
{
$_SESSION['tour']=$result['tour']; 
$_SESSION['Date']=$result['Date'];
header('location:main2.html');
}
else
{ header('location:mainfile.html'); }
?>