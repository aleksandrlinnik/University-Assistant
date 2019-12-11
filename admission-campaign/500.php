<?php
if($_COOKIE[UA_AC_lang] != ""){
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
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/error.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['500']['title']); ?></title>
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
      <div class="number">500</div>
      <div class="text-error"><?php echo($lang['500']['text']); ?></div>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
  </body>
</html>
