<?php
require_once 'scripts/bd.php';

$page = $_GET['page'];
$search_INN = $_GET['INN'];
$search_surname = $_GET['surname'];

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

$quantity=10;//записей на стиранице
$limit=2;//Ограничиваем количество ссылок, которые будут выводиться перед и после текущей страницы
if(!is_numeric($page)) $page=1;
if ($page<1) $page=1;
$result2 = $mysqli->query("SELECT * FROM `dossier` WHERE `dossier`.`educational_institution` = $educational_institution AND `dossier`.`status` != 0");
$num = mysqli_num_rows($result2);
$pages = $num/$quantity;
$pages = ceil($pages);
$pages++;
if ($page>$pages) $page = 1;
if (!isset($list)) $list=0;
$list=--$page*$quantity;

$result2->free();
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/decor.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/dossiers.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title>Зарегистрированные дела - Панель управления - UA.Приемная компания</title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
			<div class="header">Поиск по делам</div>
			<form action="dossiers.php" method="get">
				<p><input value="<?php echo($search_surname); ?>" placeholder="Введите фамилию для поиска по личным делам" type="text" name="surname"></p>
			</form>
			<form action="dossiers.php" method="get">
				<p><input value="<?php echo($search_INN); ?>" placeholder="Введите ИНН для поиска по личным делам" type="text" name="INN"></p>
			</form>
			<hr>
      <div class="header" style="display: inline-block;">Зарегистрированные дела</div>
			<a href="add-dossier.php" class="button" style="display: inline-block;">Добавить дело</a>

				<table border-spacing="0px">
		      <tr>
		        <th width="62px"></th><th width="150px">№ дела</th><th>Состояние</th><th>ФИО</th><th>Дата подачи документов</th><th>Форма обучения</th><th>1<sup>й</sup> приоритет</th><th>Дейстрия</th>
		      </tr>
		      <?php

						if($search_INN == "" AND $search_surname == "")
							$sql = "SELECT `dossier`.`id` AS `id_dossier`, `ac-entrants`.`id` AS `id_ac_entrants`, `dossier`.`form_education`, `dossier`.`status`, `dossier`.`educational_institution`, `ac-entrants`.`surname`, `ac-entrants`.`name`, `ac-entrants`.`patronymic`, `dossier`.`date`, `dossier`.`1_prioritet` FROM `ac-entrants` INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND `dossier`.`status` != '0' GROUP BY `dossier`.`date` DESC LIMIT $quantity OFFSET $list;";
						if($search_INN != "" AND $search_surname != "")
							$sql = "SELECT `dossier`.`id` AS `id_dossier`, `ac-entrants`.`id` AS `id_ac_entrants`, `dossier`.`form_education`, `dossier`.`status`, `dossier`.`educational_institution`, `ac-entrants`.`surname`, `ac-entrants`.`name`, `ac-entrants`.`patronymic`, `dossier`.`date`, `dossier`.`1_prioritet` FROM `ac-entrants` INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND `dossier`.`status` != '0' AND `ac-entrants`.`surname` = '$search_surname' AND `ac-entrants`.`INN` = $search_INN GROUP BY `dossier`.`date` DESC LIMIT $quantity OFFSET $list;";
						if($search_INN == "" AND $search_surname != "")
							$sql = "SELECT `dossier`.`id` AS `id_dossier`, `ac-entrants`.`id` AS `id_ac_entrants`, `dossier`.`form_education`, `dossier`.`status`, `dossier`.`educational_institution`, `ac-entrants`.`surname`, `ac-entrants`.`name`, `ac-entrants`.`patronymic`, `dossier`.`date`, `dossier`.`1_prioritet` FROM `ac-entrants` INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND `dossier`.`status` != '0' AND `ac-entrants`.`surname` = '$search_surname' GROUP BY `dossier`.`date` DESC LIMIT $quantity OFFSET $list;";

						$result = $mysqli->query($sql);
		        while ($row = $result->fetch_assoc()){
		          echo('<tr class="tr">
		            <td><div class="img" style="background-image: url(');
		          echo("$serverURL/server/AC_entrants/$row[id_ac_entrants].png");
		          echo(');"></div></td>
		            <td>');
		          echo($row['id_dossier']);
		          echo('</td>
		            <td>');
							if($row['status'] == 1)
			            $row['status_name'] = "дело открыто";
			        if($row['status'] == 2)
			            $row['status_name'] = "зачислен";
			        echo('<div class="');
			        echo("status_$row[status]");
			        echo('">');
			        echo($row['status_name']);
							echo('</div></td>
			              <td>');
		          echo("$row[surname] $row[name] $row[patronymic]");
		          echo('</td>
		                        <td>');
		          echo("$row[date]");
		          echo('</td>
		                        <td>');
		          if($row['form_education'] == 1)
		            $row['form_education_name'] = "очная";
		          if($row['form_education'] == 2)
		            $row['form_education_name'] = "заочная";
		          if($row['form_education'] == 3)
		            $row['form_education_name'] = "очно-заочная";
		          echo('<div class="');
		          echo("form-education-$row[form_education]");
		          echo('">');
		          echo("$row[form_education_name]");
		          echo('</div></td>
		                        <td>');
		          $pr = $row['1_prioritet'];
		          echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=name&box=id&id=$pr");
		          echo('</td>
		                        <td><a href="dossier.php?id=');
		          echo("$row[id_dossier]");
		          echo('" class="button">Открыть дело</a></td>
		                      </tr>');
		        }
		        $result->free();
		      ?>

		    </table>
				<?php
					echo('<div class="pages">');
					$page1 = $page + 1;
					if ($page>=1) {
						echo '<a class="button" href="' . $_SERVER['SCRIPT_NAME'] . '?page=1"><<</a> &nbsp; ';
						echo '<a class="button" href="' . $_SERVER['SCRIPT_NAME'] . '?page=' . $page . '">< </a> &nbsp; ';
					}

					$this1 = $page +  1;
					$start = $this1-$limit;
					$end = $this1+$limit;
					for ($j = 1; $j<$pages; $j++) {
						if ($j>=$start && $j<=$end) {
							if ($j==($page+1)) echo '<a class="button" href="' . $_SERVER['SCRIPT_NAME'] . '?page=' . $j . '"><b>' . $j . '</b></a> &nbsp; ';
							else echo '<a class="button" href="' . $_SERVER['SCRIPT_NAME'] . '?page=' . $j . '">' . $j . '</a> &nbsp; ';
						}
					}
					if ($j>$page && ($page+2)<$j) {
						echo '<a class="button" href="' . $_SERVER['SCRIPT_NAME'] . '?page=' . ($page+2) . '"> ></a> &nbsp; ';
						echo '<a class="button" href="' . $_SERVER['SCRIPT_NAME'] . '?page=' . ($j-1) . '">>></a> &nbsp; ';
					}
					echo('</div>');
				?>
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
