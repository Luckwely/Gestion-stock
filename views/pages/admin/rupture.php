
    <!-- -------- main ------------  -->
     <main class="main">

            <?php require_once ROOT . "/views/pages/partials/header.php"; ?>

            <div class="produit-body">
                <div class="produit-body-head">
                    <p class="produit-body-head-p">Liste des produits en rupture</p>
                    <a href="/?url=produit">
                        <button class="produit-body-head-btn"></i>Retour</button>
                    </a>
                </div>

                <!-- ---- SEARCH ------  -->
                <form method="GET">
                    <div class="produit-body-search">
                        <input type="hidden" name="url" value="liste_ruptures">
                        <div style="display: flex; gap: 0.5rem;">
                            <input 
                                type="search" 
                                name="nom" 
                                value="<?= $_GET['nom'] ?? '' ?>"
                                placeholder="Rechercher par un nom du produit..." 
                                class="produit-body-search-input" style="width: 66%;">
                             <div class="produit-body-search-btn">
                                <button type="submit" class="produit-body-search-btn2">
                                    <i class="fa-solid fa-magnifying-glass"></i> 
                                </button>
    
                                <a href="/?url=produit">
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
                                <th class="produit-body-list-box-table-th">Photos</th>
                                <th class="produit-body-list-box-table-th">Nom</th>
                                <th class="produit-body-list-box-table-th">Quantité</th>
                                <th class="produit-body-list-box-table-th">Actions</th>			 			
                            </tr>
                            <?php if (!empty($produits)) {  ?>

                                <?php foreach ($produits as $produit) { ?>
                                    <tr class="produit-body-list-box-table-tr">
                                        <td class="produit-body-list-box-table-td">
                                            <img src="../assets/images/imageProduits/<?=$produit->image ?>" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 10px; border: solid 1px black;">
                                        </td>
                                        <td class="produit-body-list-box-table-td"><?= $produit->nom ?? '' ?></td>
                                        <td class="produit-body-list-box-table-td">
                                            <?php   
                                                $quantite = $produit->stock_actuel ?? 0; 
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
                                        <td class="produit-body-list-box-table-td" id="btn">
                                            <a href="/?url=update/produit&id=<?= $produit->id ?? '' ?>">
                                                <div class="produit-body-list-box-table-td-btn" id="update">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </div>
                                            </a>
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
                                <a href="/?url=liste_ruptures&page=<?= $page - 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
                                    <i class="fa-solid fa-chevron-left"></i> Précédent
                                </a>
                            <?php endif; ?>

                            <span style="font-weight: bold;">Page <?= $page ?> sur <?= $totalPages ?></span>

                            <?php if ($page < $totalPages): ?>
                                <a href="/?url=liste_ruptures&page=<?= $page + 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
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