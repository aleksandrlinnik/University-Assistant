<?php
  require_once 'bd.php';

  $id = $_GET['id-user'];
  $token = $_GET['token-user'];
  $dossier = $_GET['id'];
  $id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

  if($id == "error-user"){
  	header("Location: $serverURL/admission-campaign/panel-login.php");
  }
  $deleteDate = date("Y-m-d H:i:s");

  $mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
	if($mysqli->connect_errno){
		echo "error-server";
		exit;
	}
	$mysqli->set_charset("utf8");

	$sql = "UPDATE `dossier` SET
  `status`='0',
  `deleted`='$deleteDate' WHERE `id`='$dossier';";
	$mysqli->query($sql);
	$mysqli->close();

  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header("Content-Type: application/xml; charset=utf-8");
  header("Location: $serverURL/admission-campaign/dossier.php?id=$dossier");
?>
