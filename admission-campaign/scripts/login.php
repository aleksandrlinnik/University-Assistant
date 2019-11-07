<?php
require_once 'bd.php';

$id = $_GET['id'];
$Password = $_GET['Password'];
$ip = $_GET['ip'];

if($ip == "") $ip = $_SERVER["REMOTE_ADDR"];

/*if(file_get_contents("$serverURL/api/IP_blocked.php?ip=$ip&data=blocked") == "1"){
	echo "blocked_user";
	exit;
}*/

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
	echo "error-server";
	exit;
}

$mysqli->set_charset("utf8");

// Выполняем SQL-запрос
$sql = "SELECT password, token  FROM users WHERE id='$id'";
if(!$result = $mysqli->query($sql)){
	echo "error-server";
	exit;
}
if ($result->num_rows === 0) {
	echo "error-user";
	exit;
}
$row = $result->fetch_assoc();
if($row['password'] == $Password){
	echo($row['token']);
}else{
	echo("error-user");
}
$result->free();
$mysqli->close();
?>
