<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Modifier un fournisseur</p>
         <a href="/?url=magasinier/fournisseurs">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="post" class="update-categories-form">

            <div class="containRegister-right-box-message">
               <?php if (isset($error['full'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($error['full']) ?></p>
               <?php } ?>
               <?php if (isset($error['nom'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($error['nom']) ?></p>
               <?php } ?>
               <?php if (isset($error['email'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($error['email']) ?></p>
               <?php } ?>
               <?php if (isset($error['telephone'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($error['telephone']) ?></p>
               <?php } ?>
               <?php if (isset($error['address'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($error['address']) ?></p>
               <?php } ?>
            </div>

            <div class="update-categories">

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="id" 
                           value="<?= htmlspecialchars($fournisseur->id ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Nom du Fournisseur</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="nom" 
                           value="<?= htmlspecialchars($fournisseur->nom ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Email</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="email" 
                           value="<?= htmlspecialchars($fournisseur->email ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Telephone</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="telephone" 
                           value="<?= htmlspecialchars($fournisseur->telephone ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Adresse</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="address" 
                           value="<?= htmlspecialchars($fournisseur->address ?? '') ?>">
                     </div>

                     <button type="submit" class="update-categories-form-btn">Enregistrer</button>

               </form>
            </div>
      </div>
</div>

</main>

 <script src="../assets/fontawesome6/js/all.min.js"></script>
 <script src="../assets/js/nav.js"></script>


</body>
</html>