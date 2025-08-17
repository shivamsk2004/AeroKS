<?php 
  
// Initialize the session 
session_start(); 
       
// Store the submitted data sent 
// via POST method, stored  
  
// Temporarily in $_POST structure. 
// $_SESSION['tour_1'] = $_POST['tour_1']; 
  
// $_SESSION['Date'] = $_POST['Depertur']; 
           
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>After Search</title>
    <link rel="stylesheet" href="main2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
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
        .container-2
{
    height: 800px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color:black;
}
.container-2 h1{
    word-spacing:2px;
    letter-spacing:2px;
    text-decoration:underline;
    font-size:30px;
}
.box-1
{
    margin-top:20px;
    height: 408px;
    width: 60%;
    background-color: rgb(255, 255, 255);
    box-shadow: 0px 0px 10px 0px grey;
    color: black;
    display: flex;
    flex-direction: column;
    justify-content: center;
    justify-content: space-around ;
    align-items: center;
}
.smallelement-1{
    height: 50%;
    width: 100%;
    display: flex;
}
#smallelement-1{
    border-bottom:2px solid black;
}
.smallbox-1{
    height: 200px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.innerbox1{
    width: 20%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    font-weight: 600;
}
.innerbox2{
    width: 50%;
    height: 100%;
    display: flex;
    flex-direction:column;
    align-items: center;
    justify-content: center;
    margin-top:32px;
    font-size:20px;
}
.innerbox2 img{
    height: 70px;
    width: 300px;
}
.innerbox3{
    width: 20%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    font-weight: 600;
}
.innerbox4{
    width: 210px;
    height: 100%;
    display: flex;
    flex-direction:column;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 600;
}
.innerbox4 span{
    font-size: 15px;
    font-weight: 600;
    text-decoration:underline;
}

.smallbox-2{
    height: 200px;
    width: 250px;
    display: flex;
    flex-direction:column;
    border:2px solid white;
    align-items: center;
    justify-content: center;
    border-left:2px solid black;
    font-size:27px;
    font-weight:600;
}
.eco{
    /* color:red; */
    color:rgb(247, 148, 29);
}
.bus{
    /* color:rgb(247, 148, 29); */
        color:red;
}
.smallelement-2{
    margin-top:20px;
}
.smallelement-2 button{
    height:40px;
    width:130px;
    color:white;
    background-color:rgb(247, 148, 29);
    border:none;
    border-radius:3px;
    font-size:17px;
}
.smallelement-2:hover button{
    cursor:pointer;
    box-shadow:0px 0px 5px 0px grey;
}
.smallbox-2 input[type=radio]#yellow { 
            accent-color:green; 
            /* border-color:rgb(247, 148, 29);  */
            height:20px;
            width:20px;
        } 
  
.smallbox-2 input[type=radio]#red { 
            accent-color: red; 
            height:20px;
            width:20px;
        } 
        .footer{
    height: 1020px;
    background-color: #333;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.small-element13{
    display: flex;
    height: 230px;
    /* width: 85%; */
    padding: 0px 120px;
    color: darkgray;
    justify-content: center;
    justify-content: space-around;
    /* border: 2px solid black; */
}
.foot1{
    height: 200px;
    width: 200px;
    display: flex;
    flex-direction: column;
    margin-top: 30px;
    /* justify-content: center; */
    /* opacity: 0.9; */
    -webkit-font-smoothing: antialiased;
    /* justify-content: space-between; */
}
.foot1 li{
    display: flex;
}
.foot1 li:hover{
    text-decoration: underline;
    cursor: context-menu;
}

.innerfoot1{
    color: white;
}
.small-element14{
    display: flex;
    height: 600px;
    color: darkgray;
    justify-content: center;
    /* justify-content: space-around; */
}
.foot2{
    margin: 0px 18px;
    height: 400px;
    width: 360px;
    margin-top: 50px;

}
.foot2 input{
    height: 40px;
    width: 200px;
    padding-left: 10px
}
.foot2 button{
    height: 43px;
    width: 100px;
    margin-left: 20px;
    background-color: #333;
    border: 2px solid white;
    color: white;
    border-radius: 2px;
}
.foot2 button:hover{
    background-color: white;
    color: black;
}
.foot2 img{
    height: 160px;
    width: 280px;
}
.footimg img{
    margin-top: 30px;
    height: 45px;
    width: 160px;
    margin-bottom: 55px;
    border-radius: 9px;
}
.innerfoot2{
    color: white;
}
.foot3{
    height: 87px;
    width: 1158px;
    margin-top: 20px;
}
.social img{
    height: 100px;
    width: 300px;
    margin-top: 4px;
    margin-bottom: 30px;
}
.little-2{
    color: white;
}
.footer-element12{
    background-color: #262626;
    color: white;
    height: 50px;
    display: flex;
    align-items: center;
    font-size: 25px;
    font-weight: 600;
    padding-left: 180px;
}
.little-1{
    font-size: 18px;
    color: darkgray;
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
                <li>Gift Card</li>
                <li>Jet Club</li>
                <li><a href="cargo.html" target="_blank">Cargo</a></li>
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
            <h1>Flight Detail</h1>
            <div class="box-1">
            <form action="detailpage.php" method="post">
                    <div class="smallelement-1" id="smallelement-1">
                        <div class="smallbox-1" id="smallbox-1">
                            <div class="innerbox1">
                                13:00
                            </div>
                            <div class="innerbox2">
                                <div class="littlebox">
                                <img src="all img\flighttime.png" alt="">
                                </div>
                                <div class="littlebox">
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
                                </div>
                            </div>
                            <div class="innerbox3">
                                15:05
                            </div>
                            <div class="innerbox4">
                            <span>Flight Number</span> 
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
                            </div>
                        </div>
                        <div class="smallbox-2" id="smallbox-2">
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

while($result=mysqli_fetch_assoc($res))
{
echo "₹"." ".($result['amount']);
}
?>
<br>
<span class="eco">Economy</span>
<input type="radio" name="class" value="Economy" id="yellow">
                        </div>
                    </div>
                    <div class="smallelement-1">
                        <div class="smallbox-1">
                            <div class="innerbox1">
                                13:00
                            </div>
                            <div class="innerbox2">
                            <div class="littlebox">
                                <img src="all img\flighttime.png" alt="">
                                </div>
                                <div class="littlebox">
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
                                </div>
                            </div>
                            <div class="innerbox3">
                                15:05
                            </div>
                            <div class="innerbox4">
                            <span>Flight Number</span> 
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
                            </div>
                        </div>
                        <div class="smallbox-2">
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

while($result=mysqli_fetch_assoc($res))
{
echo "₹"." ".($result['amount']+2200);
}
?>
<br>
<span class="bus">Business</span>
<input type="radio" name="class" value="Business" id="red">
                        </div>
                    </div>
            </div>
            <div class="smallelement-2">
                <button>Confirm</button>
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