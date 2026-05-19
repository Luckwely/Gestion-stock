<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Modifier un produit</p>
         <a href="/?url=magasinier/produit">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="post" class="update-categories-form" enctype="multipart/form-data">

            <div class="containRegister-right-box-message">
               <?php if (isset($errors['full'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($errors['full']) ?></p>
               <?php } ?>
               <?php if (isset($errors['nom'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($errors['nom']) ?></p>
               <?php } ?>
               <?php if (isset($errors['id_categorie'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($errors['id_categorie']) ?></p>
               <?php } ?>
               <?php if (isset($errors['id_fournisseur'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($errors['id_fournisseur']) ?></p>
               <?php } ?>
               <?php if (isset($errors['prix'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($errors['prix']) ?></p>
               <?php } ?>
               <?php if (isset($errors['quantite'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($errors['quantite']) ?></p>
               <?php } ?>
               <?php if (isset($errors['image'])) {  ?>
                  <p class="error-message"><?= htmlspecialchars($errors['image']) ?></p>
               <?php } ?>
            </div>

            <div class="update-categories">

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="id" 
                           value="<?= htmlspecialchars($produit->id ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Nom du Produit</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="nom" 
                           value="<?= htmlspecialchars($produit->nom ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Catégorie</label>
                        <select class="update-categories-form-input"  name="id_categorie" id="">
                           <option value="" selected disabled>Selectionner un catégorie</option>
                           <?php foreach ($categories as $categorie) {  ?>
                                 <option 
                                    value="<?= $categorie->id ?>" <?= ($categorie->id == $produit->id_categorie) ? 'selected' : '' ?>> <?= htmlspecialchars($categorie->nom) ?>
                                 </option>
                           <?php } ?>
                        </select>
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Fournisseur</label>
                        <select class="update-categories-form-input"  name="id_fournisseur" id="">
                           <option value="" selected disabled>Selectionner un fournisseur</option>
                           <?php foreach ($fournisseurs as $fournisseur) { ?>
                                 <option value="<?= $fournisseur->id ?? '' ?>" <?= ($fournisseur->id == $produit->id_fournisseur) ? 'selected' : '' ?>><?= htmlspecialchars($fournisseur->nom ?? '') ?></option>
                           <?php } ?>
                        </select>
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Prix</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="prix" 
                           value="<?= htmlspecialchars($produit->prix ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Quantité</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="quantite" 
                           value="<?= htmlspecialchars($produit->quantite ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Importer un image</label>
                        <input 
                           class="update-categories-form-input"  
                           type="file" 
                           name="image">
                     </div>

                     <div>
                        <input 
                           class="update-categories-form-input"  
                           type="hidden" 
                           name="id_location"
                           value="<?=(int) ($_SESSION['user']->id_location ?? 0) ?>">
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