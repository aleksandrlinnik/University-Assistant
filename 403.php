<?php
  require_once 'scripts/bd.php';
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>Страница имеет ограничение - University Assistant</title>
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/decor.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/error.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <script type="text/javascript">
			if(screen.width <= 960){
				location.href='/m/403.php';
			}
		</script>
  </head>
  <body>
    <?php require_once 'modules/header.php'; ?>
    <body-content>
      <div class="number">403</div>
      <div class="text-error">Страница, на которую вы пытаетесь попасть, имеет ограничение.</div>
    </body-content>
    <?php //require_once 'modules/footer.php'; ?>
  </body>
</html>
