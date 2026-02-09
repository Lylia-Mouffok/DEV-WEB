<?php
	session_start();
	if(isset($_GET['bookid'])){
		require "../back(php)/connexion_php.php";
		$bookId = $_GET['bookid'];
		$commande ="SELECT * FROM books WHERE bookId=?";
		$statement = mysqli_stmt_init($conn);
		if(mysqli_stmt_prepare($statement,$commande)){
			mysqli_stmt_bind_param($statement,"i",$bookId);
			mysqli_stmt_execute($statement);//executer la commande
			$bookInfos = mysqli_stmt_get_result($statement);//stocke le resultat dans $bookInfos
		}
		else{
			header("Location: ../index.php");
			exit();
		}
	}
	else{
		header("Location: ../index.php");
		exit();
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php while($row = mysqli_fetch_assoc($bookInfos)){echo $row['bookTitle'];}?></title>
	<link rel="stylesheet" type="text/css" href="../style/style_massyl.css">
</head>
<body>
	<?php 
		require "nav_content.php";
	?>
	<header></header>
	<main>
		<article class="infos-box">

			<?php 
			mysqli_stmt_execute($statement);//executer la commande
			$bookInfos = mysqli_stmt_get_result($statement);//stocke le resultat dans $bookInfos
			while($row = mysqli_fetch_assoc($bookInfos)){?>

			<img src="<?php echo $row['bookImg']?>">
			<section>
				<h1><?php echo $row['bookTitle']?></h1>
				<p><span class="attribut">Catégorie</span><?php echo $row['bookGenre']?></p>
				<p><span class="attribut">Auteur(s)</span><?php echo $row['bookAuthor']?></p>
				<p><span class="attribut">Editeur</span><?php echo $row['bookEdition']?></p>
				<p><span class="attribut">Date de publication</span><?php echo $row['bookPubDate']?></p>
				<p><span class="attribut">Description</span><?php echo $row['bookDes']?></p>
				<p><span class="attribut">Prix</span><?php echo $row['bookPrice']?>DA</p>

				<form method="POST" action="panier.php">
					<input type="hidden" name="bookId" value="<?php echo $row['bookId']?>">
					<input type="hidden" name="bookImg" value="<?php echo $row['bookImg']?>">
					<input type="hidden" name="bookTitle" value="<?php echo $row['bookTitle']?>">
					<input type="hidden" name="bookPrice" value="<?php echo $row['bookPrice']?>">
					<input class="visible edit" type="number" name="bookQte" value="1" min="1">
					<button type="submit" name="add_cart" class="pointer">Ajouter au panier</button>
				</form>
			</section>
		<?php } ?>
		</article>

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
	<?php
		if (isset($_GET['error'])) {
			if ($_GET['error'] == 'exists') {
				echo "<script defer>alert('Livre existe dans le panier')</script>";
			}
		}
	?>
</body>
</html>