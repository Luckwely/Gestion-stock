<?php

require_once ROOT . "/app/models/category.php";

function superAdminCategoriesController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $id = (int)($_POST['id'] ?? 0);

        if (isset($_POST['id']) && $id > 0) {
            deleteCategory($id);
            $_SESSION['success'] = "Catégorie supprimé avec succès !";
            header('Location: /?url=superAdmin/categories');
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
        $categories = findCategoryBySearch($nomFilter, $limit, $offset);
    }else {
        $categories = findAllCategoriesPaginated($limit, $offset);
    }

    $title = "Gestion des Catégories";
    $header = "Gestion des Catégories";
    $nb_categories = allCategoriesCount();

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/categories.php";
}


function superAdminAddCategorieController() { 
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    $errors = [];
    $namePattern = "/^[\p{L}][\p{L} '\-]{0,98}[\p{L}]$/u";

    $id = (int) ($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($nom) && !empty($description)) {
            if (strlen($nom) >= 2 && strlen($nom) <= 100) {
                if (preg_match($namePattern, $nom)) {
                    if (!preg_match('/(.)\1{3,}/', $nom)) {
                        if (strlen($description) >= 5 && strlen($description) <= 500) {
                            addCategory($nom, $description);
                            $_SESSION['success'] = "Catégorie crée avec succès !";
                            header('Location: /?url=superAdmin/categories');
                            exit;
                        }else {
                            $errors['description'] = "La description doit contenir entre 5 et 500 caractères.";
                        }
                    }else {
                        $errors['nom'] = "Le nom semble invalide (caractères répétés).";
                    }
                }else {
                    $errors['nom'] = "Le nom ne doit contenir que des lettres, espaces ou tirets.";
                }
            }else {
                $errors['nom'] = "Le nom doit contenir entre 2 et 100 caractères.";
            }
        }else {
            $errors['full'] = "Veuillez remplir tous les champs.";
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

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/add_categorie.php";
}


function superAdminUpdateCategoriesController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    $errors = [];
    $namePattern = "/^[\p{L}][\p{L} '\-]{0,98}[\p{L}]$/u";

    $id = (int) ($_GET['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($id) && !empty($nom) && !empty($description)) {
            if (strlen($nom) >= 2 && strlen($nom) <= 100) {
                if (preg_match($namePattern, $nom)) {
                    if (!preg_match('/(.)\1{3,}/', $nom)) {
                        if (strlen($description) >= 5 && strlen($description) <= 500) {
                            updateCategory($id, $nom, $description);
                            $_SESSION['success'] = "Catégorie mis à jour avec succès !";
                            header('Location: /?url=superAdmin/categories');
                            exit;
                        }else {
                            $errors['description'] = "La description doit contenir entre 5 et 500 caractères.";
                        }
                    }else {
                        $errors['nom'] = "Le nom semble invalide (caractères répétés).";
                    }
                }else {
                    $errors['nom'] = "Le nom ne doit contenir que des lettres, espaces ou tirets.";
                }
            }else {
                $errors['nom'] = "Le nom doit contenir entre 2 et 100 caractères.";
            }
        }else {
            $errors['full'] = "Veuillez remplir tous les champs.";
        }
    }
    
    $title = "Gestion des Catégories";
    $header = "Gestion des Catégories";
    $categories = findCategorieById($id);

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/update_categories.php";

}


