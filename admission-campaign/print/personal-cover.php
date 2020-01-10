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
	`ac-entrants`.`phone-mother`,
	`ac-entrants`.`phone-father`,
	`ac-entrants`.`name-mother`,
	`ac-entrants`.`name-father`,
	`dossier`.`educational_institution`,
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
	`dossier`.`sum_ball`,
	/*Льготы*/
	`dossier`.`lgoti`,
	`lgoti`.`name` AS `lgotiname`,
	`lgoti`.`type` AS `lgotitype`,
	/*Общежитие*/
	`dossier`.`dormitory`,
	/*Информация по делу*/
	`dossier`.`added` AS `added_dossier`,
	`dossier`.`edited` AS `edited_dossier`,
	`dossier`.`comment`,
	`dossier`.`accepted-documents` AS `accepteddocuments`
	FROM `ac-entrants`
	INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND  `dossier`.`id` = $search_id
	INNER JOIN `lgoti` ON `dossier`.`lgoti` = `lgoti`.`id`;";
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
    <title>Печать обложки - Личное дело №<?php echo("$search_id"); ?> - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia';}
		</style>
  </head>
  <body>
		<div style="text-align: center; font-size: 32px; text-transform: uppercase; margin-bottom: 45px;"><b><?php echo("Личное дело № <u>$search_id</u>"); ?></b></div>
		<div style="float: left;">
			<div style="<?php echo($background); ?>; width: 135px; height: 180px; background-position: center; background-size: cover; margin-bottom: 10px;"><div style="width: 75px; height: 75px; border-top: 1px #000 solid; border-left: 1px #000 solid;"></div></div>
		</div>
		<div style="float: right; text-align: left; font-size: 18px; width: calc( 100% - 150px );">
			<?php
				echo("<b>$row[surname] $row[name] $row[patronymic]</b><br><br>");
				echo("Дата рождения: <i>$row[date]</i><br>");
				echo("Телефон: <i>$row[phone]</i><br>");
				echo("Телефон (мать ".$row['name-mother']."): <i>".$row['phone-mother']."</i><br>");
				echo("Телефон (отец ".$row['name-father']."): <i>".$row['phone-father']."</i><br>");
			?>
		</div>
		<hr style="clear:both;">
		<h3>Специальности, форма и условия обучения</h3>
		<?php
			if($row['1_prioritet'] != 1){
				$prior = $row['1_prioritet'];
				$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
				$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
				echo("<b>1 приоритет:</b> $code $full_name<br>");
			}
			if($row['2_prioritet'] != 1){
				$prior = $row['2_prioritet'];
				$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
				$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
				echo("<b>2 приоритет:</b> $code $full_name<br>");
			}
			if($row['3_prioritet'] != 1){
				$prior = $row['3_prioritet'];
				$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
				$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
				echo("<b>3 приоритет:</b> $code $full_name<br>");
			}
		?>
		<?php
		echo("<br><b>Форма обучения:</b> ");
			if($row['form_education'] == 1)
				echo("очная<br>");
			if($row['form_education'] == 2)
				echo("заочная<br>");
			if($row['form_education'] == 3)
				echo("очно-заочная<br>");

		echo("<b>Условия обучения:</b> ");
		if($row['if_education'] == 1)
			echo("в рамках контрольных цифр приёма");
		if($row['if_education'] == 2)
			echo("места по договорам об оказании платных образовательных услуг");
		?>
		<hr>
		<h3>Баллы</h3>
		<?php
			echo("<b>Средний балл документа об образовании:</b> ".$row['sr_obr_5']."/".$row['sr_obr_100']."<br>");
			echo("<b>Балл по русскому языку:</b> ".$row['rus_5']."/".$row['rus_100']."<br>");
			echo("<b>Профильный предмет:</b> ".$row['profilesleson_name']."<br>");
			echo("<b>Балл по профильному предмету:</b> ".$row['profilesleson_5']."/".$row['profilesleson_100']."<br>");
			echo("<b>Дополнительные баллы:</b> ".$row['dop_bal']."<br><br>");
			echo("<b>Итог: ".$row['sum_ball']." балл (-ов)</b><br>");
		?>
		<hr>
		<h3>Информация по данному делу</h3>
		<?php
			echo("<b>Дата подачи документов:</b> ".$row['added_dossier']."<br>");
			echo("<b>Документы принял (-а):</b> ");
				echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=surname&box=id&id=$row[accepteddocuments]");
				echo (" ");
				echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=name&box=id&id=$row[accepteddocuments]");
				echo (" ");
				echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=dormitory&box=id&id=$row[accepteddocuments]");
		?>
  </body>
</html>
