<?php
  session_start();
  if (isset($_POST['add_cart'])) {
    if (isset($_SESSION['cart'])) {
      // si il y a deja un ou plusieurs produits dans le cart
      //d'abord verifier si le livre existe deja dans le panier
      $bookIds = array_column($_SESSION['cart'], 'bookId');//renvoie un tableau de tous les ids contenus dans la session
      if (!in_array($_POST['bookId'], $bookIds)) {
        // le livre n'existe pas dans le panier
        $bookArray = array(
          'bookId' => $_POST['bookId'],
          'bookTitle' => $_POST['bookTitle'],
          'bookImg' => $_POST['bookImg'],
          'bookPrice' => $_POST['bookPrice'],
          'bookQte' => $_POST['bookQte'],
        );
        $_SESSION['cart'][$_POST['bookId']] = $bookArray;
      }
      else{
        header("Location: infos_livre.php?error=exists&bookid=".$_POST['bookId']);
        exit();
      }
    }
    else{//c est le premier produit ajouté au cart
      $bookArray = array(//un tableau représentant un livre mis dans le panier
        'bookId' => $_POST['bookId'],
        'bookTitle' => $_POST['bookTitle'],
        'bookImg' => $_POST['bookImg'],
        'bookPrice' => $_POST['bookPrice'],
        'bookQte' => $_POST['bookQte'],
      );
      $_SESSION['cart'][$_POST['bookId']] = $bookArray;//la session est une matrice
    }
  }
  elseif (isset($_POST['delete-btn'])) {//on a cliqué sur delete
    unset($_SESSION['cart'][$_POST['bookId']]);
  }
  elseif (isset($_POST['edit-btn'])){//on a cliqué sur edit
    $bookArray = $_SESSION['cart'][$_POST['bookId']];
    $bookArray['bookQte'] = $_POST['bookQte'];//l ancienne quantité recoit la nouvelle
    $_SESSION['cart'][$_POST['bookId']] = $bookArray;//on remplace l ancien $bookArray par le nouveau dans la session
  }
  /*else{
    header("Location: panier.php");
    exit();
  }*/

  //fonction pour calculer le total du panier
  function totalPanier(){
    $total = 0;
    foreach ($_SESSION['cart'] as $key => $value) {
      $total += $value['bookPrice']*$value['bookQte'];
    }
    return $total;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=width", initial-scale=1.0
    >
    <title>Panier</title>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/style_massyl.css">
</head>
<body>
  <?php 
    require "nav_content.php";
  ?>
  <main>
   <section id="cart-container" class="container my-5">
     <table width=100%>
       <thead>
         <tr>
           <td>Remove</td>
           <td>Image</td>
           <td>Product</td>
           <td>Price</td>
           <td>Quantity</td> 
           <td>Total</td>
         </tr>
       </thead>

       <tbody>
        <?php foreach ($_SESSION['cart'] as $key => $value) {?>
         <tr>
            <td>
              <form method="POST" action="panier.php">
                <input type="hidden" name="bookId" value="<?php echo $value['bookId']?>">
                <button type="submit" name="delete-btn" value="delete" class="pointer">Delete</button>
              </form>
            </td>
            <td><img src="<?php echo $value['bookImg'] ?>"> </td>
            <td> <h5><?php echo $value['bookTitle'] ?></h5> </td>
            <td> <h5><?php echo $value['bookPrice'] ?> DA</h5> </td>
            <td>

              <form method="POST" action="panier.php">
                <input type="hidden" name="bookId" value="<?php echo $value['bookId']?>">
                <input class="visible edit" class="w" name="bookQte" value="<?php echo $value['bookQte'] ?>" type="number" min="1">
                <button type="submit" name="edit-btn" class="pointer">Edit</button>
              </form>

            </td>
            <td> <h5><?php echo $value['bookQte']*$value['bookPrice'] ?> DA</h5> </td>
          </tr>
        <?php } ?>
          
        </tbody>
     </table>
   </section>


  <section id="cart-bottom" class="container">          
    <div class="row">
      <div class="total">
        <div>
          <h5>CART TOTAL</h5>
          <div class="flex">
            <p><?php echo totalPanier() ?> DA</p>
          </div>
          <?php
          if(totalPanier()>0){
            echo '
            <form method="POST" action="../back(php)/commander_php.php">
              <button type="submit" name="commande-btn" class="btn-auto pointer"">Commander</button>
            </form>
            ';
          }
          ?>
        </div>
      </div>
    </div>
  </section>
  <?php
    if (isset($_GET['purchased'])) {
      echo "<p>Commande effectuée</p>";
    }
  ?>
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
