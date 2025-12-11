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
    <title>Customer Support</title>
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
        .body {
            font-family: garamond;
            display: flex;
            justify-content: center;
        }
        .timeline {
            margin: 20px auto;
            padding: 20px;
        }
        .outer {
            border-left: 2px dashed lavender;
        }
        .card {
            position: relative;
            margin: 0 0 20px 20px;
            padding: 10px;
            background-color: white;
            color: rgb(0, 0, 63);
            border-radius: 8px;
            max-width: 400px;
        }
        .info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .title {
            color: orangered;
            position: relative;
            text-align: center;
            font-family: Bauer, Bodoni, seri;
            padding-left: 20%;
            padding-right: 20%;
        }
        .title::after {
            content: "";
            display: block;
            height: 2px;
            width: 100%;
            background-color: #333;
            transform: scale(0);
            transform-origin:center;
            transition: transform 0.3s ease;
        }
        .title:hover::after{
            text-align: start;
            transform: scale(1);
        }
        #li{
            padding-left: 10px;
            text-align: start;
            font-size: larger;
            padding-bottom: 15px;
        }
        .title::before {
            content: "";
            position: absolute;
            width: 15px;
            height: 15px;
            background: white;
            border-radius: 999px;
            left: -39px;
            border: 3px solid orangered;
        }
    </style>
    <script>
        $(document).ready(function () {
            $("button").click(function () {
                $.ajax({
                    url: "demo.php", success: function (result) {
                        $("#div1").html(result);
                    }
                });
            });
        });
    </script>
</head>
<body style="background-color:rgb(35, 35, 35)">
    <?php include 'scripts/header.php'; ?>
    <div class="container-fluid">
        <div class="row">
            <img src="Image/cuss.jpg" width="100%" alt="">
        </div>
    </div>
    <div class="container-fluid" style="background-color: white;">
        <div class="jumbotron" style="background-color: white; width: 80%;margin-left: auto;margin-right: auto;">
            <div aria-label="breadcrumb">
                <ol class="breadcrumb" style="background-color: white;font-size:20px;font-family:garamond">
                    <li class="breadcrumb-item"><a href="home.php" style="color: black;">Home</a></li>
                    <li class="breadcrumb-item"><a href="cuss.php" style="color: black;">Customer Support</a></li>
                    <li class="breadcrumb-item active" style="color: darkblue;" aria-current="page">About-US
                    </li>
                </ol>
            </div>
            <hr><br>
            <h2 style="font-family:  Bauer, Bodoni, seri;text-align: center;"><b
                    style="color: red;font-weight: 1500;">|</b> How it started</h2><br><br>
            <p style="text-align: center;font-family: garamond;">It all started when college friends,<b> Krina Virdiya </b>,
                 <b>Neha Varsani</b> and <b>Mansi Chovatiya </b> set upon their journeys to design their dream homes. <br>
                it didn’t take them long to realise how fragmented the industry was and how factors like identifying the
                right professionals,
                coordination of tasks, and ensuring fair price and quality were pain points faced by many. <br><br>

                Determined to fix this and offer a happier experience to homeowners, they built a much needed bridge for
                the industry. <br> AV | Design`s was founded in 2013.
                It is now the trusted brand for complete home interior design and <br> renovation for thousands of
                homeowners.
            </p> <br>
            <p id="div1" style="text-align: end;">
                <button
                    style="font-family: Bauer, Bodoni, seri;letter-spacing: 2px; font-size: large;background-color:transparent;color: red;border: 1px solid transparent;width: 20%;height: 4rem; ">Know
                    More&nbsp;&nbsp;<img src="IMG/i1.png" width="10%" style="font-weight: bolder;" alt=""></button>
            <p>
        </div>

    </div>
    <br><br>
    <?php include 'scripts/footer.php'; ?>
</body>
</html>