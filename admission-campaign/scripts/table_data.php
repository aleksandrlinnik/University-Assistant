<?php
require_once 'bd.php';

$table = $_GET['table'];
$id = $_GET['id'];
$data = $_GET['data'];
$box = $_GET['box'];

// Соединяемся, выбираем базу данных
$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
	echo "<font color=red><i>Возникла ошибка сервера</i></font>";
	exit;
}
$mysqli->set_charset("utf8");
$sql = "SELECT $data FROM `$table` WHERE $box='$id'";
if(!$result = $mysqli->query($sql)){
	echo "<font color=red><i>Возникла ошибка сервера</i></font>";
	exit;
}
if ($result->num_rows === 0) {
	echo "<font color=red><i>Не найдено</i></font>";
	exit;
}
$row = $result->fetch_assoc();
echo ($row[$data]);
$result->free();
$mysqli->close();
?>
