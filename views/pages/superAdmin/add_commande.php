<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../public/assets/fontawesome6/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/style.css">
    <title>Document</title>
</head>
<body>
   <section class="sectionCommande">
      <form method="post" id="commandeForm" class="sectionCommande-form">
         <div class="sectionCommande-form-card">
            <div class="sectionCommande-form-card-logo">
            </div>
            <div class="sectionCommande-form-card-info">
               <h2 class="sectionCommande-form-card-info-title">GStock SARL</h2>
               <ul class="sectionCommande-form-card-info-list">
                  <li><i class="fa-solid fa-location-dot"></i> 123 Rue de rabezavana, Tananarive</li>
                  <li><i class="fa-solid fa-phone"></i> 033 23 457 89</li>
                  <li><i class="fa-solid fa-envelope"></i> contact@gstock.mg</li>
               </ul>
            </div>
         </div>
         <div class="sectionCommande-form-client">
            <h3 class="sectionCommande-form-client-subtitle">Informations du Client</h3>
            <div class="sectionCommande-form-client-grid">
               <div class="sectionCommande-form-client-grid-field">
                  <label for="client_nom">Nom:</label>
                  <input type="text" name="client_nom" id="client_nom" required>
               </div>
               <div class="sectionCommande-form-client-grid-field">
                  <label for="client_adresse">Adresse:</label>
                  <input type="text" name="client_adresse" id="client_adresse" required>
               </div>
               <div class="sectionCommande-form-client-grid-field">
                  <label for="client_telephone">Téléphone:</label>
                  <input type="text" name="client_telephone" id="client_telephone" required>
               </div>
               <div class="sectionCommande-form-client-grid-field">
                  <label for="client_email">Email:</label>
                  <input type="email" name="client_email" id="client_email" required>
               </div>
               <div class="sectionCommande-form-client-grid-field">
                  <label for="date">Date:</label>
                  <input type="date" name="date" id="date" value="<?php echo date('Y-m-d'); ?>" required>
               </div>
            </div>
         </div>
         <div class="sectionCommande-form-produits">
            <h3 class="sectionCommande-form-produits-subtitle">Produits de la commande</h3>
            <div class="sectionCommande-form-produits-box">
               <table class="sectionCommande-form-produits-box-table" id="produitTable">
                  <thead class="sectionCommande-form-produits-box-table-thead">
                     <tr class="sectionCommande-form-produits-box-table-thead-tr">
                        <th class="sectionCommande-form-produits-box-table-thead-tr-th">Produit</th>
                        <th class="sectionCommande-form-produits-box-table-thead-tr-th">Quantité</th>
                        <th class="sectionCommande-form-produits-box-table-thead-tr-th">Prix U.</th>
                        <th class="sectionCommande-form-produits-box-table-thead-tr-th">Total</th>
                        <th class="sectionCommande-form-produits-box-table-thead-tr-th">Action</th>
                     </tr>
                  </thead>
                  <tbody id="produitTableBody" class="sectionCommande-form-produits-box-table-tbody">
                     <tr class="sectionCommande-form-produits-box-table-tbody-tr">
                        <td class="sectionCommande-form-produits-box-table-tbody-tr-td">
                           <select name="produits[0][id]" class="sectionCommande-form-produits-box-table-tbody-tr-td-select" required>
                              <option value="" selected disabled>Choisir un produit</option>
                              <?php foreach ($produits as $produit) { ?>
                                 <option value="<?= $produit->id ?>" data-price="<?= $produit->prix ?>">
                                    <?= $produit->nom ?> (Stock: <?= $produit->quantite ?>)
                                 </option>
                              <?php } ?>
                           </select>
                        </td>
                        <td class="sectionCommande-form-produits-box-table-tbody-tr-td">
                           <input type="number" name="produits[0][quantite]" class="quantite-input" min="1" value="1" required>
                        </td>
                        <td class="sectionCommande-form-produits-box-table-tbody-tr-td prix-unitaire">0</td>
                        <td class="sectionCommande-form-produits-box-table-tbody-tr-td total-produit">0</td>
                        <td class="sectionCommande-form-produits-box-table-tbody-tr-td">
                           <button type="button" class="sectionCommande-form-produits-box-table-tbody-tr-td-btn remove-row sectionCommande__btn--danger">Supprimer</button>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
            <button type="button" id="addRow" class="sectionCommande-form-produits-btn sectionCommande__btn--add"><i class="fa-solid fa-plus"></i> Ajouter un produit</button>
            <div class="sectionCommande-form-produits-total">
               <span>Total Général :</span> <span id="grandTotal" class="sectionCommande-form-produits-total-value">0</span> Ar
            </div>
         </div>
         <div class="sectionCommande-form-actions">
            <button type="button" class="sectionCommande-form-actions-btn sectionCommande__btn--print" id="printBtn"><i class="fa-solid fa-print"></i> Imprimer</button>
            <button type="submit" class="sectionCommande-form-actions-btn sectionCommande__btn--save"><i class="fa-regular fa-floppy-disk"></i> Enregistrer</button>
            <a href="/?url=commandes" class="sectionCommande-form-actions-btn sectionCommande__btn--back"><i class="fa-solid fa-arrow-left-long"></i> Retour</a>
         </div>
      </form>
   </section>
