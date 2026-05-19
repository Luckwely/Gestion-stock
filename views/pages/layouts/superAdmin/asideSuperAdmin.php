<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/fontawesome6/css/all.min.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Gestion Stock | <?= $header ?? '' ?></title>
</head>
<body>
    <div class="container">
        <!-- --------- ASIDE ---------  -->
    <aside class="aside">
        <div class="aside-header">
            <a href="/">
                 <img src="/assets/images/logo.png" class="aside-header-img" alt="">
             </a>
        </div>

        <div class="aside-menu" id="menu">
            <i class="fa-solid fa-bars" id="menu"></i>
        </div>
        <div class="aside-list">
            <div id="close-btn">
                <i class="fa-solid fa-xmark" id="close"></i>
            </div>
                <a href="/?url=superAdmin/dashboard" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'dashboard' ? 'active' : '' ?> "> 
                        <img src="/assets/icons/1.png" class="aside-list-item-link-li-icon" alt="">
                        <span  class="aside-list-item-link-li-span">Tableau de bord</span>
                    </li>
                </a>
                <a href="/?url=superAdmin/admin" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'admin' ? 'active' : '' ?> "> 
                        <img src="/assets/icons/7.png" class="aside-list-item-link-li-icon" alt="">
                        <span class="aside-list-item-link-li-span">Administrateurs</span>
                    </li>
                </a>
                <a href="/?url=superAdmin/magasiniers" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'Gestion des Magasiniers' ? 'active' : '' ?> ">
                        <img src="/assets/icons/11.png" class="aside-list-item-link-li-icon" alt="">
                        <span class="aside-list-item-link-li-span">Magasiniers</span>
                    </li>
                </a>
                <a href="/?url=superAdmin/produit" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'Gestion des Produits' ? 'active' : '' ?> ">
                        <img src="/assets/icons/2.png" class="aside-list-item-link-li-icon" alt="">
                        <span class="aside-list-item-link-li-span">Produits</span>
                    </li>
                </a>
                <a href="/?url=superAdmin/categories" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'Gestion des Catégories' ? 'active' : '' ?> "> 
                        <img src="/assets/icons/3.png" class="aside-list-item-link-li-icon" alt="">
                        <span class="aside-list-item-link-li-span">Categories</span>
                    </li>
                </a>
                <a href="/?url=superAdmin/fournisseurs" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'Gestion des Fournisseurs' ? 'active' : '' ?> ">
                        <img src="/assets/icons/4.png" class="aside-list-item-link-li-icon" alt="">
                        <span class="aside-list-item-link-li-span">Fournisseurs</span>
                    </li>
                </a>
                <a href="/?url=superAdmin/magasin" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'magasin' ? 'active' : '' ?> ">
                        <img src="/assets/icons/8.png" class="aside-list-item-link-li-icon" alt="">
                        <span class="aside-list-item-link-li-span">Magasins</span>
                    </li>
                </a>
                <a href="/?url=superAdmin/commandes" class="aside-list-item-link">
                    <li class="aside-list-item-link-li <?= $title == 'Gestion des Commandes' ? 'active' : '' ?> ">
                        <img src="/assets/icons/5.png" class="aside-list-item-link-li-icon" alt="">
                        <span class="aside-list-item-link-li-span">Commandes</span>
                    </li>
                </a>
            </ul>
        </div>
    </aside>
    <?php 