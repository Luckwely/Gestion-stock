<?php

require_once ROOT . "/database/database.php";

function findAllMagasin($limit,$offset){

    $query = "SELECT id,nom FROM location ORDER BY id DESC LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);
    $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findAllMagasins(){

    $query = "SELECT id,nom FROM location ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findMagasinById($id){

    $query = "SELECT id,nom FROM location WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);

    return $request->fetch(PDO::FETCH_OBJ);
}

function createMagasin($nom){

    $query = "INSERT INTO location (nom) VALUES (:nom)";
    $request = Db()->prepare($query);
    $request->execute([
        ':nom' => $nom,
    ]);

    return true;
}

function updateMagasin($id,$nom){

   $query = "UPDATE location SET nom=:nom WHERE id=:id";
   
   $request = Db()->prepare($query);
   $request->execute([
        ':id' => $id,
        ':nom' =>  $nom
    ]);
    
    return true;
}



function deleteMagasin($id) {
    $query = "DELETE FROM location WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=>$id]);

    return true;
}


function allMagasinsCount() {
  $query = "SELECT COUNT(*) AS total FROM location";

  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->total;
}

function findMagasinsBySearch($nom, $limit, $offset) {
    $query = "SELECT id, nom FROM location WHERE 1=1";

    $params = [];
    if ($nom !== '') {
        $query .= " AND nom LIKE :nom";
        $params[':nom'] = "%{$nom}%";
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


function getStatsBylocation($id_location) {

    $queryAdmin = "SELECT COUNT(*) AS total FROM employer WHERE id_location= :id_location AND role = 'admin'";
    $request1 = Db()->prepare($queryAdmin);
    $request1->execute([':id_location' => $id_location]);


    $queryMagasiniers = "SELECT COUNT(*) as total FROM employer WHERE id_location = :id_location AND role = 'magasinier'";
    $request2 = Db()->prepare($queryMagasiniers); 
    $request2->execute([':id_location' => $id_location]);


    $queryProduits = "SELECT COUNT(id_produit) as total FROM stock WHERE id_location = :id_location AND quantite > 0";
    $request3 = Db()->prepare($queryProduits); 
    $request3->execute([':id_location' => $id_location]);


    $queryCommandes = "SELECT COUNT(DISTINCT cp.id_commande) as total 
                       FROM commande_produit cp 
                       JOIN stock s ON cp.id_produit = s.id_produit 
                       WHERE s.id_location = :id_location";
    $request4 = Db()->prepare($queryCommandes); 
    $request4->execute([':id_location' => $id_location]);


    $queryRuptures = "SELECT COUNT(*) as total FROM stock WHERE id_location = :id_location AND quantite <= 10";
    $request5 = Db()->prepare($queryRuptures); 
    $request5->execute([':id_location' => $id_location]);

    return [
        'admins' => $request1->fetch(PDO::FETCH_OBJ)->total,
        'magasiniers' => $request2->fetch(PDO::FETCH_OBJ)->total,
        'produits' => $request3->fetch(PDO::FETCH_OBJ)->total,
        'commandes' => $request4->fetch(PDO::FETCH_OBJ)->total,
        'ruptures' => $request5->fetch(PDO::FETCH_OBJ)->total
    ];

}

function distributionStock() {
    $query = "SELECT SUM(s.quantite) AS total_stock , l.nom AS magasin FROM stock AS s INNER JOIN location AS l ON s.id_location = l.id GROUP BY l.nom";
    
    $request = Db()->prepare($query);
  $request->execute();

  return $request->fetchAll(PDO::FETCH_OBJ);
}
