<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>After Search</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="ticketpage.css">
</head>
<body>
    <section>
        <div id="container-1">
            <div class="logo">
            <img src="all img\Eagle 2 Golden.png" alt="">
            </div>
            <div class="navbar">
                <li><a href="mainfile.html">Book</a></li>
                <li>Destination</li>
                <li><a href="giftcard.html">Gift Card</a></li>
                <li><a href="jetclub.html"target="_blank">Jet Club</a></li>
                <li><a href="cargo.php" target="_blank">Cargo</a></li> 
                <li>Hotels</li>
                <li><a href="help.html">help</a></li>
            </div>
            <div class="login">
                <i class="fa-regular fa-user" style="color: #ffffff;"></i>&#160;<a href="login.html">Login</a>&#160;|&#160;
                <a href="signup.html">Signup</a>
            </div>
    </section>
    <section>
        <div class="container-2">
            <h1 class="ticketdetails">Ticket Details</h1>
            <div class="ticketbox-1">
                <div class="box-1">
                    <span>Congratulations</span><br>
                    <div class="book">Your Booking is Confirmed.&#160;<i class="fa-solid fa-circle-check" style="color: #20c200;"></i><br></div>
                    Your reservation For --- flight is confirmed.
                </div>
                <div class="smallelement-1">
                    <div class="smallbox-1">
                        <span>Booking Time:-</span>
<?php
$randDate = new DateTime();
$randDate->setTime(mt_rand(0, 23), mt_rand(0, 59));
echo $randDate->format('H:i')."  ";  // or whatever format you need
?>
<?php
$i = 0;
$weekday = array(); // Create Array
$weekday['1'] = 'Sunday';
$weekday['2'] = 'Monday';
$weekday['3'] = 'Tuesday';
$weekday['4'] = 'Wednesday';
$weekday['5'] = 'Thursday';
$weekday['6'] = 'Friday';
$weekday['7'] = 'Saturday';
while ($i < 1) {
    echo $weekday[rand(1,7)];
    $i++;
}
    ?>
                    </div>
                    <div class="smallbox-1">
                        <span>Customer Name:-</span>
<?php
$fname=$_SESSION['fname'];
echo $fname;
?>
                    </div>
                </div>
                <div class="smallelement-2">
                    <h1>Flight Details</h1>
                </div>
                <div class="smallelement-3">
                    <div class="smallbox-2">


                        <span>Journey:-</span>
<?php
include('conn.php');
$tour_1=$_SESSION['tour_1'];
$Date=$_SESSION['Date'];
$count = count ($tour_1);
for($i = 0; $i< $count; $i++)
{
 $tour=$tour_1[$i];
}
$sql="select * from flight where tour='$tour' and DATE='$Date'";

$res=mysqli_query($conn, $sql);

while($result=mysqli_fetch_assoc($res))
{
echo $result['tour'];
}
?>
<br>
<br>
<span>PNR no:-</span>
<?php
$letters = array_merge(range('A','Z'));
$let=array_merge(range('A','Z'));
$gta=array_merge(range('A','Z'));
echo $letters[rand(0,25)].$let[rand(0,25)].$gta[rand(0,25)].(rand());;
?>
                    </div>
                    
                    <div class="smallbox-3">


                       <span> Depurture time </span>
<?php
$randDate = new DateTime();
$randDate->setTime(mt_rand(0, 23), mt_rand(0, 59));
echo $randDate->format('H:i')."  ";  // or whatever format you need
?>
<?php
$i = 0;
$weekday = array(); // Create Array
$weekday['1'] = 'Sunday';
$weekday['2'] = 'Monday';
$weekday['3'] = 'Tuesday';
$weekday['4'] = 'Wednesday';
$weekday['5'] = 'Thursday';
$weekday['6'] = 'Friday';
$weekday['7'] = 'Saturday';
while ($i < 1) {
    echo $weekday[rand(1,7)];
    $i++;
}
    ?> 
    <br>
    <br>
