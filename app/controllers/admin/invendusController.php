<?php

function invendusController() {
    require_once ROOT ."/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/admin/isAdmin.php";
    
    require_once ROOT . "/app/models/produit.php";
    require_once ROOT . "/app/models/category.php";
    
    $limit = 10; 
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $nb_invendus = countProduitInvendus();
    $totalPages = ceil($nb_invendus / $limit);

    $nom = $_GET['nom'] ?? '';
    $nomFilter = trim((string) $nom);

    if ($nomFilter !== '') {
        $produits = findInvendusBySearch($nomFilter);
    }else {
        $produits = findInvendus($limit, $offset);
    }
    
    
    $title = "Gestion des Produits";
    $header = "Gestion des Produits";
    
    require_once ROOT . "/views/pages/layouts/admin/aside.php";
    require_once ROOT . "/views/pages/admin/invendus.php";
}