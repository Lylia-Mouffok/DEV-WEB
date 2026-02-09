<?php
session_start();
if (isset($_POST['cat-btn'])) {
	require "connexion_php.php";
	if (isset($_GET['cat'])) {
		if($_GET['cat']=="aventure") {
			$commande = "SELECT * FROM books where bookGenre = ?;";/*commande sql*/
			$statement = mysqli_stmt_init($conn);
			if (mysqli_stmt_prepare($statement,$commande)) {
				mysqli_stmt_bind_param($statement,"s","Aventure");
				mysqli_stmt_execute($statement);
				$books = mysqli_stmt_get_result($statement);//[]
				header("Location: ../tous_les_livres.php?cat=aventure");
				exit();
			}
		}
		elseif ($_GET['cat']=="enfants") {
			$commande = "SELECT * FROM books where bookGenre = ?;";/*commande sql*/
			$statement = mysqli_stmt_init($conn);
			if (mysqli_stmt_prepare($statement,$commande)) {
				mysqli_stmt_bind_param($statement,"s","Enfants");
				mysqli_stmt_execute($statement);
				$books = mysqli_stmt_get_result($statement);//[]
				header("Location: ../tous_les_livres.php?cat=enfants");
				exit();
			}
		}
		elseif ($_GET['cat']=="poesie") {
			$commande = "SELECT * FROM books where bookGenre = ?;";/*commande sql*/
			$statement = mysqli_stmt_init($conn);
			if (mysqli_stmt_prepare($statement,$commande)) {
				mysqli_stmt_bind_param($statement,"s","Poésie");
				mysqli_stmt_execute($statement);
				$books = mysqli_stmt_get_result($statement);//[]
				header("Location: ../tous_les_livres.php?cat=poesie");
				exit();
			}
		}
		elseif ($_GET['cat']=="fantaisie") {
			$commande = "SELECT * FROM books where bookGenre = ?;";/*commande sql*/
			$statement = mysqli_stmt_init($conn);
			if (mysqli_stmt_prepare($statement,$commande)) {
				mysqli_stmt_bind_param($statement,"s","Fantaisie");
				mysqli_stmt_execute($statement);
				$books = mysqli_stmt_get_result($statement);//[]
				header("Location: ../tous_les_livres.php?cat=fantaisie");
				exit();
			}
		}
	}
	else{
		$commande = "SELECT * FROM books ;";/*commande sql*/
		$statement = mysqli_stmt_init($conn);
		if (mysqli_stmt_prepare($statement,$commande)) {
			mysqli_stmt_execute($statement);
			$books = mysqli_stmt_get_result($statement);//[]
			header("Location: ../tous_les_livres.php");
			exit();
		}
	}
}
else{
	header("Location: ../content(autres pages)/tous_les_livres.php");
}