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
	`ac-entrants`.`document`,
	`ac-entrants`.`document-series`,
	`ac-entrants`.`document-number`,
	`ac-entrants`.`INN`,
	`dossier`.`lgoti`,
	`lgoti`.`name` AS `lgotiname`,
	`lgoti`.`type` AS `lgotitype`,
	`dossier`.`photo`,
	`dossier`.`medical_certificate`,
	/*Специальности*/
	`dossier`.`status`,
	`dossier`.`enrolled`,
	`dossier`.`1_prioritet`,
	/*Документы об образовании*/
	`dossier`.`educational-level`,
	`dossier`.`document-serial`,
	`dossier`.`document-number`,
	`dossier`.`name-ed`,
	`dossier`.`year-ending`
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
    <title>Печать описи документов и расписки - Личное дело №<?php echo("$search_id"); ?> - UA.Приемная компания</title>
		<style>
			*{font-family: 'Times New Roman', 'Georgia'; font-size: 12px;}
		</style>
  </head>
  <body>
		<div style="width: 50%; float:left; border-right: 1px dashed #969696; box-sizing: border-box; padding: 15px; height: calc( 100vh - 20px );">
			<div style="text-align: center; font-size: 16px; text-transform: uppercase;"><b>Опись документов личного дела<br>поступающего № <u><?php echo("$search_id"); ?></u></b></div>
			<br>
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
		        <td>Специальность</td>
		        <td style="border-bottom: 1px solid #000;"><?php
							$prior = $row['1_prioritet'];
							$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
							$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
							echo("$code $full_name");
						?></td>
		    </tr>
			</table>
			<br>
			<table border="1px" width="100%" align="center" bordercolor="#000" cellspacing="0px">
	    <tr>
	        <td align="center" width="80px"><b>№<br>п/п</b></td>
	        <td align="center" width="60%"><b>Наименование документа</b></td>
	        <td align="center" ><b>Дата изъятия и местонахождение документа</b></td>
	        <td align="center" ><b>Дата возвращения документа в личное дело</b></td>
	    </tr>
	    <?php
			$i = 0;

				if(true){
					$i = $i + 1;
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Заявление</td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}
				if(true){
					$i = $i + 1;
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Документ об образовании:<br>");
					if($row['educational-level'] == 1)
						echo("<u>аттестат о основном общем образовании</u><br>");
					if($row['educational-level'] == 2)
						echo("<u>аттестат о среднем общем образовании</u><br>");
					if($row['educational-level'] == 3)
						echo("<u>служащий диплом квалификационного рабочего</u><br>");
					echo("серия <u>".$row['document-serial']."</u> № <u>".$row['document-number']."</u> (от ".$row['year-ending'].")<br>
					выдан <u>".$row['name-ed']."</u></td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}
				if(true){
					$i = $i + 1;
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Копия документа, удостоверяющего личность (<u>".$row['document'].", ".$row['document-series']." ".$row['document-number']."</u>)</td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}
				if($row['INN'] != ""){
					$i = $i + 1;
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Копия идентификационного номера (<u>".$row['INN']."</u>)</td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}
				if($row['medical_certificate'] == 1){
					$i = $i + 1;
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Медицинская справка 086-у</td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}
				if($row['photo'] == 1){
					$i = $i + 1;
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Шесть фотографий (размер 3х4 см.)</td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}
				if($row['lgoti'] != 1){
					$i = $i + 1;
					if($row['lgotitype'] == 1)
						$row['lgotitype'] = "внеконкурса";
					if($row['lgotitype'] == 2)
						$row['lgotitype'] = "первоочередное";
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Документ, предоставляющий право для зачисления вне конкурса: <u>".$row['lgotiname']." (".$row['lgotitype'].")</u></td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}
				if(true){
					$i = $i + 1;
					echo("
					<tr>
			        <td align='center'>$i</td>
			        <td>Другие документы<br><br><hr><br><hr><br><hr><br><hr><br><hr></td>
			        <td align='center'></td>
			        <td align='center'></td>
			    </tr>
					");
				}

			?>
		</table>
		<br>
		<table border="1px" width="100%" align="center" bordercolor="#000" cellspacing="0px">
	    <tr>
	        <td colspan="2" align="center"><b>Документы приняты</b></td>
	        <td colspan="2" align="center"><b>Документы возвращены</b></td>
	        <td colspan="2" align="center"><b>Документы переданы</b></td>
	        <td colspan="2" align="center"><b>Укомплектовано</b></td>
	    </tr>
	    <tr>
	        <td align="center">дата</td>
	        <td align="center">подпись</td>
	        <td align="center">дата</td>
	        <td align="center">подпись</td>
	        <td align="center">дата, № приказа</td>
	        <td align="center">подпись</td>
	        <td align="center">дата</td>
	        <td align="center">подпись</td>
	    </tr>
	    <tr>
	        <td><br><br></td>
	        <td></td>
	        <td></td>
	        <td></td>
	        <td></td>
	        <td></td>
	        <td></td>
	        <td></td>
	    </tr>
		</table>
		</div>
		<div style="width: calc( 50% - 1px); float:right; box-sizing: border-box; padding: 15px;">
			<div style="text-align:center;">
				<?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=full_name&box=id&id=$educational_institution"); ?>
				<br><br><b>РАСПИСКА № <u><?php echo($search_id); ?></u></b>
			</div>
			<br>
			<div>О принятии документов в <u><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=name&box=id&id=$educational_institution"); ?></u><br>
			по специальности <u><?php
				$prior = $row['1_prioritet'];
				$code =  file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$prior");
				$full_name = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$prior");
				echo("$code $full_name");
				?></u><br>
				от гр. <u><?php echo($row['surname']." ".$row['name']." ".$row['patronymic']);?></u>
			</div>
			<br><br><b>Приняты документы:</b><br><ol>
			<?php
				if(true){
					echo("<li>Заявление</li>");
				}
				if(true){
					$i = $i + 1;
					echo("<li>Документ об образовании:<br>");
					if($row['educational-level'] == 1)
						echo("<u>аттестат о основном общем образовании</u><br>");
					if($row['educational-level'] == 2)
						echo("<u>аттестат о среднем общем образовании</u><br>");
					if($row['educational-level'] == 3)
						echo("<u>служащий диплом квалификационного рабочего</u><br>");
					echo("серия <u>".$row['document-serial']."</u> № <u>".$row['document-number']."</u> (от ".$row['year-ending'].")<br>
					выдан <u>".$row['name-ed']."</u></li>");
				}
				if(true){
					$i = $i + 1;
					echo("
					<li>Копия документа, удостоверяющего личность (<u>".$row['document'].", ".$row['document-series']." ".$row['document-number']."</u>)</li>");
				}
				if($row['INN'] != ""){
					$i = $i + 1;
					echo("<li>Копия идентификационного номера (<u>".$row['INN']."</u>)</li>");
				}
				if($row['medical_certificate'] == 1){
					$i = $i + 1;
					echo("<li>Медицинская справка 086-у</li>");
				}
				if($row['photo'] == 1){
					$i = $i + 1;
					echo("<li>Шесть фотографий (размер 3х4 см.)</li>");
				}
				if($row['lgoti'] != 1){
					$i = $i + 1;
					if($row['lgotitype'] == 1)
						$row['lgotitype'] = "внеконкурса";
					if($row['lgotitype'] == 2)
						$row['lgotitype'] = "первоочередное";
					echo("<li>Документ, предоставляющий право для зачисления вне конкурса: <u>".$row['lgotiname']." (".$row['lgotitype'].")</u></li>");
				}
				if(true){
					$i = $i + 1;
					echo("<li>Другие документы<br><br><hr><br><hr><br><hr><br><hr><br><hr></li>");
				}

			?>
			</ol><br>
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
			</table><br>
			<div>«______»‎ _________________ <?php echo date("Y"); ?> года</div><br>
			<div><i>В случаи потери расписки, абитуриент немедленно должен сообщить об этом в Приёмную комиссию.</i></div>
		</div>
  </body>
</html>
