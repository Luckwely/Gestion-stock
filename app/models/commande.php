<?php

require_once ROOT . "/database/database.php";

function addCommandeInfo($nom, $email, $phone, $adresse) {

   $Db = Db();
   $id_location = $_SESSION['user']->id_location;
   $query = "INSERT INTO `client`(nom, email, phone, adresse, id_location, is_guest) VALUES (:nom, :email, :phone, :adresse, :id_location, :is_guest)";

   $request = $Db->prepare($query);
   $request->execute([
      ':nom' => $nom,
      ':email' => $email,
      ':phone' => $phone,
      ':adresse' => $adresse,
      ':id_location' => $id_location,
      ':is_guest' => 1
   ]);
   return $Db->lastInsertId();
}

function addCommande($client_id, $location_id) {
    $Db = Db();
    $query = "INSERT INTO `commade` (id_client, id_location, createdAt) 
              VALUES (:client_id, :location_id, NOW())";

    $request = $Db->prepare($query);
    $request->execute([
        ':client_id' => $client_id,
        ':location_id' => $location_id,
    ]);

    return $Db->lastInsertId();
}
      
function addProduitToCommande($commande_id, $produit_id, $quantite) {
    $query = "INSERT INTO `commande_produit` (id_commande, id_produit, quantite) 
              VALUES (:commande_id, :produit_id, :quantite)";

    $request = Db()->prepare($query);
    $request->execute([
        ':commande_id' => $commande_id,
        ':produit_id' => $produit_id,
        ':quantite' => $quantite,
    ]);
}

function deleteCommande($id) {
    $query = "DELETE FROM commande_produit WHERE id_commande = :id";
    Db()->prepare($query)->execute([':id' => $id]);

    $query = "DELETE FROM commade WHERE id = :id";
    Db()->prepare($query)->execute([':id' => $id]);
}

