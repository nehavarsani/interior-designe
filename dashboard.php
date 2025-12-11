<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="scripts/ultimate.css" rel="stylesheet" />
    <title> Admin </title>
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: Bauer, Bodoni, seri;

        }

        .page-title {
            padding: 6px 0px 25px;
        }

        .page-title h3 {
            margin: 0px;
            font-size: 25px;
            color: black;
            font-weight: 600;
        }

        .tile-stats {
            padding: 20px 0px 0px 0px;
            position: relative;
            min-height: 140px;
            overflow: hidden;
            margin-bottom: 20px;
            border: 2px solid #2F353F;
            color: white;
            border-radius: 7px;
            background: #8c0000;
            background: linear-gradient(90deg, rgba(140, 0, 0, 1) 0%, rgba(255, 38, 0, 1) 50%, rgba(255, 157, 0, 1) 100%);
        }

        .tile-stats .status {
            margin-top: 0px;
            padding: 0px 20px 10px 20px;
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
                <h3 class="title" style="color: crimson;border-bottom:2px solid crimson;font-size: 27px;font-weight: 100;">Welcome Admin!</h3>
            </div>
            <br>
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="tile-stats">
                        <div class="status">
                            <h3 class="m-t-0 counter">
                                12
                            </h3>
                            <p style="font-size: large;">Total Users</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="tile-stats white-bg">
                        <div class="status">
                            <h3 class="m-t-0 counter">
                                50
                            </h3>
                            <p style="font-size: large;">Avg. delivery per day</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="tile-stats white-bg">
                        <div class="status">
                            <h3 class="m-t-0 counter">
                                0
                            </h3>
                            <p style="font-size: large;">Delivery service Complains</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="tile-stats white-bg">
                        <div class="status">
                            <h3 class="m-t-0 counter">
                                50
                            </h3>
                            <p style="font-size: large;">Today`s Order</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


</body>


</html>