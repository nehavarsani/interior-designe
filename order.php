<?php
require_once 'session.php';
require_once 'connect.php';
require_once 'scripts/checklogin.php';

if (!check()) {
    header('Location: scripts/logout.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .prime:hover {
            background-color: silver;
            border-radius: 0%;
        }

        #lil:hover {
            letter-spacing: 0.2rem;
            font-size: 15px;
            transition-duration: 0.3s;
        }

        .nav {
            display: flex;
            justify-content: center;
        }

        .ul {
            letter-spacing: 1px;
            font-size: 17px;
            font-family: Bauer, Bodoni, seri;
        }

        td {
            padding: 0.5rem;
            text-align: center;
            color: rgb(1, 1, 81);
            font-family: Garamond;
            font-size: large;
        }

        .fa {
            font-size: larger;
        }

        footer {
            background-color: rgb(34, 35, 35);
        }

        .hov {
            text-decoration: none;
            color: rgb(0, 0, 63);
            padding: .7rem;
            transition: .3s;
            font-size: medium;
        }

        .hov:hover {
            text-decoration: none;
            color: rgb(0, 0, 63);
            border-bottom: 1px solid rgb(0, 0, 63);
        }

        #fa {
            padding-left: 7px;
            padding-right: 7px;
            padding-top: 7px;
            padding-bottom: 7px;
            border-radius: 1000%;
            border: 2px solid black;
        }

        #f {
            padding-left: 12px;
            padding-right: 12px;
            padding-top: 7px;
            padding-bottom: 7px;
            border-radius: 1000%;
            border: 2px solid black;
        }

        #btl:hover {
            background-color: black;
            border-radius: 40px;
            transition-duration: 0.4s;
            color: lavender;
            box-shadow: 0 0 13px black;
        }

        .td {
            background-color: #e8f0fe;
            height: 50px;
            width: 450px;
            padding: 10px;
        }
    </style>
</head>

<body style="background-color:rgb(35, 35, 35);">
    <?php include 'scripts/header.php' ?>
    <div style="background-color: white;">
        <div class="container" style="width: 95%;margin-left: auto;margin-right: auto;"><br><br>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb" style="font-size:20px;font-family:garamond;background-color:white;">
                    <li class="breadcrumb-item"><a href="home.php" style="color: red;">Home</a></li>
                    <li class="breadcrumb-item active" style="color: rgb(0, 0, 63);" aria-current="page">Contact-Us</li>
                </ol>
            </div>
            <br><br><br><br>
        </div>
        <center>
            <?php

            if (isset($_GET['id']))
                $id = $_GET['id'];

            $qry = "select * from interior where id = '$id' ";
            $result = mysqli_query($con, $qry) or die("Failed");

            $row = mysqli_fetch_array($result);
            ?>

            <div class="form" style="display:flex;justify-content:center;">
                <form action="insertorder.php?orderid=<?php echo $row[0] ?>" method="post">
                    <table style="text-align:center;">
                        <tr>
                            <h1 style="font-family:Garamond;font-weight: 800;"> Interior Order Design Details </h1>
                        </tr>
                        <hr style="width: 100%;">
                        <tr>
                            <td>Image</td>
                            <td><img style="width:300px" src="<?php echo $row[1] ?>" disabled></td>
                        </tr>
                        <tr>
                            <td>Title</td>
                            <td><input class="td" type="text" name="title" value="<?php echo $row[2] ?>" required disabled></td>
                        </tr>
                        <tr>
                            <td>Fname</td>
                            <td><input class="td" type="name" name="fname" placeholder="First Name" required></td>
                        </tr>
                        <tr>
                            <td>Lname</td>
                            <td><input class="td" type="name" name="lname" placeholder="Last Name" required></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><input class="td" type="email" name="email" placeholder="E-mail" required></td>
                        </tr>
                        <tr>
                            <td>Phone No</td>
                            <td><input class="td" type="number" name="phno" maxlength="10" placeholder="Phone Number" required></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td><input class="td" type="text" name="add" placeholder="Home Address" required></td>
                        </tr>
                        <td></td>
                        <td><input type="image" src="IMG/save.png" onMouseOver="this.src='IMG/save_hov.png'" onMouseOut="this.src='IMG/save.png'"></td>
                        </tr>
                    </table>
        </center>
        <br><br><br><br>
    </div>
    <?php include 'scripts/footer.php'; ?>
</body>

</html>