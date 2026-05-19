<?php

require_once ROOT . "/database/database.php";

function findAllproduitsPaginated($limit = null, $offset = 0) {
    $query = "SELECT p.id,
                    p.nom, 
                    p.prix, 
                    s.quantite, 
                    p.image,
                    COALESCE(c.nom, 'Aucune catégorie') AS categorie
            FROM produit as p 
            LEFT JOIN categorie as c ON c.id = p.id_categorie 
            LEFT JOIN stock as s ON p.id = s.id_produit
            WHERE s.id_location = :id_location
            ORDER BY p.id DESC";

    if ($limit !== null && $limit > 0) {
        $query .= " LIMIT :limit OFFSET :offset";
    }

    $request = Db()->prepare($query);

    $request->bindValue(':id_location', $_SESSION['user']->id_location, PDO::PARAM_INT);

    if ($limit !== null && $limit > 0) {
        $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    }
    
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findProduitById($id){

    $query = "SELECT p.id,p.image,
                    p.nom,
                    p.id_categorie,
                    p.id_fournisseur, 
                    p.createdAt,
                    s.quantite,
                    p.prix,
                    f.nom AS fournisseur,
                    c.nom AS categorie 
              FROM produit AS p
              INNER JOIN stock AS s ON s.id_produit = p.id
              INNER JOIN fournisseur AS f ON f.id = p.id_fournisseur
              INNER JOIN categorie AS c ON c.id = p.id_categorie
              WHERE p.id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);

    return $request->fetch(PDO::FETCH_OBJ);
}


function findProduitsByLocationS($id_location) {
    $Db = Db();
    $query = "SELECT p.id, p.nom, s.quantite 
              FROM produit p 
              INNER JOIN stock s ON p.id = s.id_produit 
              WHERE s.id_location = :id_location";
    $request = $Db->prepare($query);
    $request->execute([':id_location' => $id_location]);
    return $request->fetchAll(PDO::FETCH_OBJ);
}
        
function addProduit($nom, $id_categorie, $id_fournisseur, $prix, $image){
    $Db = Db();
    $query = "INSERT INTO produit(nom,id_categorie, id_fournisseur,prix, image) VALUES (:nom, :id_categorie, :id_fournisseur, :prix, :image)";
    $request = $Db->prepare($query);
    $request->execute([
        ':nom' => $nom,
        ':id_categorie' => $id_categorie,
        ':id_fournisseur' => $id_fournisseur,
        ':prix' => $prix,
        ':image' => $image
    ]);
    $target_directory = ROOT . "/public/assets/images/imageProduits/";
    $target_path = $target_directory . $image;
    move_uploaded_file($_FILES["image"]["tmp_name"],$target_path);
    return $Db->lastInsertId();
}
function addStock($id_produit, $id_location, $quantite){
  $Db = Db();
    $query = "INSERT INTO stock(id_produit,id_location,quantite) VALUES (:id_produit, :id_location, :quantite)";
    $request = $Db->prepare($query);
    $request->execute([
        ':id_produit' => $id_produit,
        ':id_location' => $id_location,
        ':quantite' => $quantite
    ]);

    return true;
}

function deleteProduit($id) {
    $query = "DELETE FROM produit WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=>$id]);

    return true;
}


function updateProduit($id,$nom,$id_categorie, $id_fournisseur,$prix, $image) {

  $Db= Db();
  $query = "UPDATE produit SET nom=:nom, id_categorie=:id_categorie,id_fournisseur=:id_fournisseur, prix=:prix, image=:image WHERE id=:id";
   
   $request = $Db->prepare($query);
   $request->execute([
      ':id' =>  $id,
      ':nom' => $nom,
      ':id_categorie' => $id_categorie,
      ':id_fournisseur' => $id_fournisseur,
      ':prix' => $prix,
      ':image' => $image
    ]);
    
    return true;
}

function updateStockProduit($id_produit, $id_location,$quantite) {
  $Db= Db();
  $query = "UPDATE stock SET quantite=:quantite WHERE id_produit = :id_produit AND id_location = :id_location";

  $request = $Db->prepare($query);
  $request->execute([
    ':id_produit' =>  $id_produit,
    ':id_location' => $id_location,
    ':quantite' => $quantite
  ]);
    

  return true;
}

function findProduitBySearch($nom, $categorie){

  $query = "SELECT p.id, 
                    p.nom, p.prix, 
                    s.quantite, 
                    p.createdAt, 
                    COALESCE (c.nom, 'Aucune catégorie') AS categorie
            FROM produit as p 
            LEFT JOIN categorie AS c ON p.id_categorie = c.id
            LEFT JOIN stock AS s ON s.id_produit = p.id
            WHERE s.id_location = :id_location "; 

  $params = [
    ':id_location' => $_SESSION['user']->id_location
  ];
  
  if ($nom !== ''){
    $query .= " AND p.nom LIKE :nom";
    $params['nom'] = "%{$nom}%";
  }

  if ($categorie !== ''){
    $query .= " AND c.nom LIKE :category";
    $params['category'] = "%{$categorie}%";
  }

  $request = Db()->prepare($query);
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_OBJ);
}

function allProductCount() {
  $query = "SELECT COUNT(*) AS total FROM stock WHERE id_location = :id_location";

  $request = Db()->prepare($query);
  $request->execute([
    ':id_location' => $_SESSION['user']->id_location
    ]);

  return $request->fetch(PDO::FETCH_OBJ)->total;
}

