<?php

require_once ROOT . "/database/database.php";

function findAllUserByEmail($email){

    $query = "SELECT e.*, l.nom AS location_name FROM employer AS e LEFT JOIN location as l ON l.id = e.id_location WHERE e.email= :email";
    $request = Db()->prepare($query);
    $request->execute([':email' => $email]);

    return $request->fetch(PDO::FETCH_OBJ);
}

function findAllAdminById($id){

    $query = "SELECT e.id,e.nom,e.role,e.id_location, l.nom AS location_name,e.email,e.password FROM employer as e 
            INNER JOIN location as l ON l.id = e.id_location WHERE e.role=:admin AND e.id=:id";
    $request = Db()->prepare($query);
    $request->execute([':admin' => 'admin', ':id'=> $id]);

    return $request->fetch(PDO::FETCH_OBJ);
}

function findAllMagasinierById($id,$limit, $offset){

    $query = "SELECT e.id,e.nom,e.role,e.id_location, l.nom AS location_name,e.email,e.password FROM employer as e 
            INNER JOIN location as l ON l.id = e.id_location WHERE e.role=:magasinier AND e.id=:id LIMIT :limit OFFSET :offset";
    $request = Db()->prepare($query);

    $request->bindValue(':magasinier', 'magasinier', PDO::PARAM_STR);
    $request->bindValue(':id', $id, PDO::PARAM_INT);
    $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    $request->execute();

    return $request->fetch(PDO::FETCH_OBJ);
}

function createUserAll($nom, $role, $location, $email, $password){

    $query = "INSERT INTO employer (nom, role,id_location, email, password) VALUES (:nom, :role,:location, :email, :password)";
    $request = Db()->prepare($query);
    $request->execute([
        ':nom' => $nom,
        ':role' => $role,
        ':location' => $location,
        ':email' => $email,
        ':password' => $password
    ]);

    return true;
}

function findAdminsAll($limit, $offset){

    $query = "SELECT e.id,
                    e.nom, 
                    e.email,
                    l.nom as location
            FROM employer as e
            LEFT JOIN location as l ON l.id = e.id_location  
            WHERE e.role = 'admin'
            ORDER BY id DESC
            LIMIT :limit OFFSET :offset";

    $request = Db()->prepare($query);
    $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function findMagasiniersAll($limit, $offset){

    $query = "SELECT e.id,
                    e.nom, 
                    e.email,
                    l.nom as location
            FROM employer as e
            LEFT JOIN location as l ON l.id = e.id_location  
            WHERE e.role = 'magasinier'
            ORDER BY id DESC LIMIT :limit OFFSET :offset";

    $request = Db()->prepare($query);
    $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_OBJ);
}

function updateAdminAll($id,$nom,$id_location,$email,$password_hash){

   $query = "UPDATE employer SET nom=:nom,id_location=:id_location, email=:email, password=:password_hash WHERE id=:id";
   
   $request = Db()->prepare($query);
   $request->execute([
        ':id' => $id,
        ':nom' =>  $nom,
        ':id_location' => $id_location,
        ':email' => $email,
        ':password_hash' => $password_hash
    ]);
    
    return true;
}

function updateMe($id, $nom, $email, $password_hash){

   $query = "UPDATE employer SET nom=:nom, email=:email, password=:password_hash WHERE id=:id";
   
   $request = Db()->prepare($query);
   $request->execute([
        ':id' => $id,
        ':nom' =>  $nom,
        ':email' => $email,
        ':password_hash' => $password_hash
    ]);
    
    return true;
}

function updateMagasinierAll($id,$nom,$id_location,$email,$password_hash){

   $query = "UPDATE employer SET nom=:nom,id_location=:id_location, email=:email, password=:password_hash WHERE id=:id";
   
   $request = Db()->prepare($query);
   $request->execute([
        ':id' => $id,
        ':nom' =>  $nom,
        ':id_location' => $id_location,
        ':email' => $email,
        ':password_hash' => $password_hash
    ]);
    
    return true;
}


function deleteAdminAll($id) {
    $query = "DELETE FROM employer WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=>$id]);

    return true;
}

function deleteMagasinierAll($id) {
    $query = "DELETE FROM employer WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([':id'=>$id]);

    return true;
}


function MagasinierAllCount() {
  $query = "SELECT COUNT(*) AS total FROM employer WHERE role='magasinier'";

  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->total;
}

function AdminsAllCount() {
  $query = "SELECT COUNT(*) AS total FROM employer WHERE role='admin'";

  $request = Db()->prepare($query);
  $request->execute();

  return $request->fetch(PDO::FETCH_OBJ)->total;
}


function findAllMagasinierBySearch($nom, $limit, $offset) {
    $query = "SELECT e.id, e.nom, e.email, l.nom as location
              FROM employer as e
              LEFT JOIN location as l ON l.id = e.id_location
              WHERE e.role = 'magasinier'";

    $params = [];
    if ($nom !== '') {
        $query .= " AND e.nom LIKE :nom";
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

function findAllAdminBySearch($nom,$limit,$offset){

  $query = "SELECT e.id,
                    e.nom, 
                    e.email,
                    l.nom as location
            FROM employer as e
            LEFT JOIN location as l ON l.id = e.id_location  
            WHERE e.role = :role";

  $params = [':role' => 'admin'];
  
  if ($nom !== ''){
    $query .= " AND e.nom LIKE :nom";
    $params[':nom'] = "%{$nom}%";
  }

  $query .= " LIMIT :limit OFFSET :offset";

  $request = Db()->prepare($query);

      $request->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $request->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    foreach ($params as $key=>$value){
        if ($key !== ':limit' && $key !== ':offset') {
            $request->bindValue($key, $value);
        }
    }
  $request->execute();

  return $request->fetchAll(PDO::FETCH_OBJ);
}


