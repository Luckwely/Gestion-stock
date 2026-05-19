<?php

require_once ROOT . "/app/models/fournisseur.php";

function superAdminFournisseursController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $id = (int)($_POST['id'] ?? 0);
            
        if (isset($_POST['id']) && $id > 0) {
            deleteFournisseur($id);
            $_SESSION['success'] = "Fournisseur supprimé avec succès !";
            header('Location: /?url=superAdmin/fournisseurs');
            exit;
        }
    }

    $limit = 10; 
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $totalFournisseurs = allFournisseurCount();
    $totalPages = ceil($totalFournisseurs / $limit);

    $nom = $_GET['nom'] ?? '';
    $nomFilter = trim((string) $nom);

    if ($nomFilter !== '') {
       $fournisseurs = findFournisseurBySearch($nomFilter, $limit, $offset);
    }else {
        $fournisseurs = findAllfournisseursPaginated($limit, $offset);
    }

    $title = "Gestion des Fournisseurs";
    $header = "Gestion des Fournisseurs";
    $nb_fournisseurs = allFournisseurCount();

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/fournisseur.php";
}


function superAdminAddFournisseurController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    $errors = [];
    $namePattern = "/^[\p{L}][\p{L} '\-]{0,98}[\p{L}]$/u";
    $phonePattern = "/^[0-9\+\-\s\(\)]{6,20}$/";

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($nom) && !empty($email) && !empty($telephone) && !empty($address)) {
            if (strlen($nom) >= 2 && strlen($nom) <= 100) {
                if (preg_match($namePattern, $nom)) {
                    if (!preg_match('/(.)\1{3,}/', $nom)) {
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            if (strlen($email) <= 254) {
                                if (preg_match($phonePattern, $telephone)) {
                                    if (strlen($address) >= 5 && strlen($address) <= 255) {
                                        addFournisseurs($nom, $email, $telephone, $address);
                                        $_SESSION['success'] = "Fournisseur ajouté avec succès !";
                                        header('Location: /?url=superAdmin/fournisseurs');
                                        exit;
                                    }else {
                                        $errors['address'] = "L'adresse doit contenir entre 5 et 255 caractères.";
                                    }
                                }else {
                                    $errors['telephone'] = "Le numéro de téléphone est invalide.";
                                }
                            }else {
                                $errors['email'] = "L'email est trop long.";
                            }
                        }else {
                            $errors['email'] = "Veuillez entrer un email valide.";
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

    $totalFournisseurs = allFournisseurCount();
    $totalPages = ceil($totalFournisseurs / $limit);

    $title = "Gestion des Fournisseurs";
    $header = "Gestion des Fournisseurs";
    $fournisseurs = findAllfournisseursPaginated($limit, $offset);

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/add_fournisseur.php";

}
    
    
function superAdminUpdateFournisseurController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    $errors = [];
    $namePattern = "/^[\p{L}][\p{L} '\-]{0,98}[\p{L}]$/u";
    $phonePattern = "/^[0-9\+\-\s\(\)]{6,20}$/";

    $id = (int)($_GET['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($id) && !empty($nom) && !empty($email) && !empty($telephone) && !empty($address)) {
            if (strlen($nom) >= 2 && strlen($nom) <= 100) {
                if (preg_match($namePattern, $nom)) {
                    if (!preg_match('/(.)\1{3,}/', $nom)) {
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            if (strlen($email) <= 254) {
                                if (preg_match($phonePattern, $telephone)) {
                                    if (strlen($address) >= 5 && strlen($address) <= 255) {
                                        updateFournisseur($id, $nom, $email, $telephone, $address);
                                        $_SESSION['success'] = "Fournisseur mis à jour avec succès !";
                                        header('Location: /?url=superAdmin/fournisseurs');
                                        exit;
                                    }else {
                                        $errors['address'] = "L'adresse doit contenir entre 5 et 255 caractères.";
                                    }
                                }else {
                                    $errors['telephone'] = "Le numéro de téléphone est invalide.";
                                }
                            }else {
                                $errors['email'] = "L'email est trop long.";
                            }
                        }else {
                            $errors['email'] = "Veuillez entrer un email valide.";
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
   
    $title = "Gestion des Fournisseurs";
    $header = "Gestion des Fournisseurs";
    $fournisseur = findFournisseurById($id);

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/update_fournisseur.php";

}
