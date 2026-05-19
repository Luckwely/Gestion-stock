<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Modifier un compte magasinier</p>
         <a href="/?url=superAdmin/magasiniers">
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

               <?php if (isset($errors['location'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['location']) ?></p>
               <?php endif; ?>

               <?php if (isset($errors['password'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['password']) ?></p>
               <?php endif; ?>
            </div>

            <div class="update-categories">

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="id" 
                           value="<?= $magasinier->id ?? '' ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Nom</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="nom" 
                           value="<?= htmlspecialchars($magasinier->nom ?? '') ?>">
                     </div>
                    <div>
                        <select name="role" id="" class="update-categories-form-input" style="display: none;">
                           <option value="magasinier" selected>Magasinier</option>
                        </select>
                    </div>
                    <div>
                        <label for="" class="update-categories-form-label">Email</label>
                        <input 
                            type="text" 
                            name="email" id="" 
                            value="<?= htmlspecialchars($magasinier->email ?? '') ?>"
                            class="update-categories-form-input" placeholder="Votre email@gmail.com">   
                    </div> 
                    <div>
                        <label class="update-categories-form-label" for="">Location</label>
                        <select class="update-categories-form-input"  name="location" id="">
                           <option value="" selected disabled>Selectionner un location</option>
                           <?php foreach ($locations as $location) {  ?>
                              <option value="<?= (int)($location->id ?? 0) ?>" <?= ($location->id == $magasinier->id_location) ? 'selected' : '' ?>><?= htmlspecialchars($location->nom ?? '') ?></option>
                              <?php } ?>
                        </select>
                     </div>
                     <div>
                        <label class="update-categories-form-label" for="">Mot de passe</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="password">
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