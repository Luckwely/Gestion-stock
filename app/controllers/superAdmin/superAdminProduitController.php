<?php
require_once ROOT . "/app/models/fournisseur.php";
require_once ROOT . "/app/models/category.php";
require_once ROOT . "/app/models/produitAll.php";

function superAdminProduitController() {

    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $id = (int)($_POST['id'] ?? 0);
        
        if (isset($_POST['id']) && $id > 0) {
            deleteProduitAll($id);
            $_SESSION['success'] = "Produit supprimé avec succès !";
            header('Location: /?url=superAdmin/produit');
            exit;
        }
    }
    

    $limit = 10; 
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;


    $totalProducts = ProductAllCount();
    $totalPages = ceil($totalProducts / $limit);


    $nom = $_GET['nom'] ?? '';
    $location = $_GET['location'] ?? '';
    $categorie = $_GET['categorie'] ?? '';
    
    $nomFilter = trim((string) $nom);
    $locationFilter = trim((string) $location);
    $categorieFilter = trim((string) $categorie);

    if ($nomFilter !== '' || $locationFilter !== '' || $categorieFilter !== ''){
        $produits = findProduitAllBySearch($nomFilter, $locationFilter, $categorieFilter, $limit, $offset);
    } else {
        $produits = findproduitsAllPaginated($limit, $offset);
    }

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";
    $categoriesForFilter = findAllCategories();
    $locationForFilter = findAllMagasins();
    $categories        = findAllCategories();
    $nb_produits = $totalProducts; 
    $fournisseurs      = findAllfournisseurs();
    
    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/produit.php";
}

function superAdminDetailsProduitController(){
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    $id = $_POST['id'] ?? $_GET['id'] ?? '';

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";
    $categories = findAllCategoriesPaginated(0, 0);
    $produit = findProduitById($id);
    $fournisseurs = findAllfournisseursPaginated(0, 0);

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/details_produit.php";
}



function superAdminAddProduitController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
    
    $errors = [];

    $id = $_GET['id'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $id_categorie = trim($_POST['id_categorie'] ?? '');
    $id_fournisseur = trim($_POST['id_fournisseur'] ?? '');
    $id_location = trim($_POST['id_location'] ?? '');
    $prix = trim($_POST['prix'] ?? '');
    $quantite = trim($_POST['quantite'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!empty($nom) && !empty($id_categorie) && !empty($id_fournisseur) && !empty($id_location) && !empty($prix)) {
            if (strlen($nom) >= 2 && strlen($nom) <= 100) {
                if (is_numeric($prix) && $prix > 0) {
                    if (is_numeric($quantite) && $quantite >= 0) {
                        if (ctype_digit((string)$id_categorie) && (int)$id_categorie > 0) {
                            if (ctype_digit((string)$id_fournisseur) && (int)$id_fournisseur > 0) {
                                if (ctype_digit((string)$id_location) && (int)$id_location > 0) {
                                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                                        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                                        $photo_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                                        if (in_array($photo_extension, $allowed)) {
                                            $photo_name     = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
                                            $new_photo_name = $photo_name . '_' . date('Ymd_His') . '.' . $photo_extension;
                                            $new_product_id = addProduitAll($nom, (int)$id_categorie, (int)$id_fournisseur, (float)$prix, $new_photo_name);

                                            if ($new_product_id && $new_product_id > 0) {
                                                addStockAll($new_product_id, (int)$id_location, (int)$quantite);
                                            }
                                            $_SESSION['success'] = "Produit crée avec succès !";
                                            header('Location: /?url=superAdmin/produit');
                                            exit;
                                        }else {
                                            $errors['image'] = "L'image doit être au format jpg, jpeg, png ou webp.";
                                        }
                                    }else {
                                        $errors['image'] = "Veuillez importer une image.";
                                    }
                                }else {
                                    $errors['id_location'] = "Veuillez sélectionner un emplacement valide.";
                                }
                            }else {
                                $errors['id_fournisseur'] = "Veuillez sélectionner un fournisseur valide.";
                            }
                        }else {
                            $errors['id_categorie'] = "Veuillez sélectionner une catégorie valide.";
                        }
                    }else {
                        $errors['quantite'] = "La quantité doit être un nombre positif.";
                    }
                }else {
                    $errors['prix'] = "Le prix doit être un nombre positif.";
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

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";  
    $categories = findAllCategories();
    $fournisseurs = findAllfournisseurs();
    $locations = findAllMagasins();
    // $produits = findAllproduits();

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/add_produit.php";
}

function superAdminUpdateProduitController() {
    require_once ROOT . "/app/middlewares/isAuth.php";
    require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

    $errors = [];

    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0); 
    $nom = trim($_POST['nom'] ?? '');
    $id_categorie = trim($_POST['id_categorie'] ?? '');
    $id_fournisseur = trim($_POST['id_fournisseur'] ?? '');
    $id_location = trim($_POST['id_location'] ?? '');
    $prix = trim($_POST['prix'] ?? '');
    $quantite = trim($_POST['quantite'] ?? 0);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (!empty($id) && !empty($nom) && !empty($id_categorie) && !empty($id_fournisseur) && !empty($id_location) && !empty($prix)) {
            if (strlen($nom) >= 2 && strlen($nom) <= 100) {
                if (is_numeric($prix) && $prix > 0) {
                    if (is_numeric($quantite) && $quantite >= 0) {
                        if (ctype_digit((string)$id_categorie) && (int)$id_categorie > 0) {
                            if (ctype_digit((string)$id_fournisseur) && (int)$id_fournisseur > 0) {
                                if (ctype_digit((string)$id_location) && (int)$id_location > 0) {

                                    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                                    
                                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

                                        $photo_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

                                        if (in_array($photo_extension, $allowed)) {

                                            $photo_name     = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
                                            $new_photo_name = $photo_name . '_' . date('Ymd_His') . '.' . $photo_extension;

                                            $target_directory = ROOT . "/public/assets/images/imageProduits/";
                                            move_uploaded_file($_FILES['image']['tmp_name'], $target_directory . $new_photo_name);

                                            updateProduitAllWithImage($id, $nom, (int)$id_categorie, (int)$id_fournisseur, (float)$prix, $new_photo_name);

                                        } else {
                                            $errors['image'] = "L'image doit être au format jpg, jpeg, png ou webp.";
                                        }

                                    } else {
                                        updateProduitAll($id, $nom, (int)$id_categorie, (int)$id_fournisseur, (float)$prix);
                                    }
                                    if (empty($errors)) {
                                        updateStockAll($id, (int)$id_location, (int)$quantite);
                                        header('Location: /?url=superAdmin/produit');
                                        exit;
                                    }
                                }else {
                                    $errors['id_location'] = "Veuillez sélectionner un emplacement valide.";
                                }
                            }else {
                                $errors['id_fournisseur'] = "Veuillez sélectionner un fournisseur valide.";
                            }
                        }else {
                            $errors['id_categorie'] = "Veuillez sélectionner une catégorie valide.";
                        }
                    }else {
                        $errors['quantite'] = "La quantité doit être un nombre positif.";
                    }
                }else {
                    $errors['prix'] = "Le prix doit être un nombre positif.";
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

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";
    $categories = findAllCategories();
    $produit = findProduitAllById($id);
    $fournisseurs = findAllfournisseurs();
    $locations = findAllMagasins();

    require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
    require_once ROOT . "/views/pages/superAdmin/update_produit.php";

}