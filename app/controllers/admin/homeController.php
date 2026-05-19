<?php

require_once ROOT . "/app/models/category.php";
require_once ROOT . "/app/models/commande.php";
require_once ROOT . "/app/models/produit.php";
require_once ROOT . "/app/models/user.php";
require_once ROOT . "/app/models/fournisseur.php";

function homeController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/admin/isAdmin.php";

    $title = "Tableau de bord";
    $header = "Tableau de bord";
    $total_quantite = countAllProduit();
    $commande_quantite = countAllCommande();
    $nb_commande = nbCommandes();
    $valeur_stock = valeurStock();
    $nb_rupture = countproduitEnRupture();
    $topVentes = topVentes(5);
    $stockCategorie = etatStockParCategorie();
    $topFournisseurs = topFournisseur(5);
    $listEnruptures = listProduitEnRupture(2,0);
    $listInvendus = findInvendus(2, 0);

    require_once ROOT . "/views/pages/layouts/admin/aside.php";
    require_once ROOT . "/views/pages/admin/home.php";
}