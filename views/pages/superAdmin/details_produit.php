<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Details d'un produit</p>
         <a href="/?url=superAdmin/produit">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
        <div class="details-wrapper">

            <div class="details-wrapper-left">
                <div class="details-wrapper-left-box">
                    <img src="../assets/images/imageProduits/<?=$produit->image ?>" alt="" class="details-wrapper-left-box-image">
                </div>
            </div>
            <div class="details-wrapper-right">
                <div class="details-wrapper-right-title">
                    <h3 class="details-wrapper-right-title-h3"><?= $produit->nom ?? '' ?></h3>
                    <span class="details-wrapper-right-title-span"><i class="fa-solid fa-tag"></i> <?= $produit->categorie ?? '' ?></span>
                </div>
                <div class="details-wrapper-right-price">
                    <div class="details-wrapper-right-price-unitaire">
                        <p class="details-wrapper-right-price-unitaire-p">Prix Unitaire</p>
                        <p class="details-wrapper-right-price-unitaire-p2"><?= number_format((float)($produit->prix ?? 0), 0, '.', ' ') ?> Ar</p>
                    </div>
                    <div class="details-wrapper-right-price-totale">
                        <p class="details-wrapper-right-price-totale-p">Valeur Totale</p>
                        <p class="details-wrapper-right-price-totale-p2"><?php 
                            $valeurTotale = ($produit->prix ?? 0) * ($produit->quantite ?? 0);
                            echo number_format($valeurTotale, 0, '.', ' ');
                        ?> Ar</p>
                    </div>
                </div>
                <div class="details-wrapper-right-card">
                    <div class="details-wrapper-right-card-box">
                        <div class="details-wrapper-right-card-box-item">
                            <div class="details-wrapper-right-card-box-item-left">
                                <div class="details-wrapper-right-card-box-item-left-icon">
                                    <i class="fa-solid fa-barcode"></i>
                                </div>
                            </div>
                            <div class="details-wrapper-right-card-box-item-right">
                                <span class="details-wrapper-right-card-box-item-right-span">Référence</span>
                                <p class="details-wrapper-right-card-box-item-right-p"><?= $produit->id ?? '' ?></p>
                            </div>
                        </div>
                        <div class="details-wrapper-right-card-box-item">
                            <div class="details-wrapper-right-card-box-item-left">
                                <div class="details-wrapper-right-card-box-item-left-icon">
                                    <i class="fa-solid fa-boxes-stacked"></i>
                                </div>
                            </div>
                            <div class="details-wrapper-right-card-box-item-right">
                                <span class="details-wrapper-right-card-box-item-right-span">Quantité en Stock</span>
                                <p class="details-wrapper-right-card-box-item-right-p"><?= $produit->quantite ?? '' ?></p>
                            </div>
                        </div>
                        <div class="details-wrapper-right-card-box-item">
                            <div class="details-wrapper-right-card-box-item-left">
                                <div class="details-wrapper-right-card-box-item-left-icon">
                                    <i class="fa-solid fa-truck"></i>
                                </div>
                            </div>
                            <div class="details-wrapper-right-card-box-item-right">
                                <span class="details-wrapper-right-card-box-item-right-span">Fournisseur</span>
                                <p class="details-wrapper-right-card-box-item-right-p"><?= $produit->fournisseur ?? '' ?></p>
                            </div>
                        </div>
                        <div class="details-wrapper-right-card-box-item">
                            <div class="details-wrapper-right-card-box-item-left">
                                <div class="details-wrapper-right-card-box-item-left-icon">
                                    <i class="fa-solid fa-calendar-plus"></i>
                                </div>
                            </div>
                            <div class="details-wrapper-right-card-box-item-right">
                                <span class="details-wrapper-right-card-box-item-right-span">Date de Création</span>
                                <p class="details-wrapper-right-card-box-item-right-p"><?= $produit->createdAt ?? '' ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
      </div>
</div>

</main>

 <script src="../assets/fontawesome6/js/all.min.js"></script>
 <script src="../assets/js/nav.js"></script>


</body>
</html>