function countAllProduit() {

  $query = "SELECT SUM(quantite) as total_quantite FROM stock WHERE id_location = :id_location"; 
  $request = Db()->prepare($query);
  $request->execute([
    ':id_location' => $_SESSION['user']->id_location
  ]);

  return $request->fetch(PDO::FETCH_OBJ)->total_quantite ?? 0;
}

function valeurStock() {
  $query = "SELECT SUM(s.quantite * p.prix) AS valeur_stock FROM stock AS s INNER JOIN produit AS p ON p.id = s.id_produit WHERE s.id_location = :id_location";
  $request = Db()->prepare($query);
  $request->execute([
   ':id_location' => $_SESSION['user']->id_location
  ]);

  return $request->fetch(PDO::FETCH_OBJ)->valeur_stock ?? 0;
}

function countproduitEnRupture() {
  $query = "SELECT COUNT(*) AS nb_rupture FROM stock WHERE quantite <= 10 AND id_location = :id_location";
  $request = Db()->prepare($query);
  $request->execute([
    ':id_location' => $_SESSION['user']->id_location
  ]);

  return $request->fetch(PDO::FETCH_OBJ)->nb_rupture ?? 0;
}

function listProduitEnRupture($limit, $offset) {
  $id_location = $_SESSION['user']->id_location;
  $query = "SELECT s.quantite AS stock_actuel, 
                  p.id,
                  p.nom,
                  p.image
            FROM stock AS s
            INNER JOIN produit AS p ON s.id_produit = p.id
            WHERE s.quantite <= 10 AND s.id_location = :id_location
            ORDER BY s.quantite ASC
            LIMIT :limit
            OFFSET :offset";

  $request = Db()->prepare($query);
  $request->bindValue(':id_location', $id_location, PDO::PARAM_INT);
  $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
  $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
  $request->execute();

  return $request->fetchAll(PDO::FETCH_OBJ);
}


function findRuptureBySearch($nom){

  $query = "SELECT s.quantite AS stock_actuel, 
                  p.id,
                  p.nom,
                  p.image
            FROM stock AS s
            INNER JOIN produit AS p ON s.id_produit = p.id
            WHERE s.quantite <= 10 AND s.id_location = :id_location"; 

 $params = [
    ':id_location' => $_SESSION['user']->id_location
  ];
  
  if ($nom !== ''){
    $query .= " AND nom LIKE :nom";
    $params['nom'] = "%{$nom}%";
  }

  $query .= " ORDER BY s.quantite ASC";

  $request = Db()->prepare($query);
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_OBJ);
}

function countProduitInvendus() {
  $id_location = $_SESSION['user']->id_location;
  $query = "SELECT COUNT(p.id) AS total
              FROM produit p 
              INNER JOIN stock AS s ON p.id = s.id_produit
              LEFT JOIN commande_produit cp ON p.id = cp.id_produit 
              WHERE cp.id_produit IS NULL 
                AND s.id_location = :id_location";
    $request = Db()->prepare($query);
    $request->execute([':id_location' => $id_location]);
    $result = $request->fetch(PDO::FETCH_OBJ);
    return $result->total ?? 0;
}

function findInvendus($limit, $offset) {
  $id_location = $_SESSION['user']->id_location;
  $query = "SELECT p.id, p.image, s.quantite, p.nom,
                  DATEDIFF(NOW(), p.createdAt) AS jours_en_stock
          FROM produit p 
          INNER JOIN stock AS s ON p.id = s.id_produit
          LEFT JOIN commande_produit cp ON p.id = cp.id_produit 
          LEFT JOIN commade c ON cp.id_commande = c.id AND c.createdAt >= DATE_SUB(NOW(), INTERVAL 1 MONTH) 
          WHERE cp.id_produit IS NULL AND s.id_location = :id_location
          LIMIT :limit
          OFFSET :offset";

  $request = Db()->prepare($query);
  $request->bindValue(':id_location', $id_location, PDO::PARAM_INT);
  $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
  $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
  $request->execute();

  return $request->fetchAll(PDO::FETCH_OBJ);

}


function findInvendusBySearch($nom){

  $query = "SELECT p.id, p.nom,
                  DATEDIFF(NOW(), p.createdAt) AS jours_en_stock
          FROM produit p 
          INNER JOIN stock AS s ON p.id = s.id_produit
          LEFT JOIN commande_produit cp ON p.id = cp.id_produit 
          LEFT JOIN commade c ON cp.id_commande = c.id AND c.createdAt >= DATE_SUB(NOW(), INTERVAL 1 MONTH) 
          WHERE cp.id_produit IS NULL AND s.id_location = :id_location";


  $params = [
    ':id_location' => $_SESSION['user']->id_location
  ];
  
  if ($nom !== ''){
    $query .= " AND nom LIKE :nom";
    $params['nom'] = "%{$nom}%";
  }

  $query .= " ORDER BY s.quantite ASC";

  $request = Db()->prepare($query);
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_OBJ);
}

function revenusGlobaux() {
    $query = "SELECT 
    DATE_FORMAT(c.createdAt, '%d/%m') AS label,
    SUM(cp.quantite * p.prix) AS revenus
FROM commade c
INNER JOIN commande_produit cp ON c.id = cp.id_commande
INNER JOIN produit p ON cp.id_produit = p.id
WHERE c.createdAt >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
GROUP BY DATE(c.createdAt), label
ORDER BY DATE(c.createdAt) ASC";

    
    $request = Db()->prepare($query);
  $request->execute();

  return $request->fetchAll(PDO::FETCH_OBJ);
}
