<?php
require_once 'bd.php';

$login = $_POST["Login"];
$Password = $_POST["Password"];

$ip = $_SERVER["REMOTE_ADDR"];

$id = file_get_contents("$serverURL/admission-campaign/scripts/id.php?login=$login");
$token = file_get_contents("$serverURL/admission-campaign/scripts/login.php?id=$id&Password=$Password&ip=$ip");
$lang = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=lang");

SetCookie("UA_AC_ID", $id, time()+60*60*24*30, "/", "");
SetCookie("UA_AC_token", "$token", time()+60*60*24*30, "/", "");

if($lang != "")
  SetCookie("UA_AC_lang", "$lang", time()+60*60*24*30, "/", "");
else
  SetCookie("UA_AC_lang", "ru", time()+60*60*24*30, "/", "");

header("Location: $serverURL/admission-campaign/index.php");
?>