<span>Seat no:- </span>  
<?php
$letters = array_merge(range('A','D'));
echo $letters[rand(0,3)]."-".(rand(10,30));
?>   


                    </div>
                    <div class="smallbox-3">


                        <span>Arrival time </span>
<?php
$randDate = new DateTime();
$randDate->setTime(mt_rand(0, 23), mt_rand(0, 59));
echo $randDate->format('H:i')."  ";  // or whatever format you need
?>
<?php
$i = 0;
$weekday = array(); // Create Array
$weekday['1'] = 'Sunday';
$weekday['2'] = 'Monday';
$weekday['3'] = 'Tuesday';
$weekday['4'] = 'Wednesday';
$weekday['5'] = 'Thursday';
$weekday['6'] = 'Friday';
$weekday['7'] = 'Saturday';
while ($i < 1) {
    echo $weekday[rand(1,7)];
    $i++;
}
?>
<br>
<br>
<span>Class:-</span>
<?php
include('conn.php');
$tour_1=$_SESSION['tour_1'];
$Date=$_SESSION['Date'];
$class=$_SESSION['class'];

$count = count ($tour_1);
for($i = 0; $i< $count; $i++)
{
 $tour=$tour_1[$i];
}
$sql="select *,amount from flight where tour='$tour' and DATE='$Date'";

$res=mysqli_query($conn, $sql);

$result=mysqli_fetch_assoc($res);   

if($class=='Economy')
 { 
    echo "Economy";
 }
 else
 {
    echo "Business";
 }
?>


                    </div>
                </div>
                <div class="smallelement-4">
                    <!-- <div class="minibox-4">
                        <span>PNR no:-</span>
<?php
// $letters = array_merge(range('A','Z'));
// $let=array_merge(range('A','Z'));
// $gta=array_merge(range('A','Z'));
// echo $letters[rand(0,25)].$let[rand(0,25)].$gta[rand(0,25)].(rand());;
?>
                    </div> -->
                    <!-- <div class="smallbox-5">
                        <span>Seat no:- </span>  
<?php
// $letters = array_merge(range('A','D'));
// echo $letters[rand(0,3)]."-".(rand(10,30));
?>                     
                    </div> -->
                    <!-- <div class="smallbox-5">
                        <span>Class:-</span>
                        <?php
// include('conn.php');
// $tour_1=$_SESSION['tour_1'];
// $Date=$_SESSION['Date'];
// $class=$_SESSION['class'];

// $count = count ($tour_1);
// for($i = 0; $i< $count; $i++)
// {
//  $tour=$tour_1[$i];
// }
// $sql="select *,amount from flight where tour='$tour' and DATE='$Date'";

// $res=mysqli_query($conn, $sql);

// $result=mysqli_fetch_assoc($res);   

// if($class=='Economy')
//  { 
//     echo "Economy";
//  }
//  else
//  {
//     echo "Business";
//  }
// ?>
                    </div> -->
                </div>
                <div class="smallelement-5">
                    <span>Luggage:-</span>
                    Extra bags allowance upto 8KG <br> <br>
                    <span>Mobile number:-</span>
                    <?php
