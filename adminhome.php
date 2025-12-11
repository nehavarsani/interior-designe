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
    <title>Admin-Home</title>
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
                    Full House Interior Design Packages
                </h3>
            </div>
            <br>
            <a href="insertdesignform.php"><button class="btn" style="width: 100%;height: 3rem;background-color: #1d1160;color: lavender;font-size: larger;justify-items: right;">
                    Add New Package Design</button></a>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <th class="tblhead">Package Name</th>
                            <th class="tblhead">Images</th>
                            <th class="tblhead">Design Style`s</th>
                            <th class="tblhead">Accessories</th>
                            <th class="tblhead">House Type`s</th>
                            <th class="tblhead">Price</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "SELECT * FROM `degine`";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[1]; ?>
                                </td>
                                <td>
                                    <img src="Image/<?php echo $row["2"]; ?>" class="image" alt="..." width="100%">&emsp;&emsp14;
                                    <!-- <img src="Image/<?php echo $row["2"]; ?>" class="image" alt="..." width="60%">&emsp;&emsp14;
                                    <img src="Image/<?php echo $row["3"]; ?>" class="image" alt="..." width="24%"><br><br>
                                    <img src="Image/<?php echo $row["4"]; ?>" class="image" alt="..." width="24%">&emsp;&emsp14;
                                    <img src="Image/<?php echo $row["5"]; ?>" class="image" alt="..." width="60%"> -->
                                </td>
                                <td>
                                    <?php echo $row[8]; ?>
                                </td>
                                <td>
                                    <?php echo $row[9]; ?>
                                </td>
                                <td>
                                    <?php echo $row[10]; ?>
                                </td>
                                <td>
                                    <?php echo $row[11]; ?>
                                </td>
                                <td>
                                    <a class="del1" href="editdesign.php?id=<?php echo $row[0]; ?>"><button class="del1" id="edit">
                                            EDIT PACKAGE`S
                                        </button></a>
                                </td>
                                <td>
                                    <a class="del1" href="adminhome.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE PACKAGE`S
                                        </button></a>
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
                $qry = "delete from degine where id = $_GET[id]";
                mysqli_query($con, $qry) or die("Deletion Failed");
                ?>
                alert("Record Deleted");
            } else {
                alert("Cancelled");
            }
        })
    })
</script>