</body>
<script>
// Impression
document.getElementById('printBtn').addEventListener('click', function() {
   window.print();
});


let rowIndex = 1;
document.getElementById('addRow').addEventListener('click', function() {
   const tableBody = document.getElementById('produitTableBody');
   const newRow = document.createElement('tr');
   newRow.innerHTML = `
      <td>
         <select name="produits[${rowIndex}][id]" class="produit-select" required>
            <option value="" selected disabled>Choisir un produit</option>
            <?php foreach ($produits as $produit) { ?>
               <option value="<?= $produit->id ?>" data-price="<?= $produit->prix ?>">
                  <?= $produit->nom ?> (Stock: <?= $produit->quantite ?>)
               </option>
            <?php } ?>
         </select>
      </td>
      <td><input type="number" name="produits[${rowIndex}][quantite]" class="quantite-input" min="1" value="1" required></td>
      <td class="prix-unitaire">0</td>
      <td class="total-produit">0</td>
      <td><button type="button" class="remove-row">Supprimer</button></td>
   `;
   tableBody.appendChild(newRow);
   rowIndex++;
   attachEvents();
});

function formatNumber(num) {
   return num.toLocaleString('fr-FR');
}

function updateRow(row) {
   const select = row.querySelector('.produit-select');
   const quantite = row.querySelector('.quantite-input');
   const prixCell = row.querySelector('.prix-unitaire');
   const totalCell = row.querySelector('.total-produit');
   let prix = 0;
   if (select && select.selectedOptions.length > 0) {
      prix = parseFloat(select.selectedOptions[0].getAttribute('data-price')) || 0;
   }
   const qte = parseInt(quantite.value) || 0;
   prixCell.textContent = formatNumber(prix);
   totalCell.textContent = formatNumber(prix * qte);
   updateGrandTotal();
}

function updateGrandTotal() {
   let total = 0;
   document.querySelectorAll('.total-produit').forEach(cell => {
      total += parseFloat(cell.textContent.replace(/\s/g, '').replace(',', '.')) || 0;
   });
   document.getElementById('grandTotal').textContent = formatNumber(total);
}

function attachEvents() {
   document.querySelectorAll('.produit-select').forEach(select => {
      select.onchange = function() {
         updateRow(select.closest('tr'));
      };
   });
   document.querySelectorAll('.quantite-input').forEach(input => {
      input.oninput = function() {
         updateRow(input.closest('tr'));
      };
   });
   document.querySelectorAll('.remove-row').forEach(btn => {
      btn.onclick = function() {
         btn.closest('tr').remove();
         updateGrandTotal();
      };
   });
}

attachEvents();
updateRow(document.querySelector('#produitTableBody tr'));
</script>
</html>