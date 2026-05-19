<?php

require_once ROOT . "/app/controllers/admin/homeController.php";
require_once ROOT . "/app/controllers/admin/categoriesController.php";
require_once ROOT . "/app/controllers/admin/commandesController.php";
require_once ROOT . "/app/controllers/admin/fournisseurController.php";
require_once ROOT . "/app/controllers/admin/produitController.php";
require_once ROOT . "/app/controllers/admin/invendusController.php";
require_once ROOT . "/app/controllers/admin/ruptureController.php";
require_once ROOT . "/app/controllers/admin/magasiniersController.php";
require_once ROOT . "/app/controllers/admin/updateMeController.php";

require_once ROOT . "/app/controllers/magasinier/categoriesController.php";
require_once ROOT . "/app/controllers/magasinier/commandesController.php";
require_once ROOT . "/app/controllers/magasinier/fournisseurController.php";
require_once ROOT . "/app/controllers/magasinier/produitController.php";
require_once ROOT . "/app/controllers/magasinier/updateMeController.php";

require_once ROOT . "/app/controllers/auth/loginController.php";

require_once ROOT . "/app/controllers/superAdmin/superAdminAdminsController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminCommandesController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminDashboardController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminFournisseurController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminInvendusController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminMagasinController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminMagasiniersController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminProduitController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminsCategoriesController.php";
require_once ROOT . "/app/controllers/superAdmin/superAdminUpdateMeController.php";

