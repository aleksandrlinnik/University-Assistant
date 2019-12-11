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
`ac-entrants`.`place-registration`,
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
`ac-entrants`.`document` AS `ac_d`,
`ac-entrants`.`document-series` AS `ac_d_serial`,
`ac-entrants`.`document-number` AS `ac_d_number`,
`ac-entrants`.`document-issued`,
`ac-entrants`.`floor`,
/*Специальности*/
`dossier`.`status`,
`dossier`.`enrolled`,
`dossier`.`1_prioritet`,
`dossier`.`2_prioritet`,
`dossier`.`3_prioritet`,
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
`dossier`.`foreign-language`,
/*Баллы*/
`dossier`.`rus_5`,
`dossier`.`rus_100`,
`dossier`.`profilesleson_name`,
`dossier`.`profilesleson_5`,
`dossier`.`profilesleson_100`,
`dossier`.`dop_bal`,
`dossier`.`sr_obr_5`,
`dossier`.`sr_obr_100`,
/*Информация по делу*/
`dossier`.`accepted-documents` AS `accepteddocuments`
FROM `ac-entrants` INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND  `dossier`.`id` = $search_id;";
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
    <title>Печать заявления на расформирования дела - Личное дело №<?php echo("$search_id"); ?> - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia'; font-size: 12px;}
		</style>
  </head>
  <body>
		<table width="100%" border="0px;">
			<tr>
	        <td style='width: 200px;'>Учебное заведение</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=name&box=id&id=$educational_institution"); ?></td>
	    </tr>
	    <tr>
	        <td style='width: 200px;'>Директору</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=director_rp&box=id&id=$educational_institution"); ?></td>
	    </tr>
		</table><br>
		<div>Абитуриент:</div>
		<table width="100%" border="0px;">
	    <tr>
	        <td style='width: 200px;'>ФИО</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['surname']); ?> <?php echo($row['name']); ?> <?php echo($row['patronymic']); ?></td>
	    </tr>
			<tr>
	        <td style='width: 200px;'>Дата рождения</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['date']); ?></td>
	    </tr>
			<tr>
	        <td style='width: 200px;'>Телефон</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['phone']); ?></td>
	    </tr>
			<tr>
	        <td style='width: 200px;'>Место регистрации</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['place-registration']); ?></td>
	    </tr>
			<tr>
	        <td style='width: 200px;'>Документ удостоверяющий личность</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['ac_d']); ?></td>
	    </tr>
			<tr>
	        <td style='width: 200px;'>Серия и номер документа</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['ac_d_serial']); ?> <?php echo($row['ac_d_number']); ?></td>
	    </tr>
			<tr>
	        <td style='width: 200px;'>Кем и когда выдан документ</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['document-issued']); ?></td>
	    </tr>
		</table><br>
		<div>Адрес (-а):</div>
		<table border="1px" width="100%" align="center" bordercolor="#000" cellspacing="0px">
	    <tr>
	        <td width="20%"></td>
	        <td width="40%" align="center"><b>адрес фактического проживания</b></td>
	        <td width="40%" align="center"><b>адрес по прописке</b></td>
	    </tr>
	    <tr>
	        <td>индекс</td>
	        <td><?php echo($row['residences-index']); ?></td>
	        <td><?php echo($row['registrations-index']); ?></td>
	    </tr>
	    <tr>
	        <td>область</td>
	        <td><?php echo($row['residences-region']); ?></td>
	        <td><?php echo($row['registrations-region']); ?></td>
	    </tr>
	    <tr>
	        <td>район</td>
	        <td><?php echo($row['residences-area']); ?></td>
	        <td><?php echo($row['registrations-area']); ?></td>
	    </tr>
	    <tr>
	        <td>город/село</td>
	        <td><?php echo($row['residences-city']); ?></td>
	        <td><?php echo($row['registrations-city']); ?></td>
	    </tr>
	    <tr>
	        <td>улица</td>
	        <td><?php echo($row['residences-street']); ?></td>
	        <td><?php echo($row['registrations-street']); ?></td>
	    </tr>
	    <tr>
	        <td>дом</td>
	        <td><?php echo($row['residences-house']); ?></td>
	        <td><?php echo($row['registrations-house']); ?></td>
	    </tr>
	    <tr>
	        <td>квартира</td>
	        <td><?php echo($row['residences-apartment']); ?></td>
	        <td><?php echo($row['registrations-apartment']); ?></td>
	    </tr>
		</table>
		<br><div style="text-align: center; font-size: 18px; text-transform: uppercase;"><b>З а я в л е н и е</b></div><br>
		<div>Прошу расформировать мое личное дело по собственному желанию. Документы (оригиналы и копии) были возвращены в полном объеме, притензий к учебному заведению <?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=name&box=id&id=$educational_institution"); ?> не имею.</div><br>
		<?php
		echo("Документы вернул (-а): <u>");
		echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=surname&box=id&id=$id");
		echo (" ");
		echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=name&box=id&id=$id");
		echo (" ");
		echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=dormitory&box=id&id=$id");
		echo("</u><br><br>");
		?>
		<div>
			«______»‎ _________________ <?php echo date("Y"); ?> года<br><br>
			___________________________ Подпись абитуриента<br><br>
			___________________________ Подпись родителя <i>(для несовершеннолетних)</i>
		</div>
  </body>
</html>
