<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Informations du Client (passage)</p>
         <a href="/?url=magasinier/intermediate_commande">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="post" class="update-categories-form">
      <!-- Error messages -->
            <div class="containRegister-right-box-message">
               <?php if (isset($errors['full'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['full']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['nom'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['nom']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['adresse'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['adresse']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['phone'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['phone']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['email'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['email']) ?></p>
               <?php endif; ?>
            </div>

            <div class="update-categories">

                     <div>
                        <label class="update-categories-form-label" for="">Nom:</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="nom"
                           value="<?= htmlspecialchars($nom ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Adresse</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="adresse"
                           value="<?= htmlspecialchars($adresse ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Telephone</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="phone"
                           value="<?=  htmlspecialchars($phone) ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Email:</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="email"
                           value="<?= htmlspecialchars($email ?? '') ?>">
                     </div>

                     <div>
                        
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="is_guest"
                           value="1">
                     </div>

                     <div>
                        
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="id_location"
                           value="<?= (int) ($_SESSION['user']->id_location ?? 0) ?>">
                     </div>

                     <button type="submit" class="update-categories-form-btn">Suivant</button>

               </form>
            </div>
      </div>
</div>

</main>

 <script src="../assets/fontawesome6/js/all.min.js"></script>
 <script src="../assets/js/nav.js"></script>

</body>
</html>