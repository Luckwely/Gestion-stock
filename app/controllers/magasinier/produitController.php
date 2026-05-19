<?php
require_once ROOT . "/app/models/fournisseur.php";
require_once ROOT . "/app/models/category.php";
require_once ROOT . "/app/models/produit.php";

function magasinierProduitController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $id = $_GET['id'] ?? '';
        $nom = trim(htmlspecialchars($_POST['nom'] ?? ''));
        $id_categorie = trim(htmlspecialchars($_POST['id_categorie'] ?? ''));
        $prix = trim(htmlspecialchars($_POST['prix'] ?? ''));
        $quantite = trim(htmlspecialchars($_POST['quantite'] ?? ''));

            
        $id= (int) ($_POST['id'] ?? 0);
        if (isset($_POST['action']) && $_POST['action'] === 'delete' && !empty($id)) {
            deleteProduit($id);
            $_SESSION['success'] = "Produit supprimé avec succès !";
            header('Location: /?url=magasinier/produit');
            exit;
        }
    }
    
    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $totalProducts = allProductCount(); 
    $totalPages = ceil($totalProducts / $limit);
    
    $nom = $_GET['nom'] ?? '';
    $categorie = $_GET['categorie'] ?? '';
    $nomFilter = trim((string) $nom);
    $categorieFilter = trim((string) $categorie);
    
    if ($nomFilter !== '' || $categorieFilter !== '' ){
        $produits = findProduitBySearch($nomFilter, $categorieFilter);
        } else {
            $produits = findAllproduitsPaginated($limit, $offset);
    }
    
    $title = "Gestion des Produits";
    $header = "Gestion des Produits";
    $categoriesForFilter = findAllCategories();
    $categories = findAllCategoriesPaginated($limit, $offset);
    $nb_produits = $totalProducts;
    $fournisseurs = findAllfournisseursPaginated($limit, $offset);
    
    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/produit.php";
}


function magasinierDetailsProduitController(){
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $id = $_POST['id'] ?? $_GET['id'] ?? '';

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";
    $categories = findAllCategoriesPaginated(0, 0);
    $produit = findProduitById($id);
    $fournisseurs = findAllfournisseursPaginated(0, 0);

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/details_produit.php";
}


function magasinierAddProduitController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $id = (int)($_GET['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $id_categorie = trim($_POST['id_categorie'] ?? '');
        $id_fournisseur = trim($_POST['id_fournisseur'] ?? '');
        $prix = trim($_POST['prix'] ?? '');
        $quantite = trim($_POST['quantite'] ?? '');
        $id_location  = (int)($_POST['id_location'] ?? $_SESSION['user']->id_location ?? 0);

        $pattern_nom = "/^[\p{L}0-9 '_\-\.]+$/u";
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $allowed_mimes      = ['image/jpeg', 'image/png', 'image/webp'];
        $max_size           = 2 * 1024 * 1024; // 2 MB
        
        if (!empty($nom) && !empty($id_categorie) && !empty($id_fournisseur) && !empty($prix)){
            
            if (preg_match($pattern_nom, $nom)) {
                if (strlen($nom) <= 100) {
                    if (!preg_match('/(.)\1{4,}/', $nom)) {

                        if ((int)$id_categorie > 0) {
                            if ((int)$id_fournisseur > 0) {
                                if (is_numeric($prix) && (float)$prix > 0) {
                                    if ((float)$prix <= 99999999.99) {
                                        if (ctype_digit($quantite) && (int)$quantite >= 0) {
                                            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                                                if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                                                    if ($_FILES['image']['size'] <= $max_size) {
                                                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                                                        $mime_type = finfo_file($finfo, $_FILES['image']['tmp_name']);
                                                        finfo_close($finfo);
                                                        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    
                                                            if (in_array($mime_type, $allowed_mimes) && in_array($ext, $allowed_extensions)) {
                                                                $new_photo_name = bin2hex(random_bytes(16)) . '.' . $ext;
                                                                $new_product_id = addProduit(
                                                                    $nom,
                                                                    (int)$id_categorie,
                                                                    (int)$id_fournisseur,
                                                                    (float)$prix,
                                                                    $new_photo_name
                                                                );
                                                                if ($new_product_id && $new_product_id > 0) {
                                                                    addStock($new_product_id, $id_location, (int)$quantite);
                                                                }
                                                                $_SESSION['success'] = "Produit ajoutée avec succès !";
                                                                header('Location: /?url=magasinier/produit');
                                                                exit;
                                                            }else {
                                                                $errors['image'] = "Format d'image non autorisé (jpg, jpeg, png, webp uniquement).";
                                                            }
                                                        }else {
                                                            $errors['image'] = "L'image ne doit pas dépasser 2 Mo.";
                                                        }
                                                    }else {
                                                        $errors['image'] = "Erreur lors du téléchargement de l'image.";
                                                    }
                                                }else {
                                                    $errors['image'] = "Une image est obligatoire.";
                                                }
                                            }else {
                                                $errors['quantite'] = "La quantité doit être un entier positif.";
                                            }
                                        }else {
                                            $errors['prix'] = "Le prix est trop élevé.";
                                        }
                                    }else {
                                        $errors['prix'] = "Le prix doit être un nombre positif.";
                                    }
                                }else {
                                    $errors['id_fournisseur'] = "Veuillez sélectionner un fournisseur valide.";
                                }
                            }else {
                                $errors['id_categorie'] = "Veuillez sélectionner une catégorie valide.";
                            }
                        }else {
                            $errors['nom'] = "Le nom n'est pas valide.";
                        }
                    }else {
                        $errors['nom'] = "Le nom ne doit pas dépasser 100 caractères.";
                    }
                }else {
                    $errors['nom'] = "Le nom contient des caractères non autorisés.";
                }
            }else {
                $errors['full'] = "Veuillez remplir tous les champs.";
            }
        
    }

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";  
    $categories = findAllCategoriesPaginated($limit, $offset);
    $fournisseurs = findAllfournisseursPaginated($limit, $offset);
    
    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/add_produit.php";
}
    
