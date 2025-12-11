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
    <title>AV | Design`s</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        #lili:hover {
            letter-spacing: 0.3rem;
            font-size: 17px;
            font-weight: 200;
            transition-duration: 0.3s;
            font-family: Bauer, Bodoni, seri;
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
        #btl:hover {
            background-color: black;
            border-radius: 40px;
            transition-duration: 0.4s;
            color: lavender;
            box-shadow: 0 0 13px black;
        }
        #btn {
            background-color: transparent;
            border: 2px solid rgb(0, 5, 90);
            width: 14rem;
            height: 4rem;
            color: rgb(0, 0, 63);
        }
        #btn:hover {
            background-color: rgba(7, 9, 44, 0.850);
            border: 2px solid rgb(0, 5, 90, 0.500);
            transition-duration: 0.4s;
            color: lavender;
        }
        .image {
            opacity: 1;
            display: block;
            height: auto;
            transition: .5s ease;
            backface-visibility: hidden;
        }
        .middle {
            transition: .5s ease;
            opacity: 0;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            text-align: center;
        }
        .con:hover .image {
            filter: blur(3px);
        }
        .con:hover .middle {
            opacity: 3;
        }
        .text {
            background-color: transparent;
            color: white;
            font-size: 16px;
            padding: 16px 32px;
        }
        .bottom-left {
            position: absolute;
            bottom: 10px;
            font-size: larger;
            width: 25% auto;
            background-color: rgba(0, 0, 0, 0.549);
            left: 26px;
            color: rgb(194, 240, 255);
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
    </style>
</head>
<body style="background-color:rgb(35, 35, 35)">
    <?php include 'scripts/header.php'; ?>
    <div class="jumbotron">
        <div class="row">
            <div class="col-sm-6">
                <center>
                    <img src="Image/p.jpg" width="60%" height="100%" alt="">
                </center>
            </div>
            <div class="col-sm-6"
                style="justify-content: center;font-family: Adobe Caslon Pro; font-size: large;color: rgb(10, 10, 101);">
                <h1>
                    <center>
                        <br>
                        <img src="Image/skyline2.png" alt="" style="width: 13%;">
                        | AV
                        <i style="font-size: large;font-family: Comic Sans MS;color: rgb(17, 17, 50);">
                            Design`s
                        </i><br>
                        <hr>
                        <h3 style="color: black;">Your dream home is just a click away
                            <br>A home so good, you'll love the way you Live
                        </h3>
                        <hr>
                        <p style="font-size: large;color: black;font-family:Leelawadee UI Semilight;">One-stop shop for
                            all interiors</p>
                        <a href="contact.php"><button class="btn btn-outline-danger" id="btl"
                            style="color: rgb(183, 131, 0);border-radius: 40px;width:45%;height: 5rem;border: 3px solid black;">CONTACT
                            US</button></a>
                    </center>
                </h1>
            </div>
        </div>
    </div><br>
    <div class="container" style="background-color: rgb(240, 240, 240);">
        <hr>
        <center>
            <h1 style="font-family: Adobe Hebrew;"><b>One-stop shop for all things interiors</b></h1>
            <br>
            <p style="font-size: large;font-family: Garamond;"><b>
                    Be it end-to-end interiors, renovation or modular solutions, we have it all for your home or office.
                    <br>
                    With a wide range of furniture & decor, we have your back from start to finish.</b>
            </p><br>
        </center>
    </div>
    <div class="container-fluid">
        <div class="jumbotron" style="margin-left: auto;margin-right: auto;;border-radius: 0%;width: 95%;">
            <center>
                <h2 style="font-family: Adobe Hebrew;"><b> Modular Interior Of Particular Area </b></h2>
            </center>
            <hr>
            <div class="row">
                <center>
                    <div class="col-sm-4 con">
                        <img src="image/lr.jpg" class="image" alt="" width="70%">
                        <div class="middle">
                            <div class="text">
                                <a href="livr.php"><button type="button" id="btn"><b>Living Room</b></button></a>
                            </div>
                        </div>
                    </div>
                </center>
                <center>
                    <div class="col-sm-4 con">
                        <img src="image/kit1.jpg" class="image" alt="" width="63%">
                        <div class="middle">
                            <div class="text">
                                <a href="kitt.php"><button type="button" id="btn"><b>Kitchen</b></button></a>
                            </div>
                        </div>
                    </div>
                </center>
                <center>
                    <div class="col-sm-4 con">
                        <img src="image/off1.jpg" class="image" alt="" width="63%">
                        <div class="middle">
                            <div class="text">
                                <a href="offi.php"><button type="button" id="btn"><b>Office</b></button></a>
                            </div>
                        </div>
                    </div>
                </center>
            </div>
            <br><br><br><br>
            <div class="row">
                <center>
                    <div class="col-sm-4 con">
                        <img src="image/R (1).jpg" class="image" alt="" width="78%">
                        <div class="middle">
                            <div class="text">
                                <a href="balc.php"><button type="button" id="btn"><b>Balcony</b></button></a>
                            </div>
                        </div>
                    </div>
                </center>
                <center>
                    <div class="col-sm-4 con">
                        <img src="image/R (2).jpg" class="image" alt="" width="70%">
                        <div class="middle">
                            <div class="text">
                                <a href="bdrm.php"><button type="button" id="btn"><b>Bad Room</b></button></a>
                            </div>
                        </div>
                    </div>
                </center>
                <center>
                    <div class="col-sm-4 con">
                        <img src="image/da.jpg" class="image" alt="" width="78%">
                        <div class="middle">
                            <div class="text">
                                <a href="dgra.php"><button type="button" id="btn"><b>Dinning Area</b></button></a>
                            </div>
                        </div>
                    </div>
                </center>
            </div>
            <br><br>
        </div>
    </div>
    <div class="container-fluid">
        <div class="jumbotron" style="border-radius: 0%;width: 95%;margin-left: auto;margin-right: auto;background-color: white;">
            <center>
                <p style="color: rgb(0, 0, 63);font-size: 30px;font-family: Adobe Hebrew;">Some of the Our Best Work
                </p><br>
                <p style="font-size:large;font-family: Garamond;">
                    We bring you carefully-curated interior design ideas,to give
                    your home a brand new look. <br>Explore exclusive interior designs and trends
                    that are every bit inspirational as they are practical. <br>Our team of interior designers
                    have put together ideas across kitchen, bedroom, living room and more, <br>to help you pick a design
                    that will best suit your home interior requirements.</p><br>
            </center>
            <div class="row">
                <div class="col-sm-4">
                    <img src="Image/lrp.jpg" width="100%" alt="">
                    <div class="bottom-left">&nbsp;&emsp13;Modern 4BHK PentHouse,Banglore&nbsp;&emsp13;</div>
                </div>
                <div class="col-sm-4">
                    <img src="Image/bdp1.jpg" width="100%" alt="">
                    <div class="bottom-left">&nbsp;&emsp13;Contemporary 2BHK House,Mumbai&nbsp;&emsp13;</div>
                </div>
                <div class="col-sm-4">
                    <img src="Image/ktp.jpg" width="100%" alt="">
                    <div class="bottom-left">&nbsp;&emsp13;Contemporary 3BHK House,Noida&nbsp;&emsp13;</div>
                </div>
            </div>
            <br><br>
            <div class="row">
                <div class="col-sm-4">
                    <img src="Image/dnp.jpg" width="100%" alt="">
                    <div class="bottom-left">&nbsp;&emsp13;Modern 4BHK PentHouse,Hyderabad&nbsp;&emsp13;</div>
                </div>
                <div class="col-sm-4">
                    <img src="Image/ofp.jpg" width="100%" alt="">
                    <div class="bottom-left">&nbsp;&emsp13;Contemporary 3BHK House,Ahmedabad&nbsp;&emsp13;</div>
                </div>
                <div class="col-sm-4">
                    <img src="Image/klp.jpg" width="100%" alt="">
                    <div class="bottom-left">&nbsp;&emsp13;Vintage 5BHK Villa,Dehradun&nbsp;&emsp13;</div>
                </div>
            </div>
        </div>
    </div>
    <div class="jumbotron"
        style="width: 96%;border-radius: 0%;margin-left: auto;margin-right: auto;background-color: white;">
        <center>
            <p style="color: rgb(0, 5, 90);font-family: Adobe Hebrew;font-size: xx-large;">Why Choose Us</p>
        </center>
        <br><hr><br>
        <div id="myCarousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner" style="margin-top: 3%;">
                <div class="item active">
                    <div class="row">
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/10w.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>Flat 10-Year<br>warranty¹</p>
                            </center>
                        </div>
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/emi.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>Easy EMI`s</p>
                            </center>
                        </div>
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/45g.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>45 day move-in<br>guarantee²
                                </p>
                            </center>
                        </div>
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/146q.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>146 quality<br>checks</p>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="row">
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/4co.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>40 + Cities</p>
                            </center>
                        </div>
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/50000h.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>50,000+ happy <br>homes</p>
                            </center>
                        </div>
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/40c.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>In The 4<br>Country</p>
                            </center>
                        </div>
                        <div class="col-sm-3">
                            <center>
                                <img src="Image/3500d.jpg" alt="Los Angeles">
                            </center><br><br>
                            <center>
                                <p>3500+ Designers</p>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
            <br><br><br><br>
            <ol class="carousel-indicators">
                <li data-target="#myCarousel" style="background-color: rgb(10, 10, 101);" data-slide-to="0"
                    class="active"></li>
                <li data-target="#myCarousel" style="background-color: rgb(10, 10, 101);" data-slide-to="1"></li>
            </ol>
        </div>
        <hr>
    </div>
    <div class="container-fluid">
        <div class="jumbotron"
            style="border-radius: 0%;width: 95%;margin-left: auto;margin-right: auto;background-color: white;">
            <center>
                <p style="color: rgb(0, 0, 63);font-size: 30px;font-family: Adobe Hebrew;">
                    Some of the Our Best Work
                </p>
            </center><br><hr>
            <div class="row">
                <br>
                <center>
                    <div class="col-sm-4">
                        <center>
                            <img src="Image/auth2.jpg" style="width:30%;border-radius: 100%;" alt="">
                            <br><br>
                            <p style="font-size:large;font-family: Garamond;text-align: center;">Hats off to the entire
                                <br>team of AV | Design`s.They finish<br>the project ahead of time.
                            </p>
                            <b style="color: black;font-size: 20px;font-family: Adobe Hebrew;">Trayn Heart</b>
                            <br>
                            <p style="font-size: 17px;color: black;font-family:Leelawadee UI Semilight;">London,England
                            </p><br>
                        </center>
                    </div>
                </center>
                <center>
                    <div class="col-sm-4" style="border-left: 0.15rem solid rgb(212, 206, 206);border-right: 0.15rem solid rgb(212, 206, 206);">
                        <center>
                            <img src="Image/auth5.jpg" style="width:30%;border-radius: 100%;" alt="">
                            <br><br>x`
                            <p style="font-size:large;font-family: Garamond;text-align: center;">
                                Our experience with AV | Design`s <br>was nice thanks to the project managers<br>the project ahead of time.</p>
                            <b style="color: black;font-size: 20px;font-family: Adobe Hebrew;">Mahesh Dalle</b>
                            <br>
                            <p style="font-size: 17px;color: black;font-family:Leelawadee UI Semilight;">Banglore,India
                            </p><br>
                        </center>
                    </div><br>
                </center>
                <center>
                    <div class="col-sm-4">
                        <center>
                            <img src="Image/auth6.jpg" style="width:30%;border-radius: 100%;" alt="">
                            <br><br>
                            <p style="font-size:large;font-family: Garamond;text-align: center;">We reached out to
                                Livspace and they designed <br>the house that we really wanted.</p>
                            <br><b style="color: black;font-size: 20px;font-family: Adobe Hebrew;">Irish Frolk</b>
                            <br>
                            <p style="font-size: 17px;color: black;font-family:Leelawadee UI Semilight;">Tel Aviv,Israel
                            </p><br>
                        </center>
                    </div>
                </center>
            </div><hr>
        </div>
    </div>
    <?php include 'scripts/footer.php'; ?>
</body>
</html>