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

$quantity=10;//записей на стиранице
$limit=2;//Ограничиваем количество ссылок, которые будут выводиться перед и после текущей страницы
if(!is_numeric($page)) $page=1;
if ($page<1) $page=1;
$result2 = $mysqli->query("SELECT `id`, `status`, `added`, `date`, `INN`, `surname`, `name`, `patronymic` FROM `ac-entrants` WHERE `status`='0' OR `status`='1' GROUP BY `added` DESC");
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
<html lang="<?php echo($_COOKIE['UA_AC_lang']); ?>">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/decor.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/global.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/dossiers.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['entrants']['title']); ?></title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
			<div class="header"><?php echo($lang['entrants']['header_search']); ?></div>
			<div class="block">
				<form action="entrants.php" method="get">
					<p><input value="<?php echo($search_surname); ?>" placeholder="<?php echo($lang['entrants']['header_search_box_surname']); ?>" type="text" name="surname"></p>
				</form>
				<form action="entrants.php" method="get">
					<p><input value="<?php echo($search_INN); ?>" placeholder="<?php echo($lang['entrants']['header_search_box_INN']); ?>" type="text" name="INN"></p>
				</form>
			</div>
      <div class="header" style="display: inline-block;"><?php echo($lang['entrants']['header_entrants']); ?></div>
			<a href="add-entrant.php" class="button" style="display: inline-block;"><?php echo($lang['entrants']['header_entrants_add']); ?></a>
			<div class="block">
				<table border-spacing="0px">
		      <tr>
		        <th width="62px"></th>
						<th><?php echo($lang['entrants']['header_entrants_name']); ?></th>
						<th><?php echo($lang['entrants']['header_entrants_date']); ?></th>
						<th><?php echo($lang['entrants']['header_entrants_inn']); ?></th>
						<th><?php echo($lang['entrants']['header_entrants_added']); ?></th>
						<th><?php echo($lang['entrants']['header_entrants_status']); ?></th>
						<th><?php echo($lang['entrants']['header_entrants_click']); ?></th>
		      </tr>
		      <?php

						if($search_INN == "" AND $search_surname == "")
							$sql = "SELECT `id`, `status`, `added`, `date`, `INN`, `surname`, `name`, `patronymic` FROM `ac-entrants` WHERE `status`!='2' GROUP BY `added` DESC LIMIT $quantity OFFSET $list;";
						if($search_INN != "" AND $search_surname == "")
							$sql = "SELECT `id`, `status`, `added`, `date`, `INN`, `surname`, `name`, `patronymic` FROM `ac-entrants` WHERE `status`!='2' AND `INN` = '$search_INN' GROUP BY `added` DESC LIMIT $quantity OFFSET $list;";
						if($search_INN == "" AND $search_surname != "")
							$sql = "SELECT `id`, `status`, `added`, `date`, `INN`, `surname`, `name`, `patronymic` FROM `ac-entrants` WHERE `status`!='2' AND `surname` = '$search_surname' GROUP BY `added` DESC LIMIT $quantity OFFSET $list;";

						$result = $mysqli->query($sql);
						while ($row = $result->fetch_assoc()){
		          echo('<tr class="tr">
		            <td><div class="img" style="background-image: url(');
		          echo("$serverURL/server/AC_entrants/$row[id].png");
		          echo(');"></div></td>
		            <td>');
		          echo("$row[surname] $row[name] $row[patronymic]");
		          echo('</td>
		                        <td>');
							echo("$row[date]");
							echo('</td>
		                        <td>');
							echo("$row[INN]");
							echo('</td>
									          <td>');
		          echo("$row[added]");
							echo('</td>
		                        <td>');
							if($row['status'] == 1)
								$row['status_name'] = $lang['entrants']['header_entrants_status_1'];
							if($row['status'] == 0)
								$row['status_name'] = $lang['entrants']['header_entrants_status_0'];
							echo('<div class="');
			        echo("form-education-$row[status]");
			        echo('">');
			        echo("$row[status_name]");
			        echo('</div></td>
		                        <td><a href="entrant.php?id=');
		          echo("$row[id]");
		          echo('" class="button">'.$lang['entrants']['header_entrants_open'].'</a></td>
		                                    </tr>');
		        }
		        $result->free();
		      ?>

		    </table>
			</div>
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
      <?php require_once 'modules/global-footer.php'; ?>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
    <?php
      $mysqli->close();
    ?>
  </body>
</html>
