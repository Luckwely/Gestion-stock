<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Modifier un produit</p>
         <a href="/?url=superAdmin/produit">
            <button class="produit-body-head-btn"></i>Retour</button>
         </a>
      </div>
      
      <div class="produit-body-list">
         <form method="post" class="update-categories-form" enctype="multipart/form-data">
            <div class="containRegister-right-box-message">
               <?php if (isset($errors['full'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['full']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['nom'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['nom']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['prix'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['prix']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['quantite'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['quantite']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['id_categorie'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['id_categorie']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['id_fournisseur'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['id_fournisseur']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['id_location'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['id_location']) ?></p>
               <?php endif; ?>
               <?php if (isset($errors['image'])): ?>
                  <p class="error-message"><?= htmlspecialchars($errors['image']) ?></p>
               <?php endif; ?>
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
                           value="<?= htmlspecialchars($_POST['nom'] ?? $produit->nom ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Catégorie</label>
                        <select class="update-categories-form-input"  name="id_categorie" id="">
                           <option value="" selected disabled>Selectionner un catégorie</option>
                           <?php foreach ($categories as $categorie) {  ?>
                                 <option 
                                    value="<?= (int)($categorie->id ?? 0) ?>"
                                    <?= ((isset($_POST['id_categorie']) ? $_POST['id_categorie'] : ($produit->id_categorie ?? '')) == $categorie->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categorie->nom ?? '') ?>
                                 </option>
                           <?php } ?>
                        </select>
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Fournisseur</label>
                        <select class="update-categories-form-input"  name="id_fournisseur" id="">
                           <option value="" selected disabled>Selectionner un fournisseur</option>
                           <?php foreach ($fournisseurs as $fournisseur) { ?>
                                 <option 
                                    value="<?= (int)($fournisseur->id ?? 0) ?>"
                                    <?= ((isset($_POST['id_fournisseur']) ? $_POST['id_fournisseur'] : ($produit->id_fournisseur ?? '')) == $fournisseur->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fournisseur->nom ?? '') ?>
                                 </option>
                           <?php } ?>
                        </select>
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Location</label>
                        <select class="update-categories-form-input"  name="id_location" id="">
                           <option value="" selected disabled>Selectionner un location</option>
                           <?php foreach ($locations as $location) {  ?>
                              <option 
                                 value="<?= (int)($location->id ?? 0) ?>"
                                 <?= ((isset($_POST['id_location']) ? $_POST['id_location'] : ($produit->id_location ?? '')) == $location->id) ? 'selected' : '' ?>>
                                 <?= htmlspecialchars($location->nom ?? '') ?>
                              </option>
                           <?php } ?>
                        </select>
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Prix</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="prix" 
                           value="<?= htmlspecialchars($_POST['prix'] ?? $produit->prix ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Quantité</label>
                        <input 
                           class="update-categories-form-input"  
                           type="text" 
                           name="quantite" 
                           value="<?= htmlspecialchars($_POST['quantite'] ?? $produit->quantite ?? '') ?>">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Image actuelle</label>
                        <img 
                           src="../assets/images/imageProduits/<?= htmlspecialchars($produit->image ?? '') ?>" 
                           alt="image actuelle" 
                           style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #ccc; display: block; margin-bottom: 8px;">
                     </div>

                     <div>
                        <label class="update-categories-form-label" for="">Changer l'image (optionnel)</label>
                        <input 
                           class="update-categories-form-input"  
                           type="file" 
                           name="image">
                        <small style="color: #888;">Laisser vide pour garder l'image actuelle.</small>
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