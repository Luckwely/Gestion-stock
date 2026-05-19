<?php

require_once ROOT . "/app/models/category.php";

function magasinierCategoriesController() {

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $id = (int)($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (isset($_POST['action']) && $_POST['action'] === 'delete' && !empty($id)) {

            deleteCategory($id);
             $_SESSION['success'] = "Catégorie supprimé avec succès !";
            header('Location: /?url=magasinier/categories');
            exit;
        }
    }

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $totalcategories = allCategoriesCount();
    $totalPages = ceil($totalcategories / $limit);

    $nom = $_GET['nom'] ?? '';
    $nomFilter = trim((string) $nom);

    if ($nomFilter !== '') {
        $categories = findCategoryBySearch($nom);
    }else {
        $categories = findAllCategoriesPaginated($limit, $offset);
    }

    $title = "Gestion des Catégories";
    $header = "Gestion des Catégories";
    $nb_categories = allCategoriesCount();

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/categories.php";
}


function magasinierAddCategorieController() { 

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $error = [];
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $nom = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!empty($nom) && !empty($description)) {

            if (strlen($nom) >= 3 && strlen($nom) <= 50){

                if (preg_match('/^[\p{L}\s\-]+$/u', $nom)) {

                    if (strlen($description) >= 10 && strlen($description) <= 255) {
                        
                        if (!preg_match('/(.)\1{4,}/', $nom) && !preg_match('/(.)\1{4,}/', $description)) {

                            addCategory($nom,$description);
                            $_SESSION['success'] = "Catégorie ajoutée avec succès !";
                            header('Location: /?url=magasinier/categories');
                            exit;
                            
                        }else {
                            $error['full'] = "Veuillez entrer des données valides.";
                        }
                    }else {
                        $error['description'] = "La description doit contenir entre 10 et 255 caractères.";
                    }
                }else {
                    $error['nom'] = "Le nom ne doit contenir que des lettres.";
                }
            }else {
                $error['nom'] = "Le nom doit contenir entre 3 et 50 caractères.";
            }
        }else {
            $error['full'] = "Veuillez remplir tous les champs!!";
        }
    }

    $limit = 10; 
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $totalcategories = allCategoriesCount();
    $totalPages = ceil($totalcategories / $limit);

    $title = "Gestion des Catégories";
    $header = "Gestion des Catégories";
    $categories = findAllCategoriesPaginated($limit, $offset);

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/add_categorie.php";
}


function magasinierUpdateCategoriesController() {

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $error = [];

    $id = (int)($_GET['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($id) && !empty($nom) && !empty($description)) {

           if (strlen($nom) >= 3 && strlen($nom) <= 50) {
                if (preg_match('/^[\p{L}\s\-]+$/u', $nom)) {
                    if (strlen($description) >= 10 && strlen($description) <= 255) {
                        if (!preg_match('/(.)\1{4,}/', $nom) && !preg_match('/(.)\1{4,}/', $description)) {

                            updateCategory($id,$nom,$description);
                            $_SESSION['success'] = "Catégorie mise à jour avec succès !";
                            header('Location: /?url=magasinier/categories');
                            exit;

                        }else {
                            $error['full'] = "Veuillez entrer des données valides.";
                        }
                    }else {
                        $error['description'] = "La description doit contenir entre 10 et 255 caractères.";
                    }
                }else {
                    $error['nom'] = "Le nom ne doit contenir que des lettres.";
                }
            }else {
                $error['nom'] = "Le nom doit contenir entre 3 et 50 caractères.";
            }
        }else {
            $error['full'] = 'Veuillez remplir tous les champs!!';
        }

    }
   
    $title = "Gestion des Catégories";
    $header = "Gestion des Catégories";
    $categories = findCategorieById($id);

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/update_categories.php";

}


