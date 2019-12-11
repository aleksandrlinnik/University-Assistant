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
/*Льготы*/
`dossier`.`lgoti`,
`lgoti`.`name` AS `lgotiname`,
`lgoti`.`type` AS `lgotitype`,
/*Информация по делу*/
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
    <title>Печать заявления - Личное дело №<?php echo("$search_id"); ?> - UA.Приемная компания</title>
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
		<div>Прошу принять меня к участию в конкурсе на <u><?php
			if($row['form_education'] == 1)
				echo("очную");
			if($row['form_education'] == 2)
				echo("заочную");
			if($row['form_education'] == 3)
				echo("очно-заочную");
		?></u> форму обучения, по следующим специальностям:</div>
		<table width="100%" border="0px;">
			<?php
				if($row['1_prioritet'] != 1){
					$prior = $row['1_prioritet'];
					$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
					$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
					echo("<tr>
			        <td style='width: 200px;'>1 приоритет: </td>
			        <td style='border-bottom: 1px solid #000;'>$code $full_name</td>");
				}
				if($row['2_prioritet'] != 1){
					$prior = $row['2_prioritet'];
					$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
					$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
					echo("<tr>
			        <td style='width: 200px;'>2 приоритет: </td>
			        <td style='border-bottom: 1px solid #000;'>$code $full_name</td>");
				}
				if($row['3_prioritet'] != 1){
					$prior = $row['3_prioritet'];
					$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
					$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
					echo("<tr>
			        <td style='width: 200px;'>3 приоритет: </td>
			        <td style='border-bottom: 1px solid #000;'>$code $full_name</td>");
				}
			?>
			</tr>
	    <tr>
	        <td>Условия и форма обучения: </td>
	        <td style="border-bottom: 1px solid #000;"><?php
						if($row['if_education'] == 1)
							echo("в рамках контрольных цифр приёма");
						if($row['if_education'] == 2)
							echo("места по договорам об оказании платных образовательных услуг");
					?></td>
	    </tr>
		</table><br>
		<div>О себе сообщаю:</div>
		<table width="100%" border="0px;">
	    <tr>
	        <td style='width: 200px;'>Закончил (-ла)</td>
	        <td style="border-bottom: 1px solid #000;">в <?php echo substr($row['year-ending'], 0, 4); ?> году <?php echo($row['name-ed']); ?></td>
	    </tr>
	    <tr>
	        <td>Образовательный уровень</td>
	        <td style="border-bottom: 1px solid #000;"><?php
					if($row['educational-level'] == 1){
						echo("основное общее образование, аттестат ".$row['document-serial']." ".$row['document-number']."");
					}
					if($row['educational-level'] == 2){
						echo("среднее общее образование, аттестат ".$row['document-serial']." ".$row['document-number']."");
					}
					if($row['educational-level'] == 3){
						echo("квалификационный рабочий, служащий дипллом ".$row['document-serial']." ".$row['document-number']."");
					}
					?></td>
	    </tr>
	    <tr>
	        <td>Особые успехи в обечении</td>
	        <td style="border-bottom: 1px solid #000;"><?php
					if($row['special-success'] == ""){
						echo("нет");
					}else{
						echo("есть: ".$row['special-success']."");
					}
					?></td>
	    </tr>
			<tr>
	        <td>Изучал (-а) иностанный язык</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['foreign-language']); ?></td>
	    </tr>
		</table><br>
		<div>Среднее профессиональное образование получаю впервые (подпись): ___________________________.</div><br>
		<table width="100%" border="0px;">
	    <tr>
	        <td style='width: 300px;'>Средний балл аттестата/диплома</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['sr_obr_5']); ?>/<?php echo($row['sr_obr_100']); ?></td>
	    </tr>
			<tr>
	        <td>Балл по руссскому языку</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['rus_5']); ?>/<?php echo($row['rus_100']); ?></td>
	    </tr>
			<tr>
	        <td>Балл по профильному предмету (<?php echo($row['profilesleson_name']); ?>)</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['profilesleson_5']); ?>/<?php echo($row['profilesleson_100']); ?></td>
	    </tr>
			<tr>
	        <td>Дополнительный балл</td>
	        <td style="border-bottom: 1px solid #000;"><?php echo($row['dop_bal']); ?></td>
	    </tr>
			<tr>
	        <td>Основания для внеконкурсного зачисления</td>
	        <td style="border-bottom: 1px solid #000;">
						<?php
							if($row['lgoti'] == 1)
								echo("нет");
								if($row['lgoti'] != 1){
									if($row['lgotitype'] == 1)
										$row['lgotitype'] = "внеконкурса";
									if($row['lgotitype'] == 2)
										$row['lgotitype'] = "первоочередное";
									echo($row['lgotiname']." (".$row['lgotitype'].")");
								};
						?>
					</td>
	    </tr>
		</table><br>
		<div>С Уставом, лицензией на осуществление образовательной деятельности, свидетельством о государственной акредитации образовательной деятельности, правилами и обязанностями обучающихся <?php if($row['floor'] == 0) echo("ознакомлена"); if($row['floor'] == 1) echo("ознакомлен"); ?> (подпись): ___________________________.</div><br>
		<div>Даю согласие на оглашение результатов конкурсного отбора при наличии оснований для внеконкурсного поступления и на обработку персональных данных. <?php if($row['floor'] == 0) echo("Ознакомлена"); if($row['floor'] == 1) echo("Ознакомлен"); ?> с тем, что подача мной недостоверных персональных данных, данных о льготах, полученном ранее образовании, является осннованием для отчисления меня из образовательного учреждения. С правилами приёма, лицензией/разрешением и сертификатом об аккредитаации выбранной специальности <?php if($row['floor'] == 0) echo("ознакомлена"); if($row['floor'] == 1) echo("ознакомлен"); ?>.</div><br>
		<?php
		echo("Документы принял (-а): <u>");
		echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=surname&box=id&id=$row[accepteddocuments]");
		echo (" ");
		echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=name&box=id&id=$row[accepteddocuments]");
		echo (" ");
		echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=dormitory&box=id&id=$row[accepteddocuments]");
		echo("</u><br><br>");
		?>
		<div>
			«______»‎ _________________ <?php echo date("Y"); ?> года<br><br>
			___________________________ Подпись абитуриента<br><br>
			___________________________ Подпись родителя <i>(для несовершеннолетних)</i>
		</div>
  </body>
</html>
