<?php

function superAdminCommandesController() {

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    require_once ROOT . "/app/models/fournisseur.php";
    require_once ROOT . "/app/models/category.php";
    require_once ROOT . "/app/models/produit.php";
    require_once ROOT . "/app/models/commande.php";      
    require_once ROOT . "/app/models/commandeAll.php";   
    require_once ROOT . "/app/models/magasinLocation.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $id = intval($_POST['id']);
            if ($id > 0) {
                deleteCommande($id);
                $_SESSION['success'] = "Commande supprimé avec succès !";
                header('Location: /?url=superAdmin/commandes');
                exit;
            }
        }
    }

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;


    $id_location_filter = intval($_GET['id_location'] ?? 0);

    $totalcommandes = nbCommandesSuperAdmin($id_location_filter);
    $totalPages = ceil($totalcommandes / $limit);

    $nomFilter = trim($_GET['nom_client'] ?? '');

    if ($nomFilter !== '') {
        $commandes = findCommandeBySearchSuperAdmin($nomFilter, $id_location_filter);
    } else {
        $commandes = findAllCommandesPaginatedSuperAdmin($limit, $offset, $id_location_filter);
    }

    $title      = "Gestion des Commandes";
    $header     = "Gestion des Commandes";
    $locations = findAllMagasins(); 

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/commande.php";
}

function superAdminIntermediateCommandeController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    require_once ROOT . "/app/models/magasinLocation.php";

    $locations = findAllMagasins();

    $title  = "Gestion des Commandes";
    $header = "Gestion des Commandes";

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/intermediare_commande.php";
}

function superAdminAddCommandeInfoController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    require_once ROOT . "/app/models/commande.php";
    require_once ROOT . "/app/models/commandeAll.php";
    require_once ROOT . "/app/models/magasinLocation.php";

    $error = [];
    $namePattern  = "/^[\p{L}][\p{L} '\-]{0,98}[\p{L}]$/u";
    $phonePattern = "/^[0-9\+\-\s\(\)]{6,20}$/";

    $nom         = trim($_POST['nom'] ?? '');
    $adresse     = trim($_POST['adresse'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $id_location = (int)($_POST['id_location'] ?? 0);

    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        if (!empty($nom) && !empty($adresse) && !empty($phone) && !empty($email) && $id_location > 0) {

            if (strlen($nom) >= 2 && strlen($nom) <= 100) {

                if (preg_match($namePattern, $nom)) {

                    if (!preg_match('/(.)\1{3,}/', $nom)) {

                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

                            if (strlen($email) <= 254) {

                                if (preg_match($phonePattern, $phone)) {

                                    if (strlen($adresse) >= 5 && strlen($adresse) <= 255) {

                                        $client_id = addCommandeInfoSuperAdmin($nom, $email, $phone, $adresse, $id_location);
                                        if ($client_id) {
                                            $commande_id = addCommande($client_id, $id_location);
                                            header('Location: /?url=superAdmin/add/commandeProd&id_commande=' . $commande_id . '&id_location=' . $id_location);
                                            exit;
                                        }

                                    } else {
                                        $error['adresse'] = "L'adresse doit contenir entre 5 et 255 caractères.";
                                    }

                                } else {
                                    $error['phone'] = "Le numéro de téléphone est invalide.";
                                }

                            } else {
                                $error['email'] = "L'email est trop long.";
                            }

                        } else {
                            $error['email'] = "Veuillez entrer un email valide.";
                        }

                    } else {
                        $error['nom'] = "Le nom semble invalide (caractères répétés).";
                    }

                } else {
                    $error['nom'] = "Le nom ne doit contenir que des lettres, espaces ou tirets.";
                }

            } else {
                $error['nom'] = "Le nom doit contenir entre 2 et 100 caractères.";
            }

        } else {
            $error['full'] = "Veuillez remplir tous les champs et choisir une location!";
        }
    }

    $locations = findAllMagasins();
    $title     = "Gestion des Commandes";
    $header    = "Gestion des Commandes";

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/add_commandeInfo.php";
}

