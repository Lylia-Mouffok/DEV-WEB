<nav id="nav1">
	<p id="logo"><a href="index.php">MyBookShop.</a></p>
	<div>
		<?php
			if(isset($_SESSION['userId'])){
				echo '<form action="../back(php)/logout_php.php" method="POST" class="pointer">
				<button type="submit" name="logout-btn" class="pointer">Logout</button>
				</form>';
			}
			else{
				echo '<a href="content(autres pages)/login.php"><button class="pointer">Login</button></a>
				<a href="content(autres pages)/register.php""><button class="pointer">Register</button></a>';
			}
		?>
	</div>
</nav>
<nav id="nav2">
	<a href="content(autres pages)/panier.php"><img src="images/cart.png"></a>
	<nav>
		<a href="index.php">Accueil</a>
		<a href="content(autres pages)/tous_les_livres.php">Tous les livres</a>
		<a href="content(autres pages)/contact.php">Contact</a>
		<a href="content(autres pages)/credits.php">Crédits</a>
	</nav>
</nav>