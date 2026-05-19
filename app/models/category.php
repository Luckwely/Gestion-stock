<?php

require_once ROOT . "/database/database.php";

function findAllCategories(){

    $query = "SELECT id,nom,description 
            FROM categorie 
            ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findAllCategoriesPaginated($limit, $offset){

    $query = "SELECT id,nom,description 
            FROM categorie 
            ORDER BY id DESC 
            LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);

    $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findCategorieById($id){

    $query = "SELECT nom,description FROM categorie WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);

    return $request->fetch(PDO::FETCH_OBJ);
}

function addCategory($nom,$description){

    $query = "INSERT INTO categorie(nom, description) VALUES (:nom, :description)";
    $request = Db()->prepare($query);
    $request->execute([
        ':nom' => $nom,
        ':description' => $description
    ]);

    return true;
}


function deleteCategory($id){
    $query = "DELETE FROM categorie WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);
}


function updateCategory($id,$nom,$description){

   $query = "UPDATE categorie SET nom=:nom ,description=:description WHERE id=:id";
   $request = Db()->prepare($query);
   $request->execute([
      ':id' =>  $id,
      ':nom' => $nom,
      ':description' => $description
    ]);
    

    return true;
}


function allCategoriesCount() {
  $query = "SELECT COUNT(*) AS total FROM categorie";

  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->total;
}

function etatStockParCategorie() {
    $query = "SELECT c.nom, SUM(s.quantite) AS total_quantite 
            FROM stock AS s
            INNER JOIN produit as p ON s.id_produit = p.id
            INNER JOIN categorie as c ON p.id_categorie = c.id
            WHERE id_location = :id_location
            GROUP BY c.nom";
    $request = Db()->prepare($query);
    $request->execute([
      ':id_location' => $_SESSION['user']->id_location
    ]);

    return $request->fetchAll(PDO::FETCH_OBJ);
    }



    
function findCategoryBySearch($nom){

  $query = "SELECT id, 
                nom,
                description
            FROM categorie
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
