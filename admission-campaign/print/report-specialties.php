<?php
require_once '../scripts/bd.php';

$search_id = $_GET['id'];
$formed = $_GET['formed'];

if($search_id == "" OR $formed == "")
	header("Location: 404.php");

if($formed == 1)
	$formedname = "очная";
if($formed == 2)
	$formedname = "заочная";
if($formed == 3)
	$formedname = "очно-заочная";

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
    <title>Журнал регистрации лиц, поступающих в образовательное учреждение - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia'; font-size: 12px;}
		</style>
  </head>
  <body>
		<br><br><br>
		<div style="font-size: 21px; text-align: center;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=full_name&box=id&id=$educational_institution"); ?></div>
		<br><br><br><br><br><br>
		<div style="font-size: 21px;">Форма обучения: <u style="font-size: 21px;"><?php echo("$formedname"); ?></u></div>
		<br><br><br><br><br><br><br><br><br>
		<div style="font-size: 48px; text-align: center;"><b style="font-size: 48px;">ЖУРНАЛ</b></div>
		<div style="font-size: 21px; text-align: center;">регистрации лиц, поступающих в образовательное учреждение</div>
		<br><br><br>
		<div style="font-size: 21px; text-align: center;">Начат: ____________________________________________</div><br>
		<div style="font-size: 21px; text-align: center;">Окончен: __________________________________________</div>
		<br><br><br><br><br><br><br><br><br>
		<div style="font-size: 21px;">Специальность: <u style="font-size: 21px;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$search_id"); ?> <?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$search_id"); ?></u></div>
		<br><br><br><br><br><br><br>
		<table border="1px" width="100%" align="center" bordercolor="#000" cellspacing="0px">
	    <tr>
	        <td style='text-align: center'><b>№ п/п</b></td>
	        <td style='text-align: center'><b>Номер личного дела</b></td>
	        <td style='text-align: center'><b>Дата приёма документов</b></td>
	        <td style='text-align: center'><b>Фамилия, имя, отчество</b></td>
	        <td style='text-align: center'><b>Адрес места жительства</b></td>
	        <td style='text-align: center'><b>Дата рождения</b></td>
	        <td style='text-align: center'><b>Наименование учреждения, выдавшего документ об образовании</b></td>
	        <td style='text-align: center'><b>Номер, серия, дата выдачи документа об образовании, средний балл документа об образовании</b></td>
	        <td style='text-align: center'><b>Балл по русскому языку</b></td>
	        <td style='text-align: center'><b>Балл по профильному предмету</b></td>
	        <td style='text-align: center'><b>Дополнительный балл</b></td>
	        <td style='text-align: center'><b>Информация о документах, дающих право на особенные условия зачисления</b></td>
	        <td style='text-align: center'><b>Отметка о возврате документов абитуриенту</b></td>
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
					`ac-entrants`.`registrations-index`,
					`ac-entrants`.`registrations-region`,
					`ac-entrants`.`registrations-area`,
					`ac-entrants`.`registrations-city`,
					`ac-entrants`.`registrations-street`,
					`ac-entrants`.`registrations-house`,
					`ac-entrants`.`registrations-apartment`,
					`dossier`.`educational_institution`,
					/*Специальности*/
					`dossier`.`status`,
					`dossier`.`enrolled`,
					`dossier`.`1_prioritet`,
					/*Форма обучения*/
					`dossier`.`form_education`,
					`dossier`.`if_education`,
					/*Раньше учился*/
					`dossier`.`name-ed`,
					`dossier`.`year-ending`,
					`dossier`.`educational-level`,
					`dossier`.`document-serial`,
					`dossier`.`document-number`,
					`dossier`.`special-success`,
					/*Баллы*/
					`dossier`.`rus_5`,
					`dossier`.`rus_100`,
					`dossier`.`profilesleson_name`,
					`dossier`.`profilesleson_5`,
					`dossier`.`profilesleson_100`,
					`dossier`.`dop_bal`,
					`dossier`.`sr_obr_5`,
					`dossier`.`sr_obr_100`,
					`dossier`.`sum_ball`,
					/*Льготы*/
					`dossier`.`lgoti`,
					`lgoti`.`name` AS `lgotiname`,
					`lgoti`.`type` AS `lgotitype`,
					`dossier`.`deleted`,
					`dossier`.`added`
					FROM `ac-entrants`
					INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND `dossier`.`1_prioritet` = $search_id
					INNER JOIN `lgoti` ON `dossier`.`lgoti` = `lgoti`.`id`";

				$result = $mysqli->query($sql);
				$i = 0;
				while ($row = $result->fetch_assoc()){
					$i = $i + 1;

					if($row['status'] == 0){
						$status = "Абитуриенту были возвращены все документы в полном объёме (".$row['deleted'].")";
					}else{
						$status = "";
					}

					if($row['lgoti'] != 1){
						if($row['lgotitype'] == 1)
							$row['lgotitype'] = "Внеконкурса";
						if($row['lgotitype'] == 2)
							$row['lgotitype'] = "Первоочередное";
						$lgoti = $row['lgotitype'].": ".$row['lgotiname'];
					}else{
						$lgoti = "";
					}

					echo("<tr>
			        <td style='text-align: center'>".$i."</td>
			        <td style='text-align: center'>".$row['id_dossier']."</td>
			        <td style='text-align: center'>".$row['added']."</td>
			        <td style='text-align: center'>".$row['surname']." ".$row['name']." ".$row['patronymic']."</td>
			        <td style='text-align: center'>Индекс: ".$row['registrations-index'].", область: ".$row['registrations-region'].", район: ".$row['registrations-area'].", город: ".$row['registrations-city'].", улица: ".$row['registrations-street'].", дом: ".$row['registrations-house'].", квартира: ".$row['registrations-apartment']."</td>
			        <td style='text-align: center'>".$row['date']."</td>
			        <td style='text-align: center'>".$row['name-ed']."</td>
			        <td style='text-align: center'>Серия: ".$row['document-serial'].", номер: ".$row['document-number'].", выдан: ".$row['year-ending'].", средний балл документа: ".$row['sr_obr_5']."/".$row['sr_obr_100']."</td>
			        <td style='text-align: center'>".$row['rus_5']."/".$row['rus_100']."</td>
			        <td style='text-align: center'>".$row['profilesleson_5']."/".$row['profilesleson_100']."</td>
			        <td style='text-align: center'>".$row['dop_bal']."</td>
			        <td style='text-align: center'>$lgoti</td>
			        <td style='text-align: center'>$status</td>
			    </tr>");
				}
				$result->free();
			?>
		</table>
		<br><br><br>
		<table width="100%" border="0px" cellspacing="5px">
	    <tr>
	        <td align="left" width="60%">Ответственный секретарь Приёмной комиссии</td>
	        <td align="center" width="20%" style="border-bottom: 1px solid #000;"></td>
	        <td align="center" width="20%" style="border-bottom: 1px solid #000;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=admissions_secretary&box=id&id=$educational_institution");; ?></td>
	    </tr>
	    <tr>
	        <td align="left"></td>
	        <td align="center" style="font-size: 10px;">(подпись)</td>
	        <td align="center" style="font-size: 10px;">(инициалы, фамилия)</td>
	    </tr>
		</table>
  </body>
</html>
