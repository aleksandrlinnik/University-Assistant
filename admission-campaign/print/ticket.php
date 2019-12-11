<?php
require_once '../scripts/bd.php';

$search_id = $_GET['id'];

$id = $_COOKIE['UA_AC_ID'];
$token = $_COOKIE['UA_AC_token'];

$id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

if($id == "error-user"){
	header("Location: panel-login.php");
}

$educational_institution = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=educational_institution");

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
  header("Location: 500.php");
	exit;
}
$mysqli->set_charset("utf8");

$sql = "SELECT * FROM `ac-entrants` WHERE `ac-entrants`.`id` = '$search_id'";
if(!$result = $mysqli->query($sql)){
	header("Location: 500.php");
	exit;
}
if ($result->num_rows === 0) {
	header("Location: 404.php");
	exit;
}
$row = $result->fetch_assoc();

$background = "background-image: url($serverURL/server/AC_entrants/$row[id_ac_entrants].png)";

$result->free();
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <title>Печать талона - Абитуриент №<?php echo("$search_id"); ?> - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia';}
		</style>
  </head>
  <body>
		<div style="border-right: 1px dashed #969696; box-sizing: border-box; padding: 15px; width: 25%; height: calc( 100vh - 20px );">
			<div style="text-align: center; text-transform: uppercase; font-size: 18px;"><b>Талон абитуриента</b></div>
			<br><br>
			<table width="100%" border="0px;">
		    <tr>
		        <td width="100px">Фамилия</td>
		        <td style="border-bottom: 1px solid #000;"><?php echo($row['surname']);?></td>
		    </tr>
		    <tr>
		        <td>Имя</td>
		        <td style="border-bottom: 1px solid #000;"><?php echo($row['name']);?></td>
		    </tr>
		    <tr>
		        <td>Отчество</td>
		        <td style="border-bottom: 1px solid #000;"><?php echo($row['patronymic']);?></td>
		    </tr>
				<tr>
		        <td>Дата рождения</td>
		        <td style="border-bottom: 1px solid #000;"><?php echo($row['date']);?></td>
		    </tr>
				<tr>
		        <td>ИНН</td>
		        <td style="border-bottom: 1px solid #000;"><?php echo($row['INN']);?></td>
		    </tr>
			</table><br><br>
			<div style="text-align: center;">Номер талона</div><br>
			<div style="width: 100%; height: 100px; border: 4px dashed #000; border-radius: 25px; box-sizing: border-box; padding: 21px; text-align: center; font-size: 42px; font-weight: bold;"><?php echo("$search_id"); ?></div><br>
			<div>Дата выдачи: <?php echo($row['added']); ?></div><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
			<div style="text-align: center;"><i>Данный талон может быть использован во всех учебных заведениях, приемные компании которых использует систему<br>"University Assistant: Приемная компания". </i></div>
		</div>
  </body>
</html>
