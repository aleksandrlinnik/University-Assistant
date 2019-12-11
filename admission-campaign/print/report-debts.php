<?php
require_once '../scripts/bd.php';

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


?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <title>Абитуриенты, имеющие задолженность по предоставлению ряда документов - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia'; font-size: 12px;}
		</style>
  </head>
  <body>
		<div style="font-size: 18px; text-align: center;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=full_name&box=id&id=$educational_institution"); ?></div><br>
		<div style="font-size: 18px; text-align: center;">Абитуриенты, имеющие задолженность по предоставлению ряда документов</div>
		<br><br><br>
		<table border="1px" width="100%" align="center" bordercolor="#000" cellspacing="0px">
	    <tr>
	        <td style='text-align: center'><b>№ п/п</b></td>
	        <td style='text-align: center'><b>Номер личного дела</b></td>
	        <td style='text-align: center'><b>Фамилия, имя, отчество</b></td>
					<td style='text-align: center'><b>Телефон</b></td>
					<td style='text-align: center'><b>Фото</b></td>
					<td style='text-align: center'><b>Медицинская справка 086-У</b></td>
	    </tr>
	    <?php
				$sql = "SELECT
					`dossier`.`id` AS `id_dossier`,
					`ac-entrants`.`id` AS `id_ac_entrants`,
					/*Информация об абитуриенте*/
					`ac-entrants`.`surname`,
					`ac-entrants`.`name`,
					`ac-entrants`.`patronymic`,
					`ac-entrants`.`date`,
					`ac-entrants`.`phone`,
					`dossier`.`educational_institution`,
					/*Специальности*/
					`dossier`.`status`,
					`dossier`.`photo`,
					`dossier`.`medical_certificate`
					FROM `ac-entrants`
					INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND ( `dossier`.`photo` = '0' OR `dossier`.`medical_certificate` = '0' )
					INNER JOIN `lgoti` ON `dossier`.`lgoti` = `lgoti`.`id`";

				$result = $mysqli->query($sql);
				$i = 0;
				while ($row = $result->fetch_assoc()){
					$i = $i + 1;

					if($row['photo'] == 1){
						$row['photo'] = "+";
					}else{
						$row['photo'] = "-";
					}

					if($row['medical_certificate'] == 1){
						$row['medical_certificate'] = "+";
					}else{
						$row['medical_certificate'] = "-";
					}

					echo("<tr>
			        <td style='text-align: center'>".$i."</td>
			        <td style='text-align: center'>".$row['id_dossier']."</td>
			        <td style='text-align: center'>".$row['surname']." ".$row['name']." ".$row['patronymic']."</td>
			        <td style='text-align: center'>".$row['phone']."</td>
							<td style='text-align: center'>".$row['photo']."</td>
			        <td style='text-align: center'>".$row['medical_certificate']."</td>
			    </tr>");
				}
				$result->free();
			?>
		</table>
  </body>
</html>
