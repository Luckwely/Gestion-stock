<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Ajouter un Client</p>
         <a href="/?url=superAdmin/client">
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
                           name="nom_client"
                           value="<?= htmlspecialchars($_POST['nom_client'] ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Adresse</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="adresse_client"
                           value="<?= htmlspecialchars($_POST['adresse_client'] ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Telephone</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="phone_client"
                           value="<?= htmlspecialchars($_POST['phone_client'] ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Email:</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="email_client"
                           value="<?= htmlspecialchars($_POST['email_client'] ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Location</label>
                        <select class="update-categories-form-input"  name="id_location" id="">
                           <option value="" disabled <?= empty($_POST['id_location']) ? 'selected' : '' ?>>Selectionner un location</option>
                           <?php foreach ($locations as $location) {  ?>
                              <option value="<?= $location->id ?? '' ?>"><?= $location->nom ?? '' ?></option>
                              <?php } ?>
                        </select>
                     </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="action" value="finish" class="update-categories-form-btn">
                          <i class="fas fa-save"></i> Terminer
                        </button>
                        <button type="submit" name="action" value="order" class="update-categories-form-btn" style="background-color: #28a745;">
                          <i class="fas fa-shopping-cart"></i> Commander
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