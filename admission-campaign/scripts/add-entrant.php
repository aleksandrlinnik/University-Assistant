<?php
  require_once 'bd.php';

  $id = $_GET['id-user'];
  $token = $_GET['token-user'];
  $id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

  if($id == "error-user"){
  	header("Location: $serverURL/admission-campaign/panel-login.php");
  }
  $entrant = $_GET['entrant'];
  $addDate = date("Y-m-d H:i:s");

  $Surname = $_POST["Surname"];
  $Name = $_POST["Name"];
  $Patronymic = $_POST["Patronymic"];
  $Floor = $_POST["Floor"];
  $Date = $_POST["Date"];
  $Phone = $_POST["Phone"];
  $Email = $_POST["Email"];
  $Phone_father = $_POST["Phone-father"];
  $Phone_mother = $_POST["Phone-mother"];
  $Name_father = $_POST["Name-father"];
  $Name_mother = $_POST["Name-mother"];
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


    $sql = "INSERT INTO `ac-entrants` (
      `status`,
      `added`,
      `surname`,
      `name`,
      `patronymic`,
      `floor`,
      `date`,
      `phone`,
      `name-father`,
      `phone-father`,
      `name-mother`,
      `phone-mother`,
      `email`,
      `INN`,
      `document`,
      `document-series`,
      `document-number`,
      `document-issued`,
      `place-registration`,
      `registrations-index`,
      `registrations-region`,
      `registrations-area`,
      `registrations-city`,
      `registrations-street`,
      `registrations-house`,
      `registrations-apartment`,
      `residences-index`,
      `residences-region`,
      `residences-area`,
      `residences-city`,
      `residences-street`,
      `residences-house`,
      `residences-apartment`) VALUES (
        1,
        '$addDate',
        '$Surname',
        '$Name',
        '$Patronymic',
        '$Floor',
        '$Date',
        '$Phone',
        '$Name_father',
        '$Phone_father',
        '$Name_mother',
        '$Phone_mother',
        '$Email',
        '$INN',
        '$Document',
        '$Dseries',
        '$Dnumber',
        '$Dissued',
        '$Pregistration',
        '$Rindex',
        '$Rregion',
        '$Rarea',
        '$Rcity',
        '$Rstreet',
        '$Rhouse',
        '$Rapartment',
        '$REindex',
        '$REregion',
        '$REarea',
        '$REcity',
        '$REstreet',
        '$REhouse',
        '$REapartment');";
  	$mysqli->query($sql);
    $createID = $mysqli->insert_id;
  	$mysqli->close();

    $uploadfile = "W:/domains/university-assistant.com/server/AC_entrants/$createID.png";
    if($_FILES['foto']['size'] > 0){
    	if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadfile)){

    	}else{
    		echo "ERROR";
    	}
    }

    // header("Cache-Control: no-cache, must-revalidate");
    // header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    // header("Content-Type: application/xml; charset=utf-8");
    header("Location: $serverURL/admission-campaign/entrants.php");
  }
?>
