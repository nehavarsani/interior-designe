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

        .form {
            padding-top: 1.5rem;
            align-items: center;
            text-align: center;
        }

        .form td {
            padding: .7rem;
            font-family: system-ui;
            font-size: 1.5rem;
            text-align: center;
        }

        input[type] {
            padding: .5rem;
            border-radius: .5rem;
            font-family: system-ui;
            font-size: 1.3rem;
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
                <h3 class="title" style="color: crimson;border-bottom:2px solid crimson;font-size: 27px;font-weight: 100;">Add New Interior Design Details</h3>
            </div>


            <div class="form" style="display:flex;justify-content:center;">
                <form action="insertint.php" method="post" style="border-left: 2px solid crimson;border-right: 2px solid crimson;padding-left: 40px;padding-right: 40px;">
                    <table style="text-align:center;">
                      
                        <tr>
                            <td>Image</td>
                            <td><input type="file" name="img" required></td>
                        </tr>
                        <tr>
                            <td>Header</td>
                            <td><input type="text" name="header" required></td>
                        </tr>
                        <tr>
                            <td>Information</td>
                            <td><input type="text" name="info" required></td>
                        </tr>
                        <tr>
                            <td>Button</td>
                            <td><input type="text" name="btn" value="Buy Now!" disabled></td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td>
                                <input type="radio" id="livr" name="types" value="livingroom">
                                <label>Living Room</label>
                                &emsp;&emsp;<input type="radio" id="kitt" name="types" value="kitchen">
                                <label>Kitchen</label><br>
                                <input type="radio" id="bdrm" name="types" value="badroom">
                                <label>Badroom</label>
                                &emsp;&emsp13;<input type="radio" id="dgra" name="types" value="dinning">
                                <label>Dinning Area</label><br>
                                <input type="radio" id="offi" name="types" value="office">
                                <label>Office</label>
                                &emsp;&emsp;&emsp;&emsp;&emsp13;&emsp14;<input type="radio" id="balc" name="types" value="balcony">
                                <label>Balcony</label>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="image" title="save" src="IMG/save.png" onMouseOver="this.src='IMG/save_hov.png'" onMouseOut="this.src='IMG/save.png'"></td>
                        </tr>
                    </table>

                </form>
            </div>
            <br>
            <p style="color: crimson;border: 1px solid crimson;">

        </div>
    </section>

    <!-- <div class="form" style="display:flex;justify-content:center;">
        <form action="insertint.php" method="post">
            <table style="text-align:center;">
                <tr>
                    <h1 style="font-family:Garamond;font-weight: 800;">Add New Interior Design Details </h1> <br>
                </tr>
                <tr>
                    <td>Image</td>
                    <td><input type="file" name="img" required></td>
                </tr>
                <tr>
                    <td>Header</td>
                    <td><input type="text" name="header" required></td>
                </tr>
                <tr>
                    <td>Information</td>
                    <td><input type="text" name="info" required></td>
                </tr>
                <tr>
                    <td>Button</td>
                    <td><input type="text" name="btn" required></td>
                </tr>
                <tr>
                    <td>Type</td>
                    <td>
                        <input type="radio" id="livr" name="types" value="livingroom">
                        <label>Living Room</label>
                        &emsp;&emsp;<input type="radio" id="kitt" name="types" value="kitchen">
                        <label>Kitchen</label><br>
                        <input type="radio" id="bdrm" name="types" value="badroom">
                        <label>Badroom</label>
                        &emsp;&emsp13;<input type="radio" id="dgra" name="types" value="dinning">
                        <label>Dinning Area</label><br>
                        <input type="radio" id="offi" name="types" value="office">
                        <label>Office</label>
                        &emsp;&emsp;&emsp;&emsp;&emsp13;&emsp14;<input type="radio" id="balc" name="types" value="balcony">
                        <label>Balcony</label>
                    </td>
                </tr>
                <tr>
                    <td><input type="image" title="save" src="IMG/save.png" onMouseOver="this.src='IMG/save_hov.png'" onMouseOut="this.src='IMG/save.png'"></td>
                </tr>
            </table>

        </form>
    </div> -->

</body>