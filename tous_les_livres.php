<?php
	session_start();
	require "../back(php)/connexion_php.php";
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Livres</title>
	<link rel="stylesheet" type="text/css" href="../style/style_massyl.css">
</head>
<body>
	<?php 
		require "nav_content.php";
		
		if (isset($_GET['cat'])) {
			if($_GET['cat']=="aventure") {
				$commande = "SELECT * FROM books where bookGenre = ?;";
				$statement = mysqli_stmt_init($conn);
				$genre ="Aventure";
				if (mysqli_stmt_prepare($statement,$commande)) {
					mysqli_stmt_bind_param($statement,"s",$genre);
					mysqli_stmt_execute($statement);
					$books = mysqli_stmt_get_result($statement);//[]
					
				}
			}
			elseif ($_GET['cat']=="enfants") {
				$commande = "SELECT * FROM books where bookGenre = ?;";
				$statement = mysqli_stmt_init($conn);
				$genre ="Enfants";
				if (mysqli_stmt_prepare($statement,$commande)) {
					mysqli_stmt_bind_param($statement,"s",$genre);
					mysqli_stmt_execute($statement);
					$books = mysqli_stmt_get_result($statement);//[]
					
				}}
			elseif ($_GET['cat']=="poesie") {
				$commande = "SELECT * FROM books where bookGenre = ?;";
				$statement = mysqli_stmt_init($conn);
				$genre ="Poésie";
				if (mysqli_stmt_prepare($statement,$commande)) {
					mysqli_stmt_bind_param($statement,"s",$genre);
					mysqli_stmt_execute($statement);
					$books = mysqli_stmt_get_result($statement);//[]
					
				}}
			elseif ($_GET['cat']=="fantaisie") {
				$commande = "SELECT * FROM books where bookGenre = ?;";
				$statement = mysqli_stmt_init($conn);
				$genre ="Fantaisie";
				if (mysqli_stmt_prepare($statement,$commande)) {
					mysqli_stmt_bind_param($statement,"s",$genre);
					mysqli_stmt_execute($statement);
					$books = mysqli_stmt_get_result($statement);//[]
					
				}}
		}
		else{
			$commande = "SELECT * FROM books ;";
			$statement = mysqli_stmt_init($conn);
			if (mysqli_stmt_prepare($statement,$commande)) {
				mysqli_stmt_execute($statement);
				$books = mysqli_stmt_get_result($statement);//[]
			}}
			?>
		
	<main>
		<section id="cat-et-livres">
			<section id="categories">
				<ul>
					<li><a href="tous_les_livres.php">Tous les livres</a></li>
				</ul>
				<h3>Catégories</h3>
				<ul>
					<li><a href="tous_les_livres.php?cat=aventure">Aventure</a></li>
					<li><a href="tous_les_livres.php?cat=enfants">Enfants</a></li>
					<li><a href="tous_les_livres.php?cat=poesie">Poésie</a></li>
					<li><a href="tous_les_livres.php?cat=fantaisie">Fantaisie</a></li>
				</ul>
			</section>
			<div class="livres">
					<?php $i=0; ?>
					<?php while($row = mysqli_fetch_assoc($books)){?>
					<div id="livre" style="float: left;">
						<a href="infos_livre.php?bookid=<?php echo $row['bookId']?>"><img src=" <?php echo $row['bookImg'] ?>"></a>
						<p><?php echo $row['bookTitle'] ?></p>
						<p><?php echo $row['bookPrice'] ?> DA</p>
						<form method="POST" action="panier.php">
							<input type="hidden" name="bookId" value="<?php echo $row['bookId']?>">
							<input type="hidden" name="bookImg" value="<?php echo $row['bookImg']?>">
							<input type="hidden" name="bookTitle" value="<?php echo $row['bookTitle']?>">
							<input type="hidden" name="bookPrice" value="<?php echo $row['bookPrice']?>">
							<input type="number" name="bookQte" value="1" min="1" class="edit">
							<button type="submit" name="add_cart">Ajouter au panier</button>
						</form>
					</div>
					
					<?php 
					$i++;
					if($i%3 == 0){
						echo '<div style="clear: left;"></div>';
					}
					} ?>
			</div>
					
			
		</section>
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