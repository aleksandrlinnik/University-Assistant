<?php
require_once 'scripts/bd.php';

$search_id = $_GET['id'];

$id = $_COOKIE['UA_AC_ID'];
$token = $_COOKIE['UA_AC_token'];

$id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

if($id == "error-user"){
	header("Location: panel-login.php");
}

require_once "scripts/lang/$_COOKIE[UA_AC_lang].php";

if($_COOKIE[UA_AC_style] != ""){
	$style = $_COOKIE[UA_AC_style];
}else{
	$style = "1";
}

$photo = "$serverURL/server/avatar/$id-photo.png";
$name = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=name");
$surname = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=surname");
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
	`dossier`.`deleted` AS `deleted_dossier`,
	`dossier`.`comment`,
	`dossier`.`photo`,
	`dossier`.`medical_certificate`,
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
<html lang="<?php echo($_COOKIE['UA_AC_lang']); ?>">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/decor.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/global.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/dossier.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['dossier']['title']); ?></title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
			<div class="header"><?php echo($lang['dossier']['header']); ?></div>
			<div class="block">
				<div class="personal-data">
					<div class="img" style="<?php echo($background); ?>"></div>
					<div class="info">
						<div class="name"><?php echo("$row[surname] $row[name] $row[patronymic]"); ?></div>
						<?php echo($lang['dossier']['date']); ?> <i><?php echo("$row[date]"); ?></i><br>
						<?php echo($lang['dossier']['phone']); ?>: <i><?php echo("$row[phone]"); ?></i><br>
						<?php echo($lang['dossier']['phone']); ?> (<?php echo($lang['dossier']['M_name']); ?> <?php echo( $row['name-mother'] ); ?>): <i><?php echo( $row['phone-mother'] ); ?></i><br>
						<?php echo($lang['dossier']['phone']); ?> (<?php echo($lang['dossier']['F_name']); ?> <?php echo( $row['name-father'] ); ?>): <i><?php echo( $row['phone-father'] ); ?></i><br>

					</div>
					<div style="clear:both;"></div>
				</div>
			</div>
			<a href="<?php echo("entrant.php?id=$row[id_ac_entrants]"); ?>" class="button button-open"><?php echo($lang['dossier']['open_entrant']); ?></a>
			<h1><?php echo($lang['dossier']['header_spec']); ?></h1>
				<div class="special">
					<?php
					if($row['status'] == 0){
						echo('<div style="font-size: 21px; color: red; margin-bottom: 20px;"><b>'.$lang['dossier']['spec_del'].'</b></div>');
					}

					if($row['status'] == 1){
						if($row['1_prioritet'] != 1){
							echo('<div class="special" style="');
								if($row['1_prioritet'] == $row['enrolled']){
									echo("background-color: #f7d1f0;");
								}
							echo('">1 '.$lang['dossier']['spec_prior'].'<div class="name">');
							$prior = $row['1_prioritet'];
							echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=name&box=id&id=$prior");
							echo('</div><br>');
							echo('</div>');
						}
						if($row['2_prioritet'] != 1){
							echo('<div class="special" style="');
								if($row['2_prioritet'] == $row['enrolled']){
									echo("background-color: #f7d1f0;");
								}
							echo('">2 '.$lang['dossier']['spec_prior'].'<div class="name">');
							$prior = $row['2_prioritet'];
							echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=name&box=id&id=$prior");
							echo('</div><br>');
							echo('</div>');
						}
						if($row['3_prioritet'] != 1){
							echo('<div class="special" style="');
								if($row['3_prioritet'] == $row['enrolled']){
									echo("background-color: #f7d1f0;");
								}
							echo('">3 '.$lang['dossier']['spec_prior'].'<div class="name">');
							$prior = $row['3_prioritet'];
							echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=name&box=id&id=$prior");
							echo('</div><br>');
							echo('</div>');
						}
					}

					if($row['status'] == 2){
						echo('<div class="special" style="');
						echo('">'.$lang['dossier']['spec_zachisl'].'<div class="name">');
						echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=name&box=id&id=$row[enrolled]");
						echo('</div><br>');
						echo('</div>');
					}
					?>
			</div>
			<h1><?php echo($lang['dossier']['header_form']); ?></h1>
			<div class="block" style="text-align: left;">
				<?php echo($lang['dossier']['form_ed']); ?> <i><?php
					if($row['form_education'] == 1)
						echo($lang['index']['module_lastcase_formeducation_1']);
					if($row['form_education'] == 2)
						echo($lang['index']['module_lastcase_formeducation_2']);
					if($row['form_education'] == 3)
						echo($lang['index']['module_lastcase_formeducation_3']);
				?></i><br>
				<?php echo($lang['dossier']['if_ed']); ?> <i><?php
				if($row['if_education'] == 1)
					echo($lang['dossier']['if_ed_1']);
				if($row['if_education'] == 2)
					echo($lang['dossier']['if_ed_2']);
				?></i><br>
			</div>
			<h1><?php echo($lang['dossier']['header_ed_to']); ?></h1>
			<div class="block" style="text-align: left;">
				<?php echo($lang['dossier']['ed_to_name']); ?> <i><?php echo($row['name-ed']); ?></i><br>
				<?php echo($lang['dossier']['ed_to_data']); ?> <i><?php echo substr($row['year-ending'], 0, 4); ?></i><br>
				<?php echo($lang['dossier']['ed_lavel']); ?> <i><?php
					if($row['educational-level'] == 1){
						echo($lang['dossier']['ed_lavel_1']);
					}
					if($row['educational-level'] == 2){
						echo($lang['dossier']['ed_lavel_2']);
					}
					if($row['educational-level'] == 3){
						echo($lang['dossier']['ed_lavel_3']);
					}
				?></i><br>
				<?php
					echo($lang['dossier']['ed_lavel_serialnumber']." <i>".$row['document-serial']." ".$row['document-number']."</i><br>");
					echo($lang['dossier']['ed_lavel_special']." <i>".$row['special-success']."</i><br>");
					echo($lang['dossier']['ed_lavel_language']." <i>".$row['foreign-language']."</i></div><h1>".$lang['dossier']['ball_header']."</h1><div class='block' style='text-align: left;'>");

					echo($lang['dossier']['ball_sr']." <i>".$row['sr_obr_5']."/".$row['sr_obr_100']."</i><br>");
					echo($lang['dossier']['ball_rus']." <i>".$row['rus_5']."/".$row['rus_100']."</i><br>");
					echo($lang['dossier']['ball_prof_name']." <i>".$row['profilesleson_name']."</i><br>");
					echo($lang['dossier']['ball_prof']." <i>".$row['profilesleson_5']."/".$row['profilesleson_100']."</i><br>");
					echo($lang['dossier']['ball_dop']." <i>".$row['dop_bal']."</i><br>");
					echo("<hr>Итог: <b><i>".$row['sum_ball']." балл (-ов)</i></b><br>");
				?>
			</div>
			<h1><?php echo($lang['dossier']['lgoti']); ?></h1>
			<div class="block" style="text-align: left;">
				<?php echo($lang['dossier']['lgoti_off']); ?> <?php
				if($row['lgoti'] == 1)
					echo("<i>".$lang['dossier']['lgoti_off_0']."</i>");
				if($row['lgoti'] != 1){
					if($row['lgotitype'] == 1){
						$row['lgotitype'] = $lang['dossier']['lgoti_type_1'];
					}
					if($row['lgotitype'] == 2){
						$row['lgotitype'] = $lang['dossier']['lgoti_type_2'];
					}

					echo("<i>$row[lgotiname] ($row[lgotitype])</i><br>");
				}
				?>
	    </div>
			<h1><?php echo($lang['dossier']['other_header']); ?></h1>
			<div class="block" style="text-align: left;">
				<?php
					if($row['dormitory'] == 1){
						echo($lang['dossier']['other_obj'].": <i>".$lang['dossier']['other_obj_1']."</i><br>");
					}else{
						echo($lang['dossier']['other_obj'].": <i>".$lang['dossier']['other_obj_0']."</i><br>");
					}
					if($row['photo'] == 1){
						echo($lang['dossier']['other_photo'].": <i>".$lang['dossier']['other_photo_1']."</i><br>");
					}else{
						echo($lang['dossier']['other_photo'].": <i>".$lang['dossier']['other_photo_0']."</i><br>");
					}
					if($row['medical_certificate'] == 1){
						echo($lang['dossier']['other_med'].": <i>".$lang['dossier']['other_med_1']."</i><br>");
					}else{
						echo($lang['dossier']['other_med'].": <i>".$lang['dossier']['other_med_0']."</i><br>");
					}
					echo("<br>".$lang['dossier']['other_added']." <i>".$row['added_dossier']."</i><br>");
					if($row['edited_dossier'] != NULL){
						echo($lang['dossier']['other_edied']." <i>$row[edited_dossier]</i><br>");
					}
					if($row['status'] == 0){
						echo($lang['dossier']['other_closed']." <i>$row[deleted_dossier]</i><br>");
					}

					echo("<br>".$lang['dossier']['other_add_user']." <i>");
					echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=surname&box=id&id=$row[accepteddocuments]");
					echo (" ");
					echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=name&box=id&id=$row[accepteddocuments]");
					echo (" ");
					echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=users&data=dormitory&box=id&id=$row[accepteddocuments]");
					echo("</i><br>");
					if($row['comment'] != NULL){
						echo($lang['dossier']['other_com']." <i>$row[comment]</i><br>");
					}
			?>
		</div>

			<div style="text-align: center">
				<a href="<?php echo("$serverURL/admission-campaign/print/personal-cover.php?id=$search_id"); ?>" class="button" target="_blank"><?php echo($lang['dossier']['buttom_print_cover']); ?></a>
				<a href="<?php echo("$serverURL/admission-campaign/print/statement.php?id=$search_id"); ?>" class="button" target="_blank"><?php echo($lang['dossier']['buttom_print_statem']); ?></a>
				<a href="<?php echo("$serverURL/admission-campaign/print/ratings-heet.php?id=$search_id"); ?>" class="button" target="_blank"><?php echo($lang['dossier']['buttom_print_reting']); ?></a>
				<a href="<?php echo("$serverURL/admission-campaign/print/inventory_documents-receipt.php?id=$search_id"); ?>" class="button" target="_blank"><?php echo($lang['dossier']['buttom_print_invant']); ?></a><br>
				<?php
					if($row['status'] == 1){
						echo('<a href="');
								echo("$serverURL/admission-campaign/edit-dossier.php?id=$search_id");
						echo('" class="button">'.$lang['dossier']['buttom_print_edit'].'</a>
							<a href="');
								echo("$serverURL/admission-campaign/delete-dossier.php?id=$search_id");
						echo('" class="button">'.$lang['dossier']['buttom_script_close'].'</a>');
					}
				?>

			</div>
			<?php require_once 'modules/global-footer.php'; ?>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
  </body>
</html>
