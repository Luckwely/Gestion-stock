<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Ajouter un produit</p>
         <a href="/?url=magasinier/commandes">
            <button class="produit-body-head-btn">Annuler</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="post" class="update-categories-form">
            <div class="containRegister-right-box-message">
                <?php if (isset($error['produit'])): ?>
                    <p class="error-message"><?= htmlspecialchars($errors['produit']) ?></p>
                <?php endif; ?>
                <?php if (isset($error['quantite'])): ?>
                    <p class="error-message"><?= htmlspecialchars($errors['quantite']) ?></p>
                <?php endif; ?>
                <?php if (isset($error['stock'])): ?>
                    <p class="error-message"><?= htmlspecialchars($errors['stock']) ?></p>
                <?php endif; ?>
            </div>

            <div class="update-categories">
                     <div>
                        <label class="update-categories-form-label" for="">Nom du Produit</label>
                        <select name="id_produit" class="update-categories-form-input">
                              <option value="" selected disabled>Choisir un produit</option>
                              <?php foreach ($produits as $produit) { ?>
                                 <option value="<?= (int)$produit->id ?>" <?= $produit->quantite <= 0 ? 'disabled' : '' ?>>
                                    <?= htmlspecialchars($produit->nom) ?> (Stock: <?= (int)$produit->quantite ?>)
                                 </option>
                              <?php } ?>
                        </select>
                     </div>
                     
                     <div>
                        <label class="update-categories-form-label" for="">Quantité</label>
                        <input 
                           class="update-categories-form-input"  
                           type="number" 
                           name="quantite">
                     </div>

                     <div style="display: flex; gap: 10px;">
                        <button type="submit" name="action" value="add_more" class="update-categories-form-btn">
                           Ajouter et Continuer
                        </button>
                        <button type="submit" name="action" value="finish" class="update-categories-form-btn" style="background-color: #28a745;">
                           Enregistrer et Terminer
                        </button>
                     </div>

               </form>
            </div>
      </div>
</div>

</main>

 <script src="../assets/fontawesome6/js/all.min.js"></script>
 <script src="../assets/js/nav.js"></script>

</body>
</html>