<?php
require_once 'bd.php';

SetCookie("MES_Passport_ID", "", time()+60*60*24*30, "/");
SetCookie("MES_Passport_token", "", time()+60*60*24*30, "/");
header("Location: $serverURL/passport/login.php");
?>
