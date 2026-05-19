<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Modifier un fournisseur</p>
         <a href="/?url=superAdmin/fournisseurs">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="post" class="update-categories-form">
            <div class="containRegister-right-box-message">
               <?php if (isset($errors['full'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['full']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['nom'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['nom']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['email'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['email']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['telephone'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['telephone']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['address'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['address']) ?></p>
               <?php endif; ?>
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