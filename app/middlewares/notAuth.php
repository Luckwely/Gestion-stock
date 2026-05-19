<?php

if (isset($_SESSION['user'])) {

    if ($_SESSION['user']->role == 'superAdmin'){
        header('Location: /?url=superAdmin/dashboard');
        exit;
    }else if($_SESSION['user']->role == 'admin') {
        header('location: /?url=home');
        exit;
    }else {
        header('Location: /?url=magasinier/produit');
        exit;
    }

}