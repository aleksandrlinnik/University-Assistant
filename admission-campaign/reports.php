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
?>
<!DOCTYPE html>
<html lang="<?php echo($_COOKIE['UA_AC_lang']); ?>">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/decor.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/global.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['reports']['title']); ?></title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
			<div class="header" style="display: inline-block;"><?php echo($lang['reports']['header-abiturient']); ?></div>
			<div class="block">
				<table border-spacing="0px">
		      <tr>
		        <th width="62px"></th>
						<th><?php echo($lang['reports']['table-header-name']); ?></th>
						<th width="150px"><?php echo($lang['reports']['table-header-click']); ?></th>
		      </tr>
		      <?php
						$i = 0;
						$i = $i + 1;
		        echo('<tr class="tr">
		        <td>'.$i.'</td>
						<td style="text-align: left;">'.$lang['reports']['table-abiturient-text-1'].'</td>
						<td><a class="button" target="_blank" href="print/report-debts.php">'.$lang['reports']['table-button-click'].'</a></td></tr>');
						$i = $i + 1;
						echo('<tr class="tr">
			      <td>'.$i.'</td>
						<td style="text-align: left;">'.$lang['reports']['table-abiturient-text-2'].'</td>
						<td><a class="button" target="_blank" href="print/report-dormitory.php">'.$lang['reports']['table-button-click'].'</a></td></tr>');
		      ?>
		    </table>
			</div>

      <div class="header" style="display: inline-block;"><?php echo($lang['reports']['header-jurnal']); ?></div>
			<div class="block">
				<table border-spacing="0px">
		      <tr>
						<th width="62px"></th>
						<th><?php echo($lang['reports']['table-header-name']); ?></th>
						<th width="150px"><?php echo($lang['reports']['table-header-click']); ?></th>
		      </tr>
		      <?php
						$sql = "SELECT * FROM `ac-specialties` WHERE `status` = 1 AND `educational institution` = '$educational_institution' ORDER BY `full_name`;";
						$i = 0;
						$result = $mysqli->query($sql);
		        while ($row = $result->fetch_assoc()){
							$i = $i + 1;
		          echo('<tr class="tr">
		            <td>'.$i.'</td>
								<td style="text-align: left;">'.$lang['reports']['table-jurnal-text'].' <i>'.$row['code'].' '.$row['full_name'].' ('.$lang['reports']['table-jurnal-type1'].')</i></td>
								<td><a class="button" target="_blank" href="print/report-specialties.php?id='.$row['id'].'&formed=1">'.$lang['reports']['table-button-click'].'</a></td></tr>');
							$i = $i + 1;
							echo('<tr class="tr">
			          <td>'.$i.'</td>
								<td style="text-align: left;">'.$lang['reports']['table-jurnal-text'].' <i>'.$row['code'].' '.$row['full_name'].' ('.$lang['reports']['table-jurnal-type2'].')</i></td>
								<td><a class="button" target="_blank" href="print/report-specialties.php?id='.$row['id'].'&formed=2">'.$lang['reports']['table-button-click'].'</a></td></tr>');
							$i = $i + 1;
							echo('<tr class="tr">
				        <td>'.$i.'</td>
								<td style="text-align: left;">'.$lang['reports']['table-jurnal-text'].' <i>'.$row['code'].' '.$row['full_name'].' ('.$lang['reports']['table-jurnal-type3'].')</i></td>
								<td><a class="button" target="_blank" href="print/report-specialties.php?id='.$row['id'].'&formed=3">'.$lang['reports']['table-button-click'].'</a></td></tr>');
		        }
		        $result->free();
		      ?>
		    </table>
			</div>

			<div class="header" style="display: inline-block;"><?php echo($lang['reports']['header-lgoti']); ?></div>
			<div class="block">
				<table border-spacing="0px">
		      <tr>
						<th width="62px"></th>
						<th><?php echo($lang['reports']['table-header-name']); ?></th>
						<th width="150px"><?php echo($lang['reports']['table-header-click']); ?></th>
		      </tr>
		      <?php
						$sql = "SELECT * FROM `lgoti` WHERE `status` = 1 ORDER BY `name`;";
						$i = 0;
						$result = $mysqli->query($sql);
		        while ($row = $result->fetch_assoc()){
							$i = $i + 1;
		          echo('<tr class="tr">
		            <td>'.$i.'</td>
								<td style="text-align: left;">'.$lang['reports']['table-lgoti-text'].' <i>'.$row['name'].'</i></td>
								<td><a class="button" target="_blank" href="print/report-lgotis.php?id='.$row['id'].'">'.$lang['reports']['table-button-click'].'</a></td></tr>');
							}
		        $result->free();
		      ?>
		    </table>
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
