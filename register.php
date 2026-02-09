<?php
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register</title>
	<link rel="stylesheet" type="text/css" href="../style/style_massyl.css">
</head>
<body>
	<?php 
		require "nav_content.php";
	?>
	<main>
		<h1>Register</h1>
		<?php
			if(isset($_GET['error'])){
				if ($_GET['error']=="emptyfields") {
					echo '<p class="red">Remplissez tous les champs</p>';
				}
				elseif ($_GET['error']=="invalidmailuname") {
					echo '<p class="red">Username et Email invalides</p>';
				}
				elseif ($_GET['error']=="invalidmail") {
					echo '<p class="red">Email invalide</p>';
				}
				elseif ($_GET['error']=="invalidname") {
					echo '<p class="red">Username invalide</p>';
				}
				elseif ($_GET['error']=="diffpasswords") {
					echo '<p class="red">Mot de passe erroné</p>';
				}
				elseif ($_GET['error']=="unametaken") {
					echo '<p class="red">Changez de Username</p>';
				}
			}
			elseif (isset($_GET['register'])) {
				if ($_GET['register'] == "success") {
				echo '<p class="green">Création de compte avec succès</p>' ;
				}
			}

		?>
		<form action="../back(php)/register_php.php" method="POST">
			
			<?php
				if (isset($_GET['uname'])) {
					echo '<input class="visible" type="text" name="username" placeholder="Username..."value="'.$_GET["uname"].'">';
				}
				else{
					echo '<input class="visible" type="text" name="username" placeholder="Username...">';
				}
			?>
			<?php
				if (isset($_GET['mail'])) {
					echo '<input class="visible" type="text" name="usermail" placeholder="Email..."  value="'.$_GET["mail"].'">';
				}
				else{
					echo '<input class="visible" type="text" name="usermail" placeholder="Email...">';
				}
			?>
			<input class="visible" type="password" name="password" placeholder="Password...">
			<input class="visible" type="password" name="password-rep" placeholder="Repeat password...">
			<button type="submit" name="submit-register" class="pointer">Register</button>
		</form>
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