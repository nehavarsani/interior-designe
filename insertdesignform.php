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
    <title>Design insert</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="scripts/ultimate.css" rel="stylesheet" />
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

        td {
            padding-top: 8px;
        }

        label {
            font-size: large;
            font-weight: 100;
            font-family: Arial, Helvetica, sans-serif;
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
                <h3 class="title" style="color: crimson;border-bottom:2px solid crimson;font-size: 27px;font-weight: 100;">Add New Package Design Details</h3>
            </div><br>

            <main>
                <form action="insertdesign.php" method="post">
                    <table style="text-align: center;display:flex;justify-content:center;">
                        <tr>
                            <td><label>Design Type:</label></td>
                            <td><input type="text" name="dtype" required></td>
                        </tr>
                        <tr>
                            <td><label>image 1:</label></td>
                            <td><input type="file" name="img1" required></td>
                        </tr>
                        <tr>
                            <td><label>image 2:</label></td>
                            <td><input type="file" name="img2" required></td>
                        </tr>
                        <tr>
                            <td><label>image 3:</label></td>
                            <td><input type="file" name="img3" required></td>
                        </tr>
                        <tr>
                            <td><label>image 4:</label></td>
                            <td><input type="file" name="img4" required></td>
                        </tr>
                        <tr>
                            <td><label>Header:</label></td>
                            <td><input type="text" name="header" required></td>
                        </tr>
                        <tr>
                            <td><label>pricing:</label></td>
                            <td><input type="text" name="pricing" required></td>
                        </tr>
                        <tr>
                            <td><label>designs:</label></td>
                            <td><input type="text" name="design" required></td>
                        </tr>
                        <tr>
                            <td><label>range of accessories:</label></td>
                            <td><input type="text" name="roass" required></td>
                        </tr>
                        <tr>
                            <td><label>Home types:</label></td>
                            <td><input type="text" name="homet" required></td>
                        </tr>
                        <tr>
                            <td><label>Price Of Design:</label></td>
                            <td><input type="text" name="degprice" required></td>
                        </tr>
                        <tr>
                            <td><label>Button Name:</label></td>
                            <td><input type="text" name="btnname" required></td>
                        </tr>
                        <tr>
                            <td><button class="btn btn-danger" style="width: 140px;height: 40px;font-size: larger;">insert</button></td>
                        </tr>
                    </table>
                </form>
            </main>
            <br><br>
            <p style="color: crimson;border: 1px solid crimson;">
        </div>
    </section>


    <!-- <main>
        <form action="insertdesign.php" method="post">
            <h1 style="text-align: center;font-family:Garamond;font-weight: 800;"> Add New Design`s Details </h1><br>
            <table style="text-align: center;display:flex;justify-content:center;">
                <tr>
                    <td><label>Design Type:</label></td>
                    <td><input type="text" name="dtype" required></td>
                </tr>
                <tr>
                    <td><label>image 1:</label></td>
                    <td><input type="file" name="img1" required></td>
                </tr>
                <tr>
                    <td><label>image 2:</label></td>
                    <td><input type="file" name="img2" required></td>
                </tr>
                <tr>
                    <td><label>image 3:</label></td>
                    <td><input type="file" name="img3" required></td>
                </tr>
                <tr>
                    <td><label>image 4:</label></td>
                    <td><input type="file" name="img4" required></td>
                </tr>
                <tr>
                    <td><label>Header:</label></td>
                    <td><input type="text" name="header" required></td>
                </tr>
                <tr>
                    <td><label>pricing:</label></td>
                    <td><input type="text" name="pricing" required></td>
                </tr>
                <tr>
                    <td><label>designs:</label></td>
                    <td><input type="text" name="design" required></td>
                </tr>
                <tr>
                    <td><label>range of accessories:</label></td>
                    <td><input type="text" name="roass" required></td>
                </tr>
                <tr>
                    <td><label>Home types:</label></td>
                    <td><input type="text" name="homet" required></td>
                </tr>
                <tr>
                    <td><label>Price Of Design:</label></td>
                    <td><input type="text" name="degprice" required></td>
                </tr>
                <tr>
                    <td><label>Button Name:</label></td>
                    <td><input type="text" name="btnname" required></td>
                </tr>
                <tr>
                    <td><button class="btn btn-danger" style="width: 140px;height: 40px;font-size: larger;">insert</button></td>
                </tr>
            </table>
        </form>
    </main> -->
    <br><br>

</body>

</html>