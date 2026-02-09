<?php
if(isset($_POST['submit-login'])){

	require "connexion_php.php";

	$usernameOrMail = $_POST['username-mail'];
	$password = $_POST['password'];

	if(empty($usernameOrMail) || empty($password)){
		header("Location: ../content(autres pages)/login.php?error=emptyfields");
		exit();
	}
	else{
		$commande ="SELECT * FROM users WHERE userName=? OR userMail=?;";
		$statement = mysqli_stmt_init($conn);
		if (!mysqli_stmt_prepare($statement,$commande)) {
			// voir si le prepared statement peut être initialisé,s'il ne marche pas:
			header("Location: ../content(autres pages)/login.php?error=stmterror");
			exit();
		}
		else{
			mysqli_stmt_bind_param($statement,"ss",$usernameOrMail,$usernameOrMail);
			mysqli_stmt_execute($statement);//executer la commande
			$output = mysqli_stmt_get_result($statement);//stocke le resultat dans $output
			if($outputArray = mysqli_fetch_assoc($output)){//si output contient effectivement quelque chose, alors ca veut dire que l'utilisateur exite, il faut alors verifier si le mdp donné matche avec celui de la bdd
				$pwdMatch = password_verify($password, $outputArray['userPwd']);
				if(!$pwdMatch){
					header("Location: ../content(autres pages)/login.php?error=wrongpass");
					exit();
				}
				elseif($pwdMatch){//bon utilisateur et bon pwd
					session_start();//creer une session pour stocker l'id et l username
					$_SESSION['userId']=$outputArray['userId'];
					$_SESSION['username']=$outputArray['userName'];
					header("Location: ../index.php?login=success");//renvoyer vers la page d'accueil
					exit();
				}
				else{
					header("Location: ../content(autres pages)/login.php?error=wrongpass");
					exit();
				}
			}
			else{
				header("Location: ../content(autres pages)/login.php?error=usernotfound");
				exit();
			}
		}
	}
}
else{
	header("Location: ../content(autres pages)/login.php");
	exit();
}