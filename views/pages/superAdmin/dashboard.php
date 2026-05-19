
    <!-- -------- MAIN ------------  -->
    <main class="main">

    <?php require_once ROOT . "/views/pages/partials/header.php"; ?>

        <div class="main-card">
            <h3 class="main-card-title">Indicateurs clés</h3>

            <div class="card-top">

                <div class="card-top-box">
                    <div class="card-top-box-left">
                        <div class="card-top-box-left-wrapper">
                            <div class="card-top-box-left-wrapper-inside">
                                <i class="fa-solid fa-house"></i>
                            </div>
                        </div>
                    </div>                      
                    <div class="card-top-box-right">
                        <div class="card-top-box-right-header">
                            <p class="card-top-box-right-header-subtitle">Total magasins</p>
                        </div>
                        <div class="card-top-box-right-body">
                            <span class="card-top-box-right-body-num"><?= $total_magasins ?></span>
                        </div>
                    </div>
                </div>

                <div class="card-top-box">
                    <div class="card-top-box-left">
                        <div class="card-top-box-left-wrapper">
                            <div class="card-top-box-left-wrapper-inside">
                                <i class="fa-solid fa-cart-flatbed-suitcase"></i>
                            </div>
                        </div>
                    </div>                      
                    <div class="card-top-box-right">
                        <div class="card-top-box-right-header">
                            <p class="card-top-box-right-header-subtitle">Total produits</p>
                        </div>
                        <div class="card-top-box-right-body">
                            <span class="card-top-box-right-body-num"><?= $total_produits ?></span>
                        </div>
                    </div>
                </div>

                <div class="card-top-box">
                    <div class="card-top-box-left">
                        <div class="card-top-box-left-wrapper">
                            <div class="card-top-box-left-wrapper-inside">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>
                        </div>
                    </div>                      
                    <div class="card-top-box-right">
                        <div class="card-top-box-right-header">
                            <p class="card-top-box-right-header-subtitle">Administrateurs</p>
                        </div>
                        <div class="card-top-box-right-body">
                            <span class="card-top-box-right-body-num"><?= $total_admins ?></span>
                        </div>
                    </div>
                </div>

                <div class="card-top-box">
                    <div class="card-top-box-left">
                        <div class="card-top-box-left-wrapper">
                            <div class="card-top-box-left-wrapper-inside">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                        </div>
                    </div>                      
                    <div class="card-top-box-right">
                        <div class="card-top-box-right-header">
                            <p class="card-top-box-right-header-subtitle">Magasiniers</p>
                        </div>
                        <div class="card-top-box-right-body">
                            <span class="card-top-box-right-body-num"><?= $total_magasiniers ?></span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="main-chart">
            <h3 class="main-chart-title">Analyse Multi-Emplacements</h3>

            <div class="card-middle">

                <div class="card-middle-box">
                    <div class="card-middle-box-item">
                        <p class="card-middle-box-item-title">Distribution Stock</p>
                        <div class="card-middle-box-item-body">
                            <canvas id="distributionStock"></canvas>
                        </div>
                    </div>
    
                    <div class="card-middle-box-item2">
                        <p class="card-middle-box-item-title">Revenus Globaux</p>
                        <div class="card-middle-box-item-body">
                            <canvas id="revenusGlobaux" width="200" height="200"></canvas> 
                        </div>
                    </div>
                </div>
                

            </div>
        </div>

        <div class="main-stat">
            <h3 class="main-stat-title">Vue d'Ensemble des Emplacements</h3>
            <div class="card-bottom">

                <?php foreach ($locationData as $data) { ?>

                <div class="card-bottom-box">
                    <div class="card-bottom-box-title"><?= $data['info']->nom ?? '' ?></div>

                    <div class="card-bottom-box-wrapper">

                        <div class="card-bottom-box-wrapper-item">
                            <div class="card-bottom-box-wrapper-item-left">
                                <div class="card-bottom-box-wrapper-item-left-contain">
                                    <div class="card-bottom-box-wrapper-item-left-contain-child" style="color: #4e73df;">
                                        <i class="fa-solid fa-user-shield"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="card-bottom-box-wrapper-item-right">
                                <div class="card-bottom-box-wrapper-item-right-title">
                                    <p class="card-bottom-box-wrapper-item-right-title-p">Admins</p>
                                </div>
                                <div class="card-bottom-box-wrapper-item-right-subtitle">
                                    <p class="card-bottom-box-wrapper-item-right-subtitle-p" ><?= $data['stats']['admins'] ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="card-bottom-box-wrapper-item">
                            <div class="card-bottom-box-wrapper-item-left">
                                <div class="card-bottom-box-wrapper-item-left-contain">
                                    <div class="card-bottom-box-wrapper-item-left-contain-child" style="color: #1cc88a;">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="card-bottom-box-wrapper-item-right">
                                <div class="card-bottom-box-wrapper-item-right-title">
                                    <p class="card-bottom-box-wrapper-item-right-title-p">Magasiniers</p>
                                </div>
                                <div class="card-bottom-box-wrapper-item-right-subtitle">
                                    <p class="card-bottom-box-wrapper-item-right-subtitle-p"><?= $data['stats']['magasiniers'] ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-bottom-box-wrapper-item">
                            <div class="card-bottom-box-wrapper-item-left">
                                <div class="card-bottom-box-wrapper-item-left-contain">
                                    <div class="card-bottom-box-wrapper-item-left-contain-child" style="color: #36b9cc;"> 
                                        <i class="fa-solid fa-briefcase"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="card-bottom-box-wrapper-item-right">
                                <div class="card-bottom-box-wrapper-item-right-title">
                                    <p class="card-bottom-box-wrapper-item-right-title-p">Produits</p>
                                </div>
                                <div class="card-bottom-box-wrapper-item-right-subtitle">
                                    <p class="card-bottom-box-wrapper-item-right-subtitle-p"><?= $data['stats']['produits'] ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="card-bottom-box-wrapper-item">
                            <div class="card-bottom-box-wrapper-item-left">
                                <div class="card-bottom-box-wrapper-item-left-contain">
                                    <div class="card-bottom-box-wrapper-item-left-contain-child" style="color: #f6c23e;">
                                        <i class="fa-solid fa-cart-shopping"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="card-bottom-box-wrapper-item-right">
                                <div class="card-bottom-box-wrapper-item-right-title">
                                    <p class="card-bottom-box-wrapper-item-right-title-p">Commandes</p>
                                </div>
                                <div class="card-bottom-box-wrapper-item-right-subtitle">
                                    <p class="card-bottom-box-wrapper-item-right-subtitle-p"><?= $data['stats']['commandes'] ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="card-bottom-box-wrapper-item">
                            <div class="card-bottom-box-wrapper-item-left">
                                <div class="card-bottom-box-wrapper-item-left-contain">
                                    <div class="card-bottom-box-wrapper-item-left-contain-child" style="color: #e74a3b;">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="card-bottom-box-wrapper-item-right">
                                <div class="card-bottom-box-wrapper-item-right-title">
                                    <p class="card-bottom-box-wrapper-item-right-title-p">Ruptures</p>
                                </div>
                                <div class="card-bottom-box-wrapper-item-right-subtitle">
                                    <p class="card-bottom-box-wrapper-item-right-subtitle-p"><?= $data['stats']['ruptures'] ?></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <?php } ?>


                    </div>
                </div>
            </div>
        </div>

     </main>
    </div>
 <script src="../assets/fontawesome6/js/all.min.js"></script>   
  <script src="../assets/js/chart.umd.min.js"></script>
<script src="../assets/js/nav.js"></script>
<script>
    const labelStock = <?= json_encode(array_column($distributionStock ?? [], 'magasin')) ?>;
    const dataStock = <?= json_encode(array_column($distributionStock ?? [], 'total_stock')) ?>;

    const context = document.getElementById('distributionStock');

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
            cutout: '50%'
        }
    });


const dataStats = <?php echo json_encode($revenusGlobaux); ?>;
const labels = dataStats.map(item => item.label);
const montants = dataStats.map(item => item.revenus);

const ctx = document.getElementById('revenusGlobaux').getContext('2d');

const gradient = ctx.createLinearGradient(0, 0, 0, 200);
gradient.addColorStop(0, '#2564eb6b');
gradient.addColorStop(1, 'hsla(220, 30%, 26%, 0.00)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Revenus',
            data: montants,
            fill: true,                 
            backgroundColor: gradient,  
            borderColor: '#2563eb',     
            borderWidth: 2,
            tension: 0.4,               
            pointRadius: 3,            
            pointBackgroundColor: '#2563eb'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,     
        plugins: {
            legend: { display: false }  
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f0f0f0' },
                ticks: { font: { size: 10 } }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 10 } }
            }
        }
    }
});

</script>
</body>
</html>