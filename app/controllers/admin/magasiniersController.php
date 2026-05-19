<?php 

require_once ROOT . "/app/models/user.php";
require_once ROOT . "/app/models/magasinlocation.php";

function magasinierController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/admin/isAdmin.php";
   
   $limit = 10;
   $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
   if ($page < 1) $page = 1;
   $offset = ($page - 1) * $limit;


   $totalMagasiniers = allMagasinierCount();
   $totalPages = ceil($totalMagasiniers / $limit);

   $title = "Gestion des Magasiniers";
   $header = "Gestion des Magasiniers";
    
   $nom = $_GET['nom'] ?? '';
   $nomFilter = trim((string) $nom);
    
   if ($nomFilter !== '') {
      $magasiniers = findMagasinierBySearch($nomFilter);
   }else {
      $magasiniers = findAllMagasiniers($limit, $offset);
   }

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      
      $id= (int)($_POST['id'] ?? 0);
      if (isset($_POST['action']) && $_POST['action'] === 'delete' && !empty($id)) {
         deleteMagasinier($id);
         $_SESSION['success'] = "Magasinier supprimé avec succès !";
         header('Location: /?url=magasiniers');
         exit;
      }
   }

   require_once ROOT . "/views/pages/layouts/admin/aside.php";
   require_once ROOT . "/views/pages/admin/magasinier.php";

}


function addMagasinierController() {

   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/admin/isAdmin.php";
    
   $errors= [];
   $pattern = "/^[\p{L} '-]+$/u";

   $nom = trim($_POST['nom'] ?? '');
   $role = ($_POST['role']) ?? '';
   $location = ($_POST['location']) ?? '';
   $email = trim($_POST['email'] ?? '');
   $password = $_POST['password'] ?? '';
   $password_confirmation = $_POST['password_confirmation'] ?? '';
   
   if ($_SERVER['REQUEST_METHOD'] == 'POST') {
         

         if (!empty($nom) && !empty($role) && !empty($location) && !empty($email) && !empty($password)) {

               if (preg_match($pattern, $nom)) { 

                  if (!preg_match('/(.)\1{4,}/', $nom)) {

                     if (strlen($nom) <= 100) {

                        if (filter_var($email, FILTER_VALIDATE_EMAIL) != false) {
            
                           if (findUserByEmail($email) == false) {
                                 
                                 if (strlen($password) >= 8) {

                                    if (preg_match('/[A-Z]/', $password)) {

                                       if (preg_match('/[0-9]/', $password)) {

                                          if ($password == $password_confirmation) {
                  
                                             $password_hash = password_hash($password, PASSWORD_DEFAULT);
                                             createUser($nom, $role, $location, $email, $password_hash);
                                             $_SESSION['success'] = "Magasinier ajoutée avec succès !";
                                             header('Location: /?url=magasiniers');
                                             exit;
                  
                                          }else {
                                             $errors['password'] = "Les mots de passe ne correspondent pas!!!";
                                          }
                                       }else {
                                          $errors['password'] = "Le mot de passe doit contenir au moins un chiffre.";
                                       }

                                    }else {
                                       $errors['password'] = "Le mot de passe doit contenir au moins une majuscule.";
                                    }
            
                                 }else {
                                    $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères!!!";
                                 }
                           }else {
                                 $errors['email'] = "Cet email est déjà utilisé!!!";
                           }
            
                        }else {
                           $errors['email'] = "Veuillez entrer un correct email!!";
                        }

                     }else {
                        $errors['nom'] = "Le nom est trop long.";
                     }

                  }else {
                     $errors['nom'] = "Le nom n'est pas valide.";
                  }


               } else {
                  $errors['nom'] = "Le nom ne doit contenir que des lettres!!!";
               }

         }else {
               $errors['full'] = "Veuillez remplir tous les champs!!!";
         }

      }

   $title = "admin";
   $header = "Administration des Utilisateurs";
   $locations = findAllMagasins();
   
      require_once ROOT . "/views/pages/layouts/admin/aside.php";
      require_once ROOT . "/views/pages/admin/add_magasinier.php";
}


function updateMagasinierController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/admin/isAdmin.php";

   $errors = [];
   $id = (int) ($_GET['id'] ?? 0);
   $nom = trim($_POST['nom'] ?? '');
   $email = trim($_POST['email'] ?? '');
   $id_location = trim($_POST['location'] ?? '');
   $password = trim($_POST['password'] ?? '');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $pattern = "/^[\p{L} '-]+$/u";
      if (!empty($id) && !empty($nom) && !empty($id_location) && !empty($email) && !empty($password)) {

         if (preg_match($pattern, $nom)) {

            if (!preg_match('/(.)\1{4,}/', $nom)) {
               
               if (strlen($nom) <= 100) {
                  
                  if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                     
                     if (strlen($password) >= 8) {
                        
                        if (preg_match('/[A-Z]/', $password)) {
                           if (preg_match('/[0-9]/', $password)) {
                              
                              $password_hash = password_hash($password, PASSWORD_DEFAULT);
                              updateMagasinier($id,$nom,$id_location,$email,$password_hash);
                              $_SESSION['success'] = "Magasinier mise à jour avec succès !";
                              header('Location: /?url=magasiniers');
                              exit;

                           }else {
                              $errors['password'] = "Le mot de passe doit contenir au moins un chiffre.";
                           }
                        }else {
                           $errors['password'] = "Le mot de passe doit contenir au moins une majuscule.";
                        }

                     }else {
                        $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères!!!";
                     }

                  }else {
                     $errors['email'] = "Veuillez entrer un email valide!!";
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

   $limit = 10; 
   $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
   if ($page < 1) $page = 1;
   $offset = ($page - 1) * $limit;

   $totalProducts = allProductCount(); 
   $totalPages = ceil($totalProducts / $limit);

   $title = "admin";
   $header = "Administration des Utilisateurs";
   $locations = findAllMagasins();
   $magasinier = findMagasinierById($id,$limit, $offset);

   require_once ROOT . "/views/pages/layouts/admin/aside.php";
   require_once ROOT . "/views/pages/admin/update_magasinier.php";

}
