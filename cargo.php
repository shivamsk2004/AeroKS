<?php
include('conn.php');
$awb_number=$_POST['awb_number'];
$sql="select * from cargo_location where awb_number='$awb_number'";
$res=mysqli_query($conn,$sql);
$result=mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cargo</title>
    <link rel="stylesheet" href="cargo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
</head>
</head>

<body>
    <section>
        <div id="container-1">
            <div class="logo">

            </div>
            <div class="navbar">
                <li><a href="mainfile.html"><i class="fa-solid fa-house"
                            style="color: #ffffff;"></i>&#160;Home</a></li>
                <li>Services</li>
                <li><a href="cargo.html" target="_blank">Industries</a></li>
                <li><a href="help.html">help</a></li>
                <li><a href="login.html"><i class="fa-solid fa-user"
                            style="color: #ffffff;"></i>&#160;Login</a></li>
            </div>
    </section>
    <section>
        <div class="bg-img"></div>
        <div class="container-2">
            <!-- <img src="all img\img1.jpg" alt=""> -->
            <div class="box-1">
                <div class="small-box1">
                    <h1>Fulfillment as a Service</h1> <br> <br>
                    <span class="element-1">
                        A digital multi-modal logistics platform enabling movement of cargo from anywhere in the <br>
                        world to anywhere in the world in the most efficient and cost effective manner.
                    </span>
                </div>
                <div class="small-box2">
                    <div class="small-element1">
                        <div class="element-2">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="element-3">
                            jet express <br>
                            Track your Shipment
                        </div>
                    </div>
                    <div class="small-element1">
                        <div class="element-2">
                            <i class="fa-solid fa-map-pin" style="color: #000000;"></i>
                        </div>
                        <div class="element-3">
                            pincode serviceability <br>
                            Where we Deliver
                        </div>
                    </div>
                    <div class="small-element1">
                        <div class="element-2">
                            <i class="fa-solid fa-calendar-days" style="color: #000000;"></i>
                        </div>
                        <div class="element-3">
                            Flight Schedule <br>
                            Know Availabe Flight
                        </div>
                    </div>
                </div>
                <div class="small-box3">
                    <div class="small-element4">
                        Enter your AWB (Air Waybill) Number to track your shipment.
                    </div>
                    <div class="small-element5">
                        <form action="cargo.php" method="post">
                        <div class="element-4">
                            <input type="text" name="awb_number" pattern="[A-Z]{3}-[0-9]{3}-[A-Z]{3}-[0-9]{3}" placeholder="AWB (Air Waybill) Number ">
                        </div>
                        <div class="element-5">
                            Correct AWB format: 775-12345678 or 12345678
                        </div>
                    </div>
                    <div class="small-element6">
                        <button type="submit" value="submit">search</button>
                    </div>
                    </form>
                </div>

            </div>
            <div class="small-box2">
                <?php
                if (isset($result)){
                    echo '<table border="1" align="center"><tr><th>AWB NUMBER</th><th>CURRENT LOCATION</th><th>PICKUP LOCATION</th><th>DELIVERY LOCATION</th></tr>';
                    echo '<tr><td>'. $result['awb_number'] . '</td><td>'.$result['current_location'] . '</td><td>' . $result['pickup_location'] . '</td><td>' . $result['delivery_location'] . '</td1></tr></table>';
                    }
                    else{
                        echo'Invalid awb number';
                    }
                 ?>
                 </div>
            <div class="box-4">
                <div class="small-box4">
                    <h1>Our Satisfied Clients</h1>
                </div>
                <div class="small-box5">
                    <marquee width="1000px" direction="up" height="100px">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora in nam consequuntur obcaecati
                        magni alias iste eligendi velit nisi laborum amet inventore cumque doloribus, laboriosam,
                        voluptate debitis recusandae odio fuga deserunt quam! Vel, natus. Unde eveniet reiciendis
                        suscipit officiis ipsa quibusdam doloremque dicta saepe, temporibus rem eos nam minus, ea
                        mollitia asperiores corrupti quas repudiandae! Unde tempora nostrum, expedita alias tenetur
                        laboriosam assumenda at libero asperiores facere hic repellendus debitis magni doloremque
                        dolorum mollitia perferendis laborum autem! Quod doloribus mollitia aspernatur vitae laborum
                        illo vel nihil cumque! Iusto, deleniti eligendi? Nostrum a ad recusandae iste harum totam
                        consectetur doloribus. Impedit!
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. A provident vitae, blanditiis veniam
                        animi aspernatur ipsum deleniti deserunt voluptatum dicta eius nesciunt, voluptas autem
                        doloribus similique quidem. Saepe laudantium dolores modi iste tenetur dolorem doloribus
                        delectus dolor ipsum odit non qui itaque voluptatem, asperiores praesentium repellendus quae
                        corporis! Unde voluptatibus quod soluta doloribus enim aperiam. Libero quas temporibus fugiat,
                        totam est officiis pariatur asperiores esse quasi, ratione quaerat, impedit architecto sed enim
                        iste dolorum. Odit debitis soluta cum deleniti dolores ab numquam, eligendi dolor placeat
                        pariatur, molestiae earum fuga necessitatibus. Libero quibusdam autem odit obcaecati odio,
                        officiis voluptate accusantium id quidem nostrum neque ullam minima voluptas, vitae excepturi
                        animi recusandae, veritatis consectetur assumenda architecto enim? Eaque omnis accusamus sit
                        quidem vero repellendus fugit! Atque commodi adipisci et exercitationem quas cupiditate nobis
                        dolore aut! Vero, debitis? Sunt alias assumenda repellendus laborum a quasi laboriosam
                        temporibus tempore impedit cumque et optio adipisci, deleniti, cum tempora, quae vero saepe
                        veniam cupiditate nobis eveniet nisi consequatur maiores debitis? Ratione nemo rem dolor tempora
                        dolorum veritatis modi distinctio minus pariatur repellat in porro rerum incidunt veniam nam
                        accusamus molestiae id quia aperiam blanditiis ex at, ipsa molestias. Sed culpa voluptates
                        molestias deserunt fugiat, esse voluptate vel dicta minima ipsam deleniti exercitationem aperiam
                        animi, qui maxime iusto temporibus consequatur provident magnam itaque cum soluta inventore
                        adipisci et? Aliquam mollitia, cupiditate deserunt quod illum velit ratione, aliquid quo
                        provident tenetur temporibus asperiores voluptatibus dolores sit rerum voluptatem laboriosam
                        officiis earum at molestiae id necessitatibus consectetur nisi? Cum nostrum possimus sapiente
                        consequatur quo impedit quam, non soluta pariatur commodi quidem reiciendis praesentium quisquam
                        aperiam dolores modi omnis totam error deleniti voluptatem voluptas illum sit. Maxime quia ea,
                        corrupti dolorum iure optio facere quis quam illum eligendi assumenda, at adipisci repellendus
                        tempora, ullam commodi repudiandae? Facere atque iure asperiores.
                    </marquee>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container-3">
            <div class="box-5">
                <div class="inner-box1">
                    <div class="small-box6">
                        NEWSROOM | LOYALTY PROGRAM
                    </div>
                    <hr>
                    <div class="small-box7">
                        <h1>
                            SpiceJet doubles <br> frequency of cargo flights <br> to China
                        </h1>
                        Air freight charges have gone up too and shippers <br> are exploring trucking of export goods
                        from <br> Shanghai to alternate airports in China for onward <br>carriage.

                        SpiceJet has doubled the frequency of its scheduled <br> freighter flights to Kunming and Wuhan
                        in China from <br> two to four per week. <br> <br>
                        <button>Read more</button>
                    </div>
                </div>
                <div class="inner-box2">
                    <div class="unknown">
                        NEWSROOM | LOYALTY PROGRAM
                    </div>
                    <hr>
                </div>
            </div>
            <div class="box-6">
                <div class="small-box8">
                    TESTIMONIALS
                </div>
                <hr>
                <div class="small-box9">
                    <h1>logo</h1>
                    <h1>SHIVAM</h1>
                    <h2>BioMerieux India Pvt.Ltd</h2>
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ullam ea modi atque eius sunt eaque
                    deleniti, dicta tempora quae quam amet autem repellendus veritatis corporis sed harum repellat at a!
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container-4">
            <div class="service1">
                <div class="box2">
                    <i class="fa-solid fa-cart-flatbed-suitcase" style="color: #ff0000; font-size:40px"></i>
                    <span class="element">30Kg+</span>
                    luggage can carry with <br> Extra charge per kg
                </div>
                <div class="box2"><i class="fa-solid fa-user-tie" style="color: #ff0000; font-size:40px"></i>
                    <span class="element">1800</span>
                    Satisfied Clients with <br>
                    Exellence Service
                </div>
                <div class="box2"><i class="fa-solid fa-plane-up" style="color: #ff0000; font-size:40px"></i>
                    <span class="element">113</span>
                    Aircraft with <br>
                    different rides
                </div>
                <div class="box2"><i class="fa-solid fa-people-group" style="color: #ff3300; font-size:40px"></i>
                    <span class="element">600+</span>
                    Repatriation Flights for <br>
                    Employees
                </div>
            </div>
            <div class="service2">
                <div class="client1">
                    FROM ANYWHERE IN INDIA TO ANYWHERE IN WORLD
                </div>
                <div class="client2">
                    Appajet Charter can fly you India to almost all major cities across the world. New york,San
                    Francisco,Toronto,paris,London,Tokyo, <br> Sydney,Melbourne,Johannesburg,Sao Paulo-You name it and
                    we will take you there
                </div>
                <div class="client1">
                    OUR CLIENTS
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="main">
            <div class="info">
                <h1>Ready to get in touch? Contact us Now</h1>
            </div>
            <br>
            <div class="info1">
                <p>With our customer resolution center,</p>
                <p>our expert team is available 24*7</p>
                <p>to answer any question ans assist</p>
            </div>
            <br>
            <div class="try">
                <div class="itag">
                    <div class="innertag-1">
                        <a class="one"><i class="fa-solid fa-address-card"></i></a>
                        9134684387
                        <span class="cursor:pointer"><button>Enquiry Form</button></span>
                        <p>click here for enquiry</p>
                    </div>
                    <div class="innertag-1">
                        <a class="two"><i class="fa-solid fa-message"></i></a>
                        Cargocare@jet.com
                        <span class="cursor:pointer"><button>Find Cargo offices</button></span>
                        <p>click here for offices</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="small-element12">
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