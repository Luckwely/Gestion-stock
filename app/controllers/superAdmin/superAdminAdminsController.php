<?php 

require_once ROOT . "/app/models/userAll.php";
require_once ROOT . "/app/models/magasinlocation.php";

function superAdminAdminController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

   $limit = 10;
   $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
   if ($page < 1) $page = 1;
   $offset = ($page - 1) * $limit;

   $totalAdmins = AdminsAllCount();
   $totalPages = ceil($totalAdmins / $limit);

   $nom = $_GET['nom'] ?? '';
   $nomFilter = trim((string) $nom);
    
   if ($nomFilter !== '') {
      $admins = findAllAdminBySearch($nom, $limit, $offset);
      }else {
      $admins = findAdminsAll($limit, $offset);
   }

   $title = "admin";
   $header = "Administration des Utilisateurs";

   $id= (int) ($_POST['id'] ?? 0);
   if (isset($_POST['action']) && $_POST['action'] === 'delete') {
      deleteAdminAll($id);
      $_SESSION['success'] = "Administrateur supprimé avec succès !";
      header('Location: /?url=superAdmin/admin');
      exit;
   }

   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/admin.php";

}


function superAdminAddAdminController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";
    
   $errors= [];
   $namePattern = "/^[\p{L}][\p{L} '\-]{1,48}[\p{L}]$/u";

   $nom = trim($_POST['nom'] ?? '');
   $role = ($_POST['role'] ?? '');
   $location = ($_POST['location'] ?? '');
   $email = trim($_POST['email'] ?? '');
   $password = $_POST['password'] ?? '';
   $password_confirmation = $_POST['password_confirmation'] ?? '';

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {
         
      if (!empty($nom) && !empty($role) && !empty($location) && !empty($email) && !empty($password)) {
         if (strlen($nom) >= 2 && strlen($nom) <= 50) {
            if (preg_match($namePattern, $nom)) { 
               if (filter_var($email, FILTER_VALIDATE_EMAIL) != false) {
                  if (findAllUserByEmail($email) == false) {                          
                        if (strlen($password) >= 6) {
                           if ($password == $password_confirmation) {
                              $password_hash = password_hash($password, PASSWORD_DEFAULT);
                              createUserAll($nom, $role, (int)$location, $email, $password_hash);
                              $_SESSION['success'] = "Administrateur ajouté avec succès !";
                              header('Location: /?url=superAdmin/admin');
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
            $errors['nom'] = "Le nom doit contenir entre 2 et 50 caractères.";
         }
      }else {
            $errors['full'] = "Veuillez remplir tous les champs!!!";
      }
   }

   $title = "admin";
   $header = "Administration des Utilisateurs";
   $locations = findAllMagasins();
   
   require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
   require_once ROOT . "/views/pages/superAdmin/add_admin.php";
}


function superAdminUpdateAdminController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/superAdmin/isSuperAdmin.php";

   $errors= [];
   $id = (int) ($_GET['id'] ?? '');
   $nom = trim($_POST['nom'] ?? '');
   $email = trim($_POST['email'] ?? '');
   $id_location = trim($_POST['location'] ?? '');
   $password = $_POST['password'] ?? '';

      if ($_SERVER['REQUEST_METHOD'] == 'POST') {

         if (!empty($id) && !empty($nom) && !empty($id_location) && !empty($email) && !empty($password)) {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            updateAdminAll($id, $nom, $id_location, $email, $password_hash);
            $_SESSION['success'] = "Administrateur mis à jour avec succès !";
            header('Location: /?url=superAdmin/admin');
            exit;

         }else {
            $errors['full'] = "Veuillez remplir tous les champs!!!";
         }
         
      }
      $limit = 10;
      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      if ($page < 1) $page = 1;
      $offset = ($page - 1) * $limit;

      $totalAdmins = AdminsAllCount();
      $totalPages = ceil($totalAdmins / $limit);

      $title = "admin";
      $header = "Administration des Utilisateurs";
      $locations = findAllMagasins();
      $admin = findAllAdminById($id);
      
      require_once ROOT . "/views/pages/layouts/superAdmin/asideSuperAdmin.php";
      require_once ROOT . "/views/pages/superAdmin/update_admin.php";
}