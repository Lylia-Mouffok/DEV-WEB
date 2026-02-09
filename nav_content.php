<nav id="nav1">
	<p id="logo"><a href="../index.php">MyBookShop.</a></p>
	<div>
		<?php
			if(isset($_SESSION['userId'])){
				echo '<form action="../back(php)/logout_php.php" method="POST">
				<button type="submit" name="logout-btn" class="pointer">Logout</button>
				</form>';
			}
			else{
				echo '<a href="login.php"><button class="pointer">Login</button></a>
				<a href="register.php"><button class="pointer">Register</button></a>';
			}
		?>
	</div>
</nav>
<nav id="nav2">
	<a href="panier.php"><img src="../images/cart.png"></a>
	<nav>
		<a href="../index.php">Accueil</a>
		<a href="tous_les_livres.php">Tous les livres</a>
		<a href="contact.php">Contact</a>
		<a href="credits.php">Crédits</a>
	</nav>
</nav>