<?php
if(isset($_POST['submit-register'])){

	require "connexion_php.php";

	$username = $_POST['username'];
	$mail = $_POST['usermail'];
	$password = $_POST['password'];
	$passwordRep = $_POST['password-rep'];

	if(empty($username) || empty($mail) || empty($password) || empty($passwordRep)){/*si un des champs est vide*/
		header("Location: ../content(autres pages)/register.php?error=emptyfields&uname=".$username."&mail=".$mail);
		exit();
	}
	elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL) && !preg_match("/^[a-zA-A0-9]*$/", $username)) {/*voir si l email et l username sont valides*/
		header("Location: ../content(autres pages)/register.php?error=invalidmailuname");
		exit();
	}
	elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {/*voir si l'email est valide*/
		header("Location: ../content(autres pages)/register.php?error=invalidmail&uname=".$username);
		exit();
	}
	elseif (!preg_match("/^[a-zA-A0-9]*$/", $username)) {/*voir si l'username est valide*/
		header("Location: ../content(autres pages)/register.php?error=invalidname&mail=".$mail);
		exit();
	}
	elseif ($password !== $passwordRep) {/*si password != passwordRep*/
		header("Location: ../content(autres pages)/register.php?error=diffpasswords&uname=".$username."&mail=".$mail);
		exit();
	}
	else{
		/*verifier si l username existe deja dans la bdd*/
		$commande = "SELECT userName from users where userName=?;";/*commande sql*/
		$statement = mysqli_stmt_init($conn);/*initialiser le prepared statement*/
		if (!mysqli_stmt_prepare($statement,$commande)) {
			// voir si le prepared statement peut être iniialisé
			header("Location: ../content(autres pages)/register.php?error=stmterror");
			exit();
		}
		else{
			//sinon, ca marche donc on stocke dans la bdd
			mysqli_stmt_bind_param($statement,"s",$username);
			mysqli_stmt_execute($statement);//executer la commande
			mysqli_stmt_store_result($statement);//stocke le resultat de la commande dans $statement
			if(mysqli_stmt_num_rows($statement)>0){//si on a plus de 0 correspondances
				header("Location: ../content(autres pages)/register.php?error=unametaken&mail=".$mail);
				exit();
			}
			else{
				$commande = "INSERT INTO users (userName,userMail,userPwd) values (?,?,?);";
				$statement = mysqli_stmt_init($conn);
				if (!mysqli_stmt_prepare($statement,$commande)) {
					// voir si le prepared statement peut être iniialisé
					header("Location: ../content(autres pages)/register.php?error=stmterror");
					exit();
				}
				else{
					mysqli_stmt_bind_param($statement,"sss",$username,$mail,password_hash($password, PASSWORD_DEFAULT));//on a en plus hashé le mot de passe
					mysqli_stmt_execute($statement);
					header("Location: ../content(autres pages)/register.php?register=success");
					exit();
				}
			}
		}
	}
	mysqli_stmt_close($statement);
	mysqli_close($conn);//fermer la connexion
}
else{
	header("Location: ../content(autres pages)/register.php");
	exit();
}
