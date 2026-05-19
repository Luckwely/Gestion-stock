<?php 

function superAdminDashBoardController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    $locations = findAllMagasins();
    $locationData = [];

    foreach ($locations as $location) {
        $locationData[] = [
            'info' => $location,
            'stats' => getStatsBylocation($location->id)
        ];
    }

   $title = "dashboard";
   $header = "Tableau de Bord Analytique";
   $total_magasins = allMagasinsCount();
   $total_produits = ProductAllCount();
   $total_admins = AdminsAllCount();
   $total_magasiniers = MagasinierAllCount();
   $distributionStock = distributionStock();
   $revenusGlobaux = revenusGlobaux();

   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/dashboard.php";

}

?>