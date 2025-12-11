<?php
    include 'connect.php';
    $F1=$_POST["title"];
    $F2=$_POST["fname"];
    $F3=$_POST["lname"];
    $F4=$_POST["email"];
    $F5=$_POST["phno"];
    $F6=$_POST["add"];

    $qry = "INSERT INTO `order`(`title`,`fname`, `lname`, `email`, `phoneno`, `Address`) VALUES ('{$F1}','{$F2}','{$F3}','{$F4}','{$F5}','{$F6}')";
    mysqli_query($con,$qry) or die("Inserttion Failed");

    header("Location: http://localhost/Admin/home.php");
?>
