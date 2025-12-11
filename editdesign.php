<?php
require_once 'session.php';
require_once 'connect.php';
require_once 'scripts/checklogin.php';

if (!check("admin")) {
    header('Location: scripts/logout.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="scripts/ultimate.css" rel="stylesheet" />
    <title>Admin</title>

    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: Bauer, Bodoni, seri;   

        }

        input {
            font-size: larger;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            padding: 8px;
            border-radius: 8px;
        }

        label {
            font-size: larger;
            font-family: Arial, Helvetica, sans-serif;
        }
        td{
            padding: 10px;
        }
    </style>

</head>

<body>


<aside class="left-panel">

        <div class="logo">
            <a href="dashboard.php" style="text-decoration: none;font-size: xx-large;color:crimson;">
                <img src="Image/skyline2.png" alt="Lights" width="23.5%" height="60%">| AV
                <i style="font-size: large;font-family: Comic Sans MS;color: rgba(255, 255, 255, 1);">
                    Design`s
                </i>
            </a>
        </div>
        <nav class="navigation">
            <ul class="list-unstyled">
                <li>
                    <a href="dashboard.php">
                        <i class="fa fa-dashboard"></i> <span class="nav-label">DASHBOARD</span>
                    </a>
                </li>

                <li class="has-submenu">
                    <a href="adminhome.php">
                        <i class="fa fa-home"></i>
                        PACKAGES
                    </a>
                </li>

                <li class="has-submenu">
                    <a href="interior.php">
                        <i class="fa fa-bed"></i>
                        INTERIOR
                    </a>
                </li>

                <li class="has-submenu">
                    <a href="adminorder.php">
                        <i class="fa fa fa-shopping-bag"></i>
                        ORDERS
                    </a>
                </li>

                <li class="has-submenu">
                    <a href="user.php">
                        <i class="fa fa-user-circle-o"></i>
                        ADMIN
                    </a>
                </li>

                <li class="has-submenu">
                    <a href="listing.php">
                        <i class="fa fa-users"></i>
                        USERS
                    </a>
                </li>

            </ul>
        </nav>

    </aside>

    <section class="content">

        <div class="container-fluid" style="background-color: #2F353F;top:0;position: fixed;">
            <br>
            <a href="scripts/logout.php" style="text-decoration: none;color:azure;font-size: larger;padding-left: 75%;">
                Log out <img src="IMG/Power.png" style="width: 35px;" alt="">
            </a>
            <br><br>
        </div>

        <br><br>
        <div class="wraper container-fluid">

            <div class="page-title">
                <h3 class="title" style="color: crimson;border-bottom:2px solid crimson;font-size: 27px;font-weight: 100;">Edit Package Design Details</h3>
            </div>


             <?php

        if (isset($_GET['id']))
            $id = $_GET['id'];

        $qry = "select * from degine where id = '$id' ";
        $result = mysqli_query($con, $qry) or die("Failed");

        $row = mysqli_fetch_array($result);
        ?>
        <br><br>
        <main>
            <div class="form" style="display:flex;justify-content:center;">
                <form action="updesign.php?id=<?php echo $row[0] ?>" method="post">
                    <h1 style="text-align: center;font-family:Garamond;font-weight: 800;"><b style="color: red;font-weight: 100;"><?php echo $row[1] ?></b> Interior Design Details </h1> <br>
                    <table style="text-align:center;">
                        <tr>
                            <td><label>Design Type</label></td>
                            <td><input type="text" name="dtype" id="" value="<?php echo $row[1] ?>"></td>
                        </tr>
                        <tr>
                        <tr>
                            <td><label>Old Image Image1</label></td>
                            <td><img src="image/<?php echo $row[2] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img1" id=""></td>
                        </tr>
                        </tr>
                        <tr>
                            <td><label>Old Image Image2</label></td>
                            <td><img src="image/<?php echo $row[3] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img2" id=""></td>
                        </tr>
                        <tr>
                            <td><label>Old Image Image3</label></td>
                            <td><img src="image/<?php echo $row[4] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img3" id=""></td>
                        </tr>
                        <tr>
                            <td><label>Old Image Image3</label></td>
                            <td><img src="image/<?php echo $row[5] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img4" id=""></td>
                        </tr>
                        <tr>
                            <td><label>Header:</label></td>
                            <td><input type="text" name="header" value="<?php echo $row[6] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>pricing:</label></td>
                            <td><input type="text" name="pricing" value="<?php echo $row[7] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>designs:</label></td>
                            <td><input type="text" name="design" value="<?php echo $row[8] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>range of accessories:</label></td>
                            <td><input type="text" name="roass" value="<?php echo $row[9] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>Home types:</label></td>
                            <td><input type="text" name="homet" value="<?php echo $row[10] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>Price Of Design:</label></td>
                            <td><input type="text" name="degprice" value="<?php echo $row[11] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>Button Name:</label></td>
                            <td><input type="text" name="btnname" value="<?php echo $row[12] ?>"></td>
                        </tr>
                        <tr>
                            <td><input type="image" src="IMG/save.png" onMouseOver="this.src='IMG/save_hov.png'" onMouseOut="this.src='IMG/save.png'"></td>
                        </tr>
                    </table>

                </form>
            </div>
        </main>

            <br>
            <p style="color: crimson;border: 1px solid crimson;">
        </div>
    </section>


<!--     
        <?php

        if (isset($_GET['id']))
            $id = $_GET['id'];

        $qry = "select * from degine where id = '$id' ";
        $result = mysqli_query($con, $qry) or die("Failed");

        $row = mysqli_fetch_array($result);
        ?>
        <br><br>
        <main>
            <div class="form" style="display:flex;justify-content:center;">
                <form action="updesign.php?id=<?php echo $row[0] ?>" method="post">
                    <h1 style="text-align: center;font-family:Garamond;font-weight: 800;"><b style="color: red;font-weight: 100;"><?php echo $row[1] ?></b> Interior Design Details </h1> <br>
                    <table style="text-align:center;">
                        <tr>
                            <td><label>Design Type</label></td>
                            <td><input type="text" name="dtype" id="" value="<?php echo $row[1] ?>"></td>
                        </tr>
                        <tr>
                        <tr>
                            <td><label>Old Image Image1</label></td>
                            <td><img src="image/<?php echo $row[2] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img1" id=""></td>
                        </tr>
                        </tr>
                        <tr>
                            <td><label>Old Image Image2</label></td>
                            <td><img src="image/<?php echo $row[3] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img2" id=""></td>
                        </tr>
                        <tr>
                            <td><label>Old Image Image3</label></td>
                            <td><img src="image/<?php echo $row[4] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img3" id=""></td>
                        </tr>
                        <tr>
                            <td><label>Old Image Image3</label></td>
                            <td><img src="image/<?php echo $row[5] ?>" style="width: 150px;" disabled></td>
                            <td><input type="file" name="img4" id=""></td>
                        </tr>
                        <tr>
                            <td><label>Header:</label></td>
                            <td><input type="text" name="header" value="<?php echo $row[6] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>pricing:</label></td>
                            <td><input type="text" name="pricing" value="<?php echo $row[7] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>designs:</label></td>
                            <td><input type="text" name="design" value="<?php echo $row[8] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>range of accessories:</label></td>
                            <td><input type="text" name="roass" value="<?php echo $row[9] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>Home types:</label></td>
                            <td><input type="text" name="homet" value="<?php echo $row[10] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>Price Of Design:</label></td>
                            <td><input type="text" name="degprice" value="<?php echo $row[11] ?>"></td>
                        </tr>
                        <tr>
                            <td><label>Button Name:</label></td>
                            <td><input type="text" name="btnname" value="<?php echo $row[12] ?>"></td>
                        </tr>
                        <tr>
                            <td><input type="image" src="IMG/save.png" onMouseOver="this.src='IMG/save_hov.png'" onMouseOut="this.src='IMG/save.png'"></td>
                        </tr>
                    </table>

                </form>
            </div>
        </main> -->
        

</html>