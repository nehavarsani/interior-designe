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
    <title>Balcony</title>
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
        .card {
            -webkit-filter: blur(0%);
            -moz-filter: blur(0%);
            filter: blur(0%);
        }
        .card:hover {
            -ms-transform: scale(0.95);
            -webkit-transform: scale(0.95);
            transform: scale(0.95);
            animation-delay: 1s;
        }
        .btn {
            border-top: 2px solid rgb(10, 10, 101);
            border-bottom: 2px solid rgb(10, 10, 101);
            color: rgb(10, 10, 101);
            border-radius: 0%;
            width: 100%;
            padding: 10px;
            transition-duration: 0.4s;
        }
        .btn:hover {
            background-color: rgb(10, 10, 101);
            color: lavender;
        }
    </style>
</head>

<body style="background-color:rgb(35, 35, 35)">
    <?php include 'scripts/header.php'; ?>
    
    <div class="jumbotron">
        <div class="row">
            <div class="col-sm-6">
                <center>
                    <img src="Image/balc.jpg" width="60%" height="100%" alt="">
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
                            style="color: rgb(183, 131, 0);border-radius: 40px;width:45%;height: 5rem;border: 3px solid black;">VISIT
                            US</button></a>
                    </center>
                </h1>
            </div>
        </div>
    </div><br>
    <div class="container-fluid">
        <div class="jumbotron"
            style="margin-left: auto;margin-right: auto;;border-radius: 0%;width: 95%;background-color: white;">
            <center>
                <h2 style="font-family: Adobe Hebrew;color:rgb">
                    <b>Choose The Best Interiors For Your Balcony</b>
                </h2><br>
            </center>
            <hr>
            <div class="row">
                <center>
                <?php 
                $qry="select * from interior where type = 'balcony'";
                $r = mysqli_query($con,$qry) or die("Not found");
                while($row = mysqli_fetch_array($r))
                {
                ?>
                    <div class="col-sm-4"><br><br>
                        <div class="card" style="width: 90%;padding: 2rem;">
                            <img src="<?php echo $row["img"]; ?>" width="100%" class="card-img-top" alt="...">
                            <div class="card-body">
                                <hr>
                                <h4 class="card-title" style="font-family: Adobe Hebrew;font-size: 20px;">
                                    <?php echo $row["h4"]; ?>
                                </h4>
                                <hr>
                                <p class="card-text"
                                    style="text-align: left; font-family: Adobe Caslon Pro; font-size: large;color: rgb(10, 10, 101);">
                                    <?php echo $row["p"]; ?>
                                <hr><br><a href="order.php?id=<?php echo $row[0]; ?>" class="btn"><?php echo $row["btn"]; ?></a>
                            </div><br>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                    <div><hr></div>
                </center>
            </div><br><hr>
        </div>
    </div>
    <?php include 'scripts/footer.php'; ?>
</body>

</html>