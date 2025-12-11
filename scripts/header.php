<?php
require_once 'session.php';

if ($_SESSION['user'] == 'admin') {
?>
    <nav>
        <ul class="logo_ul">
            <li style="display:flex;align-items:center;">
                <img src="Image/skyline1.png" alt="LOGO" width=40rem> <span class="niche">| AV</span>
            </li>
            <li class="end">
                <a href="scripts/logout.php"><img class="logout" src="IMG/Power.png" alt="" width=40rem></a>
            </li>
        </ul>

        <ul class="nav_ul">
            <li>
                <a href="adminhome.php" style="text-decoration: none;">Design</a>
            </li>
            <li>
                <a href="user.php" style="text-decoration: none;">Admin</a>
            </li>
            <li>
                <a href="listing.php" style="text-decoration: none;">Users</a>
            </li>
            <li>
                <a href="adminorder.php" style="text-decoration: none;">Orders</a>
            </li>
            <li>
                <a href="interior.php" style="text-decoration: none;">Interior</a>
            </li>
        </ul>
    </nav>

<?php } elseif ($_SESSION['user'] == 'user') { ?>
    <nav class="navbar navbar-inverse" style="border-radius: 0%;border: none;">
        <div class="container-fluid">
            <div class="navbar-header" style="color: white;font-family: Bauer, Bodoni, seri;">
                <div class="row">
                    <div class="col-sm-5" style="margin-left: 20%;">
                        <a class="navbar-brand" href="home.php">
                            <img src="Image/skyline1.png" alt="" style="height:275%;margin-right: 30%;">
                        </a>
                    </div>
                </div>
            </div>
            <ul class="nav navbar-nav navbar-right" style="margin-left: 90%;">
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <img src="Image/user.png" height="30px" alt="">&nbsp;
                        <span class="caret"></span></a>
                    <ul class="dropdown-menu" style="border-radius: 0%;">
                        <li id="lil"><a style="letter-spacing: .2rem;" href="scripts/logout.php"><img width=25% src="IMG/exit.png"><b id="lili" style="font-weight: 200;font-family: Bauer, Bodoni, seri;font-size: 17px;"> Log Out</b> </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <nav class="navbar navbar-inverse nav" style="border-radius: 0%; margin-top: 0%;border: none;">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav ul">
                    <li class="li"><a href="home.php">HOME</a></li>&emsp;
                    <li class="li"><a href="Desc.php">DESIGN</a></li>&emsp;
                    <li class="dropdown li">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">INTERIOR&nbsp;<span
                                class="caret"></span></a>
                        <ul class="dropdown-menu prime">
                            <li id="lil"><a href="livr.php">Livingroom</a></li>
                            <li id="lil"><a href="kitt.php">Kitchen</a></li>
                            <li id="lil"><a href="bdrm.php">Badroom</a></li>
                            <li id="lil"><a href="dgra.php">DiningArea</a></li>
                            <li id="lil"><a href="offi.php">Office</a></li>
                            <li id="lil"><a href="balc.php">Balcony</a></li>
                        </ul>
                    </li>&emsp;
                    <li class="dropdown li">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">CUSTOMER SUPPORT&nbsp;<span
                                class="caret"></span></a>
                        <ul class="dropdown-menu prime">
                            <li id="lil"><a href="cuss.php">About US</a></li>
                            <li id="lil"><a href="journal.php">Journal</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<?php } ?>