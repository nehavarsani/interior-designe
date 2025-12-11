<?php 
    require_once 'session.php';

if($_SESSION['user']=='user')
{?>

    <footer class="jumbotron" style="padding: 0 1rem 1rem 1rem;background-color: white;margin-left: auto;margin-right: auto;">
        <br><br>
        <div style="display: flex;justify-content: space-between;">
            <div class="col-sm-3"
                style="justify-content: center;font-family: Adobe Caslon Pro;color: rgb(10, 10, 101);">
                <h1 style=" font-size:50px;">
                    <center style="display: flexbox;justify-content: center;">
                        <img src="Image/skyline2.png" alt="" style="width: 17%;">
                        | AV
                        <i style="font-size: large;font-family: Comic Sans MS;color: rgb(17, 17, 50);">
                            Design`s
                        </i><br><br>
                        <div style="display: inline-flex;font-size: 25px;justify-content: center;color:rgb(0, 5, 90);">
                            <div>
                                <a href="www.instagram.com"></a><i id="fa" class="fa fa-instagram"></i>
                            </div>&emsp;&emsp13;
                            <div>
                                <a href="www.facebook.com"></a><i id="f" class="fa fa-facebook"></i>
                            </div>&emsp;&emsp13;
                            <div>
                                <a href="www.youtube.com"></a><i id="fa" class="fa fa-youtube-play"></i>
                            </div>&emsp;&emsp13;
                            <div>
                                <a href="twitter.com"></a><i id="fa" class="fa fa-twitter"></i>
                            </div>
                        </div>
                    </center>
                </h1>
            </div>
            <div class="col-sm-3"><br>
                &emsp;&emsp;<a class="hov" style="letter-spacing: 1px;" href="journal.php">Journal</a><br><br>
                &emsp;&emsp;<a class="hov" style="letter-spacing: 1px;" href="contact.php">Contact US</a><br><br>
                &emsp;&emsp;<a class="hov" style="letter-spacing: 1px;" href="cuss.php">About Us</a>
            </div>
            <div class="col-sm-3"><br>
                <a
                    style="text-decoration: none;color:rgb(0, 0, 63);font-size: medium;padding: .7rem;letter-spacing: .1rem;">OFFERINGS:</a><br><br>
                <ul
                    style="text-decoration: none;color:rgb(0, 0, 63);font-size: medium;padding: .7rem;letter-spacing: .1rem;">
                    <table>
                        <tr>
                            <th style="font-weight: 100;">Design</th>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="Desc.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">Essential</a></td>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="Desc.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">Premium</a></td>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="Desc.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">Luxury</a></td>
                        </tr>
                    </table>
                </ul><br>
                <ul
                    style="text-decoration: none;color:rgb(0, 0, 63);font-size: medium;padding: .7rem;letter-spacing: .1rem;">
                    <table>
                        <tr>
                            <th style="font-weight: 100;">Interior</th>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="livr.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">Livingroom</a></td>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="kitt.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">kitchen</a></td>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="bdrm.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">Badroom</a></td>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="dgra.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">DiningArea</a></td>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="offi.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">Office</a></td>
                        </tr>
                        <tr class="hov">
                            <td style="text-align: center;">-</td>
                            <td class="hov"><a href="balc.php"
                                    style="color: rgb(0, 0, 63);text-decoration: none;">Balcony</a></td>
                        </tr>
                    </table>
                </ul><br>
            </div>
            <div class="col-sm-3"><br>
                <a style="text-decoration: none;letter-spacing: 1px;color:rgb(0, 0, 63);font-size: medium;"
                    href="#">CONTACT US:</a><br><br>
                <a style="text-decoration: none;letter-spacing: 1px;color:rgb(0, 0, 63);font-size: medium;padding: 1rem;"
                    href="#">Call US:</a><br>
                <a class="hov" style="text-decoration: none;color:rgb(0, 0, 63);font-size: 15px;letter-spacing: 1px;"
                    href="">+91 9824544993</a><br><br>
                <a style="text-decoration: none;letter-spacing: 1px;color:rgb(0, 0, 63);font-size: medium;padding: 1rem;"
                    href="#">E-Mail:</a><br>
                <a class="hov" style="text-decoration: none;color:rgb(0, 0, 63);font-size: 15px;letter-spacing: 1px;"
                    href="">av_d13@gmail.com</a>
            </div>
        </div>
        <br>
        <hr>
        <p style="color:rgb(0, 0, 63);font-size: medium;text-align: center;letter-spacing: 0.2rem;">
            Copyright © 2025 AV | Designers. All Rights Reserved</p>
        <hr><br>
    </footer>
<?php } ?>