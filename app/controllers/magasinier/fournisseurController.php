<?php

require_once ROOT . "/app/models/fournisseur.php";

function magasinierFournisseursController() {
    
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $nom = trim($_POST['nom'] ?? '' );
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
            
        if (isset($_POST['action']) && $_POST['action'] === 'delete' && !empty($id)) {
            deleteFournisseur($id);
            $_SESSION['success'] = "Fournisseur supprimé avec succès !";
            header('Location: /?url=magasinier/fournisseurs');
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
        $fournisseurs = findFournisseurBySearch($nom);
    }else {
        $fournisseurs = findAllfournisseursPaginated($limit, $offset);
    }

    $title = "Gestion des Fournisseurs";
    $header = "Gestion des Fournisseurs";
    $nb_fournisseurs = allFournisseurCount();

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/fournisseur.php";
}


function magasinierAddFournisseurController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $error = [];
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($nom) && !empty($email) && !empty($telephone) && !empty($address)) {

            if (strlen($nom) >= 3 && strlen($nom) <= 100) {
                if (preg_match('/^[\p{L}\s\-]+$/u', $nom)){
                    if (!preg_match('/(.)\1{4,}/', $nom)) {
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            if (strlen($email) <= 255) {
                                if (preg_match('/^[0-9\+\s\-]{8,20}$/', $telephone)) {
                                    if (strlen($address) >= 5 && strlen($address) <= 255) {
                                        if (!preg_match('/(.)\1{4,}/', $address)) {

                                            addFournisseurs($nom, $email, $telephone, $address);
                                            $_SESSION['success'] = "Fournisseur ajoutée avec succès !";
                                            header('Location: /?url=magasinier/fournisseurs');
                                            exit;

                                        }else {
                                            $error['address'] = "L'adresse n'est pas valide.";
                                        }
                                    }else {
                                        $error['address'] = "L'adresse doit contenir entre 5 et 255 caractères.";
                                    }
                                }else {
                                    $error['telephone'] = "Le téléphone n'est pas valide (8 à 20 chiffres).";
                                }
                            }else {
                                $error['email'] = "L'adresse email est trop longue.";
                            }
                        }else {
                            $error['email'] = "L'adresse email n'est pas valide.";
                        }
                    }else {
                        $error['nom'] = "Le nom n'est pas valide.";
                    }
                }else {
                    $error['nom'] = "Le nom ne doit contenir que des lettres.";
                }
            }else {
                $error['nom'] = "Le nom doit contenir entre 3 et 100 caractères.";
            }
        }else {
            $error['full'] = "Veuillez remplir tous les champs.";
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

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/add_fournisseur.php";

}


function magasinierUpdateFournisseurController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $error = [];
    $id = (int)($_GET['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $address = trim($_POST['address'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($id) && !empty($nom) && !empty($email) && !empty($telephone) && !empty($address)) {
            if (strlen($nom) >= 3 && strlen($nom) <= 100) {
                if (preg_match('/^[\p{L}\s\-]+$/u', $nom)) {
                    if (!preg_match('/(.)\1{4,}/', $nom)) {
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            if (strlen($email) <= 255) {
                                if (preg_match('/^[0-9\+\s\-]{8,20}$/', $telephone)) {
                                    if (strlen($address) >= 5 && strlen($address) <= 255) {
                                        
                                        updateFournisseur($id,$nom,$email,$telephone,$address);
                                        $_SESSION['success'] = "Fournisseur mise à jour avec succès !";
                                        header('Location: /?url=magasinier/fournisseurs');
                                        exit;

                                    }else {
                                        $error['address'] = "L'adresse doit contenir entre 5 et 255 caractères.";
                                    }
                                }else {
                                    $error['telephone'] = "Le téléphone n'est pas valide (8 à 20 chiffres).";
                                }
                            }else {
                                $error['email'] = "L'adresse email est trop longue.";
                            }
                        }else {
                            $error['email'] = "L'adresse email n'est pas valide.";
                        }
                    }else {
                        $error['nom'] = "Le nom n'est pas valide.";
                    }
                }else {
                    $error['nom'] = "Le nom ne doit contenir que des lettres.";
                }
            }else {
                $error['nom'] = "Le nom doit contenir entre 3 et 100 caractères.";
            }
        }else {
            $error['full'] = "Veuillez remplir tous les champs.";
        }
   }
   
    $title = "Gestion des Fournisseurs";
    $header = "Gestion des Fournisseurs";
    $fournisseur = findFournisseurById($id);

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/update_fournisseur.php";

}
