<!-- -------- main ------------  -->
<main class="main">

<?php require_once ROOT . "/views/pages/partials/header.php"; ?>

<div class="produit-body">
      <div class="produit-body-head">
         <p class="produit-body-head-p">Nouvelle Commande</p>
         <a href="/?url=superAdmin/commandes">
            <button class="produit-body-head-btn">Annuler</button>
         </a>
      </div>
      
      <div class="produit-body-list" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            <a href="/?url=superAdmin/client" style="text-decoration: none; color: inherit;">
                <div style="background: white; padding: 40px 20px; border-radius: 12px; border: 2px solid #e2e8f0; text-align: center; transition: all 0.3s ease; cursor: pointer;" 
                     onmouseover="this.style.borderColor='#2563eb'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 15px -3px rgba(37, 99, 235, 0.1)';" 
                     onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    
                    <div style="background-color: #eff6ff; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-address-book" style="color: #2563eb; font-size: 1.5rem;"></i>
                    </div>
                    
                    <h3 style="margin-bottom: 10px; color: #1e293b;">Client Répertorié</h3>
                    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Client fidèle possédant déjà un compte dans la base de données.</p>
                    
                    <span style="display: inline-block; margin-top: 15px; color: #2563eb; font-weight: 600; font-size: 0.85rem;">Sélectionner <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </a>

            <a href="/?url=superAdmin/add/commandeInfo" style="text-decoration: none; color: inherit;">
                <div style="background: white; padding: 40px 20px; border-radius: 12px; border: 2px solid #e2e8f0; text-align: center; transition: all 0.3s ease; cursor: pointer;"
                     onmouseover="this.style.borderColor='#2563eb'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 15px -3px rgba(37, 99, 235, 0.1)';" 
                     onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    
                    <div style="background-color: #f1f5f9; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-user-clock" style="color: #64748b; font-size: 1.5rem;"></i>
                    </div>
                    
                    <h3 style="margin-bottom: 10px; color: #1e293b;">Vente de Passage</h3>
                    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Client occasionnel sans création de fiche complète (Vente rapide).</p>
                    
                    <span style="display: inline-block; margin-top: 15px; color: #2563eb; font-weight: 600; font-size: 0.85rem;">Sélectionner <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </a>
      </div>
</div>

</main>

 <script src="../assets/fontawesome6/js/all.min.js"></script>
 <script src="../assets/js/nav.js"></script>

</body>
</html>