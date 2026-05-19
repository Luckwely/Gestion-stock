<?php

require_once ROOT . "/database/database.php";

function findAllfournisseursPaginated($limit, $offset){

    $query = "SELECT id,nom,email,telephone,address 
            FROM fournisseur 
            ORDER BY id DESC
             LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);

        $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findAllfournisseurs(){

    $query = "SELECT id,nom,email,telephone,address 
            FROM fournisseur 
            ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findFournisseurById($id){

    $query = "SELECT nom,email,telephone,address FROM fournisseur WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);

    return $request->fetch(PDO::FETCH_OBJ);
}

function addFournisseurs($nom, $email, $telephone, $address) {

    $query = "INSERT INTO fournisseur(nom,email,telephone,address) VALUES (:nom,:email,:telephone,:address)";
    $request = Db()->prepare($query);
    $request->execute([
        ':nom' => $nom,
        ':email' => $email,
        ':telephone' => $telephone,
        ':address' => $address
    ]);

    return true;
}

function deleteFournisseur($id) {
    $query = "DELETE FROM fournisseur WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);

    return true;
}


function updateFournisseur($id,$nom,$email,$telephone,$address){

   $query = "UPDATE fournisseur SET nom=:nom, email=:email, telephone=:telephone, address=:address WHERE id=:id";
   
   $request = Db()->prepare($query);
   $request->execute([
      ':id' =>  $id,
      ':nom' => $nom,
      ':email' => $email,
      ':telephone' => $telephone,
      ':address' => $address
    ]);
    

    return true;
}


function allFournisseurCount() {
  $query = "SELECT COUNT(*) AS total FROM fournisseur";

  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->total;
}


function topFournisseur($limit) {

    $query = "SELECT f.nom AS fournisseur_nom, SUM(p.prix * s.quantite) AS total_valeur_stock 
            FROM fournisseur f 
            INNER JOIN produit p ON f.id = p.id_fournisseur 
            INNER JOIN stock s ON p.id = s.id_produit 
            WHERE s.id_location = :id_location
            GROUP BY f.id, f.nom
            ORDER BY total_valeur_stock DESC 
            LIMIT 5";

        $request = Db()->prepare($query);
    $request->execute([':id_location' => $_SESSION['user']->id_location]);
    return $request->fetchAll(PDO::FETCH_OBJ);

}



    
function findFournisseurBySearch($nom){

  $query = "SELECT id, 
                nom,
                email,
                telephone,
                address
            FROM fournisseur
            WHERE 1=1 "; 

  $params = [];
  
  if ($nom !== ''){
    $query .= " AND nom LIKE :nom";
    $params['nom'] = "%{$nom}%";
  }

  $request = Db()->prepare($query);
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_OBJ);
}
