<?php
  require_once 'bd.php';

  $id = $_GET['id-user'];
  $token = $_GET['token-user'];
  $id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

  if($id == "error-user"){
  	header("Location: $serverURL/admission-campaign/panel-login.php");
  }
  $educational_institution = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=educational_institution");
  $addDate = date("Y-m-d H:i:s");

  $Entrant = $_POST['Entrant'];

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

  if($Entrant == ""){
    header("Location: $serverURL/admission-campaign/add-dossier.php");
  }else{
    $mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
    if($mysqli->connect_errno){
      echo "error-server";
      exit;
    }
    $mysqli->set_charset("utf8");


    $sql = "INSERT INTO `dossier` (
    `ac-entrants`,
    `status`,
    `added`,
    `educational_institution`,
    `form_education`,
    `if_education`,
    `name-ed`,
    `year-ending`,
    `educational-level`,
    `document-serial`,
    `document-number`,
    `special-success`,
    `foreign-language`,
    `1_prioritet`,
    `2_prioritet`,
    `3_prioritet`,
    `rus_5`,
    `rus_100`,
    `profilesleson_name`,
    `profilesleson_5`,
    `profilesleson_100`,
    `dop_bal`,
    `sr_obr_5`,
    `sr_obr_100`,
    `sum_ball`,
    `lgoti`,
    `dormitory`,
    `accepted-documents`,
    `comment`,
    `photo`,
    `medical_certificate`
    ) VALUES (
    '$Entrant',
    '1',
    '$addDate',
    '$educational_institution',
    '$FormEducation',
    '$IfEducation',
    '$NameEd',
    '$YearEnding',
    '$LevelEducation',
    '$DocSerial',
    '$DocNumber',
    '$SpecialSuccess',
    '$ForeignLanguage',
    '$Prioritet1',
    '$Prioritet2',
    '$Prioritet3',
    '$Rus5',
    '$Rus100',
    '$ProfileslesonName',
    '$Profilesleson5',
    '$Profilesleson100',
    '$DopBal',
    '$SrObr5',
    '$SrObr100',
    '$summ',
    '$Lgoti',
    '$Dormitory',
    '$id',
    '$Сomment',
    '$Photo',
    '$MedicalCertificate'
    );";

    $mysqli->query($sql);
    $createID = $mysqli->insert_id;
    $mysqli->close();
  }

  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header("Content-Type: application/xml; charset=utf-8");
  header("Location: $serverURL/admission-campaign/dossier.php?id=$createID");
?>
