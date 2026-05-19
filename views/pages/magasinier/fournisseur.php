

    <!-- -------- main ------------  -->
     <main class="main">
        
            <?php require_once ROOT . "/views/pages/partials/header.php"; ?>

            <div class="produit-body">
                <div class="produit-body-head">
                    <p class="produit-body-head-p">Listes des Fournisseurs</p>
                    <a href="/?url=magasinier/add/fournisseur">
                        <button class="produit-body-head-btn"><i class="fa-solid fa-plus"></i> Ajouter Fournisseur</button>
                    </a>
                </div>

                <!-- ---- SEARCH ------  -->
                <form method="GET">
                    <div class="produit-body-search">
                        <input type="hidden" name="url" value="magasinier/fournisseurs">
                        <div style="display: flex; gap: 0.5rem;">
                            <input 
                                type="search" 
                                name="nom" 
                                value="<?= $_GET['nom'] ?? '' ?>"
                                placeholder="Rechercher par un nom..." 
                                class="produit-body-search-input" style="width: 66%;">
                            <div class="produit-body-search-btn">
                                <button type="submit" class="produit-body-search-btn2">
                                    <i class="fa-solid fa-magnifying-glass"></i> 
                                </button>
    
                                <a href="/?url=magasinier/fournisseurs">
                                    <div class="produit-body-search-btn1">
                                        <i class="fa-solid fa-arrows-rotate"></i> 
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- ----------------------  -->


                <div class="produit-body-list">
                    <div class="produit-body-list-box">
                        <table class="produit-body-list-box-table">
                            <tr class="produit-body-list-box-table-tr">
                                <th class="produit-body-list-box-table-th">Nom</th>
                                <th class="produit-body-list-box-table-th">Email</th>
                                <th class="produit-body-list-box-table-th">Téléphone</th>
                                <th class="produit-body-list-box-table-th">Adresse</th>
                                <th class="produit-body-list-box-table-th">Actions</th>			 			
                            </tr>
                            <?php if (!empty($fournisseurs)) { ?>
                            <?php foreach ($fournisseurs as $fournisseur) { ?>
                                <tr class="produit-body-list-box-table-tr">
                                    <td class="produit-body-list-box-table-td"><?= $fournisseur->nom ?? '' ?></td>
                                    <td class="produit-body-list-box-table-td"><?= $fournisseur->email ?? '' ?></td>
                                    <td class="produit-body-list-box-table-td"><?= $fournisseur->telephone ?? '' ?></td>
                                    <td class="produit-body-list-box-table-td"><?= $fournisseur->address ?? '' ?></td>
                                    <td class="produit-body-list-box-table-td" id="btn">
                                        <a href="/?url=magasinier/update/fournisseur&id=<?= $fournisseur->id ?>">
                                            <div class="produit-body-list-box-table-td-btn" id="update">
                                                <i class="fa-solid fa-pencil"></i>
                                            </div>
                                        </a>
                                        <div class="add-product-container" id="global-delete-modal">
                                            <div class="add-product-container-box">
                                                <h3 class="add-product-container-box-h3">Confirmation</h3>
                                                <p class="add-product-container-box-p">Êtes-vous sûr de vouloir supprimer cette fournisseur ?</p>
                                                <div class="add-product-container-box-btn">
                                                    <form method="post">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" id="modal-delete-id">
                                                        <button type="submit" class="add-product-container-box-btn-item">
                                                            Supprimer
                                                        </button>
                                                    </form>
                                                    <button class="add-product-container-box-btn-item2 close-add-btn">Annuler</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="addBtn">
                                            <button class="produit-body-list-box-table-td-btn" id="delete" data-id="<?= $fournisseur->id ?>">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                        <!-- <form method="post">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<-?= $fournisseur->id ?>">
                                            <button type="submit" class="produit-body-list-box-table-td-btn" id="delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form> -->
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php }else { ?>
                                <tr class="produit-body-list-box-table-tr">
                                    <td class="produit-body-list-box-table-td" colspan="4" style="text-align:center; font-size: 1rem; padding: 3rem;">Aucun Fournisseur trouvé.</td>
                                </tr>
                            <?php } ?>
                
                        </table>

                        <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 20px; padding-bottom: 20px;">
                            
                            <?php if ($page > 1): ?>
                                <a href="/?url=magasinier/fournisseurs&page=<?= $page - 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
                                    <i class="fa-solid fa-chevron-left"></i> Précédent
                                </a>
                            <?php endif; ?>

                            <span style="font-weight: bold;">Page <?= $page ?> sur <?= $totalPages ?></span>

                            <?php if ($page < $totalPages): ?>
                                <a href="/?url=magasinier/fournisseurs&page=<?= $page + 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
                                    Suivant <i class="fa-solid fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            </div>

     </main>
    </div>
 <script src="../assets/fontawesome6/js/all.min.js"></script>
 <script src="../assets/js/nav.js"></script>
 <script src="../assets/js/add.js"></script>
  <script src="../assets/js/update.js"></script>

</body>
</html>