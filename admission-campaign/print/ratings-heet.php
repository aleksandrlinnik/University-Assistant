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
	`dossier`.`educational_institution`,
	/*Специальности*/
	`dossier`.`status`,
	`dossier`.`enrolled`,
	`dossier`.`1_prioritet`,
	/*Форма обучения*/
	`dossier`.`form_education`,
	/*Баллы*/
	`dossier`.`sr_obr_100`,
	`dossier`.`rus_100`,
	`dossier`.`profilesleson_name`,
	`dossier`.`profilesleson_100`,
	`dossier`.`dop_bal`,
	`dossier`.`sum_ball` AS `sumball`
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
    <title>Печать рейтингового листа - Личное дело №<?php echo("$search_id"); ?> - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia';}
		</style>
  </head>
  <body>
		<div style="<?php echo($background); ?>; width: 135px; height: 180px; background-position: center; background-size: cover; margin-bottom: 40px;"><div style="width: 75px; height: 75px; border-top: 1px #000 solid; border-left: 1px #000 solid;"></div></div>
		<div style="text-align:center; font-size: 18px;"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=full_name&box=id&id=$educational_institution"); ?></div>
		<div style="font-size: 18px;"><?php echo("<br>Форма обучения: ");if($row['form_education'] == 1)	echo("<u>очная</u>"); if($row['form_education'] == 2) echo("<u>заочная</u>");	if($row['form_education'] == 3)	echo("<u>очно-заочная</u>");?></div><br><br>

		<div style="text-align: center; font-size: 21px; text-transform: uppercase;"><b>Рейтинговый лист № <u><?php echo("$search_id"); ?></u></b></div><br><br>

		<table width="100%" border="0px;">
	    <tr>
	        <td width="150px">Фамилия</td>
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
	        <td>Специальность</td>
	        <td style="border-bottom: 1px solid #000;"><?php
						$prior = $row['1_prioritet'];
						$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
						$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
						echo("$code $full_name");
					?></td>
	    </tr>
	    <tr>
	        <td>Конкурсный балл</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['sumball']." (".file_get_contents("$serverURL/admission-campaign/scripts/function-number2string.php?number=$row[sumball]").")"); ?></td>
	    </tr>
		</table><br><br><br>
		<table border="1px" width="100%" align="center" bordercolor="#000" cellspacing="0px">
	    <tr>
	        <td align="center" rowspan="2" width="50px"><b>№ п/п</b></td>
	        <td align="center" rowspan="2"><b>Наименование учебных дисциплин</b></td>
	        <td align="center" colspan="2"><b>Количество баллов</b></td>
	    </tr>
	    <tr>
	        <td align="center"><i>цифрами</i></td>
	        <td align="center"><i>cловами</i></td>
	    </tr>

			<?php
			$i = 0;
			$sum = 0;
				if(true){
					$i = $i + 1;
					$sum = $sum + $row['sr_obr_100'];
					echo("
					<tr>
							<td align='center'>$i</td>
							<td>Средний балл документа об образовании</td>
							<td align='center'>".$row['sr_obr_100']."</td>
							<td align='center'>".file_get_contents("$serverURL/admission-campaign/scripts/function-number2string.php?number=$row[sr_obr_100]")."</td>
					</tr>
					");
				}

				if(true){
					$i = $i + 1;
					$sum = $sum + $row['rus_100'];
					echo("
					<tr>
							<td align='center'>$i</td>
							<td>Русский язык</td>
							<td align='center'>".$row['rus_100']."</td>
							<td align='center'>".file_get_contents("$serverURL/admission-campaign/scripts/function-number2string.php?number=$row[rus_100]")."</td>
					</tr>
					");
				}

				if(true){
					$i = $i + 1;
					$sum = $sum + $row['profilesleson_100'];
					echo("
					<tr>
							<td align='center'>$i</td>
							<td>".$row['profilesleson_name']."</td>
							<td align='center'>".$row['profilesleson_100']."</td>
							<td align='center'>".file_get_contents("$serverURL/admission-campaign/scripts/function-number2string.php?number=$row[profilesleson_100]")."</td>
					</tr>
					");
				}

				if($row['dop_bal'] != 0){
					$i = $i + 1;
					$sum = $sum + $row['dop_bal'];
					echo("
					<tr>
							<td align='center'>$i</td>
							<td>Дополнительные баллы</td>
							<td align='center'>".$row['dop_bal']."</td>
							<td align='center'>".file_get_contents("$serverURL/admission-campaign/scripts/function-number2string.php?number=$row[dop_bal]")."</td>
					</tr>
					");
				}

			?>

	    <tr>
	        <td colspan="2" align="right"><b>Всего</b></td>
	        <td align="center"><b><?php echo("$sum"); ?></b></td>
	        <td align="center"><b><?php echo file_get_contents("$serverURL/admission-campaign/scripts/function-number2string.php?number=$sum"); ?></b></td>
	    </tr>
		</table><br><br><br>
		<div style="font-size: 18px;">«______»‎ _________________ <?php echo date("Y"); ?> года</div><br><br>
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
