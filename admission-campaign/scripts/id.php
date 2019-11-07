<?php
require_once 'bd.php';

$login = $_GET['login'];

// Соединяемся, выбираем базу данных
$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
	echo "error-server";
	exit;
}

$mysqli->set_charset("utf8");

// Выполняем SQL-запрос
$sql = "SELECT `id` FROM `users` WHERE `login`='$login'";
if(!$result = $mysqli->query($sql)){
	echo "error-server";
	exit;
}

if ($result->num_rows === 0) {
	echo "error-user";
	exit;
}
$row = $result->fetch_assoc();
echo ($row['id']);
$result->free();
$mysqli->close();
?>