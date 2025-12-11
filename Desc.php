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
    <title>Design</title>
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
        .fa{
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
    <?php include 'scripts/header.php'; ?>
    <div class="jumbotron">
        <div class="row">
            <div class="col-sm-6">
                <center>
                    <img src="image/de.jpg" width="60%" height="100%" alt="">
                </center><br><br>
            </div>
            <div class="col-sm-6"
                style="justify-content: center;font-family: Adobe Caslon Pro; font-size: large;color: rgb(10, 10, 101);">
                <h1>
                    <center>
                        <br>
                        <img src="image/skyline2.png" alt="" style="width: 13%;">
                        | AV
                        <i style="font-size: large;font-family: Comic Sans MS;color: rgb(17, 17, 50);">
                            Design`s
                        </i><br>
                        <hr>
                        <h3 style="color: black;">Your dream home is just a click away
                            <br>A home so good, you'll love the way you Live
                        </h3>
                        <hr>
                        <p style="font-size: large;color: black;font-family:Leelawadee UI Semilight;">Choose Design Of
                            Your be·loved House</p>
                        <a href="contact.php"><button class="btn btn-outline-danger" id="btl"
                            style="color: rgb(183, 131, 0);border-radius: 40px;width:45%;height: 5rem;border: 3px solid black;">VISIT
                            US</button></a>
                    </center>
                </h1>
            </div>
        </div>
    </div>
        <br>
        <div class="container-fluid" style="background-color: rgb(35, 35, 35);">
            <br><br><br>
            <div class="jumbotron" style="margin-left: auto;margin-right: auto;;border-radius: 0%;width: 95%;">
                <center>
                    <h2 style="font-family: Adobe Hebrew;"><b>Get the Design for your Full House
                        </b></h2>
                </center><br>
                <hr> 
                <div class="row">
                    <?php
                    include "connect.php";
                    $qry="select * from degine";
                    $r1 = mysqli_query($con,$qry) or die("Not found");
                    while($row = mysqli_fetch_array($r1))
                    {
                    ?>
                        <br><br><br>
                        <center>
                            <h3 style="font-family: Adobe Hebrew;color: rgb(0, 5, 90);">
                                <b><?php echo $row["b"]; ?></b>
                            </h3>
                        </center>
                        <br><br><br>
                        <center>
                            <div class="col-sm-6" style="border-right: 0.15rem solid rgb(212, 206, 206);">
                                <img src="Image/<?php echo $row["img1"]; ?>" class="image" alt="..." width="60%">&emsp;&emsp14;
                                <img src="image/<?php echo $row["img2"]; ?>" class="image" alt="..." width="24%"><br><br>
                                <img src="image/<?php echo $row["img3"]; ?>" class="image" alt="..." width="24%">&emsp;&emsp14;
                                <img src="image/<?php echo $row["img4"]; ?>" class="image" alt="..." width="60%">
                            </div>
                            <div class="col-sm-6">

                                <h3 style="font-family: Adobe Hebrew;text-align: left;padding-left: 5rem;">
                                <?php echo $row["h3"]; ?>
                                </h3>
                                <table>
                                    <tr>
                                        <th>&emsp;&emsp;</th>
                                    </tr> 
                                    <tr>
                                        <td class="fa fa-check"></td>
                                        <td><?php echo $row["td1"]; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="fa fa-check"></td>
                                        <td><?php echo $row["td2"]; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="fa fa-check"></td>
                                        <td><?php echo $row["td3"]; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="fa fa-home"></td>
                                        <td><?php echo $row["td4"]; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="fa fa-rupee"></td>
                                        <td><?php echo $row["td5"]; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </center>
                        <a href="contact.php">
                            <button class="btn"
                            style="margin-left: 75%; border-radius: 0%;width: 25%;height: 4rem;background-color: rgb(1, 1, 81);color: lavender;font-size: larger;">
                            <?php echo $row["btn1"]; ?>
                            </button>
                        </a>
                    <br><br><br><br><div style="border-top: 0.15rem solid rgb(212, 206, 206);"></div>
                    <?php
                    }
                    ?>  
                </div><br><br>
            </div>
        </div> 
        <?php include 'scripts/footer.php'; ?>
</body>
</html>