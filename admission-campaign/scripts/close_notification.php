<?php
  require_once 'bd.php';

  $id = $_GET['user'];
  $notif_id = $_GET['id'];
  $token = $_GET['token'];
  $id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

  if($id == "error-user"){
  	header("Location: $serverURL/admission-campaign/panel-login.php");
  }

  $mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
	if($mysqli->connect_errno){
		echo "error-server";
		exit;
	}
	$mysqli->set_charset("utf8");

	$sql = "UPDATE `user-notification` SET
  `status`='0'
  WHERE `id`='$notif_id';";
	$mysqli->query($sql);
	$mysqli->close();

  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header("Content-Type: application/xml; charset=utf-8");
  header("Location: $serverURL/admission-campaign/index.php");
?>
