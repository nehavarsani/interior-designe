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
    <script src="JS/jquery-3.6.2.min.js"></script>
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

        tr td button {
            font-family: system-ui;
            font-size: 1.1rem;
            color: #fff;
            padding: .5rem;
            border-radius: 10%;
            border: none;
        }

        #edit {
            background-color: #01796F;
            transition: .3s ease-in-out;

        }

        #edit:hover {
            background-color: #0a5751;
            /* background-color: #193232; */
        }

        #del {
            background-color: #d9381e;
            border-radius: 7%;
            transition: .4s ease-in-out;
        }

        #del:hover {
            background-color: #9f3827;
            /* transition: .6s ease-in-out; */
        }

        button:hover {
            cursor: pointer;
        }

        button a {
            color: #fff;
            text-decoration: none;
            /* padding: 1rem .5rem; */
        }

        .btn {
            background-color: rgb(7, 7, 124);
            color: #fff;
            padding: 8px;
            font-size: larger;
            border-radius: 4px;
            margin-left: 88%;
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
                <h3 class="title" style="color: crimson;border-bottom:2px solid crimson;">Admin Details</h3>
            </div>

            <main>
                <div class="usertbl">
                    <table style="border:2px solid black;width:100%">
                        <tr>
                            <th class="tblhead">Username</th>
                            <th class="tblhead">Fname</th>
                            <th class="tblhead">Lname</th>
                            <th class="tblhead">Edit</th>
                            <th class="tblhead">Delete</th>
                        </tr>

                        <?php
                        include 'connect.php';

                        $qry = "select * from user_master WHERE type = 'admin'";
                        $result = mysqli_query($con, $qry) or die("Failed");

                        $i = 1;
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                            <tr>
                                <td>
                                    <?php echo $row[1]; ?>
                                </td>
                                <td>
                                    <?php echo $row[2]; ?>
                                </td>
                                <td>
                                    <?php echo $row[3]; ?>
                                </td>
                                <td>
                                    <a href="edituser.php?id=<?php echo $row[0]; ?>"> <button id="edit">
                                            EDIT
                                        </button></a>

                                </td>
                                <td>
                                    <a class="del1" href="user.php?id=<?php echo $row[0]; ?>"><button class="del1" id="del">
                                            DELETE
                                        </button></a>
                                </td>
                            </tr>
                        <?php  } ?>
                    </table>
                    <br><br>
                    <a href="adduser.php"><button class="btn">
                            ADD NEW ADMIN
                        </button></a>
                </div>
            </main>

        </div>
    </section>

</body>

</html>

<script>
    $(Document).ready(function() {
        $('.del1').click(function() {
            if (confirm("Are You Sure You Want To Delete this record?")) {
                <?php
                $qry = "delete from user_master where Id = $_GET[id]";
                mysqli_query($con, $qry) or die("Deletion Failed");
                ?>
                alert("Record Deleted");
            } else {
                alert("Cancelled");
            }
        })
    })
</script>