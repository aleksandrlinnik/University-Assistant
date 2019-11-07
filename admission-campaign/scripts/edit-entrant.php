<?php
  require_once 'bd.php';

  $id = $_GET['id-user'];
  $token = $_GET['token-user'];
  $entrant = $_GET['entrant'];
  $addDate = date("Y-m-d H:i:s");

  $Surname = $_POST["Surname"];
  $Name = $_POST["Name"];
  $Patronymic = $_POST["Patronymic"];
  $Floor = $_POST["Floor"];
  $Date = $_POST["Date"];
  $Phone = $_POST["Phone"];
  $Email = $_POST["Email"];
  $INN = $_POST["INN"];
  $Document = $_POST["Document"];
  $Dseries = $_POST["Dseries"];
  $Dnumber = $_POST["Dnumber"];
  $Dissued = $_POST["Dissued"];
  $Pregistration = $_POST["Pregistration"];
  $Rindex = $_POST["Rindex"];
  $Rregion = $_POST["Rregion"];
  $Rarea = $_POST["Rarea"];
  $Rcity = $_POST["Rcity"];
  $Rstreet = $_POST["Rstreet"];
  $Rhouse = $_POST["Rhouse"];
  $Rapartment = $_POST["Rapartment"];
  $REindex = $_POST["REindex"];
  $REregion = $_POST["REregion"];
  $REarea = $_POST["REarea"];
  $REcity = $_POST["REcity"];
  $REstreet = $_POST["REstreet"];
  $REhouse = $_POST["REhouse"];
  $REapartment = $_POST["REapartment"];

	$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
	if($mysqli->connect_errno){
		echo "error-server";
		exit;
	}
	$mysqli->set_charset("utf8");

	$sql = "UPDATE `ac-entrants` SET `status`='1', `added`='$addDate', `surname`='$Surname', `name`='$Name', `patronymic`='$Patronymic', `floor`='$Floor', `date`='$Date', `phone`='$Phone', `email`='$Email', `INN`='$INN', `document`='$Document', `document-series`='$Dseries', `document-number`='$Dnumber', `document-issued`='$Dissued', `place-registration`='$Pregistration', `registrations-index`='$Rindex', `registrations-region`='$Rregion', `registrations-area`='$Rarea', `registrations-city`='$Rcity', `registrations-street`='$Rstreet', `registrations-house`='$Rhouse', `registrations-apartment`='$Rapartment', `residences-index`='$REindex', `residences-region`='$REregion', `residences-area`='$REarea', `residences-city`='$REcity', `residences-street`='$REstreet', `residences-house`='$REhouse', `residences-apartment`='$REapartment' WHERE `id`='$entrant';";
	$mysqli->query($sql);
	$mysqli->close();

  $uploadfile = "W:/domains/university-assistant.com/server/AC_entrants/$entrant.png";
  if($_FILES['foto']['size'] > 0){
  	if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadfile)){

  	}else{
  		echo "ERROR";
  	}
  }

  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header("Content-Type: application/xml; charset=utf-8");
  header("Location: $serverURL/admission-campaign/entrant.php?id=$entrant");
?>