function findCommandeBySearch($nom) {
    $id_location = $_SESSION['user']->id_location;
    $query = "SELECT 
                c.id, 
                cl.nom AS nom_client, 
                cl.email, 
                cl.phone, 
                c.createdAt AS date,
                GROUP_CONCAT(p.nom, ' (', cp.quantite, ')' SEPARATOR ', ') AS produits
              FROM commade c 
              INNER JOIN client cl ON cl.id = c.id_client
              LEFT JOIN commande_produit cp ON cp.id_commande = c.id
              LEFT JOIN produit p ON p.id = cp.id_produit
              WHERE c.id_location = :id_location 
              AND cl.nom LIKE :nom
              GROUP BY c.id, cl.nom, cl.email, cl.phone, c.createdAt
              ORDER BY c.createdAt DESC";
    $request = Db()->prepare($query);
    $request->execute([
        ':id_location' => $id_location,
        ':nom' => '%' . $nom . '%'
    ]);
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findAllCommandesPaginated($limit, $offset) {
    $id_location = $_SESSION['user']->id_location;
    $query = "SELECT 
                c.id, 
                cl.nom AS nom_client, 
                cl.email, 
                cl.phone, 
                c.createdAt AS date,
                GROUP_CONCAT(p.nom, ' (', cp.quantite, ')' SEPARATOR ', ') AS produits
              FROM commade c 
              INNER JOIN client cl ON cl.id = c.id_client
              LEFT JOIN commande_produit cp ON cp.id_commande = c.id
              LEFT JOIN produit p ON p.id = cp.id_produit
              WHERE c.id_location = :id_location 
              GROUP BY c.id, cl.nom, cl.email, cl.phone, c.createdAt
              ORDER BY c.createdAt DESC 
              LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);
    $request->bindValue(':id_location', $id_location, PDO::PARAM_INT);
    $request->bindValue(':limit', $limit, PDO::PARAM_INT);
    $request->bindValue(':offset', $offset, PDO::PARAM_INT);
    $request->execute();
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findAllProduitsWithStock($id_location) {
    $query = "SELECT p.id, p.nom, p.prix, COALESCE(s.quantite, 0) as quantite 
              FROM produit p 
              LEFT JOIN stock s ON s.id_produit = p.id AND s.id_location = :id_location
              ORDER BY p.nom ASC";
    $request = Db()->prepare($query);
    $request->execute([':id_location' => $id_location]);
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function updateStock($id_produit, $id_location, $quantite_vendue) {
    $query = "UPDATE stock 
              SET quantite = quantite - :quantite 
              WHERE id_produit = :id_produit AND id_location = :id_location";
    $request = Db()->prepare($query);
    $request->execute([
        ':quantite'    => $quantite_vendue,
        ':id_produit'  => $id_produit,
        ':id_location' => $id_location
    ]);
}

function getProductStock($id_produit, $id_location){
   $Db = Db();
   $query = "SELECT quantite FROM stock WHERE id_produit = :id_produit AND id_location = :id_location";
   $request = $Db->prepare($query);
   $request->execute([
      ':id_produit' => $id_produit,
      ':id_location' => $id_location
   ]);
   
   $result = $request->fetch(PDO::FETCH_OBJ);
   return $result ? $result->quantite : 0;
}

function getCommandeProducts($id_commande) {
   $Db = Db();
   $query = "SELECT p.nom, cp.quantite, p.prix 
             FROM commande_produit cp 
             INNER JOIN produit p ON p.id = cp.id_produit 
             WHERE cp.id_commande = :id_commande";
   $request = $Db->prepare($query);
   $request->execute([':id_commande' => $id_commande]);
   
   return $request->fetchAll(PDO::FETCH_OBJ);
}

function countAllCommande() {
   $id_location = $_SESSION['user']->id_location;
   $query = "SELECT SUM(cp.quantite) as commande_quantite FROM commande_produit AS cp INNER JOIN commade AS c ON c.id = cp.id_commande WHERE id_location= :id_location"; 
   $request = Db()->prepare($query);
   $request->execute([':id_location' => $id_location]);
   
   return $request->fetch(PDO::FETCH_OBJ)->commande_quantite ?? 0;
}
   
function nbCommandes() {
      
   $id_location = $_SESSION['user']->id_location;
    $query = "SELECT COUNT(*) as nb_commande FROM commade WHERE id_location = :id_location";
    $request = Db()->prepare($query);
    $request->execute([
      ':id_location' => $id_location
    ]);

    return $request->fetch(PDO::FETCH_OBJ)->nb_commande ?? 0;
}

function topVentes($limit= 5){
   $id_location = $_SESSION['user']->id_location;
    $query = "SELECT p.nom AS nom_produit, SUM(cp.quantite) AS total_vendu 
            FROM produit p JOIN commande_produit cp ON p.id = cp.id_produit 
            JOIN commade c ON cp.id_commande = c.id
            WHERE c.id_location = :id_location
            GROUP BY p.id 
            ORDER BY total_vendu DESC LIMIT 5";
    $request = Db()->prepare($query);
    $request->execute([
        ':id_location' => $id_location
    ]);
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function deleteClient($id){
    $query = "DELETE FROM commade WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);
}

function nbClient() {
      
   $id_location = $_SESSION['user']->id_location;
    $query = "SELECT COUNT(*) as nb_commande FROM commade WHERE id_location = :id_location";
    $request = Db()->prepare($query);
    $request->execute([
      ':id_location' => $id_location
    ]);

    return $request->fetch(PDO::FETCH_OBJ)->nb_commande ?? 0;
}

function addClient($nom, $email, $phone, $adresse) {

   $Db = Db();
   $id_location = $_SESSION['user']->id_location;
   $query = "INSERT INTO `client`(nom, email, phone, adresse, id_location, is_guest) VALUES (:nom, :email, :phone, :adresse, :id_location, :is_guest)";

   $request = $Db->prepare($query);
   $request->execute([
      ':nom' => $nom,
      ':email' => $email,
      ':phone' => $phone,
      ':adresse' => $adresse,
      ':id_location' => $id_location,
      ':is_guest' => 0
   ]);
   return $Db->lastInsertId();
}

function findAllClientsPaginated($limit, $offset) {
    $id_location = $_SESSION['user']->id_location;
    $query = "SELECT id, nom, email, phone, adresse 
              FROM client 
              WHERE id_location = :id_location AND is_guest = 0
              ORDER BY nom ASC
              LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);
    $request->bindValue(':id_location', $id_location, PDO::PARAM_INT);
    $request->bindValue(':limit', $limit, PDO::PARAM_INT);
    $request->bindValue(':offset', $offset, PDO::PARAM_INT);
    $request->execute();
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findClientById($id) {
    $query = "SELECT id, nom, email, phone, adresse FROM client WHERE id = :id";
    $request = Db()->prepare($query);
    $request->execute([':id' => $id]);
    return $request->fetch(PDO::FETCH_OBJ);
}

function findClientsBySearch($nom) {
    $id_location = $_SESSION['user']->id_location;
    $query = "SELECT id, nom, email, phone, adresse 
              FROM client 
              WHERE id_location = :id_location AND is_guest = 0
              AND nom LIKE :nom
              ORDER BY nom ASC";
    $request = Db()->prepare($query);
    $request->execute([
        ':id_location' => $id_location,
        ':nom' => '%' . $nom . '%'
    ]);
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function nbClients() {
    $id_location = $_SESSION['user']->id_location;
    $query = "SELECT COUNT(*) as nb FROM client WHERE id_location = :id_location AND is_guest = 0";
    $request = Db()->prepare($query);
    $request->execute([':id_location' => $id_location]);
    return $request->fetch(PDO::FETCH_OBJ)->nb ?? 0;
}

function deleteClientById($id) {

    $commandes = Db()->prepare("SELECT id FROM commade WHERE id_client = :id");
    $commandes->execute([':id' => $id]);
    foreach ($commandes->fetchAll(PDO::FETCH_OBJ) as $c) {
        Db()->prepare("DELETE FROM commande_produit WHERE id_commande = :id")->execute([':id' => $c->id]);
    }
    Db()->prepare("DELETE FROM commade WHERE id_client = :id")->execute([':id' => $id]);
    Db()->prepare("DELETE FROM client WHERE id = :id")->execute([':id' => $id]);
}

function  updateClient($id,$nom,$phone,$email,$adresse) {
    $Db = Db();
    $query = "UPDATE `client` SET `nom`=:nom,`email`=:email,`phone`=:phone,`adresse`=:adresse WHERE id= :id";
    $request = $Db->prepare($query);
    $request->execute([
        ':id' => $id,
        ':nom' => $nom,
        ':email' => $email,
        ':phone' => $phone,
        ':adresse' => $adresse
    ]);
    return true;
}