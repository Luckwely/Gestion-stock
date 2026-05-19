<?php
require_once ROOT . "/database/database.php";

function nbCommandesSuperAdmin($id_location = 0) {
    $where = $id_location > 0 ? "AND c.id_location = :id_location" : "";
    $query = "SELECT COUNT(DISTINCT c.id) as nb 
              FROM commade c
              INNER JOIN commande_produit cp ON cp.id_commande = c.id
              WHERE 1=1 $where";
    $request = Db()->prepare($query);
    if ($id_location > 0) $request->execute([':id_location' => $id_location]);
    else $request->execute();
    return $request->fetch(PDO::FETCH_OBJ)->nb ?? 0;
}

function findAllCommandesPaginatedSuperAdmin($limit, $offset, $id_location = 0) {
    $where = $id_location > 0 ? "AND c.id_location = :id_location" : "";
    $query = "SELECT c.id, cl.nom AS nom_client, cl.email, cl.phone,
                     c.createdAt AS date, l.nom AS location_nom,
                     GROUP_CONCAT(p.nom, ' (', cp.quantite, ')' SEPARATOR ', ') AS produits
              FROM commade c
              INNER JOIN client cl ON cl.id = c.id_client
              INNER JOIN location l ON l.id = c.id_location
              INNER JOIN commande_produit cp ON cp.id_commande = c.id
              INNER JOIN produit p ON p.id = cp.id_produit
              WHERE 1=1 $where
              GROUP BY c.id, cl.nom, cl.email, cl.phone, c.createdAt, l.nom
              ORDER BY c.createdAt DESC
              LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);
    if ($id_location > 0) $request->bindValue(':id_location', $id_location, PDO::PARAM_INT);
    $request->bindValue(':limit', $limit, PDO::PARAM_INT);
    $request->bindValue(':offset', $offset, PDO::PARAM_INT);
    $request->execute();
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findCommandeBySearchSuperAdmin($nom, $id_location = 0) {
    $where = $id_location > 0 ? "AND c.id_location = :id_location" : "";
    $query = "SELECT c.id, cl.nom AS nom_client, cl.email, cl.phone,
                     c.createdAt AS date, l.nom AS location_nom,
                     GROUP_CONCAT(p.nom, ' (', cp.quantite, ')' SEPARATOR ', ') AS produits
              FROM commade c
              INNER JOIN client cl ON cl.id = c.id_client
              INNER JOIN location l ON l.id = c.id_location
              INNER JOIN commande_produit cp ON cp.id_commande = c.id
              INNER JOIN produit p ON p.id = cp.id_produit
              WHERE cl.nom LIKE :nom $where
              GROUP BY c.id, cl.nom, cl.email, cl.phone, c.createdAt, l.nom
              ORDER BY c.createdAt DESC";
    $params = [':nom' => '%' . $nom . '%'];
    if ($id_location > 0) $params[':id_location'] = $id_location;
    $request = Db()->prepare($query);
    $request->execute($params);
    return $request->fetchAll(PDO::FETCH_OBJ);
}


function addCommandeInfoSuperAdmin($nom, $email, $phone, $adresse, $id_location) {
    $Db = Db();
    $query = "INSERT INTO client(nom, email, phone, adresse, id_location, is_guest) 
              VALUES (:nom, :email, :phone, :adresse, :id_location, 1)";
    $request = $Db->prepare($query);
    $request->execute([
        ':nom' => $nom, ':email' => $email,
        ':phone' => $phone, ':adresse' => $adresse,
        ':id_location' => $id_location
    ]);
    return $Db->lastInsertId();
}

function addClientSuperAdmin($nom, $email, $phone, $adresse, $id_location) {
    $Db = Db();
    $query = "INSERT INTO client(nom, email, phone, adresse, id_location, is_guest) 
              VALUES (:nom, :email, :phone, :adresse, :id_location, 0)";
    $request = $Db->prepare($query);
    $request->execute([
        ':nom' => $nom, ':email' => $email,
        ':phone' => $phone, ':adresse' => $adresse,
        ':id_location' => $id_location
    ]);
    return $Db->lastInsertId();
}

function findAllClientsPaginatedSuperAdmin($limit, $offset, $id_location = 0) {
    $where = $id_location > 0 ? "AND id_location = :id_location" : "";

    $query = "SELECT c.id, c.nom, c.email, c.phone, c.adresse, c.id_location, l.nom AS location_nom
              FROM client AS c
              INNER JOIN location AS l ON l.id = c.id_location
              WHERE is_guest = 0 $where
              ORDER BY nom ASC LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);
    if ($id_location > 0) $request->bindValue(':id_location', $id_location, PDO::PARAM_INT);
    $request->bindValue(':limit', $limit, PDO::PARAM_INT);
    $request->bindValue(':offset', $offset, PDO::PARAM_INT);
    $request->execute();
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findClientsBySearchSuperAdmin($nom, $id_location = 0) {
    $where = $id_location > 0 ? "AND id_location = :id_location" : "";
    $query = "SELECT id, nom, email, phone, adresse, id_location 
              FROM client WHERE is_guest = 0 AND nom LIKE :nom $where
              ORDER BY nom ASC";
    $params = [':nom' => '%' . $nom . '%'];
    if ($id_location > 0) $params[':id_location'] = $id_location;
    $request = Db()->prepare($query);
    $request->execute($params);
    return $request->fetchAll(PDO::FETCH_OBJ);
}

function nbClientsSuperAdmin($id_location = 0) {
    $where = $id_location > 0 ? "AND id_location = :id_location" : "";
    $query = "SELECT COUNT(*) as nb FROM client WHERE is_guest = 0 $where";
    $request = Db()->prepare($query);
    if ($id_location > 0) $request->execute([':id_location' => $id_location]);
    else $request->execute();
    return $request->fetch(PDO::FETCH_OBJ)->nb ?? 0;
}

function  updateClientSuperAdmin($id,$nom,$phone,$email,$adresse) {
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

function findAllClientById($id){

    $query = "SELECT c.id,c.nom,c.adresse,c.phone,c.email,c.id_location, l.nom AS location_name FROM client as c 
            INNER JOIN location as l ON l.id = c.id_location WHERE c.id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=> $id]);

    return $request->fetch(PDO::FETCH_OBJ);
}