$number=$_SESSION['number'];
echo $number;
?>
                </div>
                <div class="smallelement-6">
                    <h1>Ticket Fare</h1>
                </div>
                <div class="smallelement-7">
                    <div class="box-2">
                        <div class="innerbox-2">
                            <div class="box-4">
                                Convenience fee may apply&#160;<i class="fa-solid fa-circle-info" style="color: #ff0000;"></i>
                            </div>
                        
                            <div class="box-6">
                                <div class="items">
                                    Items
                                </div>
                                <div class="element-7">
                                    Price summary
                                </div>
                            </div>
                            <div class="box-7">
                                <div class="element-8">
                                    Adult (RedEagle saver fare) <br>
                                    CUTE fee <br>
                                    RCS fee <br>
                                    Passenger Service fee <br>
                                    User Development Fee-Departure <br>
                                    (UDF)
                                </div>
                                <div class="element-9">
                                    <span>
            <?php
            include('conn.php');
            $tour_1=$_SESSION['tour_1'];
            $Date=$_SESSION['Date'];            
            $count = count ($tour_1);
            for($i = 0; $i< $count; $i++)
            {
             $tour=$tour_1[$i];
            }
            $sql="select *,amount from flight where tour='$tour' and DATE='$Date'";
            
            $res=mysqli_query($conn, $sql);
            
            $result=mysqli_fetch_assoc($res);   
            
            if($class=='Economy')
             { 
                echo "₹"."".($result['amount']);
             }
             else
             {
                echo "₹"."".($result['amount'])+2200;
             }
            ?>
                                    </span> <br>
                                    ₹&#160;75 <br>
                                    ₹&#160;100 <br>
                                    ₹&#160;91 <br>
                                    ₹&#160;61 <br>
                                </div>
                            </div>
                            <hr>
                            <div class="box-8">
                                <div class="element-10">
                                    <h1>Paid Amount</h1>
                                    (Incl.of taxes & Insurance)
                                </div>
                                <div class="element-11">
                                <?php
            include('conn.php');
            $tour_1=$_SESSION['tour_1'];
            $Date=$_SESSION['Date'];
            
            $count = count ($tour_1);
            for($i = 0; $i< $count; $i++)
            {
             $tour=$tour_1[$i];
            }
            $sql="select *,amount from flight where tour='$tour' and DATE='$Date'";
            
            $res=mysqli_query($conn, $sql);
            
            $result=mysqli_fetch_assoc($res);   
            
            if($class=='Economy')
             { 
                echo "₹"."".($result['amount'])+655.52;
             }
             else
             {
                echo "₹"."".($result['amount'])+2200+327+655.52;
             }
            ?>
                                </div>
                            </div>
                            <br>
                            <hr>
                        </div>
                    </div>
                </div>
                <div class="smallelement-8">
                    Inportant Information
                </div>
                <div class="smallelement-9">
                    Passengers are required to bring this Itinerary/Recipt along with an official ID with photo issuide by the <br>
                    government or known corporations upon entering the terminal. <br>
                    The airline may contact the card holder or the passenger for verification of their payment,and in case the <br>
                    airline suspects or has a reason to believe that the ticket(s) purchased were made fraudulently,the airline<br>
                    may cancel the reservation mady by the passenger. <br>
                    Passengers are recommended to check-in two hours before the scheduled departure time to prevent <br>
                    cancellation of passenger's reservation.The airline shall not be liable for loss or damages due to <br>
                    passenger's failure to comply with the provisions above if without fault by the airline.
                </div>
                <div class="smallelement-10">
                    <span>Privacy Policy </span><br>
                    https://www.redeagle.com/privacypolicy <br>
                    <span>Terms and Conditions</span><br>
                    https://www.redeagle.com/termsandconditions <br>
                    <span>Conditions of Carraige</span><br>
                    you can follow link here to know more about the conditions and carraige <br>
                </div>
                <div class="smallelement-11">
                    <span>Restricted Items or Goods</span><br>
                    We reserve the right to confiscate any item or goods brought by the passenger wihich we believe might <br>
                    bring harm or threat to our guests , including the following: <br>
                    1. Pointed or sharp objects<br>
                    2. Firearms and Ammunition<br>
                    3. Explosives or flammable substances<br>
                    4. Toys represtingh dangerous objects such as toy guns and knives<br>
                    5. Aerosols<br>
                    6. Any other items which may be considered sucurity hazards by law<br>
                    For more information, please check out this link:<br>
                    https://www.redeagle.com/travelinsurancepolicy<br>
                    <span>Travel Insurance Policy</span><br>
                    The information about Travel Insurance policy can be found on this link:<br>
                    https://www.redeagle.com/travelinsurancepolicy<br>
                    <span>Contact information</span><br>
                    If you have any questions or concers about the service or any matter concerning your booking or <br>
                    reservation, please email reservations@redeagle.com or call airline reservations at 718-396-9999.<br>
                </div>
                <div class="smallelement-12">
                    <button>Print</button>
                </div>
            </div>
        </div>
    </section>
</body>
</html>