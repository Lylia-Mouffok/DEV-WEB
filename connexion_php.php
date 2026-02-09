<?php
$servername = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "my_book_shop";

$conn = mysqli_connect($servername,$dbUser,$dbPassword,$dbName);

if(!$conn){
	die("Non connecté: ".mysqli_connect_error());
}