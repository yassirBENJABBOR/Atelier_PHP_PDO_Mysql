<?php 


$host ='localhost';
$port = '3307';
$dbname = 'atelier' ;
$user = 'root';
$pass = "";


$pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",$user,$pass);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


?>