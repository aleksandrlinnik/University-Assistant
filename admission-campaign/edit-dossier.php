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
	`dossier`.`comment`,
	`dossier`.`photo`,
	`dossier`.`medical_certificate`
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

if($row['status'] == 0 OR $row['status'] == 2){
	header("Location: dossier.php?id=$search_id");
}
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
			<div class="block" style="text-align: left;">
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
			<form action="<?php echo("scripts/edit-dossier.php?id-user=$id&token-user=$token&dossier=$search_id");?>" enctype="multipart/form-data" method="POST">
				<h1><?php echo($lang['dossier']['header_spec']); ?></h1>
				<div class="block" style="text-align: left;">
					<label>1 <?php echo($lang['dossier']['spec_prior']); ?>:</label><br>
					<select id="Prioritet1" name="Prioritet1">
						<option value="1"><?php echo($lang['dossier']['spec_no']); ?></option>
						<?php
							$spec = "SELECT * FROM `ac-specialties` WHERE `status` = '1' AND `educational institution` = '$educational_institution' ORDER BY `full_name`";

							$result_spec = $mysqli->query($spec);
							while ($special_li = $result_spec->fetch_assoc()){
								if($special_li['id'] == $row['1_prioritet']){
									echo('<option selected="" value="'.$special_li['id'].'">'.$special_li['code'].' '.$special_li['full_name'].'</option>');
								}else{
									echo('<option value="'.$special_li['id'].'">'.$special_li['code'].' '.$special_li['full_name'].'</option>');
								}
							}

							$result_spec->free();
							$special_li = 0;
						?>
					</select><br><br>
					<label>2 <?php echo($lang['dossier']['spec_prior']); ?>:</label><br>
					<select id="Prioritet2" name="Prioritet2">
						<option value="1"><?php echo($lang['dossier']['spec_no']); ?></option>
						<?php
							$spec = "SELECT * FROM `ac-specialties` WHERE `status` = '1' AND `educational institution` = '$educational_institution' ORDER BY `full_name`";

							$result_spec = $mysqli->query($spec);
							while ($special_li = $result_spec->fetch_assoc()){
								if($special_li['id'] == $row['2_prioritet']){
									echo('<option selected="" value="'.$special_li['id'].'">'.$special_li['code'].' '.$special_li['full_name'].'</option>');
								}else{
									echo('<option value="'.$special_li['id'].'">'.$special_li['code'].' '.$special_li['full_name'].'</option>');
								}
							}
							$result_spec->free();
						?>
					</select><br><br>
					<label>3 <?php echo($lang['dossier']['spec_prior']); ?>:</label><br>
					<select id="Prioritet3" name="Prioritet3">
						<option value="1"><?php echo($lang['dossier']['spec_no']); ?></option>
						<?php
							$spec = "SELECT * FROM `ac-specialties` WHERE `status` = '1' AND `educational institution` = '$educational_institution' ORDER BY `full_name`";

							$result_spec = $mysqli->query($spec);
							while ($special_li = $result_spec->fetch_assoc()){
								if($special_li['id'] == $row['3_prioritet']){
									echo('<option selected="" value="'.$special_li['id'].'">'.$special_li['code'].' '.$special_li['full_name'].'</option>');
								}else{
									echo('<option value="'.$special_li['id'].'">'.$special_li['code'].' '.$special_li['full_name'].'</option>');
								}
							}
							$result_spec->free();
						?>
						</select>
					</div>
					<h1><?php echo($lang['dossier']['header_form']); ?></h1>
					<div class="block" style="text-align: left;">
						<label><?php echo($lang['dossier']['form_ed']); ?></label><br>
						<select id="FormEducation" name="FormEducation">
							<option <?php if($row['form_education'] == 1) echo('selected=""');?> value="1"><?php echo($lang['index']['module_lastcase_formeducation_1']); ?></option>
							<option <?php if($row['form_education'] == 2) echo('selected=""');?> value="2"><?php echo($lang['index']['module_lastcase_formeducation_2']); ?></option>
							<option <?php if($row['form_education'] == 3) echo('selected=""');?> value="3"><?php echo($lang['index']['module_lastcase_formeducation_3']); ?></option>
						</select><br><br>
						<label><?php echo($lang['dossier']['if_ed']); ?></label><br>
						<select id="IfEducation" name="IfEducation">
							<option <?php if($row['if_education'] == 1) echo('selected=""');?> value="1"><?php echo($lang['dossier']['if_ed_1']); ?></option>
							<option <?php if($row['if_education'] == 2) echo('selected=""');?> value="2"><?php echo($lang['dossier']['if_ed_2']); ?></option>
						</select>
					</div>
					<h1><?php echo($lang['dossier']['header_ed_to']); ?></h1>
					<div class="block" style="text-align: left;">
						<label><?php echo($lang['dossier']['ed_to_name']); ?></label><br>
						<input type="text" name="NameEd" placeholder="<?php echo($lang['dossier']['ed_to_name_box']); ?>" value="<?php echo($row['name-ed']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ed_to_data_add']); ?></label><br>
						<input type="date" name="YearEnding" placeholder="<?php echo($lang['dossier']['ed_to_data_add_box']); ?>" value="<?php echo($row['year-ending']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ed_lavel']); ?></label><br>
						<select id="LevelEducation" name="LevelEducation">
							<option <?php if($row['educational-level'] == 1) echo('selected=""');?> value="1"><?php echo($lang['dossier']['ed_lavel_1']); ?></option>
							<option <?php if($row['educational-level'] == 2) echo('selected=""');?> value="2"><?php echo($lang['dossier']['ed_lavel_2']); ?></option>
							<option <?php if($row['educational-level'] == 3) echo('selected=""');?> value="3"><?php echo($lang['dossier']['ed_lavel_3']); ?></option>
						</select><br><br>
						<label><?php echo($lang['dossier']['ed_lavel_serial']); ?></label><br>
						<input type="text" name="DocSerial" placeholder="<?php echo($lang['dossier']['ed_lavel_serial_box']); ?>" value="<?php echo($row['document-serial']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ed_lavel_number']); ?></label><br>
						<input type="number" name="DocNumber" placeholder="<?php echo($lang['dossier']['ed_lavel_number_box']); ?>" value="<?php echo($row['document-number']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ed_lavel_special']); ?></label><br>
						<input type="text" name="SpecialSuccess" placeholder="<?php echo($lang['dossier']['ed_lavel_special_box']); ?>" value="<?php echo($row['special-success']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ed_lavel_language']); ?></label><br>
						<input type="text" name="ForeignLanguage" placeholder="<?php echo($lang['dossier']['ed_lavel_language_box']); ?>" value="<?php echo($row['foreign-language']); ?>">
					</div>
					<h1><?php echo($lang['dossier']['ball_header']); ?></h1>
					<div class="block" style="text-align: left;">
						<label><?php echo($lang['dossier']['ball_sr']); ?></label><br>
						<input type="text" name="SrObr5" placeholder="<?php echo($lang['dossier']['ball_sr_box']); ?>" value="<?php echo($row['sr_obr_5']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ball_rus']); ?></label><br>
						<input type="text" name="Rus5" placeholder="<?php echo($lang['dossier']['ball_rus_box']); ?>" value="<?php echo($row['rus_5']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ball_prof_name']); ?></label><br>
						<input type="text" name="ProfileslesonName" placeholder="<?php echo($lang['dossier']['ball_prof_name_box']); ?>" value="<?php echo($row['profilesleson_name']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ball_prof']); ?></label><br>
						<input type="text" name="Profilesleson5" placeholder="<?php echo($lang['dossier']['ball_prof_box']); ?>" value="<?php echo($row['profilesleson_5']); ?>"><br><br>
						<label><?php echo($lang['dossier']['ball_dop']); ?></label><br>
						<input type="text" name="DopBal" placeholder="<?php echo($lang['dossier']['ball_dop_box']); ?>" value="<?php echo($row['dop_bal']); ?>">
					</div>
					<h1><?php echo($lang['dossier']['lgoti']); ?></h1>
					<div class="block" style="text-align: left;">
						<label><?php echo($lang['dossier']['lgoti_off']); ?></label><br>
						<select id="Lgoti" name="Lgoti">
							<option value="1"><?php echo($lang['dossier']['lgoti_off_0']); ?></option>
							<<?php
								$spec = "SELECT * FROM `lgoti` WHERE `status` = '1' ORDER BY `name`";

								$result_spec = $mysqli->query($spec);
								while ($special_li = $result_spec->fetch_assoc()){
									if($special_li['type'] == 1)
										$special_li['type'] = $lang['dossier']['lgoti_type_1'];
									if($special_li['type'] == 2)
										$special_li['type'] = $lang['dossier']['lgoti_type_2'];
									if($special_li['id'] == $row['lgoti']){
										echo('<option selected="" value="'.$special_li['id'].'">'.$special_li['name'].' ('.$special_li['type'].')</option>');
									}else{
										echo('<option value="'.$special_li['id'].'">'.$special_li['name'].' ('.$special_li['type'].')</option>');
									}
								}
								$result_spec->free();
							?>
						</select>
					</div>
					<h1><?php echo($lang['dossier']['other_header']); ?></h1>
					<div class="block" style="text-align: left;">
						<input type="checkbox" name="Dormitory" value="1" <?php if($row['dormitory'] == 1) echo('checked');?>> <?php echo($lang['dossier']['other_obj']); ?><br>
						<input type="checkbox" name="MedicalCertificate" value="1" <?php if($row['medical_certificate'] == 1) echo('checked');?>> <?php echo($lang['dossier']['other_med']); ?><br>
						<input type="checkbox" name="Photo" value="1" <?php if($row['photo'] == 1) echo('checked');?>> <?php echo($lang['dossier']['other_photo']); ?><br><br>
						<label><?php echo($lang['dossier']['other_com']); ?></label><br>
						<input type="text" name="Сomment" placeholder="<?php echo($lang['dossier']['other_com_box']); ?>" value="<?php echo($row['comment']); ?>">
					</div>

						<div style="text-align: center">
							<a href="<?php echo("$serverURL/admission-campaign/dossier.php?id=$search_id"); ?>" class="button"><?php echo($lang['dossier']['buttom_back']); ?></a>
							<button class="button"><?php echo($lang['dossier']['buttom_save']); ?></button>
						</div>
			</form>
			<?php require_once 'modules/global-footer.php'; ?>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
  </body>
</html>