function magasinierUpdateProduitController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

    $id = (int)($_GET['id'] ?? 0);
    $errors = [];

    $pattern_nom = "/^[\p{L}0-9 '_\-\.]+$/u";
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $allowed_mimes      = ['image/jpeg', 'image/png', 'image/webp'];
    $max_size           = 2 * 1024 * 1024;

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $id) {
        $nom            = trim($_POST['nom'] ?? '');
        $id_categorie   = (int)($_POST['id_categorie'] ?? 0);
        $id_fournisseur = (int)($_POST['id_fournisseur'] ?? 0);
        $prix           = trim($_POST['prix'] ?? '');
        $quantite       = trim($_POST['quantite'] ?? '');
        $id_location    = (int)($_POST['id_location'] ?? $_SESSION['user']->id_location ?? 0);

        if (!empty($nom) && $id_categorie > 0 && $id_fournisseur > 0 && !empty($prix)) {
            if (preg_match($pattern_nom, $nom)) {
                if (strlen($nom) <= 100) {
                    if (!preg_match('/(.)\1{4,}/', $nom)) {
                        if (is_numeric($prix) && (float)$prix > 0) {
                            if ((float)$prix <= 99999999.99) {
                                if (ctype_digit($quantite) && (int)$quantite >= 0) {

                                    $produit_actuel = findProduitById($id);
                                    $new_photo_name = $produit_actuel->image; // keep existing by default
                                    $image_ok = true;

                                    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                                        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                                            $errors['image'] = "Erreur lors du téléchargement de l'image.";
                                            $image_ok = false;
                                        } elseif ($_FILES['image']['size'] > $max_size) {
                                            $errors['image'] = "L'image ne doit pas dépasser 2 Mo.";
                                            $image_ok = false;
                                        } else {
                                            $finfo = finfo_open(FILEINFO_MIME_TYPE);
                                            $mime_type = finfo_file($finfo, $_FILES['image']['tmp_name']);
                                            finfo_close($finfo);
                                            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

                                            if (in_array($mime_type, $allowed_mimes) && in_array($ext, $allowed_extensions)) {
                                                $new_photo_name = bin2hex(random_bytes(16)) . '.' . $ext;
                                                move_uploaded_file($_FILES['image']['tmp_name'], ROOT . "/public/assets/images/imageProduits/" . $new_photo_name);
                                            } else {
                                                $errors['image'] = "Format d'image non autorisé (jpg, jpeg, png, webp uniquement).";
                                                $image_ok = false;
                                            }
                                        }
                                    }

                                    if ($image_ok) {
                                        updateProduit($id, $nom, $id_categorie, $id_fournisseur, (float)$prix, $new_photo_name);
                                        updateStockProduit($id, $id_location, (int)$quantite);
                                        $_SESSION['success'] = "Produit mise à jour avec succès !";
                                        header('Location: /?url=magasinier/produit');
                                        exit;
                                    }

                                } else {
                                    $errors['quantite'] = "La quantité doit être un entier positif.";
                                }
                            } else {
                                $errors['prix'] = "Le prix est trop élevé.";
                            }
                        } else {
                            $errors['prix'] = "Le prix doit être un nombre positif.";
                        }
                    } else {
                        $errors['nom'] = "Le nom n'est pas valide.";
                    }
                } else {
                    $errors['nom'] = "Le nom ne doit pas dépasser 100 caractères.";
                }
            } else {
                $errors['nom'] = "Le nom contient des caractères non autorisés.";
            }
        } else {
            $errors['full'] = 'Veuillez remplir tous les champs.';
        }
    }

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";

    $categories = findAllCategoriesPaginated($limit, $offset);
    $produit = findProduitById($id);
    $fournisseurs = findAllfournisseursPaginated($limit, $offset);

    require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
    require_once ROOT . "/views/pages/magasinier/update_produit.php";
}
        