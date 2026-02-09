<?php
session_start();
if (isset($_POST['commande-btn'])) {
	if (isset($_SESSION['userId'])) {
		require "connexion_php.php";

		foreach ($_SESSION['cart'] as $key => $value) {
			date_default_timezone_set("Africa/Algiers");
			$date = date('Y-m-d h:i:s');
			$commande = "INSERT  INTO cart (bookId,userId,cartDate,cartQte) values (?,?,?,?);";/*commande sql*/
			$statement = mysqli_stmt_init($conn);
			if (mysqli_stmt_prepare($statement,$commande)) {
				mysqli_stmt_bind_param($statement,"iisi",$value['bookId'],$_SESSION['userId'],$date,$value['bookQte']);
				mysqli_stmt_execute($statement);
			}
			unset($_SESSION['cart'][$value['bookId']]);//supprimer la session
		}
		header("Location: ../content(autres pages)/panier.php?purchased");
		exit();
	}
	else{
		header('Location: ../content(autres pages)/login.php?error=unregisteredcom');
		exit();
	}




}
else{
	header("Location: ../content(autres pages)/panier.php");
	exit();
}