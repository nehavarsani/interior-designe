<?php
include_once "session.php";
if (isset($_SESSION['user'])) {
    $_SESSION['user'] = null;
    session_unset();
    session_destroy();
}
header('Location: ../index.php');
exit();