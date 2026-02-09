<?php
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
	<link rel="stylesheet" type="text/css" href="../style/style_massyl.css">
</head>
<body>
	<?php 
		require "nav_content.php";
	?>
	<header></header>
	<main>
		<h1>Login</h1>
		<?php
			if(isset($_GET['error'])){
				if ($_GET['error']=="emptyfields") {
					echo '<p class="red">Remplissez tous les champs</p>';
				}
				elseif ($_GET['error']=="wrongpass") {
					echo '<p class="red">Mot de passe erroné</p>';
				}
				elseif ($_GET['error']=="usernotfound") {
					echo '<p class="red">Username ou Email inconnu</p>';
				}
				elseif ($_GET['error']=="unregistered") {
					echo '<p class="red">Vous devez vous connecter pour nous contacter</p>';
				}
				elseif ($_GET['error']=="unregisteredcom") {
					echo '<p class="red">Vous devez vous connecter pour commander</p>';
				}
			}
		?>
		<form action="../back(php)/login_php.php" method="POST">
			<input class="visible" type="text" name="username-mail" placeholder="Username or Email...">
			<input class="visible" type="password" name="password" placeholder="Password...">
			<button class="visible pointer" type="submit" name="submit-login">Login</button>
		</form>
		<p>Si vous n'avez pas de compte, cliquez <a href="register.php" class="souligne">ici.</a></p>
	</main>
	<footer>
		<nav>
			<a href="../index.php">Accueil</a>
			<a href="tous_les_livres.php">Tous les livres</a>
			<a href="contact.php">Contact</a>
			<a href="credits.php">Crédits</a>
		</nav>
		<p id="logo"><a href="../index.php">MyBookShop.</a></p>
	</footer>
</body>
</html>