function superAdminAddCommandeProdController() {

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    require_once ROOT . "/app/models/produit.php";
    require_once ROOT . "/app/models/commande.php";
    require_once ROOT . "/app/models/commandeAll.php";

    $error = [];
    $id_commande = isset($_GET['id_commande']) ? intval($_GET['id_commande']) : 0;
    $id_location = isset($_GET['id_location']) ? intval($_GET['id_location']) : 0;

    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        $id_produit  = intval($_POST['id_produit'] ?? 0);
        $quantite_raw = $_POST['quantite'] ?? '';
        $action      = $_POST['action'] ?? '';
        $id_location = intval($_POST['id_location'] ?? $id_location);

        if ($id_produit > 0 && $id_commande > 0) {
            if (ctype_digit((string)$quantite_raw) && (int)$quantite_raw >= 1) {
                $quantite = (int)$quantite_raw;
                $stock_dispo = getProductStock($id_produit, $id_location);

                if ($quantite <= $stock_dispo) {
                    addProduitToCommande($id_commande, $id_produit, $quantite);
                    updateStock($id_produit, $id_location, $quantite);

                    if ($action === 'finish') {
                        header('Location: /?url=superAdmin/commandes');
                        exit;
                    }else {
                        header('Location: /?url=superAdmin/add/commandeProd&id_commande=' . $id_commande . '&id_location=' . $id_location);
                        exit;
                    }
                }else {
                    $error['stock'] = "Stock insuffisant. Disponible: " . (int)$stock_dispo;
                }
            }else {
                $error['qte'] = "La quantité doit être un nombre entier supérieur ou égal à 1.";
            }
        }else {
            $error['full'] = "Veuillez sélectionner un produit.";
        }
    }

    $title    = "Gestion des Commandes";
    $header   = "Gestion des Commandes";
    $produits = findAllProduitsWithStock($id_location);

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/add_commandeProd.php";
}

function superAdminClientController() {

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    require_once ROOT . "/app/models/commande.php";
    require_once ROOT . "/app/models/commandeAll.php";
    require_once ROOT . "/app/models/magasinLocation.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            deleteClientById(intval($_POST['id']));
            header('Location: /?url=superAdmin/client');
            exit;
        }
    }

    if (isset($_GET['commander']) && !empty($_GET['commander'])) {
        $client_id   = intval($_GET['commander']);
        $id_location = intval($_GET['id_location'] ?? 0);
        if ($client_id > 0 && $id_location > 0) {
            $commande_id = addCommande($client_id, $id_location);
            header('Location: /?url=superAdmin/add/commandeProd&id_commande=' . $commande_id . '&id_location=' . $id_location);
            exit;
        }
    }


    $id_location_filter = intval($_GET['id_location'] ?? 0);
    $limit  = 10;
    $page   = max(1, intval($_GET['page'] ?? 1));
    $offset = ($page - 1) * $limit;

    $totalClients = nbClientsSuperAdmin($id_location_filter);
    $totalPages   = ceil($totalClients / $limit);

    $nomFilter = trim($_GET['nom_client'] ?? '');
    $clients   = $nomFilter !== ''
        ? findClientsBySearchSuperAdmin($nomFilter, $id_location_filter)
        : findAllClientsPaginatedSuperAdmin($limit, $offset, $id_location_filter);

    $locations = findAllMagasins();
    $title     = "Gestion des Commandes";
    $header    = "Gestion des Commandes";

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/client.php";
}

