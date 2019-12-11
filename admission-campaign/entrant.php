<?php
require_once 'scripts/bd.php';

$get_id = $_GET['id'];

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

$sql = "SELECT * FROM `ac-entrants` WHERE `ac-entrants`.`id` = '$get_id'";
if(!$result = $mysqli->query($sql)){
	header("Location: 500.php");
	exit;
}
if ($result->num_rows === 0) {
	header("Location: 404.php");
	exit;
}
$row = $result->fetch_assoc();

$background = "background-image: url($serverURL/server/AC_entrants/$row[id].png)";

$result->free();
?>
<!DOCTYPE html>
<html lang="<?php echo($_COOKIE['UA_AC_lang']); ?>">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/decor.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/global.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/entrant.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['entrant']['edit_title']); ?></title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
      <div class="header"><?php echo($lang['entrant']['edit_header']."$row[id]"); ?></div>
			<div class="block" style="text-align: left;">
				<form action="<?php echo("scripts/edit-entrant.php?id-user=$id&token-user=$token&entrant=$get_id");?>" enctype="multipart/form-data" method="POST">
					<div class="img-left">
						<div class="img" style="<?php echo("$background"); ?>"></div>
						<br><br><label><? echo($lang['entrant']['upload_photo']); ?></label><br>
						<input type="file" name="foto" accept="image/*">
					</div>
					<div class="info-right">
						<p>
							<label><? echo($lang['entrant']['surname']); ?></label><br>
							<input type="text" placeholder="<? echo($lang['entrant']['surname_box']); ?>" name="Surname" value="<?php echo("$row[surname]"); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['name']); ?></label><br>
							<input type="text" placeholder="<? echo($lang['entrant']['name_box']); ?>" name="Name" value="<?php echo("$row[name]"); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['patronymic']); ?></label><br>
							<input type="text" placeholder="<? echo($lang['entrant']['patronymic_box']); ?>" name="Patronymic" value="<?php echo("$row[patronymic]"); ?>">
						</p>
						<br>
						<?php
						if($row['floor'] == 0)
							$row['floor_sel0'] = 'selected=""';
						if($row['floor'] == 1)
							$row['floor_sel1'] = 'selected=""';
						?>
						<label><? echo($lang['entrant']['floor']); ?></label><br>
							<select id="Floor" name="Floor">
								<option <?php echo($row['floor_sel1']); ?>value="1"><? echo($lang['entrant']['floor_box_1']); ?></option>
								<option <?php echo($row['floor_sel0']); ?> value="0"><? echo($lang['entrant']['floor_box_0']); ?></option>
							</select>
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['date']); ?></label><br>
							<input type="date" name="Date" value="<?php echo("$row[date]"); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['phone']); ?></label><br>
							<input placeholder="<? echo($lang['entrant']['phone_box']); ?>" type="number" name="Phone" value="<?php echo("$row[phone]"); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['email']); ?></label><br>
							<input placeholder="<? echo($lang['entrant']['email_box']); ?>" type="email" name="Email" value="<?php echo("$row[email]"); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['name_mother']); ?></label><br>
							<input placeholder="<? echo($lang['entrant']['name_mother_box']); ?>" type="text" name="Name-mother" value="<?php echo($row['name-mother']); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['phone_mother']); ?></label><br>
							<input placeholder="<? echo($lang['entrant']['phone_mother_box']); ?>" type="number" name="Phone-mother" value="<?php echo($row['phone-mother']); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['name_father']); ?></label><br>
							<input placeholder="<? echo($lang['entrant']['name_father_box']); ?>" type="text" name="Name-father" value="<?php echo($row['name-father']); ?>">
						</p>
						<br>
						<p>
							<label><? echo($lang['entrant']['phone_father']); ?></label><br>
							<input placeholder="<? echo($lang['entrant']['phone_father_box']); ?>" type="number" name="Phone-father" value="<?php echo($row['phone-father']); ?>">
						</p>
					</div>
					<div style="clear:both;"></div>
				</div>
				<h1><? echo($lang['entrant']['header_doc']); ?></h1>
				<div class="block" style="text-align: left;">
					<p>
						<label><? echo($lang['entrant']['doc_inn']); ?></label><br>
						<input placeholder="<? echo($lang['entrant']['doc_inn_box']); ?>" type="number" name="INN" value="<?php echo("$row[INN]"); ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['doc_my']); ?></label><br>
						<input placeholder="<? echo($lang['entrant']['doc_my_box']); ?>" type="text" name="Document" value="<?php echo("$row[document]"); ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['doc_serial']); ?></label><br>
						<input placeholder="<? echo($lang['entrant']['doc_serial_box']); ?>" type="text" name="Dseries" value="<?php echo $row['document-series']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['doc_number']); ?></label><br>
						<input placeholder="<? echo($lang['entrant']['doc_number_box']); ?>" type="number" name="Dnumber" value="<?php echo $row['document-number']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['doc_info']); ?></label><br>
						<input placeholder="<? echo($lang['entrant']['doc_info_box']); ?>" type="text" name="Dissued" value="<?php echo $row['document-issued']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['doc_contry']); ?></label><br>
						<input placeholder="<? echo($lang['entrant']['doc_contry_box']); ?>" type="text" name="Pregistration" value="<?php echo $row['place-registration']; ?>">
					</p>
				</div>
				<h1><? echo($lang['entrant']['address_header1']); ?></h1>
				<div class="block" style="text-align: left;">
					<p>
						<label><? echo($lang['entrant']['address_index']); ?></label><br>
						<input type="number" name="Rindex" value="<?php echo $row['registrations-index']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_region']); ?></label><br>
						<input type="text" name="Rregion" value="<?php echo $row['registrations-region']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_area']); ?></label><br>
						<input type="text" name="Rarea" value="<?php echo $row['registrations-area']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_city']); ?></label><br>
						<input type="text" name="Rcity" value="<?php echo $row['registrations-city']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_street']); ?></label><br>
						<input type="text" name="Rstreet" value="<?php echo $row['registrations-street']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_house']); ?></label><br>
						<input type="text" name="Rhouse" value="<?php echo $row['registrations-house']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_apartment']); ?></label><br>
						<input type="number" name="Rapartment" value="<?php echo $row['registrations-apartment']; ?>">
					</p>
				</div>
				<h1><? echo($lang['entrant']['address_header2']); ?></h1>
				<div class="block" style="text-align: left;">
					<p>
						<label><? echo($lang['entrant']['address_index']); ?></label><br>
						<input type="number" name="REindex" value="<?php echo $row['residences-index']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_region']); ?></label><br>
						<input type="text" name="REregion" value="<?php echo $row['residences-region']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_area']); ?></label><br>
						<input type="text" name="REarea" value="<?php echo $row['residences-area']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_city']); ?></label><br>
						<input type="text" name="REcity" value="<?php echo $row['residences-city']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_street']); ?></label><br>
						<input type="text" name="REstreet" value="<?php echo $row['residences-street']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_house']); ?></label><br>
						<input type="text" name="REhouse" value="<?php echo $row['residences-house']; ?>">
					</p>
					<br>
					<p>
						<label><? echo($lang['entrant']['address_apartment']); ?></label><br>
						<input type="number" name="REapartment" value="<?php echo $row['residences-apartment']; ?>">
					</p>
				</div>
				<h1><?php echo($lang['entrant']['entrant_info']); ?></h1>
				<div class="block" style="text-align: left;">
					<?php echo($lang['entrant']['entrant_info_add']); ?> <i><?php echo $row['added']?></i><br>
					<?php
						if($row['edited'] != NULL){
							echo($lang['entrant']['entrant_info_edit']." <i>$row[edited]</i><br>");
						}
					?>
				</div>


				<p align=center>
					<a href="entrants.php" class="button"><? echo($lang['entrant']['buttom_back']); ?></a>
					<button class="button"><? echo($lang['entrant']['buttom_update']); ?></button>
					<a href="<?php echo("$serverURL/admission-campaign/print/ticket.php?id=$get_id"); ?>" class="button" target="_blank"><?php echo($lang['entrant']['buttom_print']); ?></a>

					<?php
						$sql = "SELECT `id` FROM `dossier` WHERE `ac-entrants` = '$get_id' AND `status` != '0' AND `educational_institution` = '$educational_institution'";
						if(!$result1 = $mysqli->query($sql)){
							//echo "<font color=red><i>Возникла ошибка сервера</i></font>";
							exit;
						}
						if ($result1->num_rows === 0) {
							echo ('<a href="');
							echo ("add-dossier.php?entrant=$get_id");
							echo ('" class="button">'.$lang['entrant']['buttom_dossier_add'].'</a>');
							exit;
						}
						$row1 = $result1->fetch_assoc();
						echo ('<a href="');
						echo ("dossier.php?id=$row1[id]");
						echo ('" class="button">'.$lang['entrant']['buttom_dossier_open'].'</a>');
						exit;
						$result1->free();
					?>
				</p>
			</form>

      <?php require_once 'modules/global-footer.php'; ?>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
    <?php
      $mysqli->close();
    ?>
  </body>
</html>
