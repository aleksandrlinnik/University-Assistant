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

  if($Surname == "" OR $Name == "" OR $INN == ""){
    header("Location: $serverURL/admission-campaign/add-entrant.php");
  }else{
  	$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
  	if($mysqli->connect_errno){
  		echo "error-server";
  		exit;
  	}
  	$mysqli->set_charset("utf8");


    $sql = "INSERT INTO `ac-entrants` (`status`, `added`, `surname`, `name`, `patronymic`, `floor`, `date`, `phone`, `email`, `INN`, `document`, `document-series`, `document-number`, `document-issued`, `place-registration`, `registrations-index`, `registrations-region`, `registrations-area`, `registrations-city`, `registrations-street`, `registrations-house`, `registrations-apartment`, `residences-index`, `residences-region`, `residences-area`, `residences-city`, `residences-street`, `residences-house`, `residences-apartment`) VALUES (1, '$addDate', '$Surname', '$Name', '$Patronymic', '$Floor', '$Date', '$Phone', '$Email', '$INN', '$Document', '$Dseries', '$Dnumber', '$Dissued', '$Pregistration', '$Rindex', '$Rregion', '$Rarea', '$Rcity', '$Rstreet', '$Rhouse', '$Rapartment', '$REindex', '$REregion', '$REarea', '$REcity', '$REstreet', '$REhouse', '$REapartment');";
  	$mysqli->query($sql);
  	$mysqli->close();

    $entrant = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=id&box=INN&id=$INN");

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
    header("Location: $serverURL/admission-campaign/entrants.php");
  }
?>
