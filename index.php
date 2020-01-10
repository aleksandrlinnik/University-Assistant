<?php
  require_once 'scripts/bd.php';
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>Главная страница - University Assistant</title>
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/decor.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <script type="text/javascript">
			if(screen.width <= 960){
				location.href='/m/index.php';
			}
		</script>
  </head>
  <body>
    <?php require_once 'modules/header.php'; ?>
    <body-content>
      <a href="store.php" class="banner" style="background-image: url(images/banner.jpg);"></a>
      <h1>Меню</h1>
      <div class="block-menu">
        <a href="store.php" class="li">
          <img src="images/icon/store.png">
          <div class="name">Магазин</div>
        </a>
        <a href="projects.php" class="li">
          <img src="images/icon/projects.png">
          <div class="name">Проекты</div>
        </a>
        <a href="developers.php" class="li">
          <img src="images/icon/developers.png">
          <div class="name">Разработчикам</div>
        </a>
        <a href="support.php" class="li">
          <img src="images/icon/support.png">
          <div class="name">Поддержка</div>
        </a>
        <a href="about.php" class="li">
          <img src="images/icon/about.png">
          <div class="name">О проекте</div>
        </a>
      </div>
      <h1>Проекты</h1>
      <div class="block-menu">
        <a href="/admission-campaign" class="li">
          <img src="images/icon/admission-campaign.png">
          <div class="name">Приёмная компания</div>
        </a>
        <a href="/personnel-assistant" class="li">
          <img src="images/icon/personnel-assistant.png">
          <div class="name">Кадровый помощник</div>
        </a>
      </div>
      <div class="start-project">
        <div class="header">Начните приёмную компанию от 0 ₽/мес.</div>
        <div class="text">Узнайте как подключить Ваше учебное заведение к системе University Assistant и провести приемную компанию в несколько кликов.</div>
        <a href="store.php" class="button">Подключить  учебное заведение</a><br>
        <img src="images/start-project.jpg">
      </div>
      <div class="new-design">
        <div class="info">
          <div class="header">А что выберете Вы?</div>
          <div class="text">Теперь каждый работник учебного заведения в проекте "UA:Приемная компания" может опробовать темную тему интерфейса.</div>
          <a class="button" target="_blank" href="scripts/enable-black-style.php">Попробовать темную тему</a>
        </div>
        <div class="img-new-design"></div>
      </div>
    </body-content>
    <?php require_once 'modules/footer.php'; ?>
  </body>
</html>
