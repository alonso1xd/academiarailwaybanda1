<?php
$host = getenv('MYSQLHOST') ?: 'localhost';
$user = getenv('MYSQLUSER') ?: 'root';
$password = getenv('MYSQLPASSWORD') ?: '';
$db = getenv('MYSQLDATABASE') ?: 'academia';
$port = getenv('MYSQLPORT') ?: 3306;

$con = mysqli_connect($host, $user, $password, $db, (int)$port);

if (!$con) {
    die("Problemas al conectar");
}

mysqli_set_charset($con, "utf8");