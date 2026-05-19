<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Modifier une Catégorie</p>
         <a href="/?url=magasinier/categories">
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
               <?php if (isset($error['description'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($error['description']) ?></p>
               <?php } ?>
            </div>
            
            <div class="update-categories">

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="id" 
                           value="<?= htmlspecialchars($categories->id ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Nom de la Catégorie</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="nom" 
                           value="<?= htmlspecialchars($categories->nom ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Description</label>
                        <textarea 
                           class="update-categories-form-textarea"  
                           name="description"><?= htmlspecialchars($categories->description ?? '') ?></textarea>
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