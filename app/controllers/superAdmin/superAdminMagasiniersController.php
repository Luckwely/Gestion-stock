<?php 

require_once ROOT . "/app/models/userAll.php";
require_once ROOT . "/app/models/magasinlocation.php";

function superAdminMagasinierController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

   $limit = 10; 
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $totalMagasiniers = MagasinierAllCount();
    $totalPages = ceil($totalMagasiniers / $limit);

    $title = "Gestion des Magasiniers";
    $header = "Gestion des Magasiniers";
    
    $nom = $_GET['nom'] ?? '';
    $nomFilter = trim((string) $nom);
    
    if ($nomFilter !== '') {
       $magasiniers = findAllMagasinierBySearch($nomFilter, $limit, $offset);
       }else {
       $magasiniers = findMagasiniersAll($limit, $offset);
    }

      if (isset($_POST['id'])) {
         $id= $_POST['id'];
         deleteMagasinierAll($id);
         $_SESSION['success'] = "Magasinier supprimé avec succès !";
         header('Location: /?url=superAdmin/magasiniers');
      }

   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/magasinier.php";

}


function superAdminAddMagasinierController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
    
   $errors= [];
   $pattern = "/^[\p{L} '-]+$/u";

   $nom = trim($_POST['nom'] ?? '');
   $role = trim($_POST['role'] ?? '');
   $location = trim($_POST['location'] ?? '');
   $email = trim($_POST['email'] ?? '');
   $password = ($_POST['password'] ?? '');
   $password_confirmation = ($_POST['password_confirmation'] ?? '');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      if (!empty($nom) && !empty($role) && !empty($location) && !empty($email) && !empty($password)) {

            if (preg_match($pattern, $nom)) { 

               if (filter_var($email, FILTER_VALIDATE_EMAIL) != false) {
   
                  if (findAllUserByEmail($email) == false) {
                        
                        if (strlen($password) >= 6) {
   
                           if ($password == $password_confirmation) {
   
                              $password_hash = password_hash($password, PASSWORD_DEFAULT);
                              createUserAll($nom, $role, $location, $email, $password_hash);
                              $_SESSION['success'] = "Magasinier crée avec succès !";
                              header('Location: /?url=superAdmin/magasiniers');
                              exit;
   
                           }else {
                              $errors['password'] = "Les mots de passe ne correspondent pas!!!";
                           }
   
                        }else {
                           $errors['password'] = "Le mot de passe doit contenir au moins 6 caractères!!!";
                        }
                  }else {
                        $errors['email'] = "Cet email est déjà utilisé!!!";
                  }
   
               }else {
                  $errors['email'] = "Veuillez entrer un correct email!!";
               }

            } else {
               $errors['nom'] = "Le nom ne doit contenir que des lettres!!!";
            }

      }else {
            $errors['full'] = "Veuillez remplir tous les champs!!!";
      }

   }

   $limit = 10; 
   $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
   if ($page < 1) $page = 1;
   $offset = ($page - 1) * $limit;

   $totalMagasiniers = MagasinierAllCount();
   $totalPages = ceil($totalMagasiniers / $limit);

   $title = "Gestion des Magasiniers";
   $header = "Gestion des Magasiniers";
   $locations = findAllMagasins();

   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/add_magasinier.php";
}


function superAdminUpdateMagasinierController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

   $errors= [];
   $namePattern = "/^[\p{L}][\p{L} '\-]{1,48}[\p{L}]$/u";
   
   $id = (int)($_GET['id'] ?? 0);
   $nom = trim($_POST['nom'] ?? '');
   $email = trim($_POST['email'] ?? '');
   $id_location = trim($_POST['location'] ?? '');
   $password = ($_POST['password'] ?? '');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      if (!empty($id) && !empty($nom) && !empty($id_location) && !empty($email) && !empty($password)) {
         if (strlen($nom) >= 2 && strlen($nom) <= 50) {
            if (preg_match($namePattern, $nom)) {
                if (!preg_match('/(.)\1{3,}/', $nom)) {
                   if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                     if (strlen($email) <= 254) {
                        if (ctype_digit((string)$id_location) && (int)$id_location > 0) {
                           if (strlen($password) >= 6) {
                               $password_hash = password_hash($password, PASSWORD_DEFAULT);
                               updateMagasinierAll($id, $nom, (int)$id_location, $email, $password_hash);
                               $_SESSION['success'] = "Magasinier mis à jour avec succès !";
                               header('Location: /?url=superAdmin/magasiniers');
                              exit;
                           }else {
                              $errors['password'] = "Le mot de passe doit contenir au moins 6 caractères!!!";
                           }
                        }else {
                           $errors['location'] = "Veuillez sélectionner un emplacement valide.";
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
            $errors['nom'] = "Le nom doit contenir entre 2 et 50 caractères.";
         }
      }else {
         $errors['full'] = "Veuillez remplir tous les champs!!!";
      }

   }

   $title = "Gestion des Magasiniers";
   $header = "Gestion des Magasiniers";
   $locations = findAllMagasins();

   $limit = 10; 
   $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
   if ($page < 1) $page = 1;
   $offset = ($page - 1) * $limit;
   
   $totalMagasiniers = MagasinierAllCount();
   $totalPages = ceil($totalMagasiniers / $limit);
   $magasinier = findAllMagasinierById($id,$limit, $offset);
   
   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/update_magasinier.php";

}
