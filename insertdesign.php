<?php
    include 'connect.php';
    $f1=$_POST["dtype"];
    $f2=$_POST["img1"];
    $f3=$_POST["img2"];
    $f4=$_POST["img3"];
    $f5=$_POST["img4"];
    $f6=$_POST["header"];
    $f7=$_POST["pricing"];
    $f8=$_POST["design"];
    $f9=$_POST["roass"];
    $f10=$_POST["homet"];
    $f11=$_POST["degprice"];
    $f12=$_POST["btnname"];

    $qry11 = "insert into degine(`b`, `img1`, `img2`, `img3`, `img4`, `h3`, `td1`, `td2`, `td3`, `td4`, `td5`, `btn1`) values 
    ('{$f1}','{$f2}','{$f3}','{$f4}','{$f5}','{$f6}','{$f7}','{$f8}','{$f9}','{$f10}','{$f11}','{$f12}')";

    mysqli_query($con,$qry11) or die("Inserttion Failed");

    header("Location: http://localhost/Admin/adminhome.php");

?>