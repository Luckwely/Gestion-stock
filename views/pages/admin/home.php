<!-- -------- MAIN ------------  -->
     <main class="main">

    <?php require_once ROOT . "/views/pages/partials/header.php"; ?>

        <div class="main-card">
            <h3 class="main-card-title">Indicateurs clés</h3>
            <div class="main-card-box">

                <div class="main-card-box-item">
                    <div class="main-card-box-item-header">
                        <p class="main-card-box-item-header-subtitle">stock total</p>
                        <div class="main-card-box-item-header-icon" style="background: #dbeafe; border-radius: 8px; padding: 8px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-boxes-stacked" style="color: #2563eb; font-size: 20px;"></i>
                        </div>
                    </div>
                    <div class="main-card-box-item-body">
                        <span class="main-card-box-item-body-num"><?= $total_quantite ?></span>
                    </div>
                    <div class="main-card-box-item-notif">
                        <p class="main-card-box-item-notif-p" style="color: #2563eb;">Articles disponibles <i class="fa-solid fa-check-circle"></i></p>
                    </div>
                </div>

                <div class="main-card-box-item">
                    <div class="main-card-box-item-header">
                        <p class="main-card-box-item-header-subtitle">valeur stock</p>
                        <div class="main-card-box-item-header-icon" style="background: #d1fae5; border-radius: 8px; padding: 8px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-coins" style="color: #059669; font-size: 20px;"></i>
                        </div>
                    </div>
                    <div class="main-card-box-item-body">
                        <span class="main-card-box-item-body-num"><?= $valeur_stock ?> Ar</span>
                    </div>
                    <div class="main-card-box-item-notif">
                        <p class="main-card-box-item-notif-p" style="color: #059669;">Valeur de l'inventaire <i class="fa-solid fa-arrow-up"></i></p>
                    </div>
                </div>
                <div class="main-card-box-item">
                    <div class="main-card-box-item-header">
                        <p class="main-card-box-item-header-subtitle">commandes</p>
                        <div class="main-card-box-item-header-icon" style="background: #e0e7ff; border-radius: 8px; padding: 8px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-shopping-cart" style="color: #4f46e5; font-size: 20px;"></i>
                        </div>
                    </div>
                    <div class="main-card-box-item-body">
                        <span class="main-card-box-item-body-num"><?= $nb_commande ?></span>
                    </div>
                    <div class="main-card-box-item-notif">
                        <p class="main-card-box-item-notif-p" style="color: #4f46e5;">Ventes réalisées <i class="fa-solid fa-chart-line"></i></p>
                    </div>
                </div>
                <div class="main-card-box-item">
                    <div class="main-card-box-item-header">
                        <p class="main-card-box-item-header-subtitle">produit en rupture</p>
                        <div class="main-card-box-item-header-icon" style="background: #fee2e2; border-radius: 8px; padding: 8px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626; font-size: 20px;"></i>
                        </div>
                    </div>
                    <div class="main-card-box-item-body">
                        <span class="main-card-box-item-body-num"><?= $nb_rupture ?></span>
                    </div>
                    <div class="main-card-box-item-notif">
                        <p class="main-card-box-item-notif-p" style="color: #dc2626;">Attention requise <i class="fa-solid fa-exclamation-triangle"></i></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-chart">
            <h3 class="main-chart-title">Analyses et statistiques</h3>
            <div class="main-chart-box">
                <div class="main-chart-box-item">
                    <p class="main-chart-box-item-title">Top Ventes (Qte)</p>
                    <div class="main-chart-box-item-body">
                       <canvas id="myChart" width="200" height="200"></canvas> 
                    </div>
                </div>
                <div class="main-chart-box-item">
                    <p class="main-chart-box-item-title">Top Fournisseur</p>
                    <div class="main-chart-box-item-body">
                        <canvas id="topFournisseur" width="200" height="200"></canvas> 
                    </div>
                </div>
                    <div class="main-chart-box-item">
                        <p class="main-chart-box-item-title">Niveau de Stock par Catégorie</p>
                        <div class="main-chart-box-item-body">
                            <canvas id="categorie" width="200" height="200"></canvas> 
                        </div>
                </div>
            </div>
        </div>

