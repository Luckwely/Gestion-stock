<?php

function magasinierCommandesController() {
    
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    require_once ROOT . "/app/models/fournisseur.php";
    require_once ROOT . "/app/models/category.php";
    require_once ROOT . "/app/models/produit.php";
    require_once ROOT . "/app/models/commande.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $id = intval($_POST['id']);

            if ($id > 0) {

                deleteCommande($id);
                $_SESSION['success'] = "Commande supprimé avec succès !";
                header('Location: /?url=magasinier/commandes');
                exit;
            }
        }

    }

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page -1) * $limit;

    $totalcommades = nbCommandes();
    $totalPages = ceil($totalcommades / $limit);
    
    $nom = $_GET['nom_client'] ?? '';
    $nomFilter = trim((string) $nom);

    if ($nomFilter !== '') {
        $commandes = findCommandeBySearch($nomFilter);
    }else {
        $commandes = findAllCommandesPaginated($limit, $offset);
    }

    

    $title = "Gestion des Commandes";
    $header = "Gestion des Commandes";

    $fournisseurs = findAllfournisseursPaginated($limit, $offset);
    $categories = findAllCategoriesPaginated($limit, $offset);
    $produits = findAllproduitsPaginated($limit, $offset);
    
    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/commande.php";
}
    
function magasinierAddCommandeInfoController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $errors = [];
    $nom = $adresse = $phone = $email = '';
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        $nom = trim($_POST['nom'] ?? '');
        $adresse= trim($_POST['adresse'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!empty($nom) && !empty($adresse) && !empty($phone) && !empty($email)) {
            if (strlen($nom) <= 100) {
                if (preg_match("/^[\p{L}0-9 '\-\.]+$/u", $nom)) {
                    if (!preg_match('/(.)\1{4,}/', $nom)) {                      
                        if (strlen($adresse) <= 255) {
                            if (preg_match('/^[0-9\+\s\-]{6,20}$/', $phone)) {
                                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    if (strlen($email) <= 150) {
                                        $last_clientPassage_id = addCommandeInfo($nom, $email, $phone, $adresse);
                                        if ($last_clientPassage_id) {
                                            $_SESSION['last_clientPassage_id'] = $last_clientPassage_id;
                                            $commande_id = addCommande($last_clientPassage_id, $_SESSION['user']->id_location);
                                            header('Location: /?url=magasinier/add/commandeProd&id_commande=' . $commande_id);
                                            exit;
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
        }else {
            $errors['full'] = 'Veuillez remplir tous les champs!!!';
        }
    }
          
    $title = "Gestion des Commandes";
    $header = "Gestion des Commandes";

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/add_commandeInfo.php";
}

function magasinierAddCommandeProdController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    require_once ROOT . "/app/models/fournisseur.php";
    require_once ROOT . "/app/models/category.php";
    require_once ROOT . "/app/models/produit.php";
    require_once ROOT . "/app/models/commande.php";

    $id_commande = isset($_GET['id_commande']) ? intval($_GET['id_commande']) : 0;
    $id_location = $_SESSION['user']->id_location;
    $errors = [];

    if ($id_commande <= 0) {
        header('Location: /?url=magasinier/commandes');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $id_produit   = intval($_POST['id_produit'] ?? 0);
        $quantite_raw = trim($_POST['quantite'] ?? '');
        $action       = $_POST['action'] ?? '';

        if (!empty($id_produit) && !empty($id_commande) && !empty($quantite_raw)) {
            if ($id_produit > 0) {
                if (ctype_digit($quantite_raw) && (int)$quantite_raw > 0) {
                    $quantite = (int)$quantite_raw;
                    if ($quantite <= 1000) {
                        $stock_dispo = getProductStock($id_produit, $id_location);
                        if ($stock_dispo > 0) {
                            if ($quantite <= $stock_dispo) {
                                addProduitToCommande($id_commande, $id_produit, $quantite);
                                updateStock($id_produit, $id_location, $quantite);
                                if ($action === 'finish') {
                                    header('Location: /?url=magasinier/commandes');
                                    exit;
                                } else {
                                    header('Location: /?url=magasinier/add/commandeProd&id_commande=' . $id_commande);
                                    exit;
                                }
                            } else {
                                $errors['stock'] = "Stock insuffisant. Disponible: $stock_dispo";
                            }
                        } else {
                            $errors['stock'] = "Ce produit n'est plus en stock.";
                        }
                    } else {
                        $errors['quantite'] = "La quantité ne peut pas dépasser 1000.";
                    }
                } else {
                    $errors['quantite'] = "La quantité doit être un nombre entier positif (sans virgule).";
                }
            } else {
                $errors['produit'] = "Veuillez sélectionner un produit valide.";
            }
        } else {
            if (empty($id_produit)) {
                $errors['produit'] = "Veuillez sélectionner un produit.";
            }
            if (empty($quantite_raw)) {
                $errors['quantite'] = "La quantité est obligatoire.";
            }
        }
    }

    $title = "Gestion des Commandes";
    $header = "Gestion des Commandes";
    $fournisseurs = findAllfournisseurs();
    $categories = findAllCategories();
    $produits    = findAllProduitsWithStock($id_location); 

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/add_commandeProd.php";
}


function magasinierIntermediateCommandeController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $title = "Gestion des Commandes";
    $header = "Gestion des Commandes";

    require_once ROOT . "/views/pages/layouts/admin/aside.php";
    require_once ROOT . "/views/pages/magasinier/intermediare_commande.php";
    
}
    
function magasinierClientController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    require_once ROOT . "/app/models/commande.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $id = intval($_POST['id']);
            if ($id > 0) {
                deleteClientById($id);
                $_SESSION['success'] = "Client supprimé avec succès !";
                header('Location: /?url=magasinier/client');
                exit;
            }
        }
    }

    if (isset($_GET['commander']) && !empty($_GET['commander'])) {
        $client_id = intval($_GET['commander']);
        if ($client_id > 0) {
            $commande_id = addCommande($client_id, $_SESSION['user']->id_location);
            header('Location: /?url=magasinier/add/commandeProd&id_commande=' . $commande_id);
            exit;
        }
    }

    $limit = 10;
    $page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    $totalClients = nbClients();
    $totalPages   = ceil($totalClients / $limit);

    $nomFilter = trim($_GET['nom_client'] ?? '');
    $clients   = $nomFilter !== ''
        ? findClientsBySearch($nomFilter)
        : findAllClientsPaginated($limit, $offset);

    $title  = "Gestion des Commandes";
    $header = "Gestion des Commandes";

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/client.php";
}

function magasinierAddClientCommandeController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    
    $errors = [];
    $nom = $adresse = $phone = $email = '';
    $action = '';
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $error = [];
        $nom     = trim($_POST['nom_client'] ?? '');
        $adresse = trim($_POST['adresse_client'] ?? '');
        $phone   = trim($_POST['phone_client'] ?? '');
        $email   = trim($_POST['email_client'] ?? '');
        $action  = $_POST['action'] ?? '';
        
        if (!empty($nom) && !empty($adresse) && !empty($phone) && !empty($email)) {
            if (strlen($nom) <= 100) {
                if (preg_match("/^[\p{L}0-9 '\-\.]+$/u", $nom)) {
                    if (!preg_match('/(.)\1{4,}/', $nom)) {
                        if (strlen($adresse) <= 255) {
                            if (preg_match('/^[0-9\+\s\-]{6,20}$/', $phone)) {
                                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    if (strlen($email) <= 150) {
                                        $client_id = addClient($nom, $email, $phone, $adresse);
                                        if  ($client_id) {
                                            if ($action === 'order') {
                                                $commande_id = addCommande($client_id, $_SESSION['user']->id_location);
                                                header('Location: /?url=magasinier/add/commandeProd&id_commande=' . $commande_id);
                                                exit;
                                                }else {
                                                header('Location: /?url=magasinier/client');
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
            $errors['full'] = 'Veuillez remplir tous les champs.';
        }
    }
    
    $title  = "Gestion des Commandes";
    $header = "Gestion des Commandes";
    
    require_once ROOT . "/app/models/commande.php";
    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/add_client.php";
}

function magasinierUpdateClientController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

   require_once ROOT . "/app/models/commande.php";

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

                                    updateClient($id,$nom,$phone,$email,$adresse);
                                    $_SESSION['success'] = "Client mise à jour avec succès !";
                                    header('Location: /?url=magasinier/client');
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

    $client = findClientById($id);

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/update_client.php";

}
