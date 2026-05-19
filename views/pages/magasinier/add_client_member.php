<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Informations du Client</p>
         <a href="/?url=magasinier/intermediate_commande">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
            <div class="update-categories">
               <form method="post" class="update-categories-form">
                  
                     <div>
                        <label class="update-categories-form-label" for="">Nom:</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="nom">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Adresse</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="adresse">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Telephone</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="phone">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Email:</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="email">
                     </div>

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="is_guest"
                           value="0">
                     </div>

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="id_location"
                           value="<?= $_SESSION['user']->id_location ?>">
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