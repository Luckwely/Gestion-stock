<?php 

if (isset($_SESSION['user']) && $_SESSION['user']->role == 'magasinier') {
   header('Location: /?url=magasinier/produit');
   exit;
}

?>