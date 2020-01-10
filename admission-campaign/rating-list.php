<?php
require_once 'scripts/bd.php';

$search_id = $_GET['id'];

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

$budgetary_place = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=budgetary_place&box=id&id=$search_id");
?>
<!DOCTYPE html>
<html lang="<?php echo($_COOKIE['UA_AC_lang']); ?>">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/restart.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/decor.css">
    <link rel="stylesheet" href="css/<?php echo("style$style");  ?>/global.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title><?php echo($lang['rating-list']['title']); ?></title>
  </head>
  <body>
    <?php
			require_once 'modules/global-top_bar.php';
			require_once 'modules/global-left_bar.php';
		?>
    <body-content>
			<div class="header"><?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=code&box=id&id=$search_id"); ?> <?php echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=full_name&box=id&id=$search_id"); ?></div>
			<div class="header"><?php echo($lang['rating-list']['header-1']); ?></div>
			<div class="block">
				<table border-spacing="0px">
		      <tr>
						<th width="62px"></th>
						<th><?php echo($lang['rating-list']['table-name']); ?></th>
						<th><?php echo($lang['rating-list']['table-sr_obr']); ?></th>
						<th><?php echo($lang['rating-list']['table-rus']); ?></th>
						<th><?php echo($lang['rating-list']['table-prof']); ?></th>
						<th><?php echo($lang['rating-list']['table-dop']); ?></th>
						<th><?php echo($lang['rating-list']['table-sum']); ?></th>
						<th><?php echo($lang['rating-list']['table-click']); ?></th>
		      </tr>
		      <?php
						$sql = "SELECT
							`dossier`.`id` AS `id_dossier`,
							`ac-entrants`.`id` AS `id_ac_entrants`,
							/*Информация об абитуриенте*/
							`ac-entrants`.`surname`,
							`ac-entrants`.`name`,
							`ac-entrants`.`patronymic`,
							`dossier`.`educational_institution`,
							/*Специальности*/
							`dossier`.`status`,
							`dossier`.`enrolled`,
							`dossier`.`1_prioritet`,
							/*Форма обучения*/
							`dossier`.`form_education`,
							`dossier`.`if_education`,
							/*Баллы*/
							`dossier`.`rus_5`,
							`dossier`.`rus_100`,
							`dossier`.`profilesleson_name`,
							`dossier`.`profilesleson_5`,
							`dossier`.`profilesleson_100`,
							`dossier`.`dop_bal`,
							`dossier`.`sr_obr_5`,
							`dossier`.`sr_obr_100`,
							`dossier`.`sum_ball`,
							/*Льготы*/
							`dossier`.`lgoti`,
							`lgoti`.`name` AS `lgotiname`,
							`lgoti`.`type` AS `lgotitype`
						FROM `ac-entrants`
						INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = '$educational_institution' AND  `dossier`.`1_prioritet` = '$search_id' AND `dossier`.`if_education` = '1'
						INNER JOIN `lgoti` ON `dossier`.`lgoti` = `lgoti`.`id`  AND (`dossier`.`lgoti` = '1' OR `lgoti`.`type` = '2')

						ORDER BY `dossier`.`sum_ball` DESC;";
						$i = 0;
						$result = $mysqli->query($sql);
		        while ($row = $result->fetch_assoc()){
							$i = $i + 1;
		          echo('<tr class="tr">
		            <td>'.$i.'</td>
								<td style="text-align: left;">'.$row['surname'].' '.$row['name'].' '.$row['patronymic'].'</i></td>
								<td>'.$row['sr_obr_5'].'/'.$row['sr_obr_100'].'</i></td>
								<td>'.$row['rus_5'].'/'.$row['rus_100'].'</i></td>
								<td>'.$row['profilesleson_5'].'/'.$row['profilesleson_100'].'</i></td>
								<td>'.$row['dop_bal'].'</i></td>
								<td><b>'.$row['sum_ball'].'</b></i></td>
								<td width="150px"><a class="button" href="dossier.php?id='.$row['id_dossier'].'">'.$lang['rating-list']['click'].'</a></td></tr>');

							$load_info = file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=budgetary-place&box=id&id=$search_id");
							if($i == $budgetary_place)
								echo('<tr style="background: red; color: #fff; padding: 2px;"><td colspan="8">'.$lang['rating-list']['no'].'</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
							}
						$result->free();
		      ?>
		    </table>
			</div>
			<div class="header"><?php echo($lang['rating-list']['header-2']); ?></div>
			<div class="block">
				<table border-spacing="0px">
		      <tr>
						<th width="62px"></th>
						<th><?php echo($lang['rating-list']['table-name']); ?></th>
						<th><?php echo($lang['rating-list']['table-sr_obr']); ?></th>
						<th><?php echo($lang['rating-list']['table-rus']); ?></th>
						<th><?php echo($lang['rating-list']['table-prof']); ?></th>
						<th><?php echo($lang['rating-list']['table-dop']); ?></th>
						<th><?php echo($lang['rating-list']['table-sum']); ?></th>
						<th><?php echo($lang['rating-list']['table-click']); ?></th>
		      </tr>
		      <?php
						$sql = "SELECT
							`dossier`.`id` AS `id_dossier`,
							`ac-entrants`.`id` AS `id_ac_entrants`,
							/*Информация об абитуриенте*/
							`ac-entrants`.`surname`,
							`ac-entrants`.`name`,
							`ac-entrants`.`patronymic`,
							`dossier`.`educational_institution`,
							/*Специальности*/
							`dossier`.`status`,
							`dossier`.`enrolled`,
							`dossier`.`1_prioritet`,
							/*Форма обучения*/
							`dossier`.`form_education`,
							`dossier`.`if_education`,
							/*Баллы*/
							`dossier`.`rus_5`,
							`dossier`.`rus_100`,
							`dossier`.`profilesleson_name`,
							`dossier`.`profilesleson_5`,
							`dossier`.`profilesleson_100`,
							`dossier`.`dop_bal`,
							`dossier`.`sr_obr_5`,
							`dossier`.`sr_obr_100`,
							`dossier`.`sum_ball`,
							/*Льготы*/
							`dossier`.`lgoti`,
							`lgoti`.`name` AS `lgotiname`,
							`lgoti`.`type` AS `lgotitype`
						FROM `ac-entrants`
						INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = '$educational_institution' AND  `dossier`.`1_prioritet` = '$search_id' AND `dossier`.`if_education` = '1'
						INNER JOIN `lgoti` ON `dossier`.`lgoti` = `lgoti`.`id`  AND (`lgoti`.`type` = '1')

						ORDER BY `dossier`.`sum_ball` DESC;";
						$i = 0;
						$result = $mysqli->query($sql);
		        while ($row = $result->fetch_assoc()){
							$i = $i + 1;
		          echo('<tr class="tr">
		            <td>'.$i.'</td>
								<td style="text-align: left;">'.$row['surname'].' '.$row['name'].' '.$row['patronymic'].'</i></td>
								<td>'.$row['sr_obr_5'].'/'.$row['sr_obr_100'].'</i></td>
								<td>'.$row['rus_5'].'/'.$row['rus_100'].'</i></td>
								<td>'.$row['profilesleson_5'].'/'.$row['profilesleson_100'].'</i></td>
								<td>'.$row['dop_bal'].'</i></td>
								<td><b>'.$row['sum_ball'].'</b></i></td>
								<td width="150px"><a class="button" href="dossier.php?id='.$row['id_dossier'].'">'.$lang['rating-list']['click'].'</a></td></tr>');
							if(false)
								echo('<tr style="background: red; color: #fff; padding: 2px;"><td colspan="8">'.$lang['rating-list']['no'].'</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
							}
						$result->free();
		      ?>
		    </table>
			</div>
			<?php require_once 'modules/global-footer.php'; ?>
    </body-content>
    <div id="hellopreloader"><div id="hellopreloader_preload"></div></div>
    <script type="text/javascript">var hellopreloader = document.getElementById("hellopreloader_preload");function fadeOutnojquery(el){el.style.opacity = 1;var interhellopreloader = setInterval(function(){el.style.opacity = el.style.opacity - 0.05;if (el.style.opacity <=0.05){ clearInterval(interhellopreloader);hellopreloader.style.display = "none";}},16);}window.onload = function(){setTimeout(function(){fadeOutnojquery(hellopreloader);},0);};</script>
  </body>
</html>
