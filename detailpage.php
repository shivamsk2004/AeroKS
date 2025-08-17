<?php
session_start();
$_SESSION['class'] = $_POST['class']; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detailpage</title>
    <link rel="stylesheet" href="detailpage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <style>
        *{
    margin: 0px;
    padding: 0px;
}
body{
    font-family: 'Marcellus', serif;
    cursor: context-menu;
}
#container-1{
    height: 70px;
    width: 100%;
    font-size:22px;
    display: flex;
    background-color: red;
    /* background:linear-gradient(0deg, white ,#ff4747, red); */
    position:fixed;
    /* background-color: transparent;
    background: transparent linear-gradient(180deg, red,transparent) 0 0 no-repeat padding-box; */
    /* transition: all .1s ease; */
    animation-name: k1;
    animation-duration: 1.8s;
    animation-iteration-count: 1;
    animation-fill-mode: alternate;
    animation-timing-function: ease-out;
}
@keyframes k1
{
    0%
    {
       height: 0px;
    }
    /* 25%
    {
        height: 15px;
    }
    50%
    {
        height: 30px;
    }
    75%
    {
        height: 45px;
    } */
    100%
    {
        height: 70px;
    }
}
.logo{
    height: 50px;
    width: 10%;
    margin-left: 5%;
    margin-top: 8px;
}
.logo img{
    height: 50px;
    width: 150px;
    animation-name: k2;
    animation-duration: 1.8s;
    animation-iteration-count: 1;
    animation-fill-mode: alternate;
    animation-timing-function: ease-out;
}
@keyframes k2
{
    0%
    {
       height: 0px;
    }
    100%
    {
        height: 50px;
    }
}
.navbar{
    display: flex;
    width: 70%;
    justify-content: center;
    justify-content: space-around;
    align-items: center;
}
.navbar li{
    display: flex;
    color: white;
    font-weight: 500;
    text-shadow: 2px 2px 2px grey;
}
.navbar a{
    color: white;
    text-decoration:none ;
}
.navbar a:hover{
    color: rgb(219, 219, 219);
    cursor: pointer;    
}
.login{
    height: 60px;
    color: white;
    text-shadow: 2px 2px 2px grey;
    /* border: 2px solid black; */
    display: flex;
    margin-left: 10px;
    justify-content: center;
    align-items: center;
    animation-name: k3;
    animation-duration: 1.8s;
    animation-iteration-count: 1;
    animation-fill-mode: alternate;
    animation-timing-function: ease-out;
    margin-top: 5px;
}
@keyframes k3
{
    0%
    {
       height: 0px;
    }
    100%
    {
        height: 60px;
    }
}
.login:hover{
    color: rgb(219, 219, 219);
    cursor: pointer;    
}
.login a{
    text-decoration: none;
    color: white;
    font-size: 22px;
}
        .smallbox-4{
            height:70px;    
        }
        .smallbox-4 h1{
            font-size:30px;    
        }
        .container-2 form{
            display:flex;
            height:750px;
            width:100%;
            justify-content:center;
            align-items:center;
        }
    </style>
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
        <form action="detailinsert.php" method="post">
        <div class="box-1">
            <div class="innerbox-1">
                <div class="smallbox-1">
                    <h1>Passenger Information</h1>
                    Name should be as per Govt.approved photo-ID
                </div>
                <div class="smallbox-2">
                    <div class="smallelement-1">
                        <i class="fa-regular fa-user" style="color: #767676;"></i>&#160; Passenger
                    </div>
                    <div class="smallelement-2">
                        <input type="checkbox">&#160;I am flying as th primary passenger
                    </div>
                    <div class="smallelement-3">
                        <input type="text" placeholder="First and Middle Name" class="fname" name="fname">
                        <input type="text" placeholder="Last Name" class="lname" name="lname">
                        <input type="text" placeholder="Mobile Number" class="number" name="number">       
                    </div>
                    <div class="smallelement-4">
                        <span><b>Travel Document Details:</b></span>
                        Please ensure to carry the valid travel document for your flight. Faliure to do so will result in boarding being refused. <br>
                        Passenger holding passports with single name will not be accepted on flights to Delhi.For more details,visit <br>
                        <a href="">https//redeagle.com/healthprotocol.aspx</a>
                    </div>
                    <div class="smallelement-5">
                        <!-- <form action="giftcard.php" method="post"> -->
                        <span>Promocode</span>
                        <input type="text" placeholder="Enter promocode">
                        <!-- </form> -->
                </div>  
                </div>
                <!-- <div class="smallbox-3">
                    <button>Confirm for Payment</button>
                </div> -->
            </div>
        </div>
        <div class="box-2">
            <div class="innerbox-2">
                <div class="smallbox-4">
                    <h1>Trip Summary</h1>
                    Convenience fee may apply&#160;<i class="fa-solid fa-circle-info" style="color: #ff0000;"></i>
                </div>
                <div class="smallbox-5">
                    <div class="smallelement-6">
                        <span>
<b>Journey:-</b>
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
                        </span> <br>
                        <span>
<b>Flight name:-</b>
<?php
include('conn.php');
$tour_1=$_SESSION['tour_1'];
$Date=$_SESSION['Date'];
$count = count ($tour_1);
for($i = 0; $i< $count; $i++)
{
 $tour=$tour_1[$i];
}
$sql="select *,flight_name from flight where tour='$tour' and DATE='$Date'";

$res=mysqli_query($conn, $sql);

while($result=mysqli_fetch_assoc($res))
{
echo $result['flight_name'];
}
?>
                        </span>
                    </div>
                    <div class="element-6">
                        <!-- <span style="font-size:20px; font-weight:600">

                        </span> <br> -->
                        <span>
