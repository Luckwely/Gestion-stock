
    <!-- -------- main ------------  -->
     <main class="main">

            <?php require_once ROOT . "/views/pages/partials/header.php"; ?>

            <div class="produit-body">
                <div class="produit-body-head">
                    <p class="produit-body-head-p">Annuaire des Magasiniers</p>
                    <a href="/?url=magasinier/add/magasinier">
                        <button class="produit-body-head-btn"><i class="fa-solid fa-plus"></i> Créer un compte magasinier</button>
                    </a>
                </div>

                               <!-- ---- SEARCH ------  -->
                <form method="GET">
                    <div class="produit-body-search">
                        <input type="hidden" name="url" value="magasiniers">
                        <input 
                            type="search" 
                            name="nom" 
                            value="<?= $_GET['nom'] ?? '' ?>"
                            placeholder="Rechercher par un nom..." 
                            class="produit-body-search-input">
                        <div class="produit-body-search-btn">
                            <button type="submit" class="produit-body-search-btn2">
                                <i class="fa-solid fa-magnifying-glass"></i> Rechercher 
                            </button>

                            <a href="/?url=magasinier/magasiniers">
                                <div class="produit-body-search-btn1">
                                    <i class="fa-solid fa-arrows-rotate"></i> Réinitialiser 
                                </div>
                            </a>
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
                                <th class="produit-body-list-box-table-th">Actions</th>			 			
                            </tr>
                            <?php if (!empty($magasiniers)) { ?>
                                <?php foreach ($magasiniers as $magasinier) { ?>
                                <tr class="produit-body-list-box-table-tr">
                                    <td class="produit-body-list-box-table-td"><?= $magasinier->nom ?? '' ?></td>
                                    <td class="produit-body-list-box-table-td"><?= $magasinier->email ?? '' ?></td>
                                    <td class="produit-body-list-box-table-td" id="btn">
                                        <a href="/?url=magasinier/update/magasinier&id=<?= $magasinier->id ?? '' ?>">
                                            <div class="produit-body-list-box-table-td-btn" id="update">
                                                <i class="fa-solid fa-pencil"></i>
                                            </div>
                                        </a>
                                        <form method="post">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $magasinier->id ?? '' ?>">
                                            <button type="submit" class="produit-body-list-box-table-td-btn" id="delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr class="produit-body-list-box-table-tr">
                                    <td class="produit-body-list-box-table-td" colspan="4" style="text-align:center; font-size: 1rem; padding: 3rem;">Aucun Magasinier trouvé.</td>
                                </tr>
                            <?php }?>
                        </table>
                        <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 20px; padding-bottom: 20px;">
                            
                            <?php if ($page > 1): ?>
                                <a href="/?url=magasinier/magasiniers&page=<?= $page - 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
                                    <i class="fa-solid fa-chevron-left"></i> Précédent
                                </a>
                            <?php endif; ?>

                            <span style="font-weight: bold;">Page <?= $page ?> sur <?= $totalPages ?></span>

                            <?php if ($page < $totalPages): ?>
                                <a href="/?url=magasinier/magasiniers&page=<?= $page + 1 ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333;">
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