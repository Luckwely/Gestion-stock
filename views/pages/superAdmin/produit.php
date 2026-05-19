
    <!-- -------- main ------------  -->
     <main class="main">

            <?php require_once ROOT . "/views/pages/partials/header.php"; ?>

            <div class="produit-body">
                <div class="produit-body-head">
                    <p class="produit-body-head-p">Listes des Produits</p>
                    <a href="/?url=superAdmin/add/produit">
                        <button class="produit-body-head-btn"><i class="fa-solid fa-plus"></i> Ajouter Produit</button>
                    </a>
                </div>

                <!-- ---- SEARCH ------  -->
                <form method="GET">
                    <div class="produit-body-search">
                        <input type="hidden" name="url" value="superAdmin/produit">
                        <div style="display: flex; gap: 0.5rem;">
                            <input 
                                type="search" 
                                name="nom" 
                                value="<?= $_GET['nom'] ?? '' ?>"
                                placeholder="Rechercher par un nom du produit..." 
                                class="produit-body-search-input" style="width: 300px;">
                            <select name="categorie" id="" class="produit-body-search-select">
                                <option value="" selected>Toutes Catégories</option>
                                
                                <?php foreach ($categoriesForFilter as $categorie) {  ?>
                                <option value="<?= $categorie->nom ?>" <?= (isset($_GET['categorie']) && $_GET['categorie'] === $categorie->nom) ? 'selected' : '' ?>><?= htmlspecialchars($categorie->nom ?? '') ?></option>
                                <?php } ?>
                                
                            </select>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <select name="location" id="" class="produit-body-search-select">
                                <option value="" selected>Toutes Locations</option>
                                
                                <?php foreach ($locationForFilter as $location) {  ?>
                                <option value="<?= $location->nom ?>" <?= (isset($_GET['location']) && $_GET['location'] === $location->nom) ? 'selected' : '' ?>><?= htmlspecialchars($location->nom ?? '') ?></option>
                                <?php } ?>
                                
                            </select>
                            <div class="produit-body-search-btn">
                                <button type="submit" class="produit-body-search-btn2">
                                    <i class="fa-solid fa-magnifying-glass"></i> 
                                </button>
    
                                <a href="/?url=superAdmin/produit">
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
                                <th class="produit-body-list-box-table-th">Photo</th>
                                <th class="produit-body-list-box-table-th">Nom</th>
                                <th class="produit-body-list-box-table-th">Prix U.</th>
                                <th class="produit-body-list-box-table-th">Qte</th>
                                <th class="produit-body-list-box-table-th">Location</th>
                                <th class="produit-body-list-box-table-th">Actions</th>			 			
                            </tr>
                            <?php if (!empty($produits)) {  ?>

                                <?php foreach ($produits as $produit) { ?>
                                    <tr class="produit-body-list-box-table-tr">
                                        <td class="produit-body-list-box-table-td">
                                            <img src="../assets/images/imageProduits/<?= htmlspecialchars($produit->image ?? '') ?>" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 10px; border: solid 1px black;">
                                        </td>
                                        <td class="produit-body-list-box-table-td"><?= htmlspecialchars($produit->nom ?? '' ) ?></td>
                                        <td class="produit-body-list-box-table-td"><?= $produit->prix ?? '' ?> Ar</td>
                                        <td class="produit-body-list-box-table-td">
                                            <?php   
                                                $quantite = $produit->quantite ?? 0; 
                                                $bgcolor = '';
                                                $textColor = 'white';

                                                if ($quantite < 10) {
                                                    $bgcolor = '#ef4444';
                                                }elseif ($quantite >=10 && $quantite <= 20) {
                                                    $bgcolor = '#f59e0b';
                                                    }elseif ($quantite > 20 ) {
                                                        $bgcolor = '#10b981';
                                                }
                                            ?>
                                            <span style="background-color: <?= $bgcolor ?>; border-radius: 5px; font-weight: bold; display: inline-block; min-width: 30px; text-align: center;">
                                                <?= $quantite ?>
                                            </span>
                                        </td>
                                        <td class="produit-body-list-box-table-td"><?= htmlspecialchars($produit->location ?? '') ?></td>
                                        <td class="produit-body-list-box-table-td" id="btn">
                                            <a href="/?url=superAdmin/details/produit&id=<?= $produit->id ?? '' ?>" style="color: black;">
                                                <div class="produit-body-list-box-table-td-btn" id="view">
                                                    <i class="fa-solid fa-eye"></i>
                                                </div>
                                            </a>
                                            <a href="/?url=superAdmin/update/produit&id=<?= htmlspecialchars($produit->id ?? '') ?>">
                                                <div class="produit-body-list-box-table-td-btn" id="update">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </div>
                                            </a>
                                        <div class="add-product-container" id="global-delete-modal">
                                            <div class="add-product-container-box">
                                                <h3 class="add-product-container-box-h3">Confirmation</h3>
                                                <p class="add-product-container-box-p">Êtes-vous sûr de vouloir supprimer cette produit ?</p>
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
                                            <button class="produit-body-list-box-table-td-btn" id="delete" data-id="<?= $produit->id ?>">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                            <!-- <form method="post">
                                                <input type="hidden" name="id" value="<-?= $produit->id ?>">
                                                <button type="submit" class="produit-body-list-box-table-td-btn" id="delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form> -->
                                        </td>
                                    </tr>
                                <?php } ?>

                            <?php }else { ?>
                                
                                <tr class="produit-body-list-box-table-tr">
                                        <td class="produit-body-list-box-table-td" colspan="6" style="text-align:center; font-size: 1rem; padding: 3rem;">Aucun produit trouvé.</td>
                                    </tr>
                            <?php }?>
                        </table>
                        <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 20px; padding-bottom: 20px;">
                            
                            <?php if ($page > 1): ?>
                                <a href="/?url=superAdmin/produit&page=<?= $page - 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
                                    <i class="fa-solid fa-chevron-left"></i> Précédent
                                </a>
                            <?php endif; ?>

                            <span style="font-weight: bold;">Page <?= $page ?> sur <?= $totalPages ?></span>

                            <?php if ($page < $totalPages): ?>
                                <a href="/?url=superAdmin/produit&page=<?= $page + 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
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