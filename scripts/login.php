<?php

require_once '../session.php';
require_once '../connect.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $ad = mysqli_query($con,"SELECT * FROM user_master WHERE Email='{$email}' AND Pass='{$pass}'") or die("error");
    if(mysqli_num_rows($ad) > 0)
    {
        while($admin = mysqli_fetch_array($ad))
        {
            if ($admin['type'] == 'admin') {
                    $_SESSION['user'] = "admin";
                    header('Location: ../dashboard.php');
            }
            else{
                $_SESSION['user'] = "user";
                header('Location: ../home.php');
                exit();
            }
        }
    }
    else
    {
        header('Location: ../login.php?ms=failed');
        exit();
    }
}
