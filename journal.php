<?php
    require_once 'session.php';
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
            border-left: 2px dashed #333;
        }
        .card {
            position: relative;
            margin: 0 0 20px 20px;
            padding: 10px;
            background-color: rgb(233, 233, 233);
            color: #333;
            max-width: 400px;
            border-bottom: 1px solid rgb(35, 35, 35);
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
            background-color: rgb(35, 35, 35);
            transform: scale(0);
            transform-origin: center;
            transition: transform 0.3s ease;
        }
        .title:hover::after {
            text-align: start;
            transform: scale(1);
        }
        #li {
            padding-left: 10px;
            text-align: start;
            font-size: 20px;
            padding-bottom: 12px;
        }
        .title::before {
            content: "";
            position: absolute;
            width: 15px;
            height: 15px;
            background: whitesmoke;
            border-radius: 999px;
            left: -39px;
            border: 3px solid orangered;
        }
        img {
            mix-blend-mode: darken;
        }
    </style>
    <script>
        $(document).ready(function () {
            $("button").click(function () {
                $.ajax({
                    url: "demo.html", success: function (result) 
                    {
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
            <img src="Image/cuss.jpg" style="mix-blend-mode:normal;" width="100%" alt="">
        </div>
    </div><br><br>
    <div class="jumbotron"
        style="width: 96%;background-color: rgb(233, 233, 233);margin-left: auto;margin-right: auto;margin-bottom: 0%;">
        <div class="row">
            <div aria-label="breadcrumb">
                <ol class="breadcrumb"
                    style="background-color:transparent;width: 85%;margin-left: auto;margin-right: auto; font-size:20px;font-family:garamond">
                    <li class="breadcrumb-item"><a href="home.php" style="color: black;">Home</a></li>
                    <li class="breadcrumb-item"><a href="cuss.php" style="color: black;">Customer Support</a></li>
                    <li class="breadcrumb-item active" style="color: darkblue;" aria-current="page">Journal
                    </li>
                </ol>
            </div>
            <div class="col-sm-6" style="text-align: center;font-family: garamond;font-size: 20px;">
                <br><br>
                <h2 style="font-family: Bauer, Bodoni, seri;"><b style="color: red;font-weight: 1500;">|</b> The team
                    behind our success</h2><br>
                Our diverse team of award-winning designers and experts <br>
                are here to make your home the best it could be. <br><br>
            </div>
            <div class="col-sm-6">
                <center>
                    <img src="Image/ae10.jpg" style="width:60%;" alt="">
                </center>
            </div>
        </div>
    </div>
   
    <div class="container" style="width: 98%;">
        <div class="jumbotron" style="border-radius: 0%;">
            <ul style="padding: 10px;padding-left: 5%; border-bottom: 1px solid #333;padding-bottom: 20px;">
                <h2
                    style="text-align: center;font-size: 4rem;font-family:  Bauer, Bodoni, seri;color: rgb(10, 10, 101);width: 90%;">
                    <b style="color: red;font-weight: 1500;">|</b> In The News
                </h2><br><br>
            </ul><br><br>
            <div class="row">
                <div class="col-sm-3" style="text-align: center;padding: 2rem;">
                    <img src="Image/ae11.jpg" width="60%" alt=""><br><br>
                    <p style="font-size: larger;font-family: garamond;">“With the latest investment round, <br>AV |
                        Design`s is looking to enter <br>dozens of new cities, including <br>Lucknow, Kolkata and
                        Ahmedabad.”
                    </p>
                </div>
                <div class="col-sm-3"
                    style="text-align: center;border-left: 0.15rem solid rgb(204, 204, 204);padding: 2rem;">
                    <img src="Image/ae12.png" width="30%" alt=""><br><br>
                    <p style="font-size: larger;font-family: garamond;">“The 23,000 sq-ft Bengaluru centre,<br>designed
                        by FITCH Singapore, <br>combines inspiration, information <br>and technology”
                    </p>
                </div>
                <div class="col-sm-3"
                    style="text-align: center;border-left: 0.15rem solid rgb(204, 204, 204);padding: 2rem;">
                    <img src="Image/ae13.svg" width="30% " alt=""><br><br>
                    <p style="font-size: larger;font-family: garamond;">“Post the first unlock, AV | Design`s says it
                        has managed over 5,100 homes, received more than 1,20,000 redesign requests, and<br>has also
                        raised $90 million in funding.”
                    </p>
                </div>
                <div class="col-sm-3"
                    style="text-align: center;border-left: 0.15rem solid rgb(204, 204, 204);padding: 2rem;">
                    <img src="Image/ae11.jpg" width="60%" alt=""><br><br>
                    <p style="font-size: larger;font-family: garamond;">“The company has also opened <br>Experience
                        Centres (ECs) spanning <br>1500 sq ft each in prime locations <br>in all four cities.”
                    </p>
                </div>
            </div><br><br><br>
            <ul style="border-top: 1px solid #333;"></ul>
        </div>
    </div>
    <br><br>
    <?php include 'scripts/footer.php'; ?>
</body>
</html>