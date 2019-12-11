<?php
require_once 'scripts/bd.php';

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
$dormitory = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=dormitory");
$surname = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=surname");
$educational_institution = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=educational_institution");
$login = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=login");

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
  header("Location: 500.php");
	exit;
}
$mysqli->set_charset("utf8");
?>
<!DOCTYPE html>
<html lang="<?php echo($_COOKIE['UA_AC_lang']); ?>">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/decor.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/global.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/settings.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['settings']['title']); ?></title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
			<div class="tarifplans">
				<div class="ed">
					<div class="photo-ed" style="background-image: url(<?php echo("$serverURL/server/educational_institution/$educational_institution.png"); ?>);">
						<div class="gradient-ed"></div>
					</div>
					<div class="info-ed">
						<div class="name-ed"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=name&box=id&id=$educational_institution"); ?></div>
						<?php echo($lang['settings']['ed-direct']); ?> <?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=director&box=id&id=$educational_institution"); ?><br><br>
						<?php echo($lang['settings']['ed-tar']); ?> <?php
							$type_subscription = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=type_subscription&box=id&id=$educational_institution");
							if($type_subscription == 1)
								echo("Start");
							if($type_subscription == 2)
								echo("Start+");
							if($type_subscription == 3)
								echo("PRO");
						?><br>
						<?php echo($lang['settings']['ed-activ']); ?> <?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=educational_institution&data=date_stop&box=id&id=$educational_institution"); ?><br>
						<a href="../" target="_blank" class="button setting-ed"><?php echo($lang['settings']['ed-button']); ?></a>
					</div>
				</div>
				<div style="text-align: center;">
					<!--Ставим высоту tarifplans 500px и появл. доп. место-->
				</div>
			</div>
			<div class="header"><?php echo($lang['settings']['my-profile']); ?></div>
			<div class="block">
				<div class="photo-profile" style="background-image: url(<?php echo($photo); ?>);"></div>
				<div class="info-profile">
					<div class="name"><?php echo("$surname $name $dormitory"); ?></div>
					<?php echo($lang['settings']['my-profile-id']); ?> <i><?php echo($id); ?></i><br>
					<?php echo($lang['settings']['my-profile-login']); ?> <i><?php echo($login); ?></i><br><br>
					<a href="<?php echo("scripts/logout-profile.php?id-user=$id&token-user=$token"); ?>" class="button" style="margin-right: 20px;"><?php echo($lang['settings']['my-profile-logaut']); ?></a>
					<a href="<?php echo("scripts/logout-profile.php?id-user=$id&token-user=$token&all=1"); ?>" class="button"><?php echo($lang['settings']['my-profile-logaut-all']); ?></a>
				</div>
				<div style="clear: both;"></div>
			</div>
			<div class="header"><?php echo($lang['settings']['my-setting']); ?></div>
			<div class="block" style="text-align: left;">
				<form action="<?php echo("scripts/edit-profile.php?id-user=$id&token-user=$token"); ?>" enctype="multipart/form-data" method="POST">
					<label><?php echo($lang['settings']['my-setting-lang']); ?></label><br>
					<select id="Lang" name="Lang">
						<option <?php if($_COOKIE[UA_AC_lang] == "en") echo("selected");  ?> value="ru">English (USA)</option>
						<option <?php if($_COOKIE[UA_AC_lang] == "ru") echo("selected");  ?> value="ru">Русский</option>
						<option <?php if($_COOKIE[UA_AC_lang] == "ua") echo("selected");  ?> value="ru">Українська</option>
					</select><br><br>
					<label><?php echo($lang['settings']['my-setting-style']); ?></label><br>
					<select id="Style" name="Style">
						<option <?php if($style == 1) echo("selected");  ?> value="1"><?php echo($lang['settings']['my-setting-style-1']); ?></option>
						<option <?php if($style == 2) echo("selected");  ?> value="2"><?php echo($lang['settings']['my-setting-style-2']); ?></option>
					</select><br><br>
					<div style="text-align: center">
						<button class="button">Сохранить настройки</button>
					</div>
				</form>
			</div>
      <?php require_once 'modules/global-footer.php'; ?>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
    <?php
      $mysqli->close();
    ?>
  </body>
</html>
