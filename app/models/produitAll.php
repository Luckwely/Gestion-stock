<?php

require_once ROOT . "/database/database.php";

function findproduitsAllPaginated($limit, $offset) {
    $query = "SELECT p.id,
                    p.nom, 
                    p.prix, 
                    s.quantite, 
                    s.id_location,
                    l.nom AS location,
                    p.image,
                    COALESCE(c.nom, 'Aucune catégorie') AS categorie
            FROM produit as p 
            LEFT JOIN categorie as c ON c.id = p.id_categorie 
            LEFT JOIN stock as s ON p.id = s.id_produit
            LEFT JOIN location as l ON l.id = s.id_location
            ORDER BY p.id DESC
            LIMIT :limit OFFSET :offset"; 

    $request = Db()->prepare($query);

    $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findproduitsAll() {
    $query = "SELECT p.id,
                    p.nom, 
                    p.prix, 
                    s.quantite, 
                    s.id_location,
                    l.nom AS location,
                    p.image,
                    COALESCE(c.nom, 'Aucune catégorie') AS categorie
            FROM produit as p 
            LEFT JOIN categorie as c ON c.id = p.id_categorie 
            LEFT JOIN stock as s ON p.id = s.id_produit
            LEFT JOIN location as l ON l.id = s.id_location
            ORDER BY p.id DESC"; 

    $request = Db()->prepare($query);
    
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}


function findProduitAllById($id){

    $query = "SELECT p.id,p.nom,p.id_categorie,p.id_fournisseur,s.quantite, s.id_location, p.prix, p.image FROM produit AS p
              INNER JOIN stock AS s ON s.id_produit = p.id
              WHERE p.id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);

    return $request->fetch(PDO::FETCH_OBJ);
}
      

function addProduitAll($nom, $id_categorie, $id_fournisseur, $prix, $image){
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


function addStockAll($id_produit, $id_location, $quantite){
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

function deleteProduitAll($id) {
    $query = "DELETE FROM produit WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=>$id]);

    return true;
}

function updateProduitAll($id, $nom, $id_categorie, $id_fournisseur, $prix) {
    $Db = Db();
    $query = "UPDATE produit SET nom=:nom, id_categorie=:id_categorie, id_fournisseur=:id_fournisseur, prix=:prix WHERE id=:id";
    $request = $Db->prepare($query);
    $request->execute([
        ':id'             => $id,
        ':nom'            => $nom,
        ':id_categorie'   => $id_categorie,
        ':id_fournisseur' => $id_fournisseur,
        ':prix'           => $prix
    ]);
    return true;
}


function updateProduitAllWithImage($id, $nom, $id_categorie, $id_fournisseur, $prix, $image) {
    $Db = Db();
    $query = "UPDATE produit SET nom=:nom, id_categorie=:id_categorie, id_fournisseur=:id_fournisseur, prix=:prix, image=:image WHERE id=:id";

    $request = $Db->prepare($query);
    $request->execute([
        ':id'           => $id,
        ':nom'          => $nom,
        ':id_categorie' => $id_categorie,
        ':id_fournisseur' => $id_fournisseur,
        ':prix'         => $prix,
        ':image'        => $image
    ]);

    return true;
}

function updateStockAll($id_produit, $id_location,$quantite) {
$Db= Db();
   $query = "UPDATE stock SET quantite=:quantite, id_location=:id_location WHERE id_produit = :id_produit";
   
   $request = $Db->prepare($query);
   $request->execute([
      ':id_produit' =>  $id_produit,
      ':id_location' => $id_location,
      ':quantite' => $quantite
    ]);
    

    return true;
}

function findProduitAllBySearch($nom, $location, $categorie, $limit, $offset) {

    $query = "SELECT p.id, p.nom, p.prix, s.quantite, s.id_location,
                     l.nom AS location, p.image,
                     COALESCE(c.nom, 'Aucune catégorie') AS categorie
              FROM produit as p
              LEFT JOIN categorie as c ON c.id = p.id_categorie
              LEFT JOIN stock as s ON p.id = s.id_produit
              LEFT JOIN location as l ON l.id = s.id_location
              WHERE 1=1";

    $params = [];

    if ($nom !== '') {
        $query .= " AND p.nom LIKE :nom";
        $params[':nom'] = "%{$nom}%";
    }
    if ($location !== '') {
        $query .= " AND l.nom LIKE :location";
        $params[':location'] = "%{$location}%";
    }
    if ($categorie !== '') {
        $query .= " AND c.nom LIKE :category";
        $params[':category'] = "%{$categorie}%";
    }

    $query .= " LIMIT :limit OFFSET :offset";

    $request = Db()->prepare($query);
    $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    foreach ($params as $key => $value) {
        $request->bindValue($key, $value);
    }
    $request->execute();
    return $request->fetchAll(PDO::FETCH_OBJ);
}


function ProductAllCount() {
  $query = "SELECT COUNT(*) AS total FROM stock";

  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->total;
}



function countProduitAll() {

  $query = "SELECT SUM(quantite) as total_quantite FROM stock"; 
  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->total_quantite ?? 0;
}

function valeurStockAll() {
  $query = "SELECT SUM(s.quantite * p.prix) AS valeur_stock FROM stock AS s INNER JOIN produit AS p ON p.id = s.id_produit";
  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->valeur_stock ?? 0;
}

function produitAllEnRupture() {
  $query = "SELECT COUNT(*) AS nb_rupture FROM stock WHERE quantite <= 10";
  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->nb_rupture ?? 0;
}


function getProduitsAllInvendusRecents($limit = 5, $jours = 30) {
    
    $query = "SELECT 
                p.id,
                p.nom,
                DATEDIFF(NOW(), p.createdAt) as jours_en_stock
              FROM produit p
              LEFT JOIN stock s ON s.id_produit = p.id AND s.id_location = :id_location
              LEFT JOIN commande_produit cp ON cp.id_produit = p.id
              LEFT JOIN commade c ON c.id = cp.id_commande 
                  AND c.id_location = :id_location
                  AND c.createdAt >= DATE_SUB(NOW(), INTERVAL :jours DAY)
              WHERE s.quantite > 0
              GROUP BY p.id, p.nom, p.createdAt
              HAVING COUNT(cp.id) = 0
              ORDER BY jours_en_stock DESC
              LIMIT :limit";
    
    $request = Db()->prepare($query);
    $request->bindValue(':jours', $jours, PDO::PARAM_INT);
    $request->bindValue(':limit', $limit, PDO::PARAM_INT);
    $request->execute();
    
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function getProduitsAllRisqueRupture($seuil = 10, $limit = 5) {
    
    $query = "SELECT 
                p.id,
                p.nom,
                s.quantite as stock_actuel
              FROM produit p
              INNER JOIN stock s ON s.id_produit = p.id
              WHERE s.quantite > 0 AND s.quantite <= :seuil
              ORDER BY s.quantite ASC
              LIMIT :limit";
    
    $request = Db()->prepare($query);
    $request->bindValue(':seuil', $seuil, PDO::PARAM_INT);
    $request->bindValue(':limit', $limit, PDO::PARAM_INT);
    $request->execute();
    
    return $request->fetchAll(PDO::FETCH_OBJ);
}