<?php

function superAdminInvendusController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
    
    require_once ROOT . "/app/models/produit.php";
    require_once ROOT . "/app/models/category.php";
    
    $jours = isset($_GET['jours']) ? intval($_GET['jours']) : 30;
    $seuil_ventes = isset($_GET['seuil']) ? intval($_GET['seuil']) : 5;
    
    $title = "Produits Invendus";
    $header = "Analyse des Produits Invendus";

    $produits_invendus = getProduitsAllInvendusRecents(10, $jours);
    $produits_ventes_faibles = getProduitsAllRisqueRupture($seuil_ventes, 10);
    
    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/invendus.php";
}