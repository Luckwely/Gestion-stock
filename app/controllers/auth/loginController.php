<?php

require_once ROOT . "/app/models/user.php";

function loginController() {
    require_once ROOT . "/app/middlewares/notAuth.php";
    require_once ROOT . "/app/middlewares/admin/notAdmin.php";
    require_once ROOT . "/app/middlewares/magasinier/notMagasinier.php";
    require_once ROOT . "/app/middlewares/superAdmin/notSuperAdmin.php";

    $title = "login";
    $errors = [];
    
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');
    
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $user = findUserByEmail($email);

        if (!empty($email) && !empty($password)) {

            if ($user !== false) {

                if (password_verify($password, $user->password)) {

                    $_SESSION['user'] = $user;

                    if ($_SESSION['user']->role == 'superAdmin'){
                        header('Location: /?url=superAdmin/dashboard');
                        exit;
                    }else if ($_SESSION['user']->role == 'magasinier'){
                        header('Location: /?url=magasinier/produit');
                        exit;
                    }else {
                        header('Location: /?url=home');
                        exit;
                    }


                }else {
                    $errors['email'] = "Veuillez correcter votr email ou mot de passe!!!";
                }

            }else {
                $errors['email'] = "Veuillez correcter votr email ou mot de passe!!!";
            }

        }else {
            $errors['full'] = "Veuillez remplir tous les champs!!!";
        }
    }
    
    require_once ROOT . "/views/pages/auth/login.php";
}

function logOut() {

    // session_start();
    session_destroy();
    unset($_SESSION['user']);
    header('Location: /?url=login');
    exit;
}