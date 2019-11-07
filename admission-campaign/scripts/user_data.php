<?php
require_once 'bd.php';

$id = $_GET['id'];
$token = $_GET['token'];
$data = $_GET['data'];

// Соединяемся, выбираем базу данных
$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
	echo "error-server";
	exit;
}

$mysqli->set_charset("utf8");

if($data == "password"){
	echo "error-server";
	exit;
}

// Выполняем SQL-запрос
$sql = "SELECT `$data` FROM users WHERE id='$id' AND token='$token' AND status='1'";
if(!$result = $mysqli->query($sql)){
	echo "error-server";
	exit;
}
if ($result->num_rows === 0) {
	echo ("error-user");
	exit;
}

$row = $result->fetch_assoc();

$row[$data] = htmlspecialchars($row[$data], ENT_QUOTES);
echo ($row[$data]);

$result->free();
$mysqli->close();
?>
