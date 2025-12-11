<?php
    include 'connect.php';
    $qry = "update interior set img='$_POST[img]',h4='$_POST[header]',p='$_POST[info]',btn='Buy Now!',type='$_POST[types]' WHERE id='$_GET[id]'";
    mysqli_query($con,$qry) or die("Update Failed");

    header("Location: http://localhost/Admin/interior.php");

?>
