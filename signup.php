<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>next page</title>
</head>
<body>
<?php
    include('conn.php');
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $email=$_POST['email'];
    $mno=$_POST['mno'];
    $age=$_POST['age'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $state=$_POST['state'];
    $pin=$_POST['pin'];
    $pass=$_POST['pass'];

    $insert = "INSERT INTO signup (fname, lname, email, mno, age , address , city , state , pin , password) VALUES ('".$fname."','".$lname."','".$email."', '".$mno."', '".$age."', '".$address."', '".$city."', '".$state."', '".$pin."', '".$pass."')";

    $insert_1 = "INSERT INTO logincheck (email,password) VALUES ('".$email."','".$pass."')";

    $result=mysqli_query($conn,$insert) or die(mysqli_error($link));
    $result2=mysqli_query($conn,$insert_1) or die(mysqli_error($link));
    header('location:login.html'); 
    // echo "succesfully submited"
?>    
</body>
</html>