function router(){

    session_start();
    
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if (isset($_GET['url'])) {
        
        $url = $_GET['url'];

        // -- AUTH -- 
        if ($url == 'login') {
            loginController();         
        }elseif ($url == 'logout'){
            logOut();

        // -- Magasinier -- 
        }elseif ($url == 'magasinier/categories') {
            magasinierCategoriesController();
        }elseif ($url == 'magasinier/add/categorie') {
            magasinierAddCategorieController();
        }elseif ($url == 'magasinier/update/categorie') {
            magasinierUpdateCategoriesController();
        }elseif ($url == 'magasinier/produit') {
            MagasinierProduitController();
        }elseif ($url == 'magasinier/details/produit') {
            magasinierDetailsProduitController();
        }elseif ($url == 'magasinier/add/produit') {
            magasinierAddProduitController();
        }elseif ($url == 'magasinier/update/produit') {
            magasinierUpdateProduitController();
        }elseif ($url == 'magasinier/fournisseurs') {
            magasinierFournisseursController();
        }elseif ($url == 'magasinier/add/fournisseur') {
            magasinierAddFournisseurController();
        }elseif ($url == 'magasinier/update/fournisseur') {
            magasinierUpdateFournisseurController();
        }elseif ($url == 'magasinier/commandes') {
            magasinierCommandesController();
        }elseif ($url == 'magasinier/intermediate_commande') {
            magasinierIntermediateCommandeController();
        }elseif ($url == 'magasinier/client') {
            magasinierClientController();
        }elseif ($url == 'magasinier/add/client') {
            magasinierAddClientCommandeController();
        }elseif ($url == 'magasinier/update/client') {
            magasinierUpdateClientController();
        }elseif ($url == 'magasinier/add/commandeInfo') {
            magasinierAddCommandeInfoController();
        }elseif ($url == 'magasinier/add/commandeProd') {
            magasinierAddCommandeProdController();
        }elseif ($url == 'magasinier/updateMe') {
            magasinierUpdateMeController();
            
        // -- ADMIN -- 
        }elseif ($url == 'categories') {
            categoriesController();
        }elseif ($url == 'add/categorie') {
            addCategorieController();
        }elseif ($url == 'update/categorie') {
            updateCategoriesController();
        }elseif ($url == 'produit') {
            produitController();
        }elseif ($url == 'details/produit') {
            detailsProduitController();
        }elseif ($url == 'add/produit') {
            AddProduitController();
        }elseif ($url == 'update/produit') {
            updateProduitController();
        }elseif ($url == 'fournisseurs') {
            fournisseursController();
        }elseif ($url == 'add/fournisseur') {
            addFournisseurController();
        }elseif ($url == 'update/fournisseur') {
            updateFournisseurController();
        }elseif ($url == 'commandes') {
            commandesController();
        }elseif ($url == 'intermediate_commande') {
            intermediateCommandeController();
        }elseif ($url == 'client') {
            clientController();
        }elseif ($url == 'add/client') {
            addClientCommandeController();
        }elseif ($url == 'update/client') {
            adminUpdateClientController();
        }elseif ($url == 'add/commandeInfo') {
            addCommandeInfoController();
        }elseif ($url == 'add/commandeProd') {
            addCommandeProdController();
        }elseif ($url == 'home') {
            homeController();
        }elseif ($url == 'invendus') {
            invendusController();
        }elseif ($url == 'liste_ruptures') {
            ruptureController();
        }elseif ($url == 'magasiniers') {
            magasinierController();
        }elseif ($url == 'add/magasinier') {
            addMagasinierController();
        }elseif ($url == 'update/magasinier') {
            updateMagasinierController();
        }elseif ($url == 'admin/updateMe') {
            updateMeController();
            
            // -- SUPER ADMIN -- 
        }elseif ($url == 'superAdmin/dashboard') {
            superAdminDashBoardController();   
        }elseif ($url == 'superAdmin/admin') {
            superAdminAdminController();  
        }elseif ($url == 'superAdmin/add/admin') {
            superAdminAddAdminController();
        }elseif ($url == 'superAdmin/update/admin') {
            superAdminUpdateAdminController();
        }elseif ($url == 'superAdmin/magasin') {
            superAdminMagasinController();   
        }elseif ($url == 'superAdmin/add/magasin') {
            superAdminAddMagasinController();   
        }elseif ($url == 'superAdmin/update/magasin') {
           superAdminUpdateMagasinController();
        }elseif ($url == 'superAdmin/categories') {
            superAdminCategoriesController();
        }elseif ($url == 'superAdmin/add/categorie') {
            superAdminAddCategorieController();
        }elseif ($url == 'superAdmin/update/categorie') {
            superAdminUpdateCategoriesController();
        }elseif ($url == 'superAdmin/produit') {
            superAdminProduitController();
         }elseif ($url == 'superAdmin/details/produit') {
            superAdminDetailsProduitController();
        }elseif ($url == 'superAdmin/add/produit') {
            superAdminAddProduitController();
        }elseif ($url == 'superAdmin/update/produit') {
            superAdminUpdateProduitController();
        }elseif ($url == 'superAdmin/fournisseurs') {
            superAdminFournisseursController();
        }elseif ($url == 'superAdmin/add/fournisseur') {
            superAdminAddFournisseurController();
        }elseif ($url == 'superAdmin/update/fournisseur') {
            superAdminUpdateFournisseurController();
        }elseif ($url == 'superAdmin/commandes') {
            superAdminCommandesController();
        }elseif ($url == 'superAdmin/intermediate_commande') {
            superAdminIntermediateCommandeController();
        }elseif ($url == 'superAdmin/client') {
            superAdminClientController();
        }elseif ($url == 'superAdmin/add/client') {
            superAdminAddClientController();
        }elseif ($url == 'superAdmin/update/client') {
            superAdminUpdateClientController();
        }elseif ($url == 'superAdmin/add/commandeInfo') {
            superAdminAddCommandeInfoController();
        }elseif ($url == 'superAdmin/add/commandeProd') {
            superAdminAddCommandeProdController();
        }elseif ($url == 'superAdmin/invendus') {
            superAdminInvendusController();
        }elseif ($url == 'superAdmin/magasiniers') {
            superAdminMagasinierController();
        }elseif ($url == 'superAdmin/add/magasinier') {
            superAdminAddMagasinierController();
        }elseif ($url == 'superAdmin/update/magasinier') {
            superAdminUpdateMagasinierController();
        }elseif ($url == 'superAdmin/updateMe') {
            superAdminUpdateMeController();

        }else {
            echo "PAGE NOT FOUND";
            http_response_code(404);
        }

    }else {
        loginController();
    }
}