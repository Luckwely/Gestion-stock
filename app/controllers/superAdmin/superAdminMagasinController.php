<?php 

require_once ROOT . "/app/models/magasinlocation.php";

function superAdminMagasinController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php"; 

   $limit = 10; 
   $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
   if ($page < 1) $page = 1;
   $offset = ($page - 1) * $limit;

   $totalMagasins = allMagasinsCount();
   $totalPages = ceil($totalMagasins / $limit);

   $nom = $_GET['nom'] ?? '';
   $nomFilter = trim((string) $nom);
    
   if ($nomFilter !== '') {
      $locations = findMagasinsBySearch($nomFilter, $limit, $offset);
   }else {
      $locations = findAllMagasin($limit, $offset);
   }

   $title = "magasin";
   $header = "Répertoire des Magasins";

   if (isset($_POST['id'])) {
      $id = (int)($_POST['id'] ?? 0);  
      if ($id > 0) {                 
         deleteMagasin($id);
         $_SESSION['success'] = "Magasin supprimé avec succès !";
         header('Location: /?url=superAdmin/magasin');
         exit;
      }
   }

   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/magasin.php";

}


function superAdminAddMagasinController() {

   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
      
   $errors= [];
   $namePattern = "/^[\p{L}][\p{L} '\-]{0,98}[\p{L}]$/u";
   $nom = trim($_POST['nom'] ?? '');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      if (!empty($nom)) {
         if (strlen($nom) >= 2 && strlen($nom) <= 100) {
            if (preg_match($namePattern, $nom)) {
               if (!preg_match('/(.)\1{3,}/', $nom)) {
                  createMagasin($nom);
                  $_SESSION['success'] = "Magasin crée avec succès !";
                  header('Location: /?url=superAdmin/magasin');
                  exit;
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
            $errors['full'] = "Veuillez remplir tous les champs!!!";
      }

   }

   $title = "magasin";
   $header = "Répertoire des Magasins";
   
   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/add_magasin.php";
}



function superAdminUpdateMagasinController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

   $errors = [];
   $namePattern = "/^[\p{L}][\p{L} '\-]{0,98}[\p{L}]$/u";

   $id = (int) ($_GET['id'] ?? 0);
   $nom = trim($_POST['nom'] ?? '');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      if (!empty($id) && !empty($nom)) {
         if (strlen($nom) >= 2 && strlen($nom) <= 100) {
            if (preg_match($namePattern, $nom)) {
               if (!preg_match('/(.)\1{3,}/', $nom)) {
                  updateMagasin($id, $nom);
                  $_SESSION['success'] = "Magasin mis à jour avec succès !";
                  header('Location: /?url=superAdmin/magasin');
                  exit;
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
         $errors['full'] = "Veuillez remplir tous les champs!!!";
      }
   }

   $title = "magasin";
   $header = "Répertoire des Magasins";
   $location = findMagasinById($id);
   
   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/update_magasin.php";

}
