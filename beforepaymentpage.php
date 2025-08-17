<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>paymentpage</title>
    <link rel="stylesheet" href="beforepaymentpage.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.bundle.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"> -->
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
                <li><a href="help.html">Help</a></li>
                <li><a href="login.html">Login</a>&#160;|&#160;
                <a href="signup.html">Signup</a> </li>
            </div>
            <div class="login">
            </div>
    </section>
   <section> 
    <div class="container-2">
    <div class="container rounded bg-white" >
        <div class="row d-flex justify-content-center pb-5" id="box1">
            <div class="col-sm-5 col-md-5 ml-1">
                <div class="py-4 d-flex flex-row">
                    <h5><span class="fa fa-check-square-o"></span><b>RedEagle</b> | </h5><span class="pl-2">Pay</span>
                </div>
                <h4 class="green">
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
    echo "₹"."".($result['amount']);
 }
 else
 {
    echo "₹"."".($result['amount'])+2200;
 }
?>
                </h4>
                <!-- <h4>Diabetes Pump & Supplies</h4> -->
                <div class="d-flex pt-2">
                    <div><p><b>Insurance Responsibility.</b><span class="green">₹571.76</span></p></div>
                    <div class="ml-auto"><p class="text-primary"><i class="fa fa-plus-circle text-primary"></i>Add insurance card</p></div>
                </div>
                <p>Insurance claims and all necessary dependencies will be submitted to your insurer for the coverred portion of this order</p>
                <div class="rounded bg-light d-flex">
                    <div class="p-2">Aetna-Open Access</div>
                    <div class="ml-auto p-2">OAP</div>
                </div>
                <hr>
                <div class="pt-2">
                    <div class="d-flex">
                        <div><p><b>Wallet Balance.</b><span class="green">₹21.76</span></p></div>
                        <div class="ml-auto p-2"><p class="text-primary"><i class="fa fa-plus-circle text-primary"></i>Add payment card</p></div>
                    </div>
                    <p>
                        This is an estimate for the portion of your order (not covered by insurance) due 
                        today . once insurance finalizes their review refunds and/or balances will reconcile automatically.
                    </p>
                    <form class="pb-3">
                        <div class="d-flex flex-row align-content-center">
                            <div class="pt-2 pr-2"><input type="radio" name="radio1" id="r1" checked></div>
                            <div class="rounded border d-flex w-100 px-2">
                                <div class="pt-2"><p><i class="fa fa-cc-visa text-primary pr-2"></i>Visa Debit Card</p></div>
                                <div class="ml-auto pt-2">************3456</div>
                            </div>
                        </div>
                    </form>
                    <form class="pb-3">
                        <div class="d-flex flex-row w-100">
                            <div class="pt-2 pr-2"><input type="radio" name="radio2" id="r2"></div>
                            <div class="rounded  d-flex w-100 px-2">
                                <div class="pt-2"><p><i class="fa fa-cc-mastercard pr-2"></i>Mastercard Office</p></div>
                                <div class="ml-auto pt-2">************1038</div>
                            </div>
                        </div>
                    </form>
                    <div>
                    <form action="paymentpage.php">
                       <button class="btn btn-primary btn-block">Proceed to payment</button>
                    </form>
                    </div>
                </div>
            </div>
            <div class="col-sm-3 col-md-4 offset-md-1 mobile">
                <div class="py-4 d-flex justify-content-end">
                    <h5><a href="mainfile.html">Cancel and return to website</a></h5>
                </div>
                <div class="bg-light rounded d-flex flex-column" id="box2">
                    <div class="p-2 ml-3"><h4>Order Recap</h4></div>
                    <div class="p-2 d-flex">
                        <div class="col-8">Adult (RedEagle saver fare)</div>
                        <div class="ml-auto">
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
    echo "₹"."".($result['amount']);
 }
 else
 {
    echo "₹"."".($result['amount'])+2200;
 }
?>          
                        </div>
                    </div>
                    <div class="p-2 d-flex">
                        <div class="col-8">Amount toward deductible</div>
                        <div class="ml-auto">₹0.00</div>
                    </div>
                    <div class="p-2 d-flex">
                        <div class="col-8">Coinsurance( 0% )</div>
                        <div class="ml-auto">+ ₹0.00</div>
                    </div>
                    <div class="p-2 d-flex">
                        <div class="col-8">Copayment</div>
                        <div class="ml-auto">+ ₹40.00</div>
                    </div>
                    <div class="border-top px-4 mx-3">
                    </div>
                    <div class="p-2 d-flex pt-3">
                        <div class="col-8">Total Deductible, Coinsurance, and Copay</div>
                        <div class="ml-auto">₹40.00</div>
                    </div>
                    <div class="p-2 d-flex">
                        <div class="col-8">User Development Fee-Departure(UDF)</div>
                        <div class="ml-auto">₹65.00</div>
                    </div>
                    <div class="border-top px-4 mx-3"></div>
                    <div class="p-2 d-flex pt-3">
                        <div class="col-8">Insurance Responsibility</div>
                        <div class="ml-auto"><b>₹571.76</b></div>
                    </div>
                    <div class="p-2 d-flex">
                        <div class="col-8">Wallet Balance  <span class="fa fa-question-circle text-secondary"></span></div>
                        <div class="ml-auto"><b>- ₹21.24</b></div>
                    </div>
                    <div class="border-top px-4 mx-3"></div>
                    <div class="p-2 d-flex pt-3">
                        <div class="col-8"><b>Total</b></div>
                        <div class="ml-auto"><b class="green">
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
    echo "₹"."".($result['amount']+655.52);
 }
 else
 {
    echo "₹"."".($result['amount'])+2200+655.52;
 }
?> 
                        </b></div>
                    </div>
                </div>
            </div>        
        </div>
    </div>
    </div>
</section>
</body>
</html> 