<?php
    include 'connect.php';
    $qry = "update degine set b='$_POST[dtype]',img1='$_POST[img1]',img2='$_POST[img2]',img3='$_POST[img3]',img4='$_POST[img4]',h3='$_POST[header]',td1='$_POST[pricing]',
    td2='$_POST[design]',td3='$_POST[roass]',td4='$_POST[homet]',td5='$_POST[degprice]',btn1='$_POST[btnname]' where id='$_GET[id]'";

    $conn = mysqli_connect("localhost" , "root" , "" , "test") or die("Connection Failed");
    
    mysqli_query($con,$qry) or die("Inserttion Failed");
    

    header("Location: http://localhost/Admin/adminhome.php");

?>