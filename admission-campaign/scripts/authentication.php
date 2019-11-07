<?php
require_once 'bd.php';

$login = $_POST["Login"];
$Password = $_POST["Password"];

$ip = $_SERVER["REMOTE_ADDR"];

$id = file_get_contents("$serverURL/admission-campaign/scripts/id.php?login=$login");
$token = file_get_contents("$serverURL/admission-campaign/scripts/login.php?id=$id&Password=$Password&ip=$ip");

SetCookie("UA_AC_ID", $id, time()+60*60*24*30, "/", "");
SetCookie("UA_AC_token", "$token", time()+60*60*24*30, "/", "");
/*echo $_COOKIE["UA_AC_ID"];
echo $_COOKIE["UA_AC_token"];*/

header("Location: $serverURL/admission-campaign/index.php");
?>