function superAdminAddClientController() {

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
    
    require_once ROOT . "/app/models/commande.php";
    require_once ROOT . "/app/models/commandeAll.php";
    require_once ROOT . "/app/models/magasinLocation.php";

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $errors       = [];
        $nom         = trim($_POST['nom_client'] ?? '');
        $adresse     = trim($_POST['adresse_client'] ?? '');
        $phone       = trim($_POST['phone_client'] ?? '');
        $email       = trim($_POST['email_client'] ?? '');
        $id_location = intval($_POST['id_location'] ?? 0);
        $action      = $_POST['action'] ?? '';

        if (!empty($nom) && !empty($adresse) && !empty($phone) && !empty($email) && $id_location > 0) {
            if (strlen($nom) <= 100) {
                if (preg_match("/^[\p{L}0-9 '\-\.]+$/u", $nom)) {
                    if (!preg_match('/(.)\1{4,}/', $nom)) {
                        if (strlen($adresse) <= 255) {
                            if (preg_match('/^[0-9\+\s\-]{6,20}$/', $phone)) {
                                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    if (strlen($email) <= 150) {
                                        $client_id = addClientSuperAdmin($nom, $email, $phone, $adresse, $id_location);

                                        if  ($client_id) {
                                            if ($action === 'order') {
                                                $commande_id = addCommande($client_id, $id_location);
                                                 header('Location: /?url=superAdmin/add/commandeProd&id_commande=' . $commande_id . '&id_location=' . $id_location);
                                                 exit;
                                            }else {
                                                header('Location: /?url=superAdmin/client');
                                                exit;
                                            }
                                        }
                                    }else {
                                        $errors['email'] = "L'email ne doit pas dépasser 150 caractères.";
                                    }
                                }else {
                                    $errors['email'] = "Veuillez saisir un email valide.";
                                }
                            }else {
                                $errors['phone'] = "Numéro de téléphone invalide.";
                            }
                        }else {
                            $errors['adresse'] = "L'adresse ne doit pas dépasser 255 caractères.";
                        }
                    }else {
                        $errors['nom'] = "Le nom n'est pas valide.";
                    }
                }else {
                    $errors['nom'] = "Le nom contient des caractères non autorisés.";
                }
            }else {
                $errors['nom'] = "Le nom ne doit pas dépasser 100 caractères.";
            }
        } else {
            $errors['full'] = 'Veuillez remplir tous les champs et choisir une location!';
        }
    }

    $locations = findAllMagasins();
    $title     = "Gestion des Commandes";
    $header    = "Gestion des Commandes";

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/add_client.php";
}


function superAdminUpdateClientController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    require_once ROOT . "/app/models/commandeAll.php";
    require_once ROOT . "/app/models/magasinLocation.php";

    $errors = [];
    $id = (int) ($_GET['id'] ?? 0);
    $nom     = trim($_POST['nom_client'] ?? '');
    $adresse = trim($_POST['adresse_client'] ?? '');
    $phone   = trim($_POST['phone_client'] ?? '');
    $email   = trim($_POST['email_client'] ?? '');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $pattern = "/^[\p{L} '-]+$/u";
   $phonePattern = '/^[0-9\+\s\-]{6,20}$/';
      if (!empty($id) && !empty($nom) && !empty($phone) && !empty($email) && !empty($adresse)) {

         if (preg_match($pattern, $nom)) {

            if (!preg_match('/(.)\1{4,}/', $nom)) {
               
               if (strlen($nom) <= 100) {

                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

                        if (strlen($email) <= 254) {

                             if (preg_match($phonePattern, $phone)) {

                                if (strlen($adresse) >= 5 && strlen($adresse) <= 255) {

                                    updateClientSuperAdmin($id,$nom,$phone,$email,$adresse);
                                    $_SESSION['success'] = "Client mise à jour avec succès !";
                                    header('Location: /?url=superAdmin/client');
                                    exit;
                                }else {
                                    $error['adresse'] = "L'adresse doit contenir entre 5 et 255 caractères.";
                                }
                             }else {
                                $error['phone'] = "Le numéro de téléphone est invalide.";
                             }
                        }else {
                            $error['email'] = "L'email est trop long.";
                        }
                    }else {
                        $error['email'] = "Veuillez entrer un email valide.";
                    }
                              
               }else {
                  $errors['nom'] = "Le nom est trop long.";
               }

            }else {
               $errors['nom'] = "Le nom n'est pas valide.";
            }

         }else {
            $errors['nom'] = "Le nom ne doit contenir que des lettres!!!";
         }
      }else {
         $errors['full'] = "Veuillez remplir tous les champs!!!";
      }

   }

    $title  = "Gestion des Commandes";
    $header = "Gestion des Commandes";

    $client = findAllClientById($id);
    $locations = findAllMagasins();

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/update_client.php";

}