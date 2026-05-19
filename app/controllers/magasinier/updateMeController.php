<?php 

require_once ROOT . "/app/models/userAll.php";

function magasinierUpdateMeController() {
   require_once ROOT . "/app/middlewares/isAuth.php";
   require_once ROOT . "/app/middlewares/magasinier/isMagasinier.php";

   $errors= [];
   $namePattern = "/^[\p{L}][\p{L} '\-]{1,48}[\p{L}]$/u";
   
   $id = (int)($_SESSION['user']->id ?? 0);
   $nom = trim($_POST['nom'] ?? '');
   $email = trim($_POST['email'] ?? '');
   $password = ($_POST['password'] ?? '');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {

         if (strlen($nom) >= 2 && strlen($nom) <= 50) {
            if (preg_match($namePattern, $nom)) {
                if (!preg_match('/(.)\1{3,}/', $nom)) {
                   if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                     if (strlen($email) <= 254) {
                           if (strlen($password) >= 6) {
                              $password_hash = password_hash($password, PASSWORD_DEFAULT);
                              updateMe($id, $nom, $email, $password_hash);
                              $_SESSION['user']->nom = $nom;
                              $_SESSION['user']->email = $email;
                              $_SESSION['success'] = "Mise à jour avec succès !";
                              header('Location: /?url=magasinier/produit');
                              exit;
                           }else {
                              $errors['password'] = "Le mot de passe doit contenir au moins 6 caractères!!!";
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
   }

    $title = "Gestion des Produits";
    $header = "Gestion des Produits";
   
   require_once ROOT . "/views/pages/layouts/magasinier/aside.php";
   require_once ROOT . "/views/pages/magasinier/updateMe.php";

}
