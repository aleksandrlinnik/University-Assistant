<?php
require_once 'scripts/bd.php';

$id = $_COOKIE['UA_AC_ID'];
$token = $_COOKIE['UA_AC_token'];

if(file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id") != "error-user")
	header("Location: index.php");
?>

<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/decor.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/panel-login.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title>Авторизация работника - UA.Приемная компания</title>
  </head>
  <body>
    <top-bar>
      <a href="panel.php" class="logo">
        <div class="service">UA:</div>
        <div class="name">Приемная компания</div>
      </a>
    </top-bar>
    <left-bar>
      <menu>
        <a href="index.php" class="menu-punkt"><img src="images/icon/panel-home-1.png"></a>
      </menu>
    </left-bar>
    <body-content>
      <div class="login">
        <h1><font color="#e467ce">Авторизация</font><br>для работников образовательных учреждений</h1>
        <form action="scripts/authentication.php" method="POST">
  				<p>
  					<label>Имя пользователя:</label><br>
  					<input class="login-input" type="text" name="Login">
  				</p>
  				<p>
  					<label>Пароль:</label><br>
  					<input class="password-input" type="password" name="Password">
  				</p>
  				<br>
  				<p align="center"><button class="button">Авторизоваться</button></p>
  			</form>
      </div>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
  </body>
</html>
