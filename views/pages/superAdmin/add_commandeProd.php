<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Ajouter un produit</p>
         <a href="/?url=superAdmin/commandes">
            <button class="produit-body-head-btn">Annuler</button>
         </a>
      </div>
      
      <div class="produit-body-list">
            <div class="update-categories">
               <div class="containRegister-right-box-message">
                  <?php if (isset($error['full'])): ?>
                     <p class="error-message"><?= htmlspecialchars($error['full']) ?></p>
                  <?php endif; ?>
                  <?php if (isset($error['qte'])): ?>
                     <p class="error-message"><?= htmlspecialchars($error['qte']) ?></p>
                  <?php endif; ?>
                  <?php if (isset($error['stock'])): ?>
                     <p class="error-message"><?= htmlspecialchars($error['stock']) ?></p>
                  <?php endif; ?>
               </div>
               <form method="post" class="update-categories-form">
                  <input type="hidden" name="id_commande" value="<?= (int)($id_commande ?? 0) ?>">
                  <input type="hidden" name="id_location" value="<?= (int)($id_location ?? 0) ?>">

                     <div>
                        <label class="update-categories-form-label" for="">Nom du Produit</label>
                        <select name="id_produit" class="update-categories-form-input" required>
                              <option value="" disabled <?= empty($_POST['id_produit']) ? 'selected' : '' ?>>Choisir un produit</option>
                              <?php foreach ($produits as $produit) { ?>
                                 <option
                                    value="<?= (int)($produit->id ?? 0) ?>"
                                    <?= ($produit->quantite <= 0) ? 'disabled' : '' ?>
                                    <?= (isset($_POST['id_produit']) && $_POST['id_produit'] == $produit->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($produit->nom ?? '') ?> 
                                    (Stock: <?= (int)($produit->quantite ?? 0) ?>)
                                 </option>
                              <?php } ?>
                        </select>
                     </div>
                     
                     <div>
                        <label class="update-categories-form-label" for="">Quantité</label>
                        <input 
                           class="update-categories-form-input"  
                           type="number" 
                           name="quantite"
                           min="1"
                           step="1"
                           value="<?= htmlspecialchars($_POST['quantite'] ?? '') ?>">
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