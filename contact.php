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
            <div class="card border-info mb-12"
                style="max-width: 45rem;padding: 10px;border-radius: 5px;color:#242424;">
                <div class="card-header">
                    <img src="Image/c1.png" alt="" width="15%">
                </div>
                <div class="card-body">
                    <h1 class="card-title" style="font-family: garamond;">Contact us</h1>
                    <p class="card-text" style="font-family: garamond;font-size: 25px;font-weight: 800;">Help is just a
                        click away</p>
                    <p class="card-text" style="font-family: garamond;font-size: 24px;font-weight: 500;">Call us anytime
                        for anything 24 * 7</p>
                </div><br>
                <div class="card-body" style="padding-top: 8px;border: 1px solid #242424;border-radius: 8px;">
                    <p class="card-text"
                        style="font-family: garamond;font-size: 20px;font-weight: 500;justify-content: left;display: flex;padding-left: 20px;padding-right: 20px;padding-bottom: 8px;border-bottom: 1px dotted #242424;">
                        avdesigb_13@gmail.com &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<img src="c2.png"
                            style="width:8%;justify-content: right;" alt=""></p>
                    <p class="card-text"
                        style="font-family: garamond;font-size: 20px;font-weight: 500;justify-content: left;display: flex;padding-left: 20px;padding-right: 20px;">
                        1800-310-0940 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<img
                            src="c3.png" style="width:9%;justify-content: right;" alt=""></p>
                </div>
            </div>
        </center>
        <br><br><br><br>
    </div>
    <?php include 'scripts/footer.php'; ?>
</body>

</html>