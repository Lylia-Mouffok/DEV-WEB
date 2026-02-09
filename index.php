<?php
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MyBookShop | Votre Librairie en ligne</title>
	<link rel="stylesheet" type="text/css" href="style/style_massyl.css">
	<script defer src="javascript/script.js"></script>
</head>
<body>
	<header class="index">
		<?php 
			require "content(autres pages)/nav_index.php";
		?>
		<div class="slider">
			<img class="pointer left" src="images/fleche-fine-contour-vers-la-gauche.png">
			<div class="active slide">
				<p>Une histoire pleine de rebondissements!</p>
				<img class="img-livre" src="images/images_livres/au_dela_des_royaumes.jpg">
			</div>
			<div class="slide">
				<p>Un classique à ne pas râter</p>
				<img class="img-livre" src="images/images_livres/harry_potter_a_l_ecole_des_sorciers.jpg">
			</div>
			<div class="slide">
				<p>Idéal pour les esprits jeunes et aventureux</p>
				<img class="img-livre" src="images/images_livres/les_cinq_contre_le_masque_noir.jpg">
			</div>
			<div class="slide">
				<p>Un chef-d'oeuvre de poésie</p>
				<img class="img-livre" src="images/images_livres/jusqua_l_aube.png">
			</div>
			<img class="pointer right" src="images/fleche-droite.png">
		</div>
	</header>
	<div class="index-cat">
			<h2>Nos Catégories</h2>
			<div class="cat-boxes">
				<a href="content(autres pages)/tous_les_livres.php?cat=aventure"><div class="cat-box">
					<p>Aventure</p>
					<img src="images/aventure.jpg" alt="femme avec un sac à dos se baladant dans une valée">
				</div></a>
				<a href="content(autres pages)/tous_les_livres.php?cat=fantaisie"> <div class="cat-box">
					<p>Fantaisie</p>
					<img src="images/fantaisie.jpg" alt="chateau au milieu d'un lac">
				</div></a>
				<a href="content(autres pages)/tous_les_livres.php?cat=enfants"> <div class="cat-box">
					<p>Enfants</p>
					<img src="images/enfant.jpg" alt="enfant">
				</div></a>
				<a href="content(autres pages)/tous_les_livres.php?cat=poesie"> <div class="cat-box">
					<p>Poésie</p>
					<img src="images/poesie.jpg" alt="stylo à plume sur un carnet">
				</div></a>
			</div>
		</div>
		<div class="livres-pref">
			<h2>Vos livres préférés sont chez nous !</h2>
			<img src="images/femm_qui_lit.jpg" alt="femme qui lit">
		</div>
	<footer>
		<nav>
			<a href="index.php">Accueil</a>
			<a href="content(autres pages)/tous_les_livres.php">Tous les livres</a>
			<a href="content(autres pages)/contact.php">Contact</a>
			<a href="content(autres pages)/credits.php">Crédits</a>
		</nav>
		<p id="logo"><a href="index.php">MyBookShop.</a></p>
	</footer>
</body>
</html>