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
    <title>Interior</title>

    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: Bauer, Bodoni, seri;

        }

        .usertbl {
            padding-top: 2rem;
        }

        .usertbl table {
            text-align: center;
            padding: .2rem;
            font-size: 1.5rem;
        }

        .tblhead {
            border: 2px solid black;
            padding: 1rem;
        }

        tr td {
            padding: .7rem;
            border: 2px solid black;
            font-family: system-ui;
        }

        #del {
            background-color: #d9381e;
            border-radius: 7%;
            transition: .4s ease-in-out;
            border: transparent;
            padding: 8px;
            font-size: large;
            color: #fff;
            font-family: Arial Narrow;
        }

        #del:hover {
            background-color: #9f3827;
        }

        #edit {
            background-color: #01796F;
            border-radius: 7%;
            transition: .3s ease-in-out;
            border: transparent;
            padding: 8px;
            font-size: large;
            color: #fff;
            font-family: Arial Narrow;

        }

        #edit:hover {
            background-color: #0a5751;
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
                <h3 class="title" style="color: crimson;border-bottom:2px solid crimson;">
                    Interior Design's For All Room's
                </h3>
            </div>
            <br>
            <a href="insertintform.php">
                <button class="btn" style="width: 100%;height: 3rem;background-color: #1d1160;color: lavender;font-size: larger;justify-items: right;">
                    Add New Interior Design
                </button>
            </a>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <center>
                            <th class=""></th>
                            <th class=""></th>
                            <th class="">
                                <h2 style="font-family:Garamond;font-weight: 800;padding: 10px;color: crimson;"> Livingroom </h2>
                            </th>
                            <th class=""></th>
                            <th class=""></th>

                            </center><br>
                        </tr>
                        <tr>
                            <th class="tblhead">Room Type`s</th>
                            <th class="tblhead">Images</th>
                            <th class="tblhead">Interior Title</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "SELECT * FROM `interior` where type = 'livingroom'";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[5]; ?>
                                </td>
                                <td>
                                    <img src="<?php echo $row["1"]; ?>" class="image" alt="..." width="150px">
                                </td>
                                <td>
                                    <?php echo $row[2]; ?>
                                </td>
                                <td>
                                    <a class="del1" href="editinterior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="edit">
                                            EDIT INTERIOR
                                        </button></a>
                                </td>
                                <td>
                                    <a class="del1" href="interior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE INTERIOR
                                        </button>
                                    </a>
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </table>
                </div>
            </main>

            <br><br>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <center>
                            <th class=""></th>
                            <th class=""></th>
                            <th class="">
                                <h2 style="font-family:Garamond;font-weight: 800;padding: 10px;color: crimson;"> Kithen
                            </th>
                            <th class=""></th>
                            <th class=""></th>

                            </center><br>
                        </tr>
                        <tr>
                            <th class="tblhead">Room Type`s</th>
                            <th class="tblhead">Images</th>
                            <th class="tblhead">Interior Title</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "SELECT * FROM `interior` where type = 'kitchen'";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[5]; ?>
                                </td>
                                <td>
                                    <img src="<?php echo $row["1"]; ?>" class="image" alt="..." width="150px">
                                </td>
                                <td>
                                    <?php echo $row[2]; ?>
                                </td>
                                <td>
                                    <a class="del1" href="editinterior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="edit">
                                            EDIT INTERIOR
                                        </button></a>
                                </td>
                                <td>
                                    <a class="del1" href="interior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE INTERIOR
                                        </button>
                                    </a>
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </table>
                </div>
            </main>

            <br><br>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <center>
                            <th class=""></th>
                            <th class=""></th>
                            <th class="">
                                <h2 style="font-family:Garamond;font-weight: 800;padding: 10px;color: crimson;"> Bedroom </h2>
                            </th>
                            <th class=""></th>
                            <th class=""></th>

                            </center><br>
                        </tr>
                        <tr>
                            <th class="tblhead">Room Type`s</th>
                            <th class="tblhead">Images</th>
                            <th class="tblhead">Interior Title</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "SELECT * FROM `interior` where type = 'badroom'";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[5]; ?>
                                </td>
                                <td>
                                    <img src="<?php echo $row["1"]; ?>" class="image" alt="..." width="150px">
                                </td>
                                <td>
                                    <?php echo $row[2]; ?>
                                </td>
                                <td>
                                    <a class="del1" href="editinterior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="edit">
                                            EDIT INTERIOR
                                        </button></a>
                                </td>
                                <td>
                                    <a class="del1" href="interior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE INTERIOR
                                        </button>
                                    </a>
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </table>
                </div>
            </main>

            <br><br>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <center>
                            <th class=""></th>
                            <th class=""></th>
                            <th class="">
                                <h2 style="font-family:Garamond;font-weight: 800;padding: 10px;color: crimson;"> Dining Area </h2>
                            </th>
                            <th class=""></th>
                            <th class=""></th>

                            </center><br>
                        </tr>
                        <tr>
                            <th class="tblhead">Room Type`s</th>
                            <th class="tblhead">Images</th>
                            <th class="tblhead">Interior Title</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "SELECT * FROM `interior` where type = 'dinning'";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[5]; ?>
                                </td>
                                <td>
                                    <img src="<?php echo $row["1"]; ?>" class="image" alt="..." width="150px">
                                </td>
                                <td>
                                    <?php echo $row[2]; ?>
                                </td>
                                <td>
                                    <a class="del1" href="editinterior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="edit">
                                            EDIT INTERIOR
                                        </button></a>
                                </td>
                                <td>
                                    <a class="del1" href="interior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE INTERIOR
                                        </button>
                                    </a>
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </table>
                </div>
            </main>

            <br><br>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <center>
                            <th class=""></th>
                            <th class=""></th>
                            <th class="">
                                <h2 style="font-family:Garamond;font-weight: 800;padding: 10px;color: crimson;"> Office & Metting Room </h2>
                            </th>
                            <th class=""></th>
                            <th class=""></th>

                            </center><br>
                        </tr>
                        <tr>
                            <th class="tblhead">Room Type`s</th>
                            <th class="tblhead">Images</th>
                            <th class="tblhead">Interior Title</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "SELECT * FROM `interior` where type = 'office'";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[5]; ?>
                                </td>
                                <td>
                                    <img src="<?php echo $row["1"]; ?>" class="image" alt="..." width="150px">
                                </td>
                                <td>
                                    <?php echo $row[2]; ?>
                                </td>
                                <td>
                                    <a class="del1" href="editinterior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="edit">
                                            EDIT INTERIOR
                                        </button></a>
                                </td>
                                <td>
                                    <a class="del1" href="interior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE INTERIOR
                                        </button>
                                    </a>
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </table>
                </div>
            </main>
            
            <br><br>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <center>
                            <th class=""></th>
                            <th class=""></th>
                            <th class="">
                                <h2 style="font-family:Garamond;font-weight: 800;padding: 10px;color: crimson;"> Balcony & terese wine bar</h2>
                            </th>
                            <th class=""></th>
                            <th class=""></th>

                            </center><br>
                        </tr>
                        <tr>
                            <th class="tblhead">Room Type`s</th>
                            <th class="tblhead">Images</th>
                            <th class="tblhead">Interior Title</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "SELECT * FROM `interior` where type = 'balcony'";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[5]; ?>
                                </td>
                                <td>
                                    <img src="<?php echo $row["1"]; ?>" class="image" alt="..." width="150px">
                                </td>
                                <td>
                                    <?php echo $row[2]; ?>
                                </td>
                                <td>
                                    <a class="del1" href="editinterior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="edit">
                                            EDIT INTERIOR
                                        </button></a>
                                </td>
                                <td>
                                    <a class="del1" href="interior.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE INTERIOR
                                        </button>
                                    </a>
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </table>
                </div>
            </main>
            
        </div>
    </section>


    <br><br>

    <br><br>
</body>

</html>

<script>
    $(Document).ready(function() {
        $('.del1').click(function() {
            if (confirm("Are You Sure You Want To Delete this record?")) {
                <?php
                $qry = "delete from interior where id = $_GET[id]";
                mysqli_query($con, $qry) or die("Deletion Failed");
                ?>
                alert("Record Deleted");
            } else {
                alert("Cancelled");
            }
        })
    })
</script>