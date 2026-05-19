<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Informations du Client (passage)</p>
         <a href="/?url=superAdmin/intermediate_commande">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="post" class="update-categories-form">
            <div class="containRegister-right-box-message">
               <?php if (isset($error['full'])): ?>
                  <p class="error-message"><?= htmlspecialchars($error['full']) ?></p>
               <?php endif; ?>
               <?php if (isset($error['nom'])): ?>
                  <p class="error-message"><?= htmlspecialchars($error['nom']) ?></p>
               <?php endif; ?>
               <?php if (isset($error['adresse'])): ?>
                  <p class="error-message"><?= htmlspecialchars($error['adresse']) ?></p>
               <?php endif; ?>
               <?php if (isset($error['phone'])): ?>
                  <p class="error-message"><?= htmlspecialchars($error['phone']) ?></p>
               <?php endif; ?>
               <?php if (isset($error['email'])): ?>
                  <p class="error-message"><?= htmlspecialchars($error['email']) ?></p>
               <?php endif; ?>
            </div>
            <div class="update-categories">
                  
                     <div>
                        <label class="update-categories-form-label" for="">Nom:</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="nom"
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Adresse</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="adresse"
                           value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Telephone</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="phone"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Email:</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                     </div>

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="is_guest"
                           value="1">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Location</label>
                        <select class="update-categories-form-input"  name="id_location" id="">
                           <option value="" disabled <?= empty($_POST['id_location']) ? 'selected' : '' ?>>Selectionner un location</option>
                           <?php foreach ($locations as $location) {  ?>
                              <option
                                 value="<?= (int)($location->id ?? 0) ?>"
                                 <?= (isset($_POST['id_location']) && $_POST['id_location'] == $location->id) ? 'selected' : '' ?>>
                                 <?= htmlspecialchars($location->nom ?? '') ?> 
                              </option>
                           <?php } ?>
                        </select>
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