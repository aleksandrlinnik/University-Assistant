<?php
  require_once 'bd.php';

  $id = $_GET['id-user'];
  $token = $_GET['token-user'];
  $all = $_GET['all'];
  $id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

  if($id == "error-user"){
  	header("Location: $serverURL/admission-campaign/panel-login.php");
  }

  SetCookie("UA_AC_ID", "null", time()+60*60*24*30, "/", "");
  SetCookie("UA_AC_token", "null", time()+60*60*24*30, "/", "");

  if($all == 1){
    $mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
  	if($mysqli->connect_errno){
  		echo "error-server";
  		exit;
  	}
  	$mysqli->set_charset("utf8");

    $Token1 = rand(100000000000000000, 999999999999999999);
    $Token2 = rand(100000000000000000, 999999999999999999);
    $Token3 = rand(100000000000000000, 999999999999999999);
    $Token = "$Token1$Token2$Token3";

  	$sql = "UPDATE `users` SET
    `token`='$Token'
    WHERE `id`='$id';";
  	$mysqli->query($sql);
  	$mysqli->close();
  }

  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header("Content-Type: application/xml; charset=utf-8");
  header("Location: $serverURL/admission-campaign/settings.php");
?>