DATE:
<?php
include('conn.php');
$tour_1=$_SESSION['tour_1'];
$Date=$_SESSION['Date'];
$count = count ($tour_1);
for($i = 0; $i< $count; $i++)
{
 $tour=$tour_1[$i];
}
$sql="select *,DATE from flight where tour='$tour' and DATE='$Date'";

$res=mysqli_query($conn, $sql);

while($result=mysqli_fetch_assoc($res))
{
echo $result['DATE'];
}
?>
                        </span>
                    </div>
                </div>
                <div class="smallbox-6">
                    <div class="smallelement-7">
                        Price summary
                    </div>
                </div>
                <div class="smallbox-7">
                    <div class="smallelement-8">
                        Adult (RedEagle saver fare) <br>
                        CUTE fee <br>
                        RCS fee <br>
                        Passenger Service fee <br>
                        User Development Fee-Departure <br>
                        (UDF)
                    </div>
                    <div class="smallelement-9">
                        <span>
<?php
include('conn.php');
$tour_1=$_SESSION['tour_1'];
$Date=$_SESSION['Date'];
$class=$_POST['class'];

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
                <div class="smallbox-8">
                    <div class="smallelement-10">
                        <h1>Payable Amount</h1>
                        (Incl.of taxes)
                    </div>
                    <div class="smallelement-11">
                    <?php
include('conn.php');
$tour_1=$_SESSION['tour_1'];
$Date=$_SESSION['Date'];
$class=$_POST['class'];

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
    echo "₹"."".($result['amount'])+2200+327;
 }
?>
                    </div>
                </div>
                <div class="smallbox-3">
                    <div class="btn"><button>Confirm for Payment</button></div>
                </div>

            </div>
        </div>
        </form>
    </div>
</section>
<div class="footer-element12">
    Airlines &#160; <span class="little-1">Book a Flight</span>
</div>
<section>
    <div class="footer">
        <div class="small-element13">
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>About us</h3>
                </span><br>
                <li>About us</li>
                <li>Careers</li>
                <li>Media Centre</li>
                <li>Our planet</li>
                <li>Our people</li>
                <li>Our communities</li>
            </div>
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>Help</h3>
                </span><br>
                <li>Help and Contact</li>
                <li>Travel Updates</li>
                <li>Special Assistance</li>
                <li>Frequently asked questions</li>
            </div>
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>Book</h3>
                </span><br>
                <li>Book flights</li>
                <li>Travel services</li>
                <li>Transportation</li>
                <li>Planning your trip</li>
                <li>Search for flights</li>
            </div>
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>Manage</h3>
                </span><br>
                <li>Check-in</li>
                <li>Manage your booking</li>
                <li>Chauffeur drive</li>
                <li>Flight status</li>
            </div>
        </div>

        <div class="small-element13">
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>Before you fly</h3>
                </span><br>
                <li>Baggage</li>
                <li>Visa and passport information</li>
                <li>Health</li>
                <li>Travel information</li>
                <li>Dubai International</li>
                <li>To and from the airport</li>
                <li>Rules and notices</li>
            </div>
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>Where we fly</h3>
                </span><br>
                <li>Route map</li>
                <li>Africa</li>
                <li>Asia and Pacific</li>
                <li>Europe</li>
                <li>The Americas</li>
                <li>The Middle East</li>
                <li>Flights to all countries/territories</li>
            </div>
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>Experience</h3>
                </span><br>
                <li>Cabin features</li>
                <li>Shop Emirates</li>
                <li>What's on your flight</li>
                <li>Inflight entertainment</li>
                <li>Dining</li>
                <li>Our lounges</li>
            </div>
            <div class="foot1">
                <span class="innerfoot1">
                    <h3>Loyalty</h3>
                </span><br>
                <li>Log in to RedEagle's Skywards</li>
                <li>Join RedEagle's Skywards</li>
                <li>Our partners</li>
                <li>Business Rewards benefits</li>
                <li>Register your company</li>
                <li>RedEagle's Skywards Programme Rules</li>
            </div>
        </div>

        <div class="small-element14">
            <div class="foot2">
                <span class="innerfoot2">
                    <h3>Subscribe to our special offers</h3>
                </span><br>
                Save with our latest fares and offers. <br>
                Unsubscribe or change your preferences <br> <br>
                <input type="text" name="Email" placeholder="Email Address"><button
                    name="Subscribe">Subscribe</button><br> <br>
                For details on how we use your information, please see our privacy policy.
                <img src="all img/footimg1.png" alt="">
            </div>
            <div class="foot2">
                <span class="innerfoot2">
                    <h3>RedEagle's App</h3>
                </span><br>
                Book and manage your flights on the go. <br>
                <div class="footimg">
                    <img src="all img/applestore.png" alt="" class="applestore">
                    <img src="all img/playstore.png" alt="" class="applestore">
                </div>
                <div class="footimg2">
                    <img src="all img/footimg2.png" alt="">
                </div>
            </div>
            <div class="foot2">
                <span class="innerfoot2">
                    <h3>Connect with us</h3>
                </span><br>
                Share your RedEagle's experience.
                <div class="social">
                    <img src="all img/social.png" alt="" class="social">
                </div>
                <div class="footimg3">
                    <img src="all img/footimg3.png" alt="">
                </div>
            </div>
        </div>

        <div class="small-element13">
            <div class="foot3">
                Accessibility statement &#160;Contact us &#160; Privacy policy &#160;Terms and conditions
                &#160;Cookie Policy &#160;Cybersecurity <br>
                Modern Slavery Act transparency statement &#160;Sitemap <br> <br>
                <span class="little-2">© 2023 The Airlines Group. All Rights Reserved.</span>
            </div>
        </div>
    </div>
</section>
</body>
</html>