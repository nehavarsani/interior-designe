<?php
    include 'connect.php';
    $F1=$_POST["img"];
    $F2=$_POST["header"];
    $F3=$_POST["info"];
    $F4=$_POST["btn"];
    $F5=$_POST["types"];

    $qry = "insert into interior( img, h4, p, btn, type) values ('{$F1}','{$F2}','{$F3}','Buy Now!','{$F5}')";
    mysqli_query($con,$qry) or die("Inserttion Failed");

    header("Location: http://localhost/Admin/interior.php");
?>
