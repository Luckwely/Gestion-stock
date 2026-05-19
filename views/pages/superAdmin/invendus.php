<!-- -------- main ------------  -->
<main class="main">

    <?php require_once ROOT . "/views/pages/partials/header.php"; ?>

    <div class="produit-body">
        <div class="produit-body-head">
            <p class="produit-body-head-p">Produits Invendus</p>
            <div style="display: flex; gap: 10px;">
                <a href="/?url=home">
                    <button class="produit-body-head-btn"></i>Retour</button>
                </a>
            </div>
        </div>

        <!-- Filtres -->
        <div style="background: #fff; padding: 10px 0; margin-bottom: 5px;">
            <form method="get" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <input type="hidden" name="url" value="invendus">
                
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 14px;">Période d'analyse</label>
                    <select name="jours" style="padding: 10px 1rem; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; min-width: 250px;">
                        <option value="7" <?= $jours == 7 ? 'selected' : '' ?>>7 derniers jours</option>
                        <option value="15" <?= $jours == 15 ? 'selected' : '' ?>>15 derniers jours</option>
                        <option value="30" <?= $jours == 30 ? 'selected' : '' ?>>30 derniers jours</option>
                        <option value="60" <?= $jours == 60 ? 'selected' : '' ?>>60 derniers jours</option>
                        <option value="90" <?= $jours == 90 ? 'selected' : '' ?>>90 derniers jours</option>
                        <option value="180" <?= $jours == 180 ? 'selected' : '' ?>>6 mois</option>
                    </select>
                </div>
                
                <button type="submit" style="padding: 12px 25px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 500;">
                    <i class="fa-solid fa-filter"></i> Filtrer
                </button>
                
                <a href="/?url=invendus" style="padding: 10px 25px; background: #6c757d; color: #fff; border: none; border-radius: 4px; text-decoration: none; font-size: 14px; font-weight: 500;">
                    <i class="fa-solid fa-refresh"></i> Réinitialiser
                </a>
            </form>
        </div>

        <!-- Produits  invendus -->
        <div class="produit-body-list" style="margin-bottom: 30px;">
            
            <div class="produit-body-list-box">
                <?php if (count($produits_invendus) > 0) { ?>
                <table class="produit-body-list-box-table">
                    <thead>
                        <tr class="produit-body-list-box-table-tr">
                                <th class="produit-body-list-box-table-th">Produit</th>
                                <th class="produit-body-list-box-table-th">Prix Unitaire</th>
                                <th class="produit-body-list-box-table-th">Stock Actuel</th>
                                <th class="produit-body-list-box-table-th">Valeur Stock</th>
                                <th class="produit-body-list-box-table-th">Jours en Stock</th>
                                <th class="produit-body-list-box-table-th">Statut</th>			 			
                            </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits_invendus as $produit) { 
                            $jours_stock = $produit->jours_en_stock ?? 0;
                            $valeur_stock = ($produit->prix ?? 0) * ($produit->stock_actuel ?? 0);
                        ?>
                        <tr class="produit-body-list-box-table-tr" style="<?= $jours_stock > 60 ? 'background-color: #fee;' : '' ?>">
                            <td class="produit-body-list-box-table-td">
                                <?= htmlspecialchars($produit->nom ?? '') ?>
                            </td>
                            <td class="produit-body-list-box-table-td">
                                <?= number_format($produit->prix ?? 0, 0) ?> Ar
                            </td>
                            <td class="produit-body-list-box-table-td">
                                <span style="background: #dc3545; color: white; padding: 1px 6px; border-radius: 4px; font-weight: 500;">
                                    <?= $produit->stock_actuel ?? 0 ?>
                                </span>
                            </td>
                            <td class="produit-body-list-box-table-td">
                                <?= number_format($valeur_stock, 0) ?> Ar
                            </td>
                            <td class="produit-body-list-box-table-td">
                                <span style="<?= $jours_stock > 60 ? 'color: #dc3545; font-weight: bold;' : 'color: #666;' ?>">
                                    <?= $jours_stock ?> jours
                                </span>
                            </td>
                            <td class="produit-body-list-box-table-td">
                                <?php if ($jours_stock > 90) { ?>
                                    <span style="background: #721c24; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                        Critique
                                    </span>
                                <?php } elseif ($jours_stock > 60) { ?>
                                    <span style="background: #dc3545; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                        Urgent
                                    </span>
                                <?php } else { ?>
                                    <span style="background: #ffc107; color: #333; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                        À surveiller
                                    </span>
                                <?php } ?>
                            </td>

                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8f9fa; font-weight: bold;">
                            <td class="produit-body-list-box-table-td" colspan="2" style="text-align: right;">
                                Total:
                            </td>
                            <td class="produit-body-list-box-table-td" >
                                <?= array_sum(array_column($produits_invendus, 'stock_actuel')) ?>
                            </td>
                            <td class="produit-body-list-box-table-td" >
                                <?php 
                                    $total_valeur = 0;
                                    foreach ($produits_invendus as $p) {
                                        $total_valeur += ($p->prix ?? 0) * ($p->stock_actuel ?? 0);
                                    }
                                    echo number_format($total_valeur, 0) . ' Ar';
                                ?>
                            </td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
                <?php } else { ?>
                <div style="text-align: center; padding: 60px 20px; color: #28a745;">
                    <i class="fa-solid fa-check-circle" style="font-size: 48px; margin-bottom: 15px;"></i>
                    <p style="font-size: 18px; font-weight: 500; margin: 0;">
                        Excellent ! Aucun produit invendu sur cette période.
                    </p>
                    <p style="color: #666; margin-top: 10px;">
                        Tous vos produits ont été vendus au moins une fois dans les <?= $jours ?> derniers jours.
                    </p>
                </div>
                <?php } ?>
            </div>
        </div>

    </div>

</main>

<script src="../assets/fontawesome6/js/all.min.js"></script>
<script src="../assets/js/nav.js"></script>

</body>
</html>