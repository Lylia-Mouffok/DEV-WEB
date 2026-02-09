<?php
	session_start();
	if(isset($_POST['contact-btn'])){

	require "connexion_php.php";
	$motif = $_POST['motif'];
	$msg = $_POST['msg'];
	$userId = $_SESSION['userId'];

	$commande ="INSERT INTO posts (postMotif,postMsg,userId) values
	(?,?,?);";
	$statement = mysqli_stmt_init($conn);
	if (mysqli_stmt_prepare($statement,$commande)) {
		mysqli_stmt_bind_param($statement,"ssi",$motif,$msg,$userId);
		mysqli_stmt_execute($statement);
	}
	header("Location: ../index.php");
}
else{
	header("Location: ../index.php");
	exit();
}
