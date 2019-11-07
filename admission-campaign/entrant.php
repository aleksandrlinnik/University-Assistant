<?php
require_once 'scripts/bd.php';

$get_id = $_GET['id'];

$id = $_COOKIE['UA_AC_ID'];
$token = $_COOKIE['UA_AC_token'];

$id = file_get_contents("$serverURL/admission-campaign/scripts/user_data.php?id=$id&token=$token&data=id");

if($id == "error-user"){
	header("Location: panel-login.php");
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
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/decor.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/entrant.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo("$row[surname] $row[name] $row[patronymic]"); ?> - Абитуриенты - Панель управления - UA.Приемная компания</title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
      <div class="header">Абитуриент №<?php echo("$row[id]"); ?></div>

			<form action="<?php echo("scripts/edit-entrant.php?id-user=$id&token-user=$token&entrant=$get_id");?>" enctype="multipart/form-data" method="POST">
				<div class="img-left">
					<div class="img" style="<?php echo("$background"); ?>"></div>
					<br><br><label>Загрузить фотографию:</label><br>
					<input type="file" name="foto" accept="image/*">
				</div>
				<div class="info-right">
					<p>
						<label>Фамиилия:</label><br>
						<input type="text" placeholder="Введите фамилию абитуриента" name="Surname" value="<?php echo("$row[surname]"); ?>">
					</p>
					<br>
					<p>
						<label>Имя:</label><br>
						<input type="text" placeholder="Введите имя абитуриента" name="Name" value="<?php echo("$row[name]"); ?>">
					</p>
					<br>
					<p>
						<label>Отчество:</label><br>
						<input type="text" placeholder="Введите отчество абитуриента" name="Patronymic" value="<?php echo("$row[patronymic]"); ?>">
					</p>
					<br>
					<?php
					if($row['floor'] == 0)
						$row['floor_sel0'] = 'selected=""';
					if($row['floor'] == 1)
						$row['floor_sel1'] = 'selected=""';
					?>
					<label>Пол:</label><br>
						<select id="Floor" name="Floor">
							<option <?php echo($row['floor_sel1']); ?>value="1">Мужской</option>
							<option <?php echo($row['floor_sel0']); ?> value="0">Женский</option>
						</select>
					</p>
					<br>
					<p>
						<label>Дата рождения:</label><br>
						<input placeholder="Введите дату рождения абитуриента" type="date" name="Date" value="<?php echo("$row[date]"); ?>">
					</p>
					<br>
					<p>
						<label>Телефон:</label><br>
						<input placeholder="Введите номер мобильного телефона абитуриента" type="number" name="Phone" value="<?php echo("$row[phone]"); ?>">
					</p>
					<br>
					<p>
						<label>Адрес электронной почты:</label><br>
						<input placeholder="Введите адрес электронной почты абитуриента" type="email" name="Email" value="<?php echo("$row[email]"); ?>">
					</p>
				</div>
				<hr>
				<h1>Документы подтвержающие личность</h1>
				<p>
					<label>ИНН:</label><br>
					<input placeholder="Введите ИНН" type="number" name="INN" value="<?php echo("$row[INN]"); ?>">
				</p>
				<br>
				<p>
					<label>Документ удостоверяющий личность:</label><br>
					<input placeholder="Введите название документа удостоверяющего личность (паспорт, свидетельство о рождении)" type="text" name="Document" value="<?php echo("$row[document]"); ?>">
				</p>
				<br>
				<p>
					<label>Серия документа:</label><br>
					<input placeholder="Введите серию документа удостоверяющего личность" type="text" name="Dseries" value="<?php echo $row['document-series']; ?>">
				</p>
				<br>
				<p>
					<label>Номер документа:</label><br>
					<input placeholder="Введите номер документа удостоверяющего личность" type="number" name="Dnumber" value="<?php echo $row['document-number']; ?>">
				</p>
				<br>
				<p>
					<label>Документ выдан:</label><br>
					<input placeholder="Введите информацию когда и кем был выдан документ подтвержающий личность" type="text" name="Dissued" value="<?php echo $row['document-issued']; ?>">
				</p>
				<br>
				<p>
					<label>Гражданство:</label><br>
					<input placeholder="Введите гражданство (ДНР, ЛНР, Украина, РФ, другое)" type="text" name="Pregistration" value="<?php echo $row['place-registration']; ?>">
				</p>
				<hr>
				<h1>Адрес по прописке</h1>
				<p>
					<label>Индекс:</label><br>
					<input type="number" name="Rindex" value="<?php echo $row['registrations-index']; ?>">
				</p>
				<br>
				<p>
					<label>Область:</label><br>
					<input type="text" name="Rregion" value="<?php echo $row['registrations-region']; ?>">
				</p>
				<br>
				<p>
					<label>Район:</label><br>
					<input type="text" name="Rarea" value="<?php echo $row['registrations-area']; ?>">
				</p>
				<br>
				<p>
					<label>Город/село:</label><br>
					<input type="text" name="Rcity" value="<?php echo $row['registrations-city']; ?>">
				</p>
				<br>
				<p>
					<label>Улица:</label><br>
					<input type="text" name="Rstreet" value="<?php echo $row['registrations-street']; ?>">
				</p>
				<br>
				<p>
					<label>Дом:</label><br>
					<input type="text" name="Rhouse" value="<?php echo $row['registrations-house']; ?>">
				</p>
				<br>
				<p>
					<label>Квартира:</label><br>
					<input type="number" name="Rapartment" value="<?php echo $row['registrations-apartment']; ?>">
				</p>
				<hr>
				<h1>Адрес фактического проживания</h1>
				<p>
					<label>Индекс:</label><br>
					<input type="number" name="REindex" value="<?php echo $row['residences-index']; ?>">
				</p>
				<br>
				<p>
					<label>Область:</label><br>
					<input type="text" name="REregion" value="<?php echo $row['residences-region']; ?>">
				</p>
				<br>
				<p>
					<label>Район:</label><br>
					<input type="text" name="REarea" value="<?php echo $row['residences-area']; ?>">
				</p>
				<br>
				<p>
					<label>Город/село:</label><br>
					<input type="text" name="REcity" value="<?php echo $row['residences-city']; ?>">
				</p>
				<br>
				<p>
					<label>Улица:</label><br>
					<input type="text" name="REstreet" value="<?php echo $row['residences-street']; ?>">
				</p>
				<br>
				<p>
					<label>Дом:</label><br>
					<input type="text" name="REhouse" value="<?php echo $row['residences-house']; ?>">
				</p>
				<br>
				<p>
					<label>Квартира:</label><br>
					<input type="number" name="REapartment" value="<?php echo $row['residences-apartment']; ?>">
				</p>

				<p align=center>
					<a href="entrants.php" class="button">Назад</a>
					<button class="button">Обновить данные</button>

					<?php
						$sql = "SELECT `id` FROM `dossier` WHERE `ac-entrants` = '$get_id' AND `status` != '0' AND `educational_institution` = '$educational_institution'";
						if(!$result1 = $mysqli->query($sql)){
							//echo "<font color=red><i>Возникла ошибка сервера</i></font>";
							exit;
						}
						if ($result1->num_rows === 0) {
							echo ('<a href="');
							echo ("add-dossier.php?INN=$row[INN]&entrant=$get_id");
							echo ('" class="button">Добавить дело</a>');
							exit;
						}
						$row1 = $result1->fetch_assoc();
						echo ('<a href="');
						echo ("dossier.php?id=$row1[id]");
						echo ('" class="button">Открыть дело</a>');
						exit;
						$result1->free();
					?>
				</p>
			</form>

      <footer>
        Проект "UA: Приемная компания", 2018-<?php echo date ("Y"); ?> г. Все права защищены.
      </footer>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
    <?php
      $mysqli->close();
    ?>
  </body>
</html>
