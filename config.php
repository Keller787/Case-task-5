<?php
$host = 'doguyomayas.beget.app';
$dbname = 'task3_db';
$user = 'task3_db';
$pass = 'fA4HtOft0&17';

$link = mysqli_connect($host, $user, $pass, $dbname);

if (!$link) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}

mysqli_set_charset($link, "utf8");

session_start();
?>