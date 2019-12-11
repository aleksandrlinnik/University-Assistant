<?php
require_once 'scripts/bd.php';

$id = $_COOKIE['UA_AC_ID'];
$token = $_COOKIE['UA_AC_token'];

if(file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id") != "error-user")
	header("Location: index.php");

if($_COOKIE[UA_AC_lang] != "" AND $_COOKIE[UA_AC_lang] != "error-user"){
	require_once "scripts/lang/$_COOKIE[UA_AC_lang].php";
}else{
	require_once "scripts/lang/ru.php";
}

if($_COOKIE[UA_AC_style] != ""){
	$style = $_COOKIE[UA_AC_style];
}else{
	$style = "1";
}
?>

<!DOCTYPE html>
<html lang="<?php echo($_COOKIE['UA_AC_lang']); ?>">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/decor.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/global.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/panel-login.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['panel-login']['title']); ?></title>
  </head>
  <body>
    <top-bar>
      <a href="index.php" class="logo">
        <div class="service">UA:</div>
        <div class="name"><?php echo($lang['menu']['header_name']); ?></div>
      </a>
    </top-bar>
    <left-bar>
      <menu>
        <a href="index.php" class="menu-punkt"><img src="images/icon/panel-home-<?php echo("$style");  ?>.png"><div class="name"><?php echo($lang['menu']['home']); ?></div></a>
      </menu>
    </left-bar>
    <body-content>
      <div class="login">
        <h1><font color="#e467ce"><?php echo($lang['panel-login']['header0']); ?></font><br><?php echo($lang['panel-login']['header1']); ?></h1>
        <form action="scripts/authentication.php" method="POST">
  				<p>
  					<label><?php echo($lang['panel-login']['user']); ?></label><br>
  					<input class="login-input" type="text" name="Login" placeholder="<?php echo($lang['panel-login']['user_box']); ?>">
  				</p>
  				<p>
  					<label><?php echo($lang['panel-login']['password']); ?></label><br>
  					<input class="password-input" type="password" name="Password" placeholder="<?php echo($lang['panel-login']['password_box']); ?>">
  				</p>
  				<br>
  				<p align="center"><button class="button"><?php echo($lang['panel-login']['button']); ?></button></p>
  			</form>
      </div>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
  </body>
</html>
