<?php
  require_once 'bd.php';

  $id = $_GET['id-user'];
  $token = $_GET['token-user'];
  $id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

  if($id == "error-user"){
  	header("Location: $serverURL/admission-campaign/panel-login.php");
  }
  $dossier = $_GET['dossier'];
  $editDate = date("Y-m-d H:i:s");


  $Prioritet1 = $_POST['Prioritet1'];
  $Prioritet2 = $_POST['Prioritet2'];
  $Prioritet3 = $_POST['Prioritet3'];

  $FormEducation = $_POST['FormEducation'];
  $IfEducation = $_POST['IfEducation'];

  $NameEd = $_POST['NameEd'];
  $YearEnding = $_POST['YearEnding'];
  $LevelEducation = $_POST['LevelEducation'];
  $DocSerial = $_POST['DocSerial'];
  $DocNumber = $_POST['DocNumber'];
  $SpecialSuccess = $_POST['SpecialSuccess'];
  $ForeignLanguage = $_POST['ForeignLanguage'];

  $SrObr5 = $_POST['SrObr5'];
  $SrObr5 =  str_replace(',', '.', $SrObr5);
  $SrObr100 = file_get_contents("$serverURL/admission-campaign/scripts/function-5in100.php?number=$SrObr5");
  $Rus5 = $_POST['Rus5'];
  $Rus5 =  str_replace(',', '.', $Rus5);
  $Rus100 = file_get_contents("$serverURL/admission-campaign/scripts/function-5in100.php?number=$Rus5");
  $ProfileslesonName = $_POST['ProfileslesonName'];
  $Profilesleson5 = $_POST['Profilesleson5'];
  $Profilesleson5 =  str_replace(',', '.', $Profilesleson5);
  $Profilesleson100 = file_get_contents("$serverURL/admission-campaign/scripts/function-5in100.php?number=$Profilesleson5");
  $DopBal = $_POST['DopBal'];
  $DopBal =  str_replace(',', '.', $DopBal);
  $summ = $SrObr100 + $Rus100 + $Profilesleson100 + $DopBal;
  $Lgoti = $_POST['Lgoti'];

  if ($_POST['Dormitory'] == 1)
    $Dormitory = 1;
  else
    $Dormitory = 0;

  if ($_POST['MedicalCertificate'] == 1)
    $MedicalCertificate = 1;
  else
    $MedicalCertificate = 0;

  if ($_POST['Photo'] == 1)
    $Photo = 1;
  else
    $Photo = 0;

  $Сomment = $_POST['Сomment'];




  $mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
	if($mysqli->connect_errno){
		echo "error-server";
		exit;
	}
	$mysqli->set_charset("utf8");

	$sql = "UPDATE `dossier` SET
  `edited`='$editDate',
  `form_education`='$FormEducation',
  `if_education`='$IfEducation',
  `name-ed`='$NameEd',
  `year-ending`='$YearEnding',
  `educational-level`='$LevelEducation',
  `document-serial`='$DocSerial',
  `document-number`='$DocNumber',
  `special-success`='$SpecialSuccess',
  `foreign-language`='$ForeignLanguage',
  `1_prioritet`='$Prioritet1',
  `2_prioritet`='$Prioritet2',
  `3_prioritet`='$Prioritet3',
  `rus_5`='$Rus5',
  `rus_100`='$Rus100',
  `profilesleson_name`='$ProfileslesonName',
  `profilesleson_5`='$Profilesleson5',
  `profilesleson_100`='$Profilesleson100',
  `dop_bal`='$DopBal',
  `sr_obr_5`='$SrObr5',
  `sr_obr_100`='$SrObr100',
  `sum_ball`='$summ',
  `lgoti`='$Lgoti',
  `dormitory`='$Dormitory',
  `photo`='$Photo',
  `medical_certificate`='$MedicalCertificate',
  `comment`='$Сomment'  WHERE `id`='$dossier';";
	$mysqli->query($sql);
	$mysqli->close();

  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header("Content-Type: application/xml; charset=utf-8");
  header("Location: $serverURL/admission-campaign/dossier.php?id=$dossier");
?>