<div class="main-stat">
    <h3 class="main-stat-title">Alertes et notifications</h3>
    <div class="main-stat-box">
        <div class="main-stat-box-item1">
            <p class="main-stat-box-item1-title">produits invendus</p>
            <ul class="main-stat-box-item1-body">
                <?php if (!empty($listInvendus)) { ?>
                    <?php foreach ($listInvendus as $produit) { ?>
                        <li class="main-stat-box-item1-body-list">
                            <?= htmlspecialchars($produit->nom) ?>
                            <span class="main-stat-box-item1-body-list-span"><?= $produit->jours_en_stock ?> jours</span>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li class="main-stat-box-item1-body-list" style="color: #059669; text-align: center;">
                        <i class="fa-solid fa-check-circle"></i> Aucun produit invendu
                    </li>
                <?php } ?>
            </ul>
            <?php if (!empty($listInvendus)) { ?>
                <a href="/?url=invendus" style="display: block; text-align: center; margin-top: 10px; color: #2563eb; text-decoration: none; font-size: 14px;">
                    Voir tous les produits invendus <i class="fa-solid fa-arrow-right"></i>
                </a>
            <?php } ?>
        </div>
        
        <div class="main-stat-box-item2">
            <p class="main-stat-box-item2-title">risques de rupture</p>
            <ul class="main-stat-box-item2-body">
                <?php if (!empty($listEnruptures)) { ?>
                    <?php foreach ($listEnruptures as $produit) { ?>
                        <li class="main-stat-box-item2-body-list">
                            <?= $produit->nom ?? '' ?>
                            <span class="main-stat-box-item2-body-list-span" 
                                  style="<?= $produit->stock_actuel <= 5 ? 'color: #dc2626; font-weight: bold;' : '' ?>">
                                Stock: <?= $produit->stock_actuel ?? '' ?> <span style="font-size: 12px;"> /pcs</span>
                            </span>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li class="main-stat-box-item2-body-list" style="color: #059669; text-align: center;">
                        <i class="fa-solid fa-check-circle"></i> Aucun risque de rupture
                    </li>
                <?php } ?>
            </ul>
            <?php if (!empty($listEnruptures)) { ?>
                <a href="/?url=liste_ruptures" style="display: block; text-align: center; margin-top: 10px; color: #dc2626; text-decoration: none; font-size: 14px;">
                    Voir tous les produits en rupture <i class="fa-solid fa-arrow-right"></i>
                </a>
            <?php } ?>
        </div>
    </div>
</div>

     </main>
    </div>
 <script src="../assets/fontawesome6/js/all.min.js"></script>   
 <script src="../assets/js/chart.umd.min.js"></script>
 <script src="../assets/js/nav.js"></script>

<script>
    function truncate(str, max = 12) {
        return str.length > max ? str.substring(0, max) + '...' : str;
    }

    const labels = <?= json_encode(array_column($topVentes ?? [], 'nom_produit')) ?>;
    const dataValues = <?= json_encode(array_column($topVentes ?? [], 'total_vendu')) ?>;

    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Quantité vendue',
                data: dataValues,
                backgroundColor: [
                    'rgba(37, 99, 235, 0.8)',    
                    'rgba(79, 70, 229, 0.8)',    
                    'rgba(5, 150, 105, 0.8)',    
                    'rgba(14, 165, 233, 0.8)',   
                    'rgba(168, 85, 247, 0.8)'    
                ],
                borderColor: [
                    'rgb(37, 99, 235)',
                    'rgb(79, 70, 229)',
                    'rgb(5, 150, 105)',
                    'rgb(14, 165, 233)',
                    'rgb(168, 85, 247)'
                ],
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: [
                    'rgba(37, 99, 235, 1)',
                    'rgba(79, 70, 229, 1)',
                    'rgba(5, 150, 105, 1)',
                    'rgba(14, 165, 233, 1)',
                    'rgba(168, 85, 247, 1)'
                ]
            }]
        },
        options: {
            scales: {
                x: {
                    grid: {
                        display: false 
                    },
                    ticks: {
                        callback: function(value) {
                            return truncate(this.getLabelForValue(value));
                        }
                    }
                },
                y: {
                    grid: {
                        display: false 
                    },
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: {
                            size: 12,
                            family: "'Inter', sans-serif"
                        },
                        generateLabels: function(chart) {
                            const original = Chart.defaults.plugins.legend.labels.generateLabels(chart);
                            original.forEach(label => { label.text = truncate(label.text); });
                            return original;
                        }
                    },
                    tooltip: {
                    callbacks: {
                        title: function(items) {
                            return labels[items[0].dataIndex]; // full name in tooltip
                        }
                    }
                }
                }
            }
        }
    });


    const labelStock = <?= json_encode(array_column($stockCategorie ?? [], 'nom')) ?>;
    const dataStock = <?= json_encode(array_column($stockCategorie ?? [], 'total_quantite')) ?>;

    const context = document.getElementById('categorie');

    new Chart(context, {
        type: 'doughnut',
        data: {
            labels: labelStock,
            datasets: [{
                label: 'Niveau de stock',
                data: dataStock,
                backgroundColor: [
                    'rgba(37, 99, 235, 0.9)',    
                    'rgba(79, 70, 229, 0.9)',    
                    'rgba(5, 150, 105, 0.9)',    
                    'rgba(14, 165, 233, 0.9)',   
                    'rgba(168, 85, 247, 0.9)',  
                    'rgba(249, 115, 22, 0.9)',   
                    'rgba(236, 72, 153, 0.9)'   
                ],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 15,
                hoverBorderColor: '#ffffff',
                hoverBorderWidth: 4
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 11,
                            family: "'Inter', sans-serif"
                        },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            },
            cutout: '60%'
        }
    });

    const labelFournisseur = <?= json_encode(array_column($topFournisseurs ?? [], 'fournisseur_nom')) ?>;
    const dataFournisseur = <?= json_encode(array_column($topFournisseurs ?? [], 'total_valeur_stock')) ?>;

    const ct = document.getElementById('topFournisseur');

    new Chart(ct, {
        type: 'pie',
        data: {
            labels: labelFournisseur,
            datasets: [{
                label: 'Valeur de stock',
                data: dataFournisseur,
                backgroundColor: [
                    'rgba(37, 99, 235, 0.9)',    
                    'rgba(79, 70, 229, 0.9)',   
                    'rgba(5, 150, 105, 0.9)',    
                    'rgba(14, 165, 233, 0.9)',   
                    'rgba(168, 85, 247, 0.9)',   
                    'rgba(249, 115, 22, 0.9)',   
                    'rgba(236, 72, 153, 0.9)'    
                ],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 12,
                hoverBorderColor: '#ffffff',
                hoverBorderWidth: 4
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 11,
                            family: "'Inter', sans-serif"
                        },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            }
        }
    });

</script>

</body>
</html>