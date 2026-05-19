<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Créer un compte magasinier</p>
         <a href="/?url=magasiniers">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="POST" class="update-categories-form">
            <div class="containRegister-right-box-message">
               <?php if (isset($errors['full'])) {  ?>
               <p class="error-message"><?= htmlspecialchars($errors['full']) ?></p>
               <?php } ?>
               
               <?php if (isset($errors['password'])) {  ?>
               <p class="error-message"><?= htmlspecialchars($errors['password']) ?></p>
               <?php } ?>  
               
               <?php if (isset($errors['email'])) {  ?>
               <p class="error-message"><?= htmlspecialchars($errors['email']) ?></p>
               <?php } ?> 
               
               <?php if (isset($errors['nom'])) {  ?>
               <p class="error-message"><?= htmlspecialchars($errors['nom']) ?></p>
               <?php } ?> 
            </div>
            
            <div class="update-categories">
                    <div>
                        <label for=""class="update-categories-form-label">Nom</label>
                        <input 
                            type="text" 
                            name="nom" id="" 
                            value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                           class="update-categories-form-input"
                            placeholder="Votre nom">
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
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            class="update-categories-form-input" placeholder="Votre email@gmail.com">   
                    </div> 
                    <div>
                        <select class="update-categories-form-input"  name="location" id="" style="display: none;">
                           <option value="" selected disabled>Selectionner un location</option>
                           <?php foreach ($locations as $location) {  ?>
                              <option value="<?= $_SESSION['user']->id_location ?>" selected><?= $_SESSION['user']->id_location ?></option>
                              <?php } ?>
                        </select>
                     </div>
                    <div>
                        <label for="" class="update-categories-form-label">Mot de passe</label>
                        <input type="password" 
                              name="password" 
                              class="update-categories-form-input" 
                              placeholder="Votre code secret">  
                    </div>
                    <div>
                        <label for="" class="update-categories-form-label">Mot de passe confirmation</label>
                        <input type="password" 
                              name="password_confirmation"  
                              class="update-categories-form-input" 
                              placeholder="Confirmez votre code secret">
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