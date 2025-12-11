<?php
    include 'connect.php';
    $F1=$_POST["fname"];
    $F2=$_POST["lname"];
    $F3=$_POST["email"];
    $F4=$_POST["pass"];

    $qry = "INSERT INTO `user_master`(`Fname`, `Lname`, `Email`, `Pass` , `type`) VALUES ('{$F1}','{$F2}','{$F3}','{$F4}','admin')";
    mysqli_query($con,$qry) or die("Inserttion Failed");

    header("Location: http://localhost/Admin/user.php");
?>
