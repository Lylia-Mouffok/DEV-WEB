<?php
//pas besoin de if(isset($_POST[logout-btn])) ... car cette page redirecte automatique vers l'accueil
session_start();
session_unset();
session_destroy();
header("Location: ../index.php");