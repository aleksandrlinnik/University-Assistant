<?php
  require_once 'bd.php';

  $id = $_GET['id-user'];
  $token = $_GET['token-user'];
  $id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

  if($id == "error-user"){
  	header("Location: $serverURL/admission-campaign/panel-login.php");
  }

  $Lang = $_POST['Lang'];
  $Style = $_POST['Style'];

  $mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
	if($mysqli->connect_errno){
		echo "error-server";
		exit;
	}
	$mysqli->set_charset("utf8");

	$sql = "UPDATE `users` SET
  `lang`='$Lang'
  WHERE `id`='$id';";
	$mysqli->query($sql);
	$mysqli->close();

  SetCookie("UA_AC_lang", "$Lang", time()+60*60*24*30, "/", "");
  SetCookie("UA_AC_style", "$Style", time()+60*60*24*30, "/", "");

  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header("Content-Type: application/xml; charset=utf-8");
  header("Location: $serverURL/admission-campaign/settings.php");
?>
