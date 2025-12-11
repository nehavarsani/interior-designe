<?php
    include 'connect.php';
    $qry = "update user_master set fname='$_POST[fname]', lname='$_POST[lname]', Email='$_POST[email]', Pass='$_POST[pass]' where Id='$_GET[id]'";
    mysqli_query($con,$qry) or die("Update Failed");

    header("Location: http://localhost/Admin/user.php");

?>
