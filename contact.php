<?php
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Contact</title>
	<link rel="stylesheet" type="text/css" href="../style/style_massyl.css">
</head>
<body>
	<?php 
		require "nav_content.php";
	?>
	<main>
		<?php
			if(!isset($_SESSION['userId'])){
				header("Location: login.php?error=unregistered");
			}
		?>
		
		<form action="../back(php)/contact_php.php" method="POST">
			<h3>Motif</h3>
			
			<input type="radio" name="motif" id="reclamation" value="Reclamation">
			<label for="reclamation">Réclamation</label><br>
			
			<input type="radio" name="motif" id="information" value="Information">
			<label for="information">Information</label><br>
			
			<input type="radio" name="motif" id="autre" value="Autre">
			<label for="autre">Autre</label><br>
			<h3>Ecrivez-nous</h3>
			<textarea id="message" rows="10" cols="50" placeholder="Ecrivez ici..." name="msg"></textarea><br>
			<input type="submit" name="contact-btn" id="submit">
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