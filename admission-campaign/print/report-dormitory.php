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
    <title>Абитуриенты нуждающиеся в общежитии - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia'; font-size: 12px;}
		</style>
  </head>
  <body>
		<div style="font-size: 18px; text-align: center;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=full_name&box=id&id=$educational_institution"); ?></div><br>
		<div style="font-size: 18px; text-align: center;">Абитуриенты нуждающиеся в общежитии</div>
		<br><br><br>
		<table border="1px" width="100%" align="center" bordercolor="#000" cellspacing="0px">
	    <tr>
	        <td style='text-align: center'><b>№ п/п</b></td>
	        <td style='text-align: center'><b>Номер личного дела</b></td>
	        <td style='text-align: center'><b>Фамилия, имя, отчество</b></td>
	        <td style='text-align: center'><b>Адрес места жительства (прописка)</b></td>
					<td style='text-align: center'><b>Адрес места жительства (фактическое)</b></td>
	        <td style='text-align: center'><b>Дата рождения</b></td>
					<td style='text-align: center'><b>Телефон</b></td>
					<td style='text-align: center'><b>Мать</b></td>
					<td style='text-align: center'><b>Отец</b></td>
					<td style='text-align: center'><b>Специальность</b></td>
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
					`ac-entrants`.`phone-mother`,
					`ac-entrants`.`phone-father`,
					`ac-entrants`.`name-mother`,
					`ac-entrants`.`name-father`,
					`ac-entrants`.`registrations-index`,
					`ac-entrants`.`registrations-region`,
					`ac-entrants`.`registrations-area`,
					`ac-entrants`.`registrations-city`,
					`ac-entrants`.`registrations-street`,
					`ac-entrants`.`registrations-house`,
					`ac-entrants`.`registrations-apartment`,
					`ac-entrants`.`residences-index`,
					`ac-entrants`.`residences-region`,
					`ac-entrants`.`residences-area`,
					`ac-entrants`.`residences-city`,
					`ac-entrants`.`residences-street`,
					`ac-entrants`.`residences-house`,
					`ac-entrants`.`residences-apartment`,
					`dossier`.`educational_institution`,
					/*Специальности*/
					`dossier`.`status`,
					`dossier`.`enrolled`,
					`dossier`.`1_prioritet` AS `special`,
					/*Форма обучения*/
					`dossier`.`form_education`,
					`dossier`.`if_education`,

					`dossier`.`dormitory`
					FROM `ac-entrants`
					INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND `dossier`.`dormitory` = '1'
					INNER JOIN `lgoti` ON `dossier`.`lgoti` = `lgoti`.`id`";

				$result = $mysqli->query($sql);
				$i = 0;
				while ($row = $result->fetch_assoc()){
					$i = $i + 1;

					$speccode =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$row[special]");
					$specname =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$row[special]");

					echo("<tr>
			        <td style='text-align: center'>".$i."</td>
			        <td style='text-align: center'>".$row['id_dossier']."</td>
			        <td style='text-align: center'>".$row['surname']." ".$row['name']." ".$row['patronymic']."</td>
			        <td style='text-align: center'>Индекс: ".$row['registrations-index'].", область: ".$row['registrations-region'].", район: ".$row['registrations-area'].", город: ".$row['registrations-city'].", улица: ".$row['registrations-street'].", дом: ".$row['registrations-house'].", квартира: ".$row['registrations-apartment']."</td>
							<td style='text-align: center'>Индекс: ".$row['residences-index'].", область: ".$row['residences-region'].", район: ".$row['residences-area'].", город: ".$row['residences-city'].", улица: ".$row['residences-street'].", дом: ".$row['residences-house'].", квартира: ".$row['residences-apartment']."</td>
			        <td style='text-align: center'>".$row['date']."</td>
							<td style='text-align: center'>".$row['phone']."</td>
							<td style='text-align: center'>".$row['name-mother']." (".$row['phone-mother'].")</td>
							<td style='text-align: center'>".$row['name-father']." (".$row['phone-father'].")</td>
							<td style='text-align: center'>$speccode $specname</td>
			    </tr>");
				}
				$result->free();
			?>
		</table>
  </body>